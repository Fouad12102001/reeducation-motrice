@extends('layouts.app')

@section('titre', $exercise->exists ? 'Modifier l\'exercice' : 'Nouvel exercice')

@section('contenu')
<h2 class="fw-bold mb-4">{{ $exercise->exists ? 'Modifier l\'exercice' : 'Nouvel exercice' }}</h2>

<form method="POST" action="{{ $exercise->exists ? route('exercises.update', $exercise) : route('exercises.store') }}" class="card p-4">
    @csrf
    @if($exercise->exists) @method('PUT') @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" value="{{ old('nom', $exercise->nom) }}" class="form-control" required placeholder="ex : Au clair de la lune">
        </div>
        <div class="col-md-3">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="melodie" @selected(old('type', $exercise->type) === 'melodie')>Mélodie</option>
                <option value="libre" @selected(old('type', $exercise->type) === 'libre')>Libre</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Actif</label>
            <select name="actif" class="form-select">
                <option value="1" @selected(old('actif', $exercise->actif ?? true))>Oui</option>
                <option value="0" @selected(!old('actif', $exercise->actif ?? true))>Non</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Mode</label>
            <select name="mode_main" class="form-select">
                @foreach(['droite' => 'Main droite', 'gauche' => 'Main gauche', 'deux_mains' => 'Deux mains'] as $val => $label)
                <option value="{{ $val }}" @selected(old('mode_main', $exercise->mode_main) === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Niveau</label>
            <select name="niveau" class="form-select">
                @foreach(['1_touche' => '1 touche', '2_touches' => '2 touches', '3_touches' => '3 touches', 'multi_touches' => 'Multi-touches'] as $val => $label)
                <option value="{{ $val }}" @selected(old('niveau', $exercise->niveau) === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $exercise->description) }}</textarea>
        </div>
    </div>

    <hr>
    <h5 class="fw-semibold mb-2">Séquence de l'exercice</h5>
    <p class="text-muted small">Ajoute les étapes une par une : choisis la main et le(s) doigt(s) attendus, puis clique sur "Ajouter l'étape".</p>

    <div class="d-flex gap-3 align-items-end mb-3 flex-wrap">
        <div>
            <label class="form-label small">Main</label>
            <select id="builder-main" class="form-select form-select-sm">
                <option value="droite">Droite</option>
                <option value="gauche">Gauche</option>
            </select>
        </div>
        <div>
            <label class="form-label small">Doigt(s)</label>
            <div class="d-flex gap-2">
                @foreach(['pouce','index','majeur','annulaire','auriculaire'] as $doigt)
                <div class="form-check">
                    <input class="form-check-input builder-doigt" type="checkbox" value="{{ $doigt }}" id="d_{{ $doigt }}">
                    <label class="form-check-label small" for="d_{{ $doigt }}">{{ ucfirst($doigt) }}</label>
                </div>
                @endforeach
            </div>
        </div>
        <button type="button" id="btn-ajouter-etape" class="btn btn-sm btn-outline-primary">Ajouter l'étape</button>
    </div>

    <ol id="liste-etapes" class="list-group list-group-numbered mb-3"></ol>

    <textarea name="sequence_json" id="sequence_json" class="form-control d-none"></textarea>
    <details class="mb-3">
        <summary class="text-muted small">Éditer le JSON manuellement</summary>
        <textarea id="sequence_json_visible" class="form-control mt-2" rows="6" style="font-family: monospace; font-size: 0.85rem;">{{ old('sequence_json', json_encode($exercise->sequence ?? [], JSON_PRETTY_PRINT)) }}</textarea>
    </details>

    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-principal text-white px-4">Enregistrer</button>
        <a href="{{ route('exercises.index') }}" class="btn btn-outline-secondary">Annuler</a>
    </div>
</form>

@push('scripts')
<script>
let sequence = JSON.parse(document.getElementById('sequence_json_visible').value || '[]');

function rafraichirListe() {
    const liste = document.getElementById('liste-etapes');
    liste.innerHTML = '';
    sequence.forEach((etape, i) => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        const desc = etape.map(c => `${c.main} : ${c.doigts.join(', ')}`).join(' + ');
        li.innerHTML = `<span>${desc}</span>`;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm btn-outline-danger';
        btn.innerHTML = '<i class="bi bi-x"></i>';
        btn.onclick = () => { sequence.splice(i, 1); rafraichirListe(); };
        li.appendChild(btn);
        liste.appendChild(li);
    });
    document.getElementById('sequence_json').value = JSON.stringify(sequence);
    document.getElementById('sequence_json_visible').value = JSON.stringify(sequence, null, 2);
}

document.getElementById('btn-ajouter-etape').addEventListener('click', () => {
    const main = document.getElementById('builder-main').value;
    const doigts = Array.from(document.querySelectorAll('.builder-doigt:checked')).map(cb => cb.value);
    if (doigts.length === 0) { alert('Sélectionne au moins un doigt.'); return; }
    sequence.push([{ main, doigts }]);
    document.querySelectorAll('.builder-doigt').forEach(cb => cb.checked = false);
    rafraichirListe();
});

document.getElementById('sequence_json_visible').addEventListener('change', (e) => {
    try {
        sequence = JSON.parse(e.target.value);
        rafraichirListe();
    } catch { alert('JSON invalide'); }
});

// Synchronise le champ caché avant soumission
document.querySelector('form').addEventListener('submit', () => {
    document.getElementById('sequence_json').value = JSON.stringify(sequence);
});

rafraichirListe();
</script>
@endpush
@endsection
