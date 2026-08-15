@extends('layouts.seance')

@section('titre', 'Séance en cours')

@section('topbar-droite')
    <div class="d-flex gap-2">
        <button id="btn-pause" class="btn btn-outline-secondary btn-sm"><i class="bi bi-pause-fill"></i> Pause</button>
        <button id="btn-stop" class="btn btn-outline-danger btn-sm"><i class="bi bi-stop-fill"></i> Arrêter</button>
    </div>
@endsection

@push('styles')
<style>
    .doigt-svg { transition: fill .2s ease; }
    #anneau-gauche, #anneau-droite { transition: stroke-dashoffset 1s linear, stroke .3s ease; transform: rotate(-90deg); transform-origin: 35px 35px; }
    #jauge-serie { transition: width .3s ease; }
</style>
@endpush

@section('contenu')
<div class="text-center mb-3">
    <span class="badge-niveau"><i class="bi bi-lightning-charge-fill"></i> {{ str_replace('_',' ',$session->niveau) }} · {{ str_replace('_',' ',$session->mode) }}</span>
    <div class="text-muted small mt-2">{{ $session->patient?->nomComplet() ?? 'Mode démonstration' }} · Étape <span id="numero-etape">1</span> / {{ $session->steps->count() }}</div>
</div>

<div class="d-flex justify-content-center mb-3">
    <div class="d-flex align-items-center gap-2" style="max-width:260px;width:100%;">
        <i class="bi bi-fire" id="icone-serie" style="color:var(--gris-300);font-size:1.1rem;transition:color .2s;"></i>
        <div class="flex-grow-1" style="height:8px;background:var(--gris-100);border-radius:20px;overflow:hidden;">
            <div id="jauge-serie" style="height:100%;width:0%;background:var(--degrade-patient);"></div>
        </div>
        <span id="texte-serie" class="small fw-bold text-muted">0</span>
    </div>
</div>

<div class="card p-5 text-center mb-3 mx-auto" style="max-width:680px;">
    <div class="d-flex justify-content-center gap-4 mb-3" id="zone-decomptes">
        <div id="bloc-decompte-gauche" class="text-center d-none">
            <div class="text-muted small mb-1">Main gauche</div>
            <svg width="70" height="70" viewBox="0 0 70 70">
                <circle cx="35" cy="35" r="30" fill="none" stroke="#e3e9ed" stroke-width="6"/>
                <circle id="anneau-gauche" cx="35" cy="35" r="30" fill="none" stroke="#0d3f63" stroke-width="6"
                        stroke-linecap="round" stroke-dasharray="188.5" stroke-dashoffset="0"/>
                <text id="texte-gauche" x="35" y="41" text-anchor="middle" font-size="18" font-weight="bold" fill="#1a2530">8</text>
            </svg>
        </div>
        <div id="bloc-decompte-droite" class="text-center d-none">
            <div class="text-muted small mb-1">Main droite</div>
            <svg width="70" height="70" viewBox="0 0 70 70">
                <circle cx="35" cy="35" r="30" fill="none" stroke="#e3e9ed" stroke-width="6"/>
                <circle id="anneau-droite" cx="35" cy="35" r="30" fill="none" stroke="#0d3f63" stroke-width="6"
                        stroke-linecap="round" stroke-dasharray="188.5" stroke-dashoffset="0"/>
                <text id="texte-droite" x="35" y="41" text-anchor="middle" font-size="18" font-weight="bold" fill="#1a2530">8</text>
            </svg>
        </div>
    </div>

    <div class="d-flex justify-content-center gap-5 flex-wrap mb-4" id="schema-mains">
        <div>
            <div class="text-muted small mb-2">Main gauche</div>
            {!! svg_main('gauche') !!}
        </div>
        <div>
            <div class="text-muted small mb-2">Main droite</div>
            {!! svg_main('droite') !!}
        </div>
    </div>

    <div id="feedback" class="fs-3 fw-bold mb-3">&nbsp;</div>
    <div class="text-muted">Appuyez sur la touche indiquée sur le clavier physique</div>
</div>

<div class="d-flex justify-content-center gap-2">
    <button id="btn-refaire" class="btn btn-outline-secondary"><i class="bi bi-arrow-counterclockwise"></i> Refaire l'essai</button>
    <button id="btn-suivant" class="btn btn-principal text-white" disabled>Étape suivante <i class="bi bi-arrow-right"></i></button>
</div>

