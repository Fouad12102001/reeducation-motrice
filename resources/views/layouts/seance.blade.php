<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Rééducation Motrice')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lexend:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* --- Identité "médical premium" : bleu profond, blanc, gris clair --- */
            --bleu-950: #071c30;
            --bleu-900: #0a2e4a;
            --bleu-800: #0d3f63;
            --bleu-700: #135380;
            --bleu-600: #1a6a9e;
            --bleu-500: #2483bd;
            --bleu-100: #e5f0f7;
            --bleu-50:  #f2f8fb;

            /* --- Accent vif SaaS (usage ciblé : CTA, données clés) --- */
            --accent: #ee6c4d;
            --accent-600: #d85a3c;
            --accent-100: #fdeae4;

            --succes: #0d9488;
            --succes-100: #e6f7f5;
            --erreur: #dc2626;
            --erreur-100: #fdecec;
            --alerte: #d97706;
            --alerte-100: #fef3e2;

            --gris-900: #1a2530;
            --gris-700: #45525f;
            --gris-500: #7c8a97;
            --gris-300: #cdd6dd;
            --gris-200: #e3e9ed;
            --gris-100: #eef2f5;
            --gris-50:  #f7f9fa;

            --rayon: 12px;
            --rayon-lg: 16px;
            --ombre: 0 1px 2px rgba(10,46,74,.05), 0 1px 6px rgba(10,46,74,.05);
            --ombre-hover: 0 8px 20px -6px rgba(10,46,74,.15);
            --police-titres: 'Lexend', 'Inter', sans-serif;
        }

        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }

        body {
            background: var(--gris-50);
            color: var(--gris-900);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--police-titres);
            font-weight: 600;
            letter-spacing: -0.01em;
            color: var(--bleu-950);
        }

        /* --- Navbar --- */
        .navbar {
            background: #fff !important;
            border-bottom: 1px solid var(--gris-200);
            position: sticky; top: 0; z-index: 1030;
            padding-top: .65rem; padding-bottom: .65rem;
        }
        .navbar-brand {
            font-family: var(--police-titres);
            font-weight: 700 !important;
            font-size: 1.05rem;
            display: flex; align-items: center; gap: .6rem;
            color: var(--bleu-950) !important;
        }
        .navbar-brand .brand-icone {
            width: 36px; height: 36px; border-radius: 10px;
            background: var(--bleu-900);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1rem;
        }
        .nav-link {
            font-weight: 500; font-size: .89rem; color: var(--gris-700) !important;
            padding: .5rem .85rem !important; border-radius: 8px; transition: all .15s ease;
        }
        .nav-link:hover { background: var(--gris-100); color: var(--bleu-900) !important; }
        .nav-link.actif-nav { background: var(--bleu-50); color: var(--bleu-800) !important; font-weight: 600; }

        /* --- Cartes --- */
        .card {
            border: 1px solid var(--gris-200);
            border-radius: var(--rayon-lg);
            box-shadow: var(--ombre);
            transition: box-shadow .2s ease, transform .2s ease, border-color .2s ease;
        }
        a.card:hover, .card-cliquable:hover {
            box-shadow: var(--ombre-hover);
            transform: translateY(-2px);
            border-color: var(--bleu-100);
            cursor: pointer;
        }
        .card-stat { padding: 1.35rem; }
        .card-stat .label { font-size: .78rem; font-weight: 600; color: var(--gris-500); text-transform: uppercase; letter-spacing: .04em; }
        .card-stat .valeur { font-family: var(--police-titres); font-size: 1.9rem; font-weight: 700; color: var(--bleu-950); line-height: 1.2; margin-top: .25rem; }

        /* --- Boutons --- */
        .btn { font-weight: 600; border-radius: 9px; padding: .55rem 1.1rem; font-size: .9rem; transition: all .15s ease; }
        .btn-principal {
            background: var(--bleu-900); border: none; color: #fff;
        }
        .btn-principal:hover { background: var(--bleu-950); color: #fff; transform: translateY(-1px); }
        .btn-accent {
            background: var(--accent); border: none; color: #fff;
            box-shadow: 0 3px 10px -3px rgba(238,108,77,.5);
        }
        .btn-accent:hover { background: var(--accent-600); color: #fff; transform: translateY(-1px); }
        .btn-outline-primary { color: var(--bleu-800); border-color: var(--gris-300); }
        .btn-outline-primary:hover { background: var(--bleu-50); border-color: var(--bleu-300); color: var(--bleu-900); }
        .btn-lg { padding: .75rem 1.5rem; border-radius: 11px; }
        .btn-sm { border-radius: 7px; }
        .btn-check:checked + .btn-outline-primary { background: var(--bleu-900); border-color: var(--bleu-900); color: #fff; }
        .btn-check:checked + .btn-outline-secondary { background: var(--gris-900); border-color: var(--gris-900); color: #fff; }

        /* --- Formulaires --- */
        .form-control, .form-select {
            border-radius: 9px; border: 1.5px solid var(--gris-200);
            padding: .6rem .85rem; font-size: .93rem; background: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--bleu-600); box-shadow: 0 0 0 4px var(--bleu-100);
        }
        .form-label { font-weight: 600; font-size: .84rem; color: var(--gris-700); margin-bottom: .4rem; }

        /* --- Tableaux --- */
        .table { font-size: .89rem; }
        .table thead th {
            font-weight: 600; font-size: .72rem; text-transform: uppercase; letter-spacing: .05em;
            color: var(--gris-500); border-bottom: 1.5px solid var(--gris-200);
            padding: .9rem .75rem; background: var(--gris-50);
        }
        .table tbody tr:hover { background: var(--bleu-50); }
        .table td { padding: .85rem .75rem; vertical-align: middle; border-color: var(--gris-100); }

        /* --- Badges --- */
        .badge { font-weight: 600; padding: .4em .7em; border-radius: 7px; font-size: .74rem; }
        .badge-succes { background: var(--succes-100); color: var(--succes); }
        .badge-erreur { background: var(--erreur-100); color: var(--erreur); }
        .badge-alerte { background: var(--alerte-100); color: var(--alerte); }
        .badge-neutre { background: var(--gris-100); color: var(--gris-700); }

        .alert { border-radius: var(--rayon); border: none; font-weight: 500; font-size: .9rem; }
        .alert-success { background: var(--succes-100); color: #0a6b62; }
        .alert-danger { background: var(--erreur-100); color: #b91c1c; }

        .texte-accent { color: var(--accent); }
        .surface-bleue { background: var(--bleu-50); border: 1px solid var(--bleu-100); }
        .surface-accent { background: var(--accent-100); border: 1px solid #fbd4c7; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('accueil') }}">
                <span class="brand-icone"><i class="bi bi-hand-index-thumb"></i></span>
                Rééducation Motrice
            </a>
            @auth
            <ul class="navbar-nav flex-row gap-1 me-auto ms-4">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('analytics.dashboard') ? 'actif-nav' : '' }}" href="{{ route('analytics.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('patients.*') ? 'actif-nav' : '' }}" href="{{ route('patients.index') }}"><i class="bi bi-people me-1"></i>Patients</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('exercises.*') ? 'actif-nav' : '' }}" href="{{ route('exercises.index') }}"><i class="bi bi-music-note-beamed me-1"></i>Exercices</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-link text-muted position-relative p-1" data-bs-toggle="dropdown">
                        <i class="bi bi-bell fs-5"></i>
                        <span id="badge-notifications" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-2" style="width: 340px;" id="liste-notifications">
                        <div class="text-muted small text-center py-3">Aucune notification</div>
                    </div>
                </div>
                <a href="{{ route('settings.edit') }}" class="text-muted"><i class="bi bi-gear fs-5"></i></a>
                <span class="text-muted small fw-semibold">{{ auth()->user()->nomComplet() }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Déconnexion</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('succes'))
            <div class="alert alert-success"><i class="bi bi-check-circle-fill me-1"></i> {{ session('succes') }}</div>
        @endif
        @yield('contenu')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @auth
    <script>
    function chargerNotifications() {
        fetch("{{ route('notifications.index') }}").then(r => r.json()).then(notifs => {
            const nonLues = notifs.filter(n => !n.read_at);
            const badge = document.getElementById('badge-notifications');
            if (nonLues.length > 0) { badge.textContent = nonLues.length; badge.classList.remove('d-none'); }
            else { badge.classList.add('d-none'); }

            const liste = document.getElementById('liste-notifications');
            if (notifs.length === 0) { liste.innerHTML = '<div class="text-muted small text-center py-3">Aucune notification</div>'; return; }
            liste.innerHTML = notifs.map(n => `
                <a href="${n.data.url || '#'}" class="dropdown-item small py-2 ${n.read_at ? '' : 'fw-semibold bg-light'}" data-id="${n.id}">
                    <div>${n.data.titre}</div>
                    <div class="text-muted" style="font-size:.75rem;">${n.data.message}</div>
                </a>
            `).join('<div class="dropdown-divider"></div>');
        });
    }
    document.addEventListener('click', (e) => {
        const lien = e.target.closest('#liste-notifications a[data-id]');
        if (lien) {
            fetch(`/notifications/${lien.dataset.id}/lue`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            });
        }
    });
    chargerNotifications();
    setInterval(chargerNotifications, 30000);
    </script>
    @endauth
    @stack('scripts')
</body>
</html>
