<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $recherche = $request->query('q');

        $patients = Patient::query()
            ->where('professionnel_id', $request->user()->id)
            ->when($recherche, function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('nom', 'like', "%{$recherche}%")
                        ->orWhere('prenom', 'like', "%{$recherche}%")
                        ->orWhere('numero_dossier', 'like', "%{$recherche}%");
                });
            })
            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('patients.index', compact('patients', 'recherche'));
    }

    public function create()
    {
        return view('patients.create', ['patient' => new Patient()]);
    }

    public function store(Request $request)
    {
        $data = $this->validerDonnees($request);
        $data['professionnel_id'] = $request->user()->id;

        $patient = Patient::create($data);

        return redirect()
            ->route('patients.dashboard', $patient)
            ->with('succes', 'Patient ajouté avec succès.');
    }

    public function edit(Request $request, Patient $patient)
    {
        $this->autoriserGestion($request, $patient);

        return view('patients.create', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $this->autoriserGestion($request, $patient);

        $patient->update($this->validerDonnees($request));

        return redirect()
            ->route('patients.dashboard', $patient)
            ->with('succes', 'Fiche patient mise à jour.');
    }

    public function destroy(Request $request, Patient $patient)
    {
        $this->autoriserGestion($request, $patient);

        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('succes', 'Patient supprimé.');
    }

    /**
     * Tableau de bord du patient. Accessible au professionnel qui le gère
     * OU au patient lui-même en usage personnel (compte_id).
     */
    public function dashboard(Request $request, Patient $patient)
    {
        $this->autoriserConsultation($request, $patient);

        $patient->load(['sessions' => fn ($q) => $q->latest('date_debut')->limit(10)]);

        $stats = [
            'nb_sessions_total' => $patient->sessions()->count(),
            'derniere_session' => $patient->derniereSession,
            'progression' => $patient->progression(),
            'progression_main_droite' => $this->progressionParMain($patient, 'main_droite'),
            'progression_main_gauche' => $this->progressionParMain($patient, 'main_gauche'),
        ];

        return view('patients.dashboard', compact('patient', 'stats'));
    }

    /**
     * Autorise professionnel gérant le patient, OU le patient lui-même (compte_id).
     */
    private function autoriserConsultation(Request $request, Patient $patient): void
    {
        $userId = $request->user()->id;
        abort_unless(
            $patient->professionnel_id === $userId || $patient->compte_id === $userId || $request->user()->isAdmin(),
            403,
            "Vous n'avez pas accès à cette fiche patient."
        );
    }

    /**
     * Autorise uniquement le professionnel gérant le patient (édition/suppression :
     * un patient en usage personnel ne doit pas pouvoir modifier ses propres
     * données cliniques librement, seul le professionnel qui le suit le peut
     * — sauf s'il n'a pas de professionnel assigné, auquel cas il gère sa propre fiche).
     */
    private function autoriserGestion(Request $request, Patient $patient): void
    {
        $userId = $request->user()->id;
        $accesAutorise = $patient->professionnel_id === $userId
            || $request->user()->isAdmin()
            || ($patient->professionnel_id === null && $patient->compte_id === $userId);

        abort_unless($accesAutorise, 403, "Vous n'avez pas le droit de modifier cette fiche patient.");
    }

    private function progressionParMain(Patient $patient, string $mode): array
    {
        return $patient->sessions()
            ->where('mode', $mode)
            ->where('statut', 'terminee')
            ->orderBy('date_debut')
            ->pluck('pourcentage_reussite', 'date_debut')
            ->map(fn ($val, $date) => ['date' => $date, 'valeur' => $val])
            ->values()
            ->all();
    }

    private function validerDonnees(Request $request): array
    {
        return $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'nullable|date',
            'sexe' => 'nullable|in:M,F,autre',
            'numero_dossier' => 'nullable|string|max:100',
            'pathologie' => 'nullable|string|max:255',
            'antecedents' => 'nullable|string',
            'main_dominante' => 'nullable|in:droite,gauche,ambidextre',
            'main_atteinte' => 'nullable|in:droite,gauche,deux_mains,aucune',
            'phase_reeducation' => 'nullable|string|max:255',
            'objectifs_reeducation' => 'nullable|string',
            'telephone' => 'nullable|string|max:30',
            'notes_medicales' => 'nullable|string',
        ]);
    }
}
