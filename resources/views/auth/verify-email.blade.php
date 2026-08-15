@extends('layouts.app')

@section('titre', 'Vérifier votre email')

@section('contenu')
<div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
<div class="card p-4 p-md-5 text-center" style="max-width: 480px; width: 100%;">
    <div class="mx-auto mb-3" style="width:56px;height:56px;border-radius:16px;background:var(--bleu-900);display:flex;align-items:center;justify-content:center;">
        <i class="bi bi-envelope-check text-white fs-3"></i>
    </div>
    <h4 class="fw-bold mb-2">Vérifie ton email</h4>
    <p class="text-muted small mb-4">
        Merci de ton inscription ! Avant de commencer, clique sur le lien de vérification
        que nous venons de t'envoyer par email. Tu ne l'as pas reçu ? On peut t'en renvoyer un.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">Un nouveau lien de vérification a été envoyé à ton adresse email.</div>
    @endif

    <div class="d-flex justify-content-center gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-principal text-white">Renvoyer l'email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-secondary">Déconnexion</button>
        </form>
    </div>
</div>
</div>
@endsection
