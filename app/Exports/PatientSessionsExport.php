<?php

namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PatientSessionsExport implements FromCollection, WithHeadings
{
    public function __construct(private Patient $patient) {}

    public function collection()
    {
        return $this->patient->sessions()
            ->where('statut', 'terminee')
            ->orderBy('date_debut')
            ->get()
            ->map(fn ($s) => [
                $s->date_debut->format('d/m/Y H:i'),
                $s->mode,
                $s->niveau,
                $s->type_exercice,
                $s->nb_reponses_correctes,
                $s->nb_erreurs,
                $s->temps_moyen_reaction_ms,
                $s->pourcentage_reussite,
            ]);
    }

    public function headings(): array
    {
        return [
            'Date', 'Mode', 'Niveau', 'Exercice',
            'Réponses correctes', 'Erreurs', 'Temps réaction moyen (ms)', 'Réussite (%)',
        ];
    }
}
