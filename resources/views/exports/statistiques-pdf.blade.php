<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport statistique</title>
    <style>
        @page { margin: 42px 38px 52px; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #1e293b; font-family: DejaVu Sans, sans-serif; font-size: 9px; line-height: 1.45; }
        .header { margin-bottom: 18px; padding: 18px 20px; color: #fff; background: #172033; border-left: 7px solid #dc2626; }
        .header h1 { margin: 0 0 5px; font-size: 20px; }
        .header p { margin: 0; color: #cbd5e1; font-size: 9px; }
        .section { margin-top: 16px; page-break-inside: avoid; }
        .section h2 { margin: 0 0 8px; padding: 7px 10px; color: #991b1b; background: #fee2e2; border-bottom: 1px solid #fecaca; font-size: 12px; }
        .cards { width: 100%; border-collapse: separate; border-spacing: 6px; margin: 0 -6px; }
        .card { width: 25%; padding: 10px; border: 1px solid #e2e8f0; background: #f8fafc; vertical-align: top; }
        .card .label { color: #64748b; font-size: 7px; text-transform: uppercase; }
        .card .value { margin-top: 3px; color: #172033; font-size: 18px; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { padding: 7px 8px; color: white; background: #475569; text-align: left; font-size: 8px; }
        table.data td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .two-col { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin: 0 -10px; }
        .two-col > tbody > tr > td { width: 50%; vertical-align: top; }
        .muted { color: #64748b; }
        .footer { position: fixed; right: 0; bottom: -34px; left: 0; color: #64748b; font-size: 7px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 6px; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="footer">{{ config('app.name') }} - Rapport confidentiel à usage administratif - Généré le {{ $generatedAt->format('d/m/Y à H:i') }}</div>

    <div class="header">
        <h1>Rapport statistique</h1>
        <p>Plateforme de gestion des urgences et interventions ambulancières</p>
        <p>Photographie des données au {{ $generatedAt->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="section">
        <h2>Synthèse opérationnelle</h2>
        <table class="cards"><tr>
            <td class="card"><div class="label">Alertes</div><div class="value">{{ number_format($stats['alertes']['total'], 0, ',', ' ') }}</div><div class="muted">{{ $stats['alertes']['en_cours'] }} en cours</div></td>
            <td class="card"><div class="label">Interventions</div><div class="value">{{ number_format($stats['interventions']['total'], 0, ',', ' ') }}</div><div class="muted">{{ $stats['interventions']['actives'] }} actives</div></td>
            <td class="card"><div class="label">Ambulances dispatchables</div><div class="value">{{ $stats['ambulances']['disponibles_dispatch'] }}</div><div class="muted">sur {{ $stats['ambulances']['total'] }} véhicules</div></td>
            <td class="card"><div class="label">Ambulanciers en service</div><div class="value">{{ $stats['ambulanciers']['en_service'] }}</div><div class="muted">sur {{ $stats['ambulanciers']['total'] }} agents</div></td>
        </tr></table>
    </div>

    <table class="two-col"><tr><td>
        <div class="section">
            <h2>Alertes par statut</h2>
            <table class="data"><thead><tr><th>Statut</th><th>Nombre</th></tr></thead><tbody>
            @foreach ($stats['alertes']['par_statut'] as $row)
                <tr><td>{{ $row['label'] }}</td><td>{{ $row['total'] }}</td></tr>
            @endforeach
            </tbody></table>
        </div>
    </td><td>
        <div class="section">
            <h2>Alertes par niveau</h2>
            <table class="data"><thead><tr><th>Niveau</th><th>Nombre</th></tr></thead><tbody>
            @foreach ($stats['alertes']['par_niveau'] as $row)
                <tr><td>{{ $row['label'] }}</td><td>{{ $row['total'] }}</td></tr>
            @endforeach
            </tbody></table>
        </div>
    </td></tr></table>

    <div class="section">
        <h2>Interventions</h2>
        <table class="data"><thead><tr><th>Statut</th><th>Nombre</th></tr></thead><tbody>
        @foreach ($stats['interventions']['par_statut'] as $row)
            <tr><td>{{ $row['label'] }}</td><td>{{ $row['total'] }}</td></tr>
        @endforeach
        </tbody></table>
    </div>

    <div class="page-break"></div>
    <div class="header">
        <h1>Ressources et performance</h1>
        <p>Disponibilité, délais moyens et principaux classements</p>
    </div>

    <table class="two-col"><tr><td>
        <div class="section">
            <h2>Parc ambulancier</h2>
            <table class="data"><tbody>
                <tr><td>Total</td><td>{{ $stats['ambulances']['total'] }}</td></tr>
                <tr><td>Opérationnelles</td><td>{{ $stats['ambulances']['operationnelles'] }}</td></tr>
                <tr><td>En maintenance</td><td>{{ $stats['ambulances']['maintenance'] }}</td></tr>
                <tr><td>Hors service</td><td>{{ $stats['ambulances']['hors_service'] }}</td></tr>
                <tr><td>Avec GPS</td><td>{{ $stats['ambulances']['avec_gps'] }}</td></tr>
            </tbody></table>
        </div>
    </td><td>
        <div class="section">
            <h2>Temps moyens</h2>
            <table class="data"><tbody>
                <tr><td>Dispatch</td><td>{{ isset($stats['temps_moyen']['dispatch']) ? number_format($stats['temps_moyen']['dispatch'], 2, ',', ' ').' min' : 'Non disponible' }}</td></tr>
                <tr><td>Mission</td><td>{{ isset($stats['temps_moyen']['mission']) ? number_format($stats['temps_moyen']['mission'], 2, ',', ' ').' min' : 'Non disponible' }}</td></tr>
                <tr><td>Cycle total</td><td>{{ isset($stats['temps_moyen']['total']) ? number_format($stats['temps_moyen']['total'], 2, ',', ' ').' min' : 'Non disponible' }}</td></tr>
                <tr><td>Échantillon</td><td>{{ $stats['temps_moyen']['nombre'] ?? 0 }} interventions</td></tr>
            </tbody></table>
        </div>
    </td></tr></table>

    <div class="section">
        <h2>Ambulances les plus utilisées</h2>
        <table class="data"><thead><tr><th>Immatriculation</th><th>Véhicule</th><th>Interventions</th></tr></thead><tbody>
        @forelse ($stats['top_ambulances'] as $row)
            <tr><td>{{ $row['immatriculation'] }}</td><td>{{ trim(($row['marque'] ?? '').' '.($row['modele'] ?? '')) ?: '-' }}</td><td>{{ $row['total'] }}</td></tr>
        @empty
            <tr><td colspan="3">Aucune donnée disponible</td></tr>
        @endforelse
        </tbody></table>
    </div>

    <div class="section">
        <h2>Ambulanciers les plus actifs</h2>
        <table class="data"><thead><tr><th>Ambulancier</th><th>Interventions</th><th>Terminées</th></tr></thead><tbody>
        @forelse ($stats['top_ambulanciers'] as $row)
            <tr><td>{{ $row['nom'] }}</td><td>{{ $row['total'] }}</td><td>{{ $row['terminees'] }}</td></tr>
        @empty
            <tr><td colspan="3">Aucune donnée disponible</td></tr>
        @endforelse
        </tbody></table>
    </div>
</body>
</html>
