<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        return view('exercises.index', ['exercices' => Exercise::orderBy('ordre_progression')->paginate(20)]);
    }

    public function create()
    {
        return view('exercises.create', ['exercise' => new Exercise()]);
    }

    public function store(Request $request)
    {
        $data = $this->validerDonnees($request);
        $data['sequence'] = json_decode($request->input('sequence_json'), true) ?? [];

        Exercise::create($data);

        return redirect()->route('exercises.index')->with('succes', 'Exercice créé.');
    }

    public function edit(Exercise $exercise)
    {
        return view('exercises.create', compact('exercise'));
    }

    public function update(Request $request, Exercise $exercise)
    {
        $data = $this->validerDonnees($request);
        $data['sequence'] = json_decode($request->input('sequence_json'), true) ?? [];

        $exercise->update($data);

        return redirect()->route('exercises.index')->with('succes', 'Exercice mis à jour.');
    }

    public function destroy(Exercise $exercise)
    {
        $exercise->delete();

        return redirect()->route('exercises.index')->with('succes', 'Exercice supprimé.');
    }

    private function validerDonnees(Request $request): array
    {
        return $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:melodie,libre',
            'mode_main' => 'required|in:droite,gauche,deux_mains',
            'niveau' => 'required|in:1_touche,2_touches,3_touches,multi_touches',
            'description' => 'nullable|string',
            'ordre_progression' => 'nullable|integer|min:0',
            'seuil_reussite_pourcent' => 'nullable|integer|min:0|max:100',
            'actif' => 'boolean',
        ]);
    }
}
