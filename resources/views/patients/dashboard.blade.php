@extends('layouts.app')

@section('titre', $patient->nomComplet())

@section('contenu')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div class="d-flex align-items-center gap-3">
        <span style="width:56px;height:56px;border-radius:50%;background:var(--bleu-100);color:var(--bleu-800);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.2rem;flex-shrink:0;">
            {{ strtoupper(mb_substr($patient->prenom,0,1).mb_substr($patient->nom,0,1)) }}
        </span>
        <div>
            <h2 class="fw-bold mb-1">{{ $patient->nomComplet() }}</h2>
            <p class="text-muted mb-0">
                {{ $patient->age() ? $patient->age().' ans · ' : '' }}
                {{ $patient->pathologie ?? 'Pathologie non renseignée' }}
            </p>
        </div>
    </div>
    <a href="{{ route('sessions.setup', $patient) }}" class="btn btn-principal text-white btn-lg">
        <i class="bi bi-play-fill"></i> Commencer une séance
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-stat">
            <div class="label">Séances totales</div>
            <div class="valeur">{{ $stats['nb_sessions_total'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat">
            <div class="label">Dernière séance</div>
            <div class="valeur" style="font-size:1.3rem;">{{ $stats['derniere_session']?->date_debut?->format('d/m/Y') ?? '—' }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat">
            <div class="label">Progression</div>
            <div class="valeur" style="color:var(--succes);">{{ $stats['progression'] ? $stats['progression'].'%' : '—' }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <a href="{{ route('analytics.show', $patient) }}" class="card card-stat card-cliquable d-flex flex-row align-items-center gap-2 text-decoration-none h-100">
            <i class="bi bi-graph-up-arrow fs-4" style="color:var(--bleu-800);"></i>
            <span class="fw-semibold" style="color:var(--bleu-900);">Analyse complète</span>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold border-0 pt-4 px-4">Historique des séances</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Date</th>
                    <th>Mode</th>
                    <th>Niveau</th>
                    <th>Exercice</th>
                    <th>Réussite</th>
                    <th class="pe-4">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patient->sessions as $session)
                <tr>
                    <td class="ps-4">{{ $session->date_debut->format('d/m/Y H:i') }}</td>
                    <td>{{ str_replace('_', ' ', $session->mode) }}</td>
                    <td>{{ str_replace('_', ' ', $session->niveau) }}</td>
                    <td>{{ $session->type_exercice === 'melodie' ? $session->exercise?->nom ?? 'Mélodie' : 'Exercice libre' }}</td>
                    <td class="fw-semibold">{{ $session->pourcentage_reussite !== null ? $session->pourcentage_reussite.'%' : '—' }}</td>
                    <td class="pe-4">
                        <span class="badge badge-{{ $session->statut === 'terminee' ? 'succes' : ($session->statut === 'abandonnee' ? 'erreur' : 'alerte') }}">
                            {{ str_replace('_', ' ', $session->statut) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune séance enregistrée.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
