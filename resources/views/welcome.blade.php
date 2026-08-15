@extends('layouts.app')

@section('titre', 'Accueil')

@section('contenu')
<div class="row align-items-center" style="min-height: 72vh;">
    <div class="col-lg-6">
        <span class="badge surface-accent texte-accent mb-3 px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-stars"></i> Rééducation motrice nouvelle génération
        </span>
        <h1 class="fw-bold mb-3" style="font-size:2.6rem; line-height:1.15;">
            La rééducation motrice, <span class="texte-accent">guidée et mesurée</span>, main après main.
        </h1>
        <p class="text-muted mb-4 fs-5" style="max-width:520px;">
            Un clavier connecté, un suivi clinique précis, une progression personnalisée.
            Conçu pour les professionnels de santé et leurs patients.
        </p>
        <div class="d-flex gap-3 flex-wrap">
            <a href="{{ route('login') }}?intent=professionnel" class="btn btn-principal btn-lg text-white">
                <i class="bi bi-hospital me-1"></i> Espace professionnel
            </a>
            <a href="{{ route('sessions.setup.demo') }}" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-play-circle me-1"></i> Essayer la démo
            </a>
        </div>
        <div class="d-flex gap-4 mt-5">
            <div>
                <div class="fw-bold fs-4" style="color:var(--bleu-900);">5</div>
                <div class="text-muted small">doigts suivis en temps réel</div>
            </div>
            <div>
                <div class="fw-bold fs-4" style="color:var(--bleu-900);">2</div>
                <div class="text-muted small">mains, séparément ou ensemble</div>
            </div>
            <div>
                <div class="fw-bold fs-4" style="color:var(--bleu-900);">100%</div>
                <div class="text-muted small">des séances mesurées</div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mt-5 mt-lg-0">
        <div class="row g-3">
            <div class="col-6">
                <a href="{{ route('login') }}?intent=personnel" class="card p-4 text-decoration-none text-dark h-100 card-cliquable d-block">
                    <div class="mb-3" style="width:46px;height:46px;border-radius:12px;background:var(--bleu-100);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-person text-primary fs-5" style="color:var(--bleu-800) !important;"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Usage personnel</h6>
                    <p class="text-muted small mb-0">Pratique en autonomie.</p>
                </a>
            </div>
            <div class="col-6">
                <a href="{{ route('login') }}?intent=professionnel" class="card p-4 text-decoration-none text-dark h-100 card-cliquable d-block" style="margin-top:2rem;">
                    <div class="mb-3" style="width:46px;height:46px;border-radius:12px;background:var(--bleu-100);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-hospital fs-5" style="color:var(--bleu-800);"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Professionnel</h6>
                    <p class="text-muted small mb-0">Gère tes patients.</p>
                </a>
            </div>
            <div class="col-6">
                <a href="{{ route('sessions.setup.demo') }}" class="card p-4 text-decoration-none text-dark h-100 card-cliquable d-block">
                    <div class="mb-3" style="width:46px;height:46px;border-radius:12px;background:var(--accent-100);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-eye fs-5" style="color:var(--accent-600);"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Mode invité</h6>
                    <p class="text-muted small mb-0">Démo sans compte.</p>
                </a>
            </div>
            <div class="col-6">
                <div class="card p-4 h-100 surface-bleue" style="margin-top:2rem;">
                    <div class="mb-3" style="width:46px;height:46px;border-radius:12px;background:#fff;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-graph-up-arrow fs-5" style="color:var(--bleu-800);"></i>
                    </div>
                    <h6 class="fw-bold mb-1">Suivi précis</h6>
                    <p class="text-muted small mb-0">Réaction, précision, progression.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
