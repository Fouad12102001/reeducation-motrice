<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionStep extends Model
{
    protected $fillable = [
        'reeducation_session_id', 'ordre', 'doigts_attendus', 'doigts_presses',
        'affiche_a', 'repondu_a', 'temps_reaction_ms', 'temps_execution_ms',
        'succes', 'timeout', 'nb_tentatives',
    ];

    protected function casts(): array
    {
        return [
            'doigts_attendus' => 'array',
            'doigts_presses' => 'array',
            'affiche_a' => 'datetime',
            'repondu_a' => 'datetime',
            'succes' => 'boolean',
            'timeout' => 'boolean',
        ];
    }

    public function session()
    {
        return $this->belongsTo(ReeducationSession::class, 'reeducation_session_id');
    }
}
