<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom', 'prenom', 'email', 'password', 'role', 'profession',
        'langue', 'son_active', 'volume', 'type_connexion_clavier',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'son_active' => 'boolean',
        ];
    }

    public function patients()
    {
        return $this->hasMany(Patient::class, 'professionnel_id');
    }

    /**
     * Le patient que CE compte représente en usage personnel (rôle "personnel").
     * Distinct de patients() qui liste les patients gérés en tant que professionnel.
     */
    public function patientPersonnel()
    {
        return $this->hasOne(Patient::class, 'compte_id');
    }

    public function isProfessionnel(): bool
    {
        return $this->role === 'professionnel';
    }

    public function isPersonnel(): bool
    {
        return $this->role === 'personnel';
    }

    public function isInvite(): bool
    {
        return $this->role === 'invite';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function nomComplet(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }
}
