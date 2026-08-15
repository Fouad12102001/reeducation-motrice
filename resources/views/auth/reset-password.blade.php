@extends('layouts.app')

@section('titre', 'Réinitialiser le mot de passe')

@section('contenu')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
<div class="card p-4 p-md-5" style="max-width: 440px; width: 100%;">
    <div class="text-center mb-4">
        <div class="mx-auto mb-3" style="width:56px;height:56px;border-radius:16px;background:var(--bleu-900);display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-shield-lock text-white fs-3"></i>
        </div>
        <h4 class="fw-bold mb-1">Nouveau mot de passe</h4>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control" required autofocus autocomplete="username">
            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nouveau mot de passe</label>
            <input type="password" name="password" class="form-control" required autocomplete="new-password">
            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
            @error('password_confirmation') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <button class="btn btn-principal text-white w-100">Réinitialiser le mot de passe</button>
    </form>
</div>
</div>
@endsection
