<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function accueil()
    {
        return view('welcome');
    }

    /**
     * Redirige l'utilisateur connecté vers l'espace adapté à son rôle.
     *
     * Correction : le rôle "personnel" n'utilisait auparavant pas la bonne
     * relation (patients() suppose un professionnel_id). On utilise ici
     * patientPersonnel() (compte_id), avec création défensive à la volée
     * si — cas rare — le patient personnel n'a pas été créé à l'inscription.
     */
    public function espace(Request $request)
    {
        $user = $request->user();

        return match (true) {
            $user->isProfessionnel(), $user->isAdmin() => redirect()->route('patients.index'),
            $user->isPersonnel() => redirect()->route('patients.dashboard', $this->patientPersonnelOuCree($user)),
            default => redirect()->route('sessions.setup.demo'),
        };
    }

    private function patientPersonnelOuCree($user): Patient
    {
        return $user->patientPersonnel ?? Patient::create([
            'compte_id' => $user->id,
            'nom' => $user->nom,
            'prenom' => $user->prenom,
        ]);
    }
}
