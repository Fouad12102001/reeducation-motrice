<?php

namespace App\Services;

use App\Models\Exercise;
use App\Models\Patient;

/**
 * Moteur adaptatif de personnalisation de la rééducation.
 *
 * ⚠️ Précision importante : il ne s'agit PAS d'un modèle d'apprentissage
 * automatique. C'est un moteur à RÈGLES STATISTIQUES qui analyse l'historique
 * réel du patient pour ajuster automatiquement les paramètres de la prochaine
 * séance — une approche simple et explicable, défendable en soutenance.
 */
class MoteurAdaptatif
{
    private const NB_SEANCES_ANALYSEES = 10;
    private const SEUIL_PROGRESSION = 85.0;
    private const SEUIL_REGRESSION = 45.0;
    private const NIVEAUX_ORDONNES = ['1_touche', '2_touches', '3_touches', 'multi_touches'];

    public function analyserPatient(Patient $patient): array
    {
        $sessions = $patient->sessions()
            ->where('statut', 'terminee')
            ->whereNotNull('pourcentage_reussite')
            ->latest('date_debut')
            ->limit(self::NB_SEANCES_ANALYSEES)
            ->get();

        if ($sessions->isEmpty()) {
            return [
                'nb_seances_analysees' => 0,
                'taux_reussite_moyen' => null,
                'temps_reaction_moyen_ms' => null,
                'tendance' => 'nouveau_patient',
                'erreurs_par_doigt' => [],
            ];
        }

        $tauxReussiteMoyen = round($sessions->avg('pourcentage_reussite'), 1);
        $tempsReactionMoyen = $sessions->whereNotNull('temps_moyen_reaction_ms')->avg('temps_moyen_reaction_ms');

        return [
            'nb_seances_analysees' => $sessions->count(),
            'taux_reussite_moyen' => $tauxReussiteMoyen,
            'temps_reaction_moyen_ms' => $tempsReactionMoyen ? (int) round($tempsReactionMoyen) : null,
            'tendance' => $this->calculerTendance($sessions),
            'erreurs_par_doigt' => $this->calculerErreursParDoigt($sessions),
        ];
    }

    private function calculerTendance($sessions): string
    {
        if ($sessions->count() < 4) {
            return 'donnees_insuffisantes';
        }

        $recentes = $sessions->take(3)->avg('pourcentage_reussite');
        $anciennes = $sessions->slice(3, 3)->avg('pourcentage_reussite');

        if ($anciennes === null || $anciennes == 0) {
            return 'donnees_insuffisantes';
        }

        $delta = $recentes - $anciennes;

        return match (true) {
            $delta >= 5 => 'progression',
            $delta <= -5 => 'regression',
            default => 'stagnation',
        };
    }

    private function calculerErreursParDoigt($sessions): array
    {
        $compteurs = [];

        foreach ($sessions as $session) {
            foreach ($session->steps()->whereNotNull('succes')->get() as $step) {
                foreach ($step->doigts_attendus ?? [] as $consigne) {
                    foreach ($consigne['doigts'] ?? [] as $doigt) {
                        $cle = $consigne['main'].':'.$doigt;
                        $compteurs[$cle] ??= ['erreurs' => 0, 'total' => 0];
                        $compteurs[$cle]['total']++;
                        if (! $step->succes) {
                            $compteurs[$cle]['erreurs']++;
                        }
                    }
                }
            }
        }

        $resultat = [];
        foreach ($compteurs as $cle => $c) {
            [$main, $doigt] = explode(':', $cle);
            $resultat[] = [
                'main' => $main,
                'doigt' => $doigt,
                'taux_erreur' => $c['total'] > 0 ? round(($c['erreurs'] / $c['total']) * 100, 1) : 0,
                'total_essais' => $c['total'],
            ];
        }

        usort($resultat, fn ($a, $b) => $b['taux_erreur'] <=> $a['taux_erreur']);

        return $resultat;
    }

    public function recommanderParametres(Patient $patient, string $niveauActuel = '1_touche'): array
    {
        $analyse = $this->analyserPatient($patient);

        if ($analyse['nb_seances_analysees'] === 0) {
            return [
                'niveau' => '1_touche',
                'delai_reponse_secondes' => 8,
                'max_tentatives' => 3,
                'justification' => "Premier contact avec ce patient : on démarre sur les bases (1 touche, rythme standard).",
            ];
        }

        $indexNiveau = array_search($niveauActuel, self::NIVEAUX_ORDONNES);
        $indexNiveau = $indexNiveau === false ? 0 : $indexNiveau;
        $taux = $analyse['taux_reussite_moyen'];
        $niveauRecommande = $niveauActuel;
        $justification = "Taux de réussite moyen de {$taux}% sur les {$analyse['nb_seances_analysees']} dernières séances : on maintient le niveau actuel.";

        if ($taux >= self::SEUIL_PROGRESSION && $indexNiveau < count(self::NIVEAUX_ORDONNES) - 1) {
            $niveauRecommande = self::NIVEAUX_ORDONNES[$indexNiveau + 1];
            $justification = "Excellent taux de réussite ({$taux}%) : on augmente la difficulté pour maintenir la progression.";
        } elseif ($taux <= self::SEUIL_REGRESSION && $indexNiveau > 0) {
            $niveauRecommande = self::NIVEAUX_ORDONNES[$indexNiveau - 1];
            $justification = "Taux de réussite en difficulté ({$taux}%) : on simplifie temporairement pour consolider les acquis.";
        } elseif ($analyse['tendance'] === 'regression') {
            $justification = "Tendance à la baisse détectée sur les dernières séances : on maintient le niveau et on laisse plus de temps de réponse.";
        }

        $delai = $analyse['temps_reaction_moyen_ms']
            ? max(5, min(15, (int) round(($analyse['temps_reaction_moyen_ms'] / 1000) * 1.4)))
            : 8;

        $maxTentatives = $analyse['tendance'] === 'regression' ? 4 : 3;

        return [
            'niveau' => $niveauRecommande,
            'delai_reponse_secondes' => $delai,
            'max_tentatives' => $maxTentatives,
            'justification' => $justification,
            'tendance' => $analyse['tendance'],
            'taux_reussite_moyen' => $taux,
        ];
    }

    public function recommanderExerciceSuivant(Patient $patient, ?Exercise $exerciceActuel): ?Exercise
    {
        if (! $exerciceActuel || ! $exerciceActuel->exercise_suivant_id) {
            return null;
        }

        $dernieresSeances = $patient->sessions()
            ->where('exercise_id', $exerciceActuel->id)
            ->where('statut', 'terminee')
            ->whereNotNull('pourcentage_reussite')
            ->latest('date_debut')
            ->limit(3)
            ->pluck('pourcentage_reussite');

        $nbReussies = $dernieresSeances->filter(fn ($taux) => $taux >= $exerciceActuel->seuil_reussite_pourcent)->count();

        return $nbReussies >= 2 ? $exerciceActuel->exerciceSuivant : null;
    }
}
