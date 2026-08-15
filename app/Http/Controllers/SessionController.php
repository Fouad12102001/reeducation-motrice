<?php

namespace App\Http\Controllers;

use App\Events\LedCommandEvent;
use App\Models\Exercise;
use App\Models\Patient;
use App\Models\ReeducationSession;
use App\Models\SessionStep;
use App\Notifications\SeanceTermineeNotification;
use App\Services\MoteurAdaptatif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    private const DOIGTS = ['pouce', 'index', 'majeur', 'annulaire', 'auriculaire'];

    public function __construct(private MoteurAdaptatif $moteurAdaptatif) {}

    public function setup(Request $request, Patient $patient)
    {
        $userId = $request->user()->id;
        abort_unless(
            $patient->professionnel_id === $userId || $patient->compte_id === $userId || $request->user()->isAdmin(),
            403
        );

        $exercices = Exercise::where('actif', true)->orderBy('ordre_progression')->get();

        $derniereSession = $patient->sessions()->where('statut', 'terminee')->latest('date_debut')->first();
        $recommandation = $this->moteurAdaptatif->recommanderParametres($patient, $derniereSession?->niveau ?? '1_touche');
        $exerciceRecommande = $this->moteurAdaptatif->recommanderExerciceSuivant($patient, $derniereSession?->exercise);

        return view('sessions.setup', compact('patient', 'exercices', 'recommandation', 'exerciceRecommande'));
    }

    public function setupDemo()
    {
        $exercices = Exercise::where('actif', true)->orderBy('ordre_progression')->get();

        return view('sessions.setup', ['patient' => null, 'exercices' => $exercices, 'recommandation' => null, 'exerciceRecommande' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'mode' => 'required|in:main_droite,main_gauche,deux_mains',
            'niveau' => 'required|in:1_touche,2_touches,3_touches,multi_touches',
            'type_exercice' => 'required|in:melodie,libre',
            'exercise_id' => 'nullable|exists:exercises,id',
            'type_connexion' => 'nullable|in:usb,bluetooth',
            'delai_reponse_secondes' => 'nullable|integer|min:3|max:20',
            'max_tentatives' => 'nullable|integer|min:1|max:10',
            'nb_etapes_libre' => 'nullable|integer|min:5|max:50',
        ]);

        $session = DB::transaction(function () use ($data, $request) {
            $session = ReeducationSession::create([
                'patient_id' => $data['patient_id'] ?? null,
                'exercise_id' => $data['exercise_id'] ?? null,
                'cree_par_id' => $request->user()?->id,
                'mode' => $data['mode'],
                'niveau' => $data['niveau'],
                'type_exercice' => $data['type_exercice'],
                'type_connexion' => $data['type_connexion'] ?? null,
                'delai_reponse_secondes' => $data['delai_reponse_secondes'] ?? $this->delaiParDefaut($data['niveau']),
                'max_tentatives' => $data['max_tentatives'] ?? 3,
                'statut' => 'en_cours',
                'date_debut' => now(),
            ]);

            $sequence = $this->genererSequence($session, $data);

            foreach ($sequence as $i => $etape) {
                SessionStep::create([
                    'reeducation_session_id' => $session->id,
                    'ordre' => $i + 1,
                    'doigts_attendus' => $etape,
                    'affiche_a' => now(),
                ]);
            }

            return $session;
        });

        return redirect()->route('sessions.run', $session);
    }

    private function delaiParDefaut(string $niveau): int
    {
        return match ($niveau) {
            '1_touche' => 6,
            '2_touches' => 8,
            '3_touches' => 10,
            'multi_touches' => 12,
        };
    }

    private function genererSequence(ReeducationSession $session, array $data): array
    {
        if ($data['type_exercice'] === 'melodie' && ! empty($data['exercise_id'])) {
            $exercise = Exercise::find($data['exercise_id']);

            return $exercise->sequence ?? [];
        }

        $nbDoigts = match ($data['niveau']) {
            '1_touche' => 1,
            '2_touches' => 2,
            '3_touches' => 3,
            'multi_touches' => rand(3, 5),
        };

        $nbEtapes = $data['nb_etapes_libre'] ?? 15;

        return collect(range(1, $nbEtapes))->map(function () use ($data, $nbDoigts) {
            $mains = $data['mode'] === 'deux_mains' ? ['droite', 'gauche'] : [str_replace('main_', '', $data['mode'])];

            return collect($mains)->map(fn ($main) => [
                'main' => $main,
                'doigts' => collect(self::DOIGTS)->shuffle()->take($nbDoigts)->values()->all(),
            ])->all();
        })->all();
    }

    public function run(ReeducationSession $session)
    {
        $session->load(['patient', 'exercise', 'steps']);
        $etapeCourante = $session->steps->firstWhere('succes', null);

        return view('sessions.run', compact('session', 'etapeCourante'));
    }

    public function afficherEtape(ReeducationSession $session, SessionStep $step)
    {
        $step->update(['affiche_a' => now()]);

        foreach ($step->doigts_attendus as $consigne) {
            broadcast(new LedCommandEvent(
                sessionId: $session->id,
                stepId: $step->id,
                main: $consigne['main'],
                doigts: $consigne['doigts'],
            ));
        }

        return response()->json(['statut' => 'ordre_envoye']);
    }

    public function repondreEtape(Request $request, ReeducationSession $session, SessionStep $step)
    {
        $data = $request->validate([
            'doigts_presses' => 'required|array',
            'doigts_presses.*.main' => 'required|in:droite,gauche',
            'doigts_presses.*.doigt' => 'required|string',
        ]);

        $succes = $this->comparerDoigts($step->doigts_attendus, $data['doigts_presses']);
        $reponduA = now();

        $step->update([
            'doigts_presses' => $data['doigts_presses'],
            'repondu_a' => $reponduA,
            'temps_reaction_ms' => $step->affiche_a->diffInMilliseconds($reponduA),
            'temps_execution_ms' => $step->affiche_a->diffInMilliseconds($reponduA),
            'succes' => $succes,
        ]);

        return response()->json([
            'succes' => $succes,
            'temps_reaction_ms' => $step->temps_reaction_ms,
        ]);
    }

    public function timeoutEtape(ReeducationSession $session, SessionStep $step)
    {
        if ($step->succes !== null) {
            return response()->json(['statut' => 'deja_repondu']);
        }

        $reponduA = now();

        $step->update([
            'doigts_presses' => [],
            'repondu_a' => $reponduA,
            'temps_reaction_ms' => $step->affiche_a->diffInMilliseconds($reponduA),
            'temps_execution_ms' => $step->affiche_a->diffInMilliseconds($reponduA),
            'succes' => false,
            'timeout' => true,
        ]);

        return response()->json(['statut' => 'timeout_enregistre']);
    }

    public function refaireEtape(ReeducationSession $session, SessionStep $step)
    {
        if ($step->nb_tentatives >= $session->max_tentatives) {
            return response()->json([
                'statut' => 'limite_atteinte',
                'message' => "Nombre maximal de tentatives atteint ({$session->max_tentatives}).",
            ], 422);
        }

        $step->update([
            'succes' => null,
            'doigts_presses' => null,
            'affiche_a' => now(),
            'repondu_a' => null,
            'timeout' => false,
            'nb_tentatives' => $step->nb_tentatives + 1,
        ]);

        return response()->json(['statut' => 'reinitialise', 'nb_tentatives' => $step->nb_tentatives, 'max_tentatives' => $session->max_tentatives]);
    }

    public function pause(ReeducationSession $session)
    {
        $session->update(['statut' => 'en_pause']);

        return response()->json(['statut' => 'en_pause']);
    }

    public function reprendre(ReeducationSession $session)
    {
        $session->update(['statut' => 'en_cours']);

        return response()->json(['statut' => 'en_cours']);
    }

    public function terminer(ReeducationSession $session)
    {
        $session->update([
            'statut' => 'terminee',
            'date_fin' => now(),
        ]);

        $session->recalculerStatistiques();

        $this->notifierProfessionnel($session);

        return redirect()->route('sessions.resultats', $session);
    }

    private function notifierProfessionnel(ReeducationSession $session): void
    {
        $professionnel = $session->patient?->professionnel;

        if ($professionnel) {
            $professionnel->notify(new SeanceTermineeNotification($session));
        }
    }

    public function abandonner(ReeducationSession $session)
    {
        $session->update(['statut' => 'abandonnee', 'date_fin' => now()]);
        $session->recalculerStatistiques();

        return redirect()->route('patients.dashboard', $session->patient_id ?? 0);
    }

    public function resultats(ReeducationSession $session)
    {
        $session->load(['patient', 'steps', 'exercise']);

        $sessionPrecedente = $session->patient
            ? ReeducationSession::where('patient_id', $session->patient_id)
                ->where('statut', 'terminee')
                ->where('id', '!=', $session->id)
                ->where('date_debut', '<', $session->date_debut)
                ->latest('date_debut')
                ->first()
            : null;

        $exerciceRecommande = $session->patient
            ? $this->moteurAdaptatif->recommanderExerciceSuivant($session->patient, $session->exercise)
            : null;

        return view('sessions.results', compact('session', 'sessionPrecedente', 'exerciceRecommande'));
    }

    private function comparerDoigts(array $attendus, array $presses): bool
    {
        $normaliser = fn ($liste) => collect($liste)
            ->flatMap(fn ($c) => isset($c['doigts'])
                ? collect($c['doigts'])->map(fn ($d) => "{$c['main']}:{$d}")
                : ["{$c['main']}:{$c['doigt']}"])
            ->sort()
            ->values()
            ->all();

        return $normaliser($attendus) === $normaliser($presses);
    }
}
