@extends('layouts.app')

@section('titre', 'Bibliothèque d\'exercices')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Bibliothèque d'exercices</h2>
    <a href="{{ route('exercises.create') }}" class="btn btn-principal text-white"><i class="bi bi-plus-lg"></i> Nouvel exercice</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nom</th>
                    <th>Type</th>
                    <th>Mode</th>
                    <th>Niveau</th>
                    <th>Débloque</th>
                    <th>Statut</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exercices as $exercice)
                <tr>
                    <td class="ps-4 fw-semibold">{{ $exercice->nom }}</td>
                    <td>{{ $exercice->type === 'melodie' ? 'Mélodie' : 'Libre' }}</td>
                    <td>{{ str_replace('_', ' ', $exercice->mode_main) }}</td>
                    <td>{{ str_replace('_', ' ', $exercice->niveau) }}</td>
                    <td>
                        @if($exercice->exerciceSuivant)
                            <span class="text-muted small"><i class="bi bi-arrow-right"></i> {{ $exercice->exerciceSuivant->nom }}</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $exercice->actif ? 'badge-succes' : 'badge-neutre' }}">
                            {{ $exercice->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('exercises.edit', $exercice) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('exercises.destroy', $exercice) }}" class="d-inline" onsubmit="return confirm('Supprimer cet exercice ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun exercice enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $exercices->links() }}</div>
@endsection
