<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'cote', 'type_connexion', 'identifiant', 'statut', 'dernier_volume', 'derniere_activite',
    ];

    protected function casts(): array
    {
        return [
            'derniere_activite' => 'datetime',
        ];
    }
}
