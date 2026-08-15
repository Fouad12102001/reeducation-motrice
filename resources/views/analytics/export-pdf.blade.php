<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        h1 { font-size: 18px; color: #2563eb; margin-bottom: 0; }
        .sous-titre { color: #64748b; margin-top: 4px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
        .fiche { margin-bottom: 16px; }
        .fiche td { border: none; padding: 2px 8px 2px 0; }
    </style>
</head>
<body>
    <h1>Suivi de rééducation motrice</h1>
    <div class="sous-titre">Généré le {{ now()->format('d/m/Y à H:i') }}</div>

    <table class="fiche">
        <tr><td><strong>Patient :</strong></td><td>{{ $patient->nomComplet() }}</td></tr>
        <tr><td><strong>Pathologie :</strong></td><td>{{ $patient->pathologie ?? '—' }}</td></tr>
        <tr><td><strong>Main atteinte :</strong></td><td>{{ $patient->main_atteinte ?? '—' }}</td></tr>
        <tr><td><strong>Phase de rééducation :</strong></td><td>{{ $patient->phase_reeducation ?? '—' }}</td></tr>
        <tr><td><strong>Nombre de séances :</strong></td><td>{{ $sessions->count() }}</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Date</th><th>Mode</th><th>Niveau</th>
                <th>Correctes</th><th>Erreurs</th><th>Réaction moy.</th><th>Réussite</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sessions as $session)
            <tr>
                <td>{{ $session->date_debut->format('d/m/Y H:i') }}</td>
                <td>{{ str_replace('_', ' ', $session->mode) }}</td>
                <td>{{ str_replace('_', ' ', $session->niveau) }}</td>
                <td>{{ $session->nb_reponses_correctes }}</td>
                <td>{{ $session->nb_erreurs }}</td>
                <td>{{ $session->temps_moyen_reaction_ms ?? '—' }} ms</td>
                <td>{{ $session->pourcentage_reussite }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
