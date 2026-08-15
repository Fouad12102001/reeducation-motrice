@extends('layouts.app')

@section('titre', 'Confirmer le mot de passe')

@section('contenu')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
<div class="card p-4 p-md-5" style="max-width: 440px; width: 100%;">
    <div class="text-center mb-4">
        <div class="mx-auto mb-3" style="width:56px;height:56px;border-radius:16px;background:var(--bleu-900);display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-shield-check text-white fs-3"></i>
        </div>
        <h4 class="fw-bold mb-1">Zone sécurisée</h4>
        <p class="text-muted small mb-0">Confirme ton mot de passe avant de continuer</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required autocomplete="current-password" autofocus>
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-principal text-white w-100">Confirmer</button>
    </form>
</div>
</div>
@endsection
