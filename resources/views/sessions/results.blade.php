@extends('layouts.seance')

@section('titre', 'Résultats de la séance')

@section('contenu')
@php
    $taux = $session->pourcentage_reussite ?? 0;
    $serie = $session->meilleureSerieReussites();
    $message = match(true) {
        $taux >= 90 => ['🏆', 'Performance exceptionnelle !'],
        $taux >= 75 => ['🎉', 'Très belle séance !'],
        $taux >= 50 => ['💪', 'Bon travail, continue comme ça !'],
        default => ['🌱', 'Chaque séance compte, à la prochaine !'],
    };
@endphp

<div class="text-center mb-4">
    <div style="font-size:3.5rem;line-height:1;">{{ $message[0] }}</div>
    <h2 class="fw-bold mt-2 mb-1">{{ $message[1] }}</h2>
    <p class="text-muted">{{ $session->patient?->prenom ?? 'Bravo' }}, voici le résumé de ta séance</p>
</div>

<div class="row g-3 mb-4 mx-auto" style="max-width:760px;">
    <div class="col-md-3">
        <div class="card p-3 text-center h-100">
            <div class="small fw-semibold text-uppercase" style="color:var(--gris-500);font-size:.72rem;">Correctes</div>
            <div class="fw-bold" style="font-family:var(--police-titres);font-size:1.8rem;color:var(--succes);">{{ $session->nb_reponses_correctes }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center h-100">
            <div class="small fw-semibold text-uppercase" style="color:var(--gris-500);font-size:.72rem;">Erreurs</div>
            <div class="fw-bold" style="font-family:var(--police-titres);font-size:1.8rem;color:#dc2626;">{{ $session->nb_erreurs }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center h-100">
            <div class="small fw-semibold text-uppercase" style="color:var(--gris-500);font-size:.72rem;">Réaction moy.</div>
            <div class="fw-bold" style="font-family:var(--police-titres);font-size:1.8rem;">{{ $session->temps_moyen_reaction_ms ?? '—' }} <span class="fs-6 fw-normal text-muted">ms</span></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center h-100">
            <div class="small fw-semibold text-uppercase" style="color:var(--gris-500);font-size:.72rem;">Réussite</div>
            <div class="fw-bold" style="font-family:var(--police-titres);font-size:1.8rem;color:var(--bleu-800);">{{ $taux }}%</div>
        </div>
    </div>
</div>

@if($serie >= 3)
<div class="card p-3 mb-3 mx-auto d-flex flex-row align-items-center gap-3" style="max-width:760px; background:var(--violet-100); border:none;">
    <div style="font-size:1.8rem;">🔥</div>
    <div><strong>Série de {{ $serie }} réussites d'affilée !</strong> <span class="text-muted">C'est ta meilleure série de cette séance.</span></div>
</div>
@endif

@if($sessionPrecedente)
<div class="card p-3 mb-3 mx-auto" style="max-width:760px;">
    <div class="fw-semibold mb-1">Progression par rapport à la séance précédente</div>
    @php $delta = round($session->pourcentage_reussite - $sessionPrecedente->pourcentage_reussite, 1); @endphp
    <div class="fs-4 fw-bold" style="color: {{ $delta >= 0 ? 'var(--succes)' : '#dc2626' }};">
        {{ $delta >= 0 ? '+' : '' }}{{ $delta }}%
        <i class="bi {{ $delta >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>
    </div>
</div>
@endif

@if($exerciceRecommande ?? null)
<div class="card p-4 mb-4 mx-auto" style="max-width:760px; background:linear-gradient(135deg, var(--bleu-50) 0%, var(--violet-100) 100%); border:none;">
    <div class="d-flex align-items-center gap-3">
        <div style="width:46px;height:46px;border-radius:12px;background:var(--degrade-patient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-trophy-fill text-white fs-5"></i>
        </div>
        <div>
            <div class="fw-bold mb-1">Nouveau niveau débloqué !</div>
            <p class="mb-0 small text-muted"><strong>{{ $exerciceRecommande->nom }}</strong> t'attend pour la prochaine séance.</p>
        </div>
    </div>
</div>
@endif

<div class="d-flex gap-2 justify-content-center">
    @if($session->patient)
    <a href="{{ route('patients.dashboard', $session->patient) }}" class="btn btn-outline-secondary">Retour au tableau de bord</a>
    <a href="{{ route('sessions.setup', $session->patient) }}" class="btn btn-principal text-white">Nouvelle séance</a>
    @else
    <a href="{{ route('accueil') }}" class="btn btn-outline-secondary">Retour à l'accueil</a>
    @endif
</div>
@endsection
