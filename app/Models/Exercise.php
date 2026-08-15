<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'nom', 'type', 'mode_main', 'niveau', 'description', 'sequence', 'actif',
        'ordre_progression', 'seuil_reussite_pourcent', 'exercise_suivant_id',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'array',
            'actif' => 'boolean',
        ];
    }

    public function sessions()
    {
        return $this->hasMany(ReeducationSession::class);
    }

    public function exerciceSuivant()
    {
        return $this->belongsTo(Exercise::class, 'exercise_suivant_id');
    }
}
