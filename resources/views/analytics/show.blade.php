@extends('layouts.app')

@section('titre', 'Analyse — ' . $patient->nomComplet())

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Analyse — {{ $patient->nomComplet() }}</h2>
        <p class="text-muted mb-0">{{ $nbSessionsTotal }} séance(s) terminée(s) au total</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('analytics.export.pdf', $patient) }}" class="btn btn-outline-primary"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        <a href="{{ route('analytics.export.excel', $patient) }}" class="btn btn-outline-primary"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-semibold mb-3">Évolution — main droite</h5>
            <canvas id="chartDroite" height="180"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-semibold mb-3">Évolution — main gauche</h5>
            <canvas id="chartGauche" height="180"></canvas>
        </div>
    </div>
</div>

@if(!empty($analyse['erreurs_par_doigt']))
<div class="card p-4 mb-4">
    <h5 class="fw-semibold mb-1">Doigts les plus difficiles</h5>
    <p class="text-muted small mb-3">Taux d'échec par doigt sur les {{ $analyse['nb_seances_analysees'] }} dernières séances — utile pour cibler les exercices.</p>
    <div class="row g-2">
        @foreach(array_slice($analyse['erreurs_par_doigt'], 0, 6) as $stat)
        <div class="col-md-4">
            <div class="d-flex justify-content-between align-items-center p-2 rounded" style="background: {{ $stat['taux_erreur'] >= 40 ? '#fef2f2' : ($stat['taux_erreur'] >= 20 ? '#fffbeb' : '#f0fdf4') }};">
                <span class="small fw-semibold text-capitalize">{{ $stat['main'] }} · {{ $stat['doigt'] }}</span>
                <span class="fw-bold" style="color: {{ $stat['taux_erreur'] >= 40 ? 'var(--erreur)' : ($stat['taux_erreur'] >= 20 ? 'var(--alerte)' : 'var(--succes)') }};">{{ $stat['taux_erreur'] }}%</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<div class="card">
    <div class="card-header bg-white fw-semibold">Historique complet des séances</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Date</th>
                    <th>Mode</th>
                    <th>Niveau</th>
                    <th>Correctes</th>
                    <th>Erreurs</th>
                    <th>Temps réaction moyen</th>
                    <th class="pe-4">Réussite</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sessions as $session)
                <tr>
                    <td class="ps-4">{{ $session->date_debut->format('d/m/Y H:i') }}</td>
                    <td>{{ str_replace('_', ' ', $session->mode) }}</td>
                    <td>{{ str_replace('_', ' ', $session->niveau) }}</td>
                    <td class="text-success">{{ $session->nb_reponses_correctes }}</td>
                    <td class="text-danger">{{ $session->nb_erreurs }}</td>
                    <td>{{ $session->temps_moyen_reaction_ms ?? '—' }} ms</td>
                    <td class="pe-4 fw-semibold">{{ $session->pourcentage_reussite }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const donneesDroite = @json($courbeDroite);
const donneesGauche = @json($courbeGauche);

function tracerCourbe(idCanvas, donnees, couleur) {
    new Chart(document.getElementById(idCanvas), {
        type: 'line',
        data: {
            labels: donnees.map(d => d.date),
            datasets: [{
                label: 'Taux de réussite (%)',
                data: donnees.map(d => d.score),
                borderColor: couleur,
                backgroundColor: couleur + '33',
                tension: 0.3,
                fill: true,
            }],
        },
        options: {
            scales: { y: { min: 0, max: 100 } },
            plugins: { legend: { display: false } },
        },
    });
}

tracerCourbe('chartDroite', donneesDroite, '#2563eb');
tracerCourbe('chartGauche', donneesGauche, '#16a34a');
</script>
@endpush
@endsection
