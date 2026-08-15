@extends('layouts.app')

@section('titre', 'Tableau de bord')

@section('contenu')
<h2 class="fw-bold mb-4">Tableau de bord médical</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card card-stat"><div class="label">Patients actifs</div><div class="valeur">{{ $stats['nb_patients'] }}</div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="label">Séances cette semaine</div><div class="valeur">{{ $stats['nb_seances_semaine'] }}</div></div></div>
    <div class="col-md-3"><div class="card card-stat"><div class="label">Réussite moyenne globale</div><div class="valeur" style="color:var(--succes);">{{ $stats['taux_reussite_moyen_global'] }}%</div></div></div>
    <div class="col-md-3">
        <div class="card card-stat" style="{{ $stats['nb_alertes'] > 0 ? 'border-color:#fecaca;background:var(--erreur-100);' : '' }}">
            <div class="label">Alertes actives</div>
            <div class="valeur" style="color:{{ $stats['nb_alertes'] > 0 ? 'var(--erreur)' : 'var(--gris-500)' }};">{{ $stats['nb_alertes'] }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold border-0 pt-4 px-4">
        Suivi par patient <span class="text-muted fw-normal small">(trié par priorité d'attention)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Patient</th>
                    <th>Tendance</th>
                    <th>Réussite moy.</th>
                    <th>Dernière séance</th>
                    <th>Statut</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lignes as $ligne)
                <tr>
                    <td class="ps-4">
                        <a href="{{ route('patients.dashboard', $ligne['patient']) }}" class="fw-semibold text-decoration-none">
                            {{ $ligne['patient']->nomComplet() }}
                        </a>
                    </td>
                    <td>
                        @php $tendance = $ligne['analyse']['tendance']; @endphp
                        @if($tendance === 'progression')
                            <span class="badge" style="background:var(--succes-100);color:var(--succes);"><i class="bi bi-arrow-up-right"></i> Progression</span>
                        @elseif($tendance === 'regression')
                            <span class="badge" style="background:var(--erreur-100);color:var(--erreur);"><i class="bi bi-arrow-down-right"></i> Régression</span>
                        @elseif($tendance === 'stagnation')
                            <span class="badge bg-light text-dark border">Stable</span>
                        @else
                            <span class="badge bg-light text-muted border">—</span>
                        @endif
                    </td>
                    <td>{{ $ligne['analyse']['taux_reussite_moyen'] ?? '—' }}{{ $ligne['analyse']['taux_reussite_moyen'] ? '%' : '' }}</td>
                    <td>{{ $ligne['derniere_session']?->date_debut?->format('d/m/Y') ?? 'Aucune' }}</td>
                    <td>
                        @if($ligne['alerte'] === 'inactif')
                            <span class="badge" style="background:var(--alerte-100);color:var(--alerte);"><i class="bi bi-clock-history"></i> Inactif {{ $ligne['jours_inactivite'] }}j</span>
                        @elseif($ligne['alerte'] === 'regression')
                            <span class="badge" style="background:var(--erreur-100);color:var(--erreur);"><i class="bi bi-exclamation-triangle"></i> À surveiller</span>
                        @else
                            <span class="badge" style="background:var(--succes-100);color:var(--succes);">OK</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('analytics.show', $ligne['patient']) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-graph-up"></i> Analyse</a>
                        <a href="{{ route('sessions.setup', $ligne['patient']) }}" class="btn btn-sm btn-principal text-white"><i class="bi bi-play-fill"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucun patient actif pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
