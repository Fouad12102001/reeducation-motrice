@extends('layouts.app')

@section('titre', 'Mes patients')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Mes patients</h2>
        <p class="text-muted mb-0">{{ $patients->total() }} patient(s) suivi(s)</p>
    </div>
    <a href="{{ route('patients.create') }}" class="btn btn-principal text-white"><i class="bi bi-plus-lg"></i> Ajouter un patient</a>
</div>

<form method="GET" class="mb-4">
    <div class="input-group" style="max-width: 400px;">
        <span class="input-group-text bg-white border-end-0" style="border-radius:9px 0 0 9px;"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="q" value="{{ $recherche }}" class="form-control border-start-0" style="border-radius:0 9px 9px 0;" placeholder="Rechercher un patient...">
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nom</th>
                    <th>N° dossier</th>
                    <th>Pathologie</th>
                    <th>Main atteinte</th>
                    <th>Dernière séance</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                <tr>
                    <td class="ps-4">
                        <a href="{{ route('patients.dashboard', $patient) }}" class="d-flex align-items-center gap-2 text-decoration-none">
                            <span style="width:34px;height:34px;border-radius:50%;background:var(--bleu-100);color:var(--bleu-800);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;flex-shrink:0;">
                                {{ strtoupper(mb_substr($patient->prenom,0,1).mb_substr($patient->nom,0,1)) }}
                            </span>
                            <span class="fw-semibold">{{ $patient->nomComplet() }}</span>
                        </a>
                    </td>
                    <td>{{ $patient->numero_dossier ?? '—' }}</td>
                    <td>{{ $patient->pathologie ?? '—' }}</td>
                    <td>
                        @if($patient->main_atteinte)
                            <span class="badge bg-light text-dark border">{{ str_replace('_', ' ', $patient->main_atteinte) }}</span>
                        @else — @endif
                    </td>
                    <td>{{ $patient->derniereSession?->date_debut?->format('d/m/Y') ?? 'Aucune' }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('sessions.setup', $patient) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-play-fill"></i></a>
                        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('patients.destroy', $patient) }}" class="d-inline" onsubmit="return confirm('Supprimer ce patient ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucun patient trouvé.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $patients->links() }}</div>
@endsection
