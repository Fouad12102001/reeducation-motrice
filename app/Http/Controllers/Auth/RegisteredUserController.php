<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * Remplace le RegisteredUserController généré par Breeze pour gérer
 * le champ "role" (personnel / professionnel) choisi depuis l'écran d'accueil,
 * et la profession pour les comptes professionnels.
 */
class RegisteredUserController extends Controller
{
    public function create(Request $request): View
    {
        // "intent" vient du lien cliqué sur l'écran d'accueil (?intent=personnel|professionnel)
        $role = in_array($request->query('intent'), ['personnel', 'professionnel'])
            ? $request->query('intent')
            : 'personnel';

        return view('auth.register', ['role' => $role]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:'.User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:personnel,professionnel',
            'profession' => 'nullable|required_if:role,professionnel|string|max:255',
        ]);

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => strtolower($request->email),
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'profession' => $request->profession,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('espace', absolute: false));
    }
}
