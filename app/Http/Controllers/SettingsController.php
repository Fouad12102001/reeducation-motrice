<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(Request $request)
    {
        return view('settings.edit', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'langue' => 'required|in:fr,ar,en,kab',
            'son_active' => 'boolean',
            'volume' => 'integer|min:0|max:100',
            'type_connexion_clavier' => 'required|in:usb,bluetooth,les_deux',
        ]);
        $data['son_active'] = $request->boolean('son_active');

        $request->user()->update($data);

        return back()->with('succes', 'Paramètres enregistrés.');
    }
}
