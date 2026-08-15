@extends('layouts.app')

@section('titre', 'Créer un compte')

@section('contenu')
<div class="d-flex justify-content-center">
<form method="POST" action="{{ route('register') }}" class="card p-4" style="max-width: 500px; width: 100%;">
    @csrf

    <h4 class="fw-bold mb-3 text-center">Créer un compte</h4>

    <input type="hidden" name="role" id="role-field" value="{{ old('role', $role) }}">

    <div class="btn-group w-100 mb-4" role="group">
        <input type="radio" class="btn-check" name="role_toggle" id="role_personnel" value="personnel" {{ old('role', $role) === 'personnel' ? 'checked' : '' }}>
        <label class="btn btn-outline-primary" for="role_personnel"><i class="bi bi-person"></i> Usage personnel</label>

        <input type="radio" class="btn-check" name="role_toggle" id="role_professionnel" value="professionnel" {{ old('role', $role) === 'professionnel' ? 'checked' : '' }}>
        <label class="btn btn-outline-primary" for="role_professionnel"><i class="bi bi-hospital"></i> Professionnel</label>
    </div>

    <div class="mb-3">
        <label class="form-label">Nom *</label>
        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">Prénom *</label>
        <input type="text" name="prenom" value="{{ old('prenom') }}" class="form-control" required>
    </div>

    <div class="mb-3 d-none" id="champ-profession">
        <label class="form-label">Profession</label>
        <select name="profession" class="form-select">
            <option value="Médecin" @selected(old('profession') === 'Médecin')>Médecin</option>
            <option value="Kinésithérapeute" @selected(old('profession') === 'Kinésithérapeute')>Kinésithérapeute</option>
            <option value="Ergothérapeute" @selected(old('profession') === 'Ergothérapeute')>Ergothérapeute</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Mot de passe *</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Confirmer le mot de passe *</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger small">
        <ul class="mb-0">@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>
    </div>
    @endif

    <button class="btn btn-principal text-white w-100 mt-2">S'inscrire</button>
    <div class="text-center mt-3 small">
        Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
    </div>
</form>
</div>

@push('scripts')
<script>
function majRole() {
    const val = document.querySelector('input[name="role_toggle"]:checked').value;
    document.getElementById('role-field').value = val;
    document.getElementById('champ-profession').classList.toggle('d-none', val !== 'professionnel');
}
document.querySelectorAll('input[name="role_toggle"]').forEach(el => el.addEventListener('change', majRole));
majRole();
</script>
@endpush
@endsection
