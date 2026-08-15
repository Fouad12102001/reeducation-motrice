<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'professionnel_id', 'compte_id', 'nom', 'prenom', 'date_naissance', 'sexe', 'numero_dossier',
        'pathologie', 'antecedents', 'main_dominante', 'main_atteinte', 'phase_reeducation',
        'objectifs_reeducation', 'telephone', 'notes_medicales', 'actif',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'actif' => 'boolean',
        ];
    }

    public function professionnel()
    {
        return $this->belongsTo(User::class, 'professionnel_id');
    }

    public function compte()
    {
        return $this->belongsTo(User::class, 'compte_id');
    }

    public function sessions()
    {
        return $this->hasMany(ReeducationSession::class);
    }

    public function derniereSession()
    {
        return $this->hasOne(ReeducationSession::class)->latestOfMany('date_debut');
    }

    public function nomComplet(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function age(): ?int
    {
        return $this->date_naissance?->age;
    }

    public function progression(): ?float
    {
        $moyenne = $this->sessions()
            ->where('statut', 'terminee')
            ->latest('date_debut')
            ->limit(5)
            ->avg('pourcentage_reussite');

        return $moyenne !== null ? round($moyenne, 1) : null;
    }
}
