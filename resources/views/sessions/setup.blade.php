@extends('layouts.seance')

@section('titre', 'Nouvelle séance')

@section('topbar-droite')
    @auth<a href="{{ route('patients.dashboard', $patient) }}" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left"></i> Retour à la fiche</a>@endauth
@endsection

@section('contenu')
<div class="text-center mb-4">
    <span class="badge-niveau"><i class="bi bi-sliders"></i> Paramétrage</span>
    <h2 class="fw-bold mt-3 mb-1">
        @if($patient) On y va, {{ $patient->prenom }} ! 👋 @else Séance de démonstration @endif
    </h2>
    <p class="text-muted">Choisis les paramètres de ta séance, ou laisse-toi guider par la recommandation ci-dessous.</p>
</div>

@if(isset($recommandation))
<div class="card p-4 mb-4 mx-auto" style="max-width:720px; background:linear-gradient(135deg, var(--bleu-50) 0%, var(--violet-100) 100%); border:none;">
    <div class="d-flex align-items-start gap-3">
        <div style="width:46px;height:46px;border-radius:12px;background:var(--degrade-patient);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="bi bi-stars text-white fs-5"></i>
        </div>
        <div class="flex-grow-1">
            <div class="fw-bold mb-1">Recommandation personnalisée</div>
            <p class="mb-2 small text-muted">{{ $recommandation['justification'] }}</p>
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="appliquerRecommandation()" style="border-radius:20px;">
                <i class="bi bi-magic"></i> Utiliser cette recommandation
            </button>
        </div>
    </div>
</div>
@endif

@if($exerciceRecommande ?? null)
<div class="alert d-flex align-items-center gap-2 mb-4 mx-auto" style="max-width:720px; background:var(--succes-100); color:#0a6b62;">
    <i class="bi bi-trophy-fill fs-5"></i>
    <div>Bravo, le seuil est atteint — <strong>{{ $exerciceRecommande->nom }}</strong> est débloqué et pré-sélectionné !</div>
</div>
@endif

<form method="POST" action="{{ route('sessions.store') }}" class="card p-4 mx-auto" style="max-width:720px;">
    @csrf
    @if($patient)<input type="hidden" name="patient_id" value="{{ $patient->id }}">@endif
    @if(isset($recommandation))<input type="hidden" name="delai_reponse_secondes" value="{{ $recommandation['delai_reponse_secondes'] }}">@endif

    <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing:.04em;color:var(--gris-500);">1. Choix du mode</h6>
    <div class="row g-2 mb-4">
        @foreach(['main_droite' => ['Main droite', 'bi-hand-index'], 'main_gauche' => ['Main gauche', 'bi-hand-index-thumb'], 'deux_mains' => ['Deux mains', 'bi-hands']] as $val => [$label, $icone])
        <div class="col-md-4">
            <input type="radio" class="btn-check" name="mode" id="mode_{{ $val }}" value="{{ $val }}" required {{ $loop->first ? 'checked' : '' }}>
            <label class="btn btn-outline-primary w-100 py-3" for="mode_{{ $val }}" style="border-radius:14px;"><i class="bi {{ $icone }} d-block fs-3 mb-1"></i>{{ $label }}</label>
        </div>
        @endforeach
    </div>

    <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing:.04em;color:var(--gris-500);">2. Choix du niveau</h6>
    <div class="row g-2 mb-4">
        @foreach(['1_touche' => '1 touche', '2_touches' => '2 touches', '3_touches' => '3 touches', 'multi_touches' => 'Multi-touches'] as $val => $label)
        <div class="col-md-3">
            <input type="radio" class="btn-check" name="niveau" id="niveau_{{ $val }}" value="{{ $val }}" required {{ $loop->first ? 'checked' : '' }}>
            <label class="btn btn-outline-primary w-100 py-2" for="niveau_{{ $val }}" style="border-radius:11px;">{{ $label }}</label>
        </div>
        @endforeach
    </div>

    <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing:.04em;color:var(--gris-500);">3. Choix de l'exercice</h6>
    <div class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="radio" class="btn-check" name="type_exercice" id="type_melodie" value="melodie" checked onclick="document.getElementById('bloc-melodie').classList.remove('d-none')">
            <label class="btn btn-outline-primary w-100 py-3" for="type_melodie" style="border-radius:14px;"><i class="bi bi-music-note-beamed d-block fs-3 mb-1"></i>Mélodie guidée</label>
        </div>
        <div class="col-md-6">
            <input type="radio" class="btn-check" name="type_exercice" id="type_libre" value="libre" onclick="document.getElementById('bloc-melodie').classList.add('d-none')">
            <label class="btn btn-outline-primary w-100 py-3" for="type_libre" style="border-radius:14px;"><i class="bi bi-shuffle d-block fs-3 mb-1"></i>Exercice libre</label>
        </div>
    </div>

    <div id="bloc-melodie" class="mb-4">
        <label class="form-label">Mélodie</label>
        <select name="exercise_id" class="form-select">
            @foreach($exercices as $exercice)
            <option value="{{ $exercice->id }}" @selected(($exerciceRecommande ?? null)?->id === $exercice->id)>{{ $exercice->nom }} ({{ str_replace('_',' ',$exercice->niveau) }})</option>
            @endforeach
        </select>
    </div>

    <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing:.04em;color:var(--gris-500);">4. Connexion au clavier</h6>
    <div class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="radio" class="btn-check" name="type_connexion" id="cnx_usb" value="usb">
            <label class="btn btn-outline-secondary w-100 py-2" for="cnx_usb" style="border-radius:11px;"><i class="bi bi-usb-symbol"></i> USB</label>
        </div>
        <div class="col-md-4">
            <input type="radio" class="btn-check" name="type_connexion" id="cnx_bt" value="bluetooth" checked>
            <label class="btn btn-outline-secondary w-100 py-2" for="cnx_bt" style="border-radius:11px;"><i class="bi bi-bluetooth"></i> Bluetooth</label>
        </div>
    </div>

    <h6 class="fw-bold mb-3 text-uppercase small" style="letter-spacing:.04em;color:var(--gris-500);">5. Tentatives autorisées par étape</h6>
    <div class="mb-4" style="max-width: 300px;">
        <select name="max_tentatives" id="select-max-tentatives" class="form-select">
            <option value="1">1 (aucune répétition)</option>
            <option value="2">2</option>
            <option value="3" selected>3</option>
            <option value="5">5</option>
        </select>
        <div class="form-text">Au-delà, l'étape est marquée en échec et la séance passe à la suivante.</div>
    </div>

    <button class="btn btn-principal text-white btn-lg px-5 w-100">Démarrer la séance <i class="bi bi-arrow-right"></i></button>
</form>

@if(isset($recommandation))
<script>
function appliquerRecommandation() {
    const niveau = document.getElementById('niveau_{{ $recommandation["niveau"] }}');
    if (niveau) niveau.checked = true;
    const selectTentatives = document.getElementById('select-max-tentatives');
    if (selectTentatives) selectTentatives.value = '{{ $recommandation["max_tentatives"] }}';
}
</script>
@endif
@endsection
