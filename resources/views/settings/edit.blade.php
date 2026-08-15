@extends('layouts.app')

@section('titre', 'Paramètres')

@section('contenu')
<h2 class="fw-bold mb-4">Paramètres</h2>

<form method="POST" action="{{ route('settings.update') }}" class="card p-4" style="max-width: 600px;">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="form-label">Langue</label>
        <select name="langue" class="form-select">
            <option value="fr" @selected($user->langue === 'fr')>Français</option>
            <option value="ar" @selected($user->langue === 'ar')>العربية</option>
            <option value="kab" @selected($user->langue === 'kab')>Tamazight</option>
            <option value="en" @selected($user->langue === 'en')>English</option>
        </select>
    </div>

    <div class="mb-3 form-check form-switch">
        <input type="hidden" name="son_active" value="0">
        <input type="checkbox" class="form-check-input" name="son_active" id="son_active" value="1" @checked($user->son_active)>
        <label class="form-check-label" for="son_active">Activer les sons de l'application</label>
    </div>

    <div class="mb-3">
        <label class="form-label">Volume par défaut</label>
        <input type="range" class="form-range" name="volume" min="0" max="100" value="{{ $user->volume }}">
        <div class="form-text">Le volume réel est aussi réglable directement via la molette du clavier physique.</div>
    </div>

    <div class="mb-4">
        <label class="form-label">Type de connexion clavier</label>
        <select name="type_connexion_clavier" class="form-select">
            <option value="usb" @selected($user->type_connexion_clavier === 'usb')>USB uniquement</option>
            <option value="bluetooth" @selected($user->type_connexion_clavier === 'bluetooth')>Bluetooth uniquement</option>
            <option value="les_deux" @selected($user->type_connexion_clavier === 'les_deux')>Les deux (automatique)</option>
        </select>
    </div>

    <button class="btn btn-principal text-white px-4">Enregistrer</button>
</form>

<div class="card p-4 mt-3" style="max-width: 600px;">
    <h6 class="fw-semibold">À propos de l'application</h6>
    <p class="text-muted small mb-0">
        Application de rééducation motrice par clavier connecté — v1.0.<br>
        Développée dans le cadre d'un projet de fin d'études.
    </p>
</div>
@endsection