@push('scripts')
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script>
const REVERB_KEY = "{{ config('broadcasting.connections.reverb.key') }}";
const REVERB_HOST = "{{ config('broadcasting.connections.reverb.options.host') }}";
const REVERB_PORT = {{ config('broadcasting.connections.reverb.options.port', 8080) }};
const REVERB_SCHEME = "{{ config('broadcasting.connections.reverb.options.useTLS') ? 'https' : 'http' }}";

const sessionId = {{ $session->id }};
const delaiSecondes = {{ $session->delai_reponse_secondes ?? 8 }};
const etapes = @json($session->steps);
let indexEtape = etapes.findIndex(e => e.succes === null);
if (indexEtape === -1) indexEtape = 0;

const pusher = new Pusher(REVERB_KEY, {
    wsHost: REVERB_HOST, wsPort: REVERB_PORT,
    forceTLS: REVERB_SCHEME === 'https', enabledTransports: ['ws', 'wss'], cluster: '',
});
const canalEvenements = pusher.subscribe('clavier.evenements');

const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
let etapeCourante = null;
let doigtsPresses = [];
let intervalsDecompte = {};
let mainsTerminees = {};
let serieActuelle = 0;
const CIRCONFERENCE = 188.5;

function majJaugeSerie() {
    const jauge = document.getElementById('jauge-serie');
    const texte = document.getElementById('texte-serie');
    const icone = document.getElementById('icone-serie');
    const pourcentage = Math.min(serieActuelle / 8, 1) * 100; // pleine à partir de 8
    jauge.style.width = pourcentage + '%';
    texte.textContent = serieActuelle;
    icone.style.color = serieActuelle >= 3 ? '#ee6c4d' : '#cdd6dd';
}

function afficherEtapeCourante() {
    if (indexEtape >= etapes.length) { terminerSeance(); return; }
    etapeCourante = etapes[indexEtape];
    doigtsPresses = [];
    mainsTerminees = {};
    document.getElementById('numero-etape').textContent = indexEtape + 1;
    document.getElementById('feedback').textContent = '';
    document.getElementById('btn-suivant').disabled = true;
    document.getElementById('btn-refaire').disabled = false;
    resetDoigts();

    const mainsSollicitees = etapeCourante.doigts_attendus.map(c => c.main);
    document.getElementById('bloc-decompte-gauche').classList.toggle('d-none', !mainsSollicitees.includes('gauche'));
    document.getElementById('bloc-decompte-droite').classList.toggle('d-none', !mainsSollicitees.includes('droite'));

    etapeCourante.doigts_attendus.forEach(consigne => {
        consigne.doigts.forEach(doigt => {
            const el = document.querySelector(`.doigt-svg[data-main="${consigne.main}"][data-doigt="${doigt}"]`);
            if (el) el.setAttribute('fill', '#0d3f63');
        });
        mainsTerminees[consigne.main] = false;
    });

    fetch(`/seances/${sessionId}/etapes/${etapeCourante.id}/afficher`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json' },
    });

    mainsSollicitees.forEach(main => demarrerDecompte(main));
}

function resetDoigts() {
    document.querySelectorAll('.doigt-svg').forEach(el => el.setAttribute('fill', '#cbd5e1'));
}

function demarrerDecompte(main) {
    clearInterval(intervalsDecompte[main]);
    let restant = delaiSecondes;
    const anneau = document.getElementById(`anneau-${main}`);
    const texte = document.getElementById(`texte-${main}`);
    anneau.setAttribute('stroke', '#0d3f63');
    anneau.setAttribute('stroke-dashoffset', 0);
    texte.textContent = restant;

    intervalsDecompte[main] = setInterval(() => {
        if (mainsTerminees[main]) { clearInterval(intervalsDecompte[main]); return; }
        restant--;
        texte.textContent = Math.max(restant, 0);
        const offset = CIRCONFERENCE * (1 - restant / delaiSecondes);
        anneau.setAttribute('stroke-dashoffset', offset);
        if (restant <= 2) anneau.setAttribute('stroke', '#dc2626');
        if (restant <= 0) { clearInterval(intervalsDecompte[main]); declencherTimeout(); }
    }, 1000);
}

function arreterTousLesDecomptes() { Object.values(intervalsDecompte).forEach(clearInterval); intervalsDecompte = {}; }

