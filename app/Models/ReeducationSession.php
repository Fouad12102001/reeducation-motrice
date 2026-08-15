<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReeducationSession extends Model
{
    protected $table = 'reeducation_sessions';

    protected $fillable = [
        'patient_id', 'exercise_id', 'cree_par_id', 'mode', 'niveau', 'type_exercice',
        'type_connexion', 'delai_reponse_secondes', 'max_tentatives', 'statut', 'date_debut', 'date_fin',
        'nb_reponses_correctes', 'nb_erreurs', 'nb_etapes_total',
        'temps_moyen_reaction_ms', 'temps_total_ms', 'pourcentage_reussite',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function creePar()
    {
        return $this->belongsTo(User::class, 'cree_par_id');
    }

    public function steps()
    {
        return $this->hasMany(SessionStep::class)->orderBy('ordre');
    }

    public function recalculerStatistiques(): void
    {
        $steps = $this->steps()->whereNotNull('succes')->get();

        $total = $steps->count();
        $correctes = $steps->where('succes', true)->count();
        $erreurs = $steps->where('succes', false)->count();
        $tempsReactionMoyen = $steps->avg('temps_reaction_ms');
        $tempsTotal = $this->date_fin
            ? $this->date_debut->diffInMilliseconds($this->date_fin)
            : null;

        $this->update([
            'nb_etapes_total' => $total,
            'nb_reponses_correctes' => $correctes,
            'nb_erreurs' => $erreurs,
            'temps_moyen_reaction_ms' => $tempsReactionMoyen ? (int) round($tempsReactionMoyen) : null,
            'temps_total_ms' => $tempsTotal,
            'pourcentage_reussite' => $total > 0 ? round(($correctes / $total) * 100, 2) : null,
        ]);
    }

    public function meilleureSerieReussites(): int
    {
        $steps = $this->steps()->orderBy('ordre')->whereNotNull('succes')->pluck('succes');

        $meilleure = 0;
        $courante = 0;
        foreach ($steps as $succes) {
            $courante = $succes ? $courante + 1 : 0;
            $meilleure = max($meilleure, $courante);
        }

        return $meilleure;
    }
}
