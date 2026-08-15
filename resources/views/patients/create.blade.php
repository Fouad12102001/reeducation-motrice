@extends('layouts.app')

@section('titre', $patient->exists ? 'Modifier le patient' : 'Nouveau patient')

@section('contenu')
<h2 class="fw-bold mb-4">{{ $patient->exists ? 'Modifier la fiche patient' : 'Nouveau patient' }}</h2>

<form method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}" class="card p-4">
    @csrf
    @if($patient->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" value="{{ old('nom', $patient->nom) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Prénom *</label>
            <input type="text" name="prenom" value="{{ old('prenom', $patient->prenom) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date de naissance</label>
            <input type="date" name="date_naissance" value="{{ old('date_naissance', $patient->date_naissance?->format('Y-m-d')) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Sexe</label>
            <select name="sexe" class="form-select">
                <option value="">—</option>
                <option value="M" @selected(old('sexe', $patient->sexe) === 'M')>Masculin</option>
                <option value="F" @selected(old('sexe', $patient->sexe) === 'F')>Féminin</option>
                <option value="autre" @selected(old('sexe', $patient->sexe) === 'autre')>Autre</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">N° de dossier</label>
            <input type="text" name="numero_dossier" value="{{ old('numero_dossier', $patient->numero_dossier) }}" class="form-control">
        </div>

        <div class="col-12"><hr></div>

        <div class="col-md-6">
            <label class="form-label">Pathologie</label>
            <input type="text" name="pathologie" value="{{ old('pathologie', $patient->pathologie) }}" class="form-control" placeholder="ex : AVC, traumatisme...">
        </div>
        <div class="col-md-6">
            <label class="form-label">Phase de rééducation</label>
            <input type="text" name="phase_reeducation" value="{{ old('phase_reeducation', $patient->phase_reeducation) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Main dominante</label>
            <select name="main_dominante" class="form-select">
                <option value="">—</option>
                @foreach(['droite' => 'Droite', 'gauche' => 'Gauche', 'ambidextre' => 'Ambidextre'] as $val => $label)
                <option value="{{ $val }}" @selected(old('main_dominante', $patient->main_dominante) === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Main atteinte</label>
            <select name="main_atteinte" class="form-select">
                <option value="">—</option>
                @foreach(['droite' => 'Droite', 'gauche' => 'Gauche', 'deux_mains' => 'Les deux mains', 'aucune' => 'Aucune'] as $val => $label)
                <option value="{{ $val }}" @selected(old('main_atteinte', $patient->main_atteinte) === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Antécédents</label>
            <textarea name="antecedents" class="form-control" rows="2">{{ old('antecedents', $patient->antecedents) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label">Objectifs de rééducation</label>
            <textarea name="objectifs_reeducation" class="form-control" rows="2">{{ old('objectifs_reeducation', $patient->objectifs_reeducation) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Téléphone</label>
            <input type="text" name="telephone" value="{{ old('telephone', $patient->telephone) }}" class="form-control">
        </div>
        <div class="col-12">
            <label class="form-label">Notes médicales</label>
            <textarea name="notes_medicales" class="form-control" rows="2">{{ old('notes_medicales', $patient->notes_medicales) }}</textarea>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-principal text-white px-4">Enregistrer</button>
        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>
@endsection