function declencherTimeout() {
    if (!etapeCourante) return;
    fetch(`/seances/${sessionId}/etapes/${etapeCourante.id}/timeout`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': csrf },
    }).then(() => {
        serieActuelle = 0;
        majJaugeSerie();
        const feedback = document.getElementById('feedback');
        feedback.textContent = '⏱️ Temps écoulé';
        feedback.style.color = '#dc2626';
        document.getElementById('btn-suivant').disabled = false;
    });
}

canalEvenements.bind('touche.pressee', (data) => {
    if (!etapeCourante) return;
    doigtsPresses.push({ main: data.main, doigt: data.doigt });

    const el = document.querySelector(`.doigt-svg[data-main="${data.main}"][data-doigt="${data.doigt}"]`);
    if (el) el.setAttribute('fill', '#94a3b8');

    const consigneMain = etapeCourante.doigts_attendus.find(c => c.main === data.main);
    if (consigneMain) {
        const presseesPourCetteMain = doigtsPresses.filter(d => d.main === data.main).map(d => d.doigt);
        const complete = consigneMain.doigts.every(d => presseesPourCetteMain.includes(d));
        if (complete) mainsTerminees[data.main] = true;
    }

    const nbAttendu = etapeCourante.doigts_attendus.reduce((n, c) => n + c.doigts.length, 0);
    if (doigtsPresses.length >= nbAttendu) {
        arreterTousLesDecomptes();
        validerEtape();
    }
});

function validerEtape() {
    fetch(`/seances/${sessionId}/etapes/${etapeCourante.id}/repondre`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json' },
        body: JSON.stringify({ doigts_presses: doigtsPresses }),
    })
    .then(r => r.json())
    .then(res => {
        const feedback = document.getElementById('feedback');
        const couleur = res.succes ? '#0d9488' : '#dc2626';
        serieActuelle = res.succes ? serieActuelle + 1 : 0;
        majJaugeSerie();

        let texte = res.succes ? '✅ Bravo !' : '❌ Ce n\'est pas la bonne touche';
        if (res.succes && serieActuelle >= 5) texte = `✅ Bravo ! 🔥 Série de ${serieActuelle} !`;
        feedback.textContent = texte;
        feedback.style.color = couleur;
        document.querySelectorAll('.doigt-svg').forEach(el => {
            if (el.getAttribute('fill') === '#94a3b8') el.setAttribute('fill', couleur);
        });
        document.getElementById('btn-suivant').disabled = false;
    });
}

document.getElementById('btn-suivant').addEventListener('click', () => {
    indexEtape++;
    afficherEtapeCourante();
});

document.getElementById('btn-refaire').addEventListener('click', () => {
    if (!etapeCourante) return;
    arreterTousLesDecomptes();
    fetch(`/seances/${sessionId}/etapes/${etapeCourante.id}/refaire`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': csrf },
    }).then(async (r) => {
        if (r.status === 422) {
            const data = await r.json();
            const feedback = document.getElementById('feedback');
            feedback.textContent = '🚫 ' + data.message;
            feedback.style.color = '#dc2626';
            document.getElementById('btn-refaire').disabled = true;
            document.getElementById('btn-suivant').disabled = false;
            return;
        }
        afficherEtapeCourante();
    });
});

document.getElementById('btn-pause').addEventListener('click', function () {
    const enPause = this.dataset.pause === '1';
    if (!enPause) {
        arreterTousLesDecomptes();
    } else {
        etapeCourante.doigts_attendus.map(c => c.main).forEach(main => {
            if (!mainsTerminees[main]) demarrerDecompte(main);
        });
    }
    fetch(`/seances/${sessionId}/${enPause ? 'reprendre' : 'pause'}`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': csrf },
    }).then(() => {
        this.dataset.pause = enPause ? '0' : '1';
        this.innerHTML = enPause ? '<i class="bi bi-pause-fill"></i> Pause' : '<i class="bi bi-play-fill"></i> Reprendre';
    });
});

document.getElementById('btn-stop').addEventListener('click', () => {
    if (!confirm('Arrêter la séance ?')) return;
    arreterTousLesDecomptes();
    fetch(`/seances/${sessionId}/terminer`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': csrf },
    }).then(() => window.location.href = `/seances/${sessionId}/resultats`);
});

function terminerSeance() {
    arreterTousLesDecomptes();
    fetch(`/seances/${sessionId}/terminer`, {
        method: 'POST', headers: { 'X-CSRF-TOKEN': csrf },
    }).then(() => window.location.href = `/seances/${sessionId}/resultats`);
}

afficherEtapeCourante();
</script>
@endpush
@endsection
