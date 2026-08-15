@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
<div class="card p-4 p-md-5" style="max-width: 440px; width: 100%;">
    <div class="text-center mb-4">
        <div class="mx-auto mb-3" style="width:56px;height:56px;border-radius:16px;background:var(--bleu-900);display:flex;align-items:center;justify-content:center;box-shadow:0 8px 20px -6px rgba(37,99,235,.5);">
            <i class="bi bi-hand-index-thumb text-white fs-3"></i>
        </div>
        <h4 class="fw-bold mb-1">Bon retour</h4>
        <p class="text-muted small mb-0">Connecte-toi pour continuer ta rééducation</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username">
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required autocomplete="current-password">
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">Se souvenir de moi</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none">Mot de passe oublié ?</a>
            @endif
        </div>

        <button class="btn btn-principal text-white w-100">Se connecter</button>
    </form>

    <div class="text-center mt-4 small text-muted">
        Pas encore de compte ? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Créer un compte</a>
    </div>
</div>
</div>
@endsection
