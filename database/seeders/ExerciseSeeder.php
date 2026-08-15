<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $noteVersDoigt = ['Do' => 'pouce', 'Ré' => 'index', 'Mi' => 'majeur', 'Fa' => 'annulaire', 'Sol' => 'auriculaire'];

        $niveau1 = Exercise::updateOrCreate(['nom' => 'Découverte — Do Ré Mi'], [
            'type' => 'melodie', 'mode_main' => 'droite', 'niveau' => '1_touche',
            'ordre_progression' => 1, 'seuil_reussite_pourcent' => 80,
            'description' => 'Premier contact avec le clavier : 3 notes simples, un seul doigt à la fois.',
            'sequence' => $this->sequenceDepuisNotes(['Do', 'Ré', 'Mi', 'Ré', 'Do'], $noteVersDoigt, 'droite'),
            'actif' => true,
        ]);

        $niveau2 = Exercise::updateOrCreate(['nom' => 'Au clair de la lune'], [
            'type' => 'melodie', 'mode_main' => 'droite', 'niveau' => '1_touche',
            'ordre_progression' => 2, 'seuil_reussite_pourcent' => 80,
            'description' => 'Mélodie guidée sur 4 touches (pouce=Do, index=Ré, majeur=Mi, auriculaire=Sol).',
            'sequence' => $this->sequenceDepuisNotes(['Do','Do','Do','Ré','Mi','Ré','Do','Mi','Ré','Ré','Do'], $noteVersDoigt, 'droite'),
            'actif' => true,
        ]);

        $niveau3 = Exercise::updateOrCreate(['nom' => 'Frère Jacques'], [
            'type' => 'melodie', 'mode_main' => 'droite', 'niveau' => '2_touches',
            'ordre_progression' => 3, 'seuil_reussite_pourcent' => 75,
            'description' => 'Mélodie plus longue introduisant des enchaînements à 2 touches simultanées.',
            'sequence' => $this->sequenceAvecDoublons(['Do','Ré','Mi','Do','Do','Ré','Mi','Do','Mi','Fa','Sol'], $noteVersDoigt, 'droite'),
            'actif' => true,
        ]);

        $niveau4 = Exercise::updateOrCreate(['nom' => 'Coordination bimanuelle'], [
            'type' => 'melodie', 'mode_main' => 'deux_mains', 'niveau' => '2_touches',
            'ordre_progression' => 4, 'seuil_reussite_pourcent' => 70,
            'description' => 'Alternance de doigtés simultanés sur les deux claviers pour travailler la coordination.',
            'sequence' => [
                [['main' => 'droite', 'doigts' => ['pouce']], ['main' => 'gauche', 'doigts' => ['pouce']]],
                [['main' => 'droite', 'doigts' => ['index']], ['main' => 'gauche', 'doigts' => ['index']]],
                [['main' => 'droite', 'doigts' => ['majeur', 'annulaire']]],
                [['main' => 'gauche', 'doigts' => ['majeur', 'annulaire']]],
                [['main' => 'droite', 'doigts' => ['auriculaire']], ['main' => 'gauche', 'doigts' => ['auriculaire']]],
            ],
            'actif' => true,
        ]);

        $niveau5 = Exercise::updateOrCreate(['nom' => 'Défi multi-touches'], [
            'type' => 'melodie', 'mode_main' => 'deux_mains', 'niveau' => 'multi_touches',
            'ordre_progression' => 5, 'seuil_reussite_pourcent' => 65,
            'description' => 'Niveau avancé : plusieurs doigts simultanés sur les deux mains.',
            'sequence' => [
                [['main' => 'droite', 'doigts' => ['pouce', 'index', 'majeur']]],
                [['main' => 'gauche', 'doigts' => ['pouce', 'index', 'majeur']]],
                [['main' => 'droite', 'doigts' => ['index', 'majeur', 'annulaire']], ['main' => 'gauche', 'doigts' => ['index', 'majeur']]],
                [['main' => 'droite', 'doigts' => ['pouce', 'auriculaire']], ['main' => 'gauche', 'doigts' => ['pouce', 'auriculaire']]],
            ],
            'actif' => true,
        ]);

        $niveau1->update(['exercise_suivant_id' => $niveau2->id]);
        $niveau2->update(['exercise_suivant_id' => $niveau3->id]);
        $niveau3->update(['exercise_suivant_id' => $niveau4->id]);
        $niveau4->update(['exercise_suivant_id' => $niveau5->id]);

        $gaucheNiveau1 = Exercise::updateOrCreate(['nom' => 'Découverte main gauche'], [
            'type' => 'melodie', 'mode_main' => 'gauche', 'niveau' => '1_touche',
            'ordre_progression' => 1, 'seuil_reussite_pourcent' => 80,
            'description' => 'Version main gauche de l\'exercice de découverte.',
            'sequence' => $this->sequenceDepuisNotes(['Do', 'Ré', 'Mi', 'Ré', 'Do'], $noteVersDoigt, 'gauche'),
            'actif' => true,
        ]);

        $gaucheNiveau2 = Exercise::updateOrCreate(['nom' => 'Au clair de la lune (main gauche)'], [
            'type' => 'melodie', 'mode_main' => 'gauche', 'niveau' => '1_touche',
            'ordre_progression' => 2, 'seuil_reussite_pourcent' => 80,
            'description' => 'Même mélodie que la version droite, adaptée à la main gauche.',
            'sequence' => $this->sequenceDepuisNotes(['Do','Do','Do','Ré','Mi','Ré','Do','Mi','Ré','Ré','Do'], $noteVersDoigt, 'gauche'),
            'actif' => true,
        ]);

        $gaucheNiveau1->update(['exercise_suivant_id' => $gaucheNiveau2->id]);

        Exercise::updateOrCreate(['nom' => 'Exercice libre — échauffement'], [
            'type' => 'libre', 'mode_main' => 'droite', 'niveau' => '1_touche',
            'ordre_progression' => 0, 'seuil_reussite_pourcent' => 80,
            'description' => 'Le patient appuie librement, sans consigne précise — utile en échauffement.',
            'sequence' => [],
            'actif' => true,
        ]);
    }

    private function sequenceDepuisNotes(array $notes, array $noteVersDoigt, string $main): array
    {
        return collect($notes)->map(fn ($note) => [
            ['main' => $main, 'doigts' => [$noteVersDoigt[$note]]],
        ])->all();
    }

    private function sequenceAvecDoublons(array $notes, array $noteVersDoigt, string $main): array
    {
        $sequence = [];
        for ($i = 0; $i < count($notes); $i += 2) {
            $doigts = [$noteVersDoigt[$notes[$i]]];
            if (isset($notes[$i + 1])) {
                $doigts[] = $noteVersDoigt[$notes[$i + 1]];
            }
            $sequence[] = [['main' => $main, 'doigts' => array_unique($doigts)]];
        }
        return $sequence;
    }
}
