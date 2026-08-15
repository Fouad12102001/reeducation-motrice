<?php

namespace App\Http\Controllers;

use App\Exports\PatientSessionsExport;
use App\Models\Patient;
use App\Models\ReeducationSession;
use App\Services\MoteurAdaptatif;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AnalyticsController extends Controller
{
    public function __construct(private MoteurAdaptatif $moteurAdaptatif) {}

    public function index(Request $request, Patient $patient)
    {
        $userId = $request->user()->id;
        abort_unless(
            $patient->professionnel_id === $userId || $patient->compte_id === $userId || $request->user()->isAdmin(),
            403
        );

        $sessions = $patient->sessions()->where('statut', 'terminee')->orderBy('date_debut')->get();

        $courbeDroite = $sessions->where('mode', 'main_droite')
            ->map(fn ($s) => ['date' => $s->date_debut->format('Y-m-d'), 'score' => $s->pourcentage_reussite]);

        $courbeGauche = $sessions->where('mode', 'main_gauche')
            ->map(fn ($s) => ['date' => $s->date_debut->format('Y-m-d'), 'score' => $s->pourcentage_reussite]);

        $analyse = $this->moteurAdaptatif->analyserPatient($patient);

        return view('analytics.show', [
            'patient' => $patient,
            'sessions' => $sessions,
            'courbeDroite' => $courbeDroite->values(),
            'courbeGauche' => $courbeGauche->values(),
            'nbSessionsTotal' => $sessions->count(),
            'analyse' => $analyse,
        ]);
    }

    public function dashboardGlobal(Request $request)
    {
        $professionnel = $request->user();
        $patients = $professionnel->patients()->where('actif', true)->get();

        $lignes = $patients->map(function (Patient $patient) {
            $analyse = $this->moteurAdaptatif->analyserPatient($patient);
            $derniereSession = $patient->derniereSession;

            return [
                'patient' => $patient,
                'analyse' => $analyse,
                'derniere_session' => $derniereSession,
                'jours_inactivite' => $derniereSession ? now()->diffInDays($derniereSession->date_debut) : null,
                'alerte' => $this->determinerAlerte($analyse, $derniereSession),
            ];
        })->sortByDesc(fn ($ligne) => $ligne['alerte'] !== null ? 1 : 0)->values();

        $stats = [
            'nb_patients' => $patients->count(),
            'nb_seances_semaine' => ReeducationSession::whereIn('patient_id', $patients->pluck('id'))
                ->where('date_debut', '>=', now()->subDays(7))
                ->count(),
            'taux_reussite_moyen_global' => round($lignes->pluck('analyse.taux_reussite_moyen')->filter()->avg() ?? 0, 1),
            'nb_alertes' => $lignes->filter(fn ($l) => $l['alerte'] !== null)->count(),
        ];

        return view('analytics.dashboard-global', compact('lignes', 'stats'));
    }

    private function determinerAlerte(array $analyse, $derniereSession): ?string
    {
        if ($derniereSession && now()->diffInDays($derniereSession->date_debut) >= 14) {
            return 'inactif';
        }
        if ($analyse['tendance'] === 'regression') {
            return 'regression';
        }
        return null;
    }

    public function exportPdf(Request $request, Patient $patient)
    {
        $userId = $request->user()->id;
        abort_unless($patient->professionnel_id === $userId || $request->user()->isAdmin(), 403);

        $sessions = $patient->sessions()->where('statut', 'terminee')->orderBy('date_debut')->get();
        $pdf = Pdf::loadView('analytics.export-pdf', compact('patient', 'sessions'));

        return $pdf->download("suivi-{$patient->nom}-{$patient->prenom}.pdf");
    }

    public function exportExcel(Request $request, Patient $patient)
    {
        $userId = $request->user()->id;
        abort_unless($patient->professionnel_id === $userId || $request->user()->isAdmin(), 403);

        return Excel::download(new PatientSessionsExport($patient), "suivi-{$patient->nom}-{$patient->prenom}.xlsx");
    }
}
