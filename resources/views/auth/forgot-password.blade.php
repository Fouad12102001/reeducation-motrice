@extends('layouts.app')

@section('titre', 'Mot de passe oublié')

@section('contenu')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
<div class="card p-4 p-md-5" style="max-width: 440px; width: 100%;">
    <div class="text-center mb-4">
        <div class="mx-auto mb-3" style="width:56px;height:56px;border-radius:16px;background:var(--bleu-900);display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-key text-white fs-3"></i>
        </div>
        <h4 class="fw-bold mb-1">Mot de passe oublié</h4>
        <p class="text-muted small mb-0">Indique ton email, on t'envoie un lien de réinitialisation</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        <button class="btn btn-principal text-white w-100">Envoyer le lien</button>
    </form>

    <div class="text-center mt-4 small">
        <a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Retour à la connexion</a>
    </div>
</div>
</div>
@endsection
