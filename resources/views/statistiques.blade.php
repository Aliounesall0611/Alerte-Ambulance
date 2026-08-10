<!-- resources/views/statistiques.blade.php -->
@extends('layouts.app')

@section('title', 'Statistiques')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
        --primary-gradient: linear-gradient(135deg, #FF3B30 0%, #D63031 100%);
    }

    .stat-card-mini {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary);
        height: 100%;
    }

    .stat-card-mini:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .stat-card-mini .number {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
    }

    .stat-card-mini .label {
        color: #94A3B8;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .stat-card-mini .icon {
        font-size: 2rem;
        color: var(--primary);
        opacity: 0.2;
    }

    .stat-card-mini .trend-up {
        color: #10B981;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(16, 185, 129, 0.1);
        padding: 2px 10px;
        border-radius: 20px;
    }

    .stat-card-mini .trend-down {
        color: #EF4444;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(239, 68, 68, 0.1);
        padding: 2px 10px;
        border-radius: 20px;
    }

    .card-modern {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
    }

    .card-modern:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .card-modern .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        padding: 16px 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-modern .card-header .icon {
        color: var(--primary);
    }

    .card-modern .card-body {
        padding: 24px;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-detail-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .stat-detail-item:last-child {
        border-bottom: none;
    }

    .stat-detail-item .label {
        color: #64748B;
        font-size: 0.9rem;
    }

    .stat-detail-item .value {
        font-weight: 600;
        font-size: 0.95rem;
        color: #1E293B;
    }

    .badge-stat {
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-stat.bg-primary-custom { background: #FEF2F2; color: var(--primary); }
    .badge-stat.bg-success-custom { background: #D1FAE5; color: #065F46; }
    .badge-stat.bg-warning-custom { background: #FEF3C7; color: #92400E; }
    .badge-stat.bg-danger-custom { background: #FEE2E2; color: #991B1B; }
    .badge-stat.bg-secondary-custom { background: #F1F5F9; color: #475569; }

    .avatar-circle-sm {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    .pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse-dot 1.5s ease-in-out infinite;
    }

    .pulse-dot.green { background: #10B981; }
    .pulse-dot.red { background: #EF4444; }
    .pulse-dot.orange { background: #F59E0B; }
    .pulse-dot.blue { background: #3B82F6; }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 4px;
        width: 100%;
    }

    .table-modern thead th {
        border: none;
        background: #F8FAFC;
        padding: 10px 16px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94A3B8;
    }

    .table-modern tbody tr {
        background: white;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .table-modern tbody tr:hover {
        background: #FFF5F5;
    }

    .table-modern tbody td {
        padding: 10px 16px;
        border: none;
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        .stat-card-mini .number {
            font-size: 1.6rem;
        }
        .card-modern .card-body {
            padding: 16px;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-bar-chart-fill me-2" style="color: #FF3B30;"></i>Statistiques
            </h2>
            <p class="text-muted">Vue d'ensemble des données et performances</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-light text-dark p-2">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->format('d/m/Y H:i') }}
            </span>
            <button class="btn btn-sm" style="background: #FF3B30; color: white; border: none;" onclick="location.reload()">
                <i class="bi bi-arrow-repeat"></i>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card-mini">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number">{{ $stats['alertes']['total'] ?? 0 }}</div>
                        <div class="label">Alertes totales</div>
                    </div>
                    <i class="bi bi-exclamation-triangle-fill icon"></i>
                </div>
                <div class="mt-2">
                    <span class="trend-up"><i class="bi bi-arrow-up-short me-1"></i>+12%</span>
                    <span class="text-muted ms-2 small">vs mois dernier</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #F59E0B;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #F59E0B;">{{ $stats['alertes']['en_cours'] ?? 0 }}</div>
                        <div class="label">En cours</div>
                    </div>
                    <i class="bi bi-arrow-repeat icon" style="color: #F59E0B;"></i>
                </div>
                <div class="mt-2">
                    <span class="pulse-dot orange"></span>
                    <span class="text-muted ms-1 small">Interventions actives</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #10B981;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #10B981;">{{ $stats['alertes']['terminees'] ?? 0 }}</div>
                        <div class="label">Terminées</div>
                    </div>
                    <i class="bi bi-check-circle-fill icon" style="color: #10B981;"></i>
                </div>
                <div class="mt-2">
                    <span class="trend-up"><i class="bi bi-arrow-up-short me-1"></i>+8%</span>
                    <span class="text-muted ms-2 small">taux de réussite</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #EF4444;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #EF4444;">{{ $stats['alertes']['annulees'] ?? 0 }}</div>
                        <div class="label">Annulées</div>
                    </div>
                    <i class="bi bi-x-circle-fill icon" style="color: #EF4444;"></i>
                </div>
                <div class="mt-2">
                    <span class="trend-down"><i class="bi bi-arrow-down-short me-1"></i>-3%</span>
                    <span class="text-muted ms-2 small">en baisse</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques détaillées -->
    <div class="row g-4">
        <!-- Ambulances -->
        <div class="col-md-6 col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-truck icon"></i>
                    Ambulances
                    <span class="badge bg-light text-dark ms-auto">{{ $stats['ambulances']['total'] ?? 0 }}</span>
                </div>
                <div class="card-body">
                    <div class="stat-detail-item">
                        <span class="label"><span class="pulse-dot green me-1"></span>Disponibles</span>
                        <span class="value">{{ $stats['ambulances']['disponibles'] ?? 0 }}</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="label"><span class="pulse-dot orange me-1"></span>En service</span>
                        <span class="value">{{ $stats['ambulances']['en_service'] ?? 0 }}</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="label"><span class="pulse-dot red me-1"></span>Hors service</span>
                        <span class="value">{{ $stats['ambulances']['hors_service'] ?? 0 }}</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="label"><span class="pulse-dot blue me-1"></span>En maintenance</span>
                        <span class="value">{{ $stats['ambulances']['maintenance'] ?? 0 }}</span>
                    </div>
                    <hr>
                    <div class="stat-detail-item">
                        <span class="label">Avec chauffeur</span>
                        <span class="value">{{ $stats['ambulances']['avec_chauffeur'] ?? 0 }}</span>
                    </div>
                    <div class="stat-detail-item">
                        <span class="label">Sans chauffeur</span>
                        <span class="value">{{ $stats['ambulances']['sans_chauffeur'] ?? 0 }}</span>
                    </div>
                    <div class="mt-2 text-muted small">
                        <i class="bi bi-signpost-2 me-1"></i>
                        Kilométrage moyen : <strong>{{ number_format($stats['ambulances']['kilometrage_moyen'] ?? 0, 0, ',', ' ') }}</strong> km
                    </div>
                </div>
            </div>
        </div>

        <!-- Étudiants -->
        <div class="col-md-6 col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-person-graduate icon"></i>
                    Étudiants
                    <span class="badge bg-light text-dark ms-auto">{{ $stats['etudiants']['total'] ?? 0 }}</span>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="display-4 fw-bold" style="color: var(--primary);">{{ $stats['etudiants']['total'] ?? 0 }}</div>
                        <p class="text-muted">Étudiants inscrits</p>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-2 bg-light rounded-3 text-center">
                                <div class="fw-bold">{{ $stats['etudiants']['inscrits_mois'] ?? 0 }}</div>
                                <small class="text-muted">Ce mois</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded-3 text-center">
                                <div class="fw-bold">{{ $stats['etudiants']['inscrits_annee'] ?? 0 }}</div>
                                <small class="text-muted">Cette année</small>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-muted small">
                        <i class="bi bi-building-fill me-1"></i>
                        Classes : <strong>{{ $stats['etudiants']['par_classe']->count() ?? 0 }}</strong>
                        <span class="mx-1">|</span>
                        <i class="bi bi-book-fill me-1"></i>
                        Filières : <strong>{{ $stats['etudiants']['par_filiere']->count() ?? 0 }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Temps moyen d'intervention -->
        <div class="col-md-12 col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-clock-fill icon"></i>
                    Temps d'intervention
                </div>
                <div class="card-body">
                    @if($stats['temps_moyen'])
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="display-6 fw-bold" style="color: #3B82F6;">{{ $stats['temps_moyen']['reponse'] ?? 0 }}</div>
                                    <small class="text-muted">Réponse (min)</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="display-6 fw-bold" style="color: #10B981;">{{ $stats['temps_moyen']['intervention'] ?? 0 }}</div>
                                    <small class="text-muted">Intervention (min)</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="display-6 fw-bold" style="color: var(--primary);">{{ $stats['temps_moyen']['total'] ?? 0 }}</div>
                                    <small class="text-muted">Total (min)</small>
                                </div>
                            </div>
                        </div>
                        <p class="text-center text-muted mt-2 small">
                            <i class="bi bi-database-fill me-1"></i>
                            Basé sur {{ $stats['temps_moyen']['nombre'] ?? 0 }} interventions
                        </p>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-clock-fill" style="font-size: 3rem; color: #94A3B8; opacity: 0.25; display: block; margin-bottom: 8px;"></i>
                            <p class="text-muted">Aucune donnée disponible</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Périodes -->
    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-calendar3 icon"></i>
                    Alertes par mois
                </div>
                <div class="card-body">
                    @if($stats['periodes']['par_mois'] && count($stats['periodes']['par_mois']) > 0)
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($stats['periodes']['par_mois'] as $mois)
                                <div class="flex-grow-1" style="min-width: 60px;">
                                    <div class="text-center">
                                        <div class="fw-bold text-muted small">{{ substr($mois->mois, 5, 2) }}/{{ substr($mois->mois, 2, 2) }}</div>
                                        <div class="mt-1" style="height: 40px; display: flex; align-items: flex-end; justify-content: center;">
                                            <div style="width: 100%; max-width: 30px; background: var(--primary); border-radius: 4px 4px 0 0; height: {{ min(($mois->total / max($stats['periodes']['par_mois']->pluck('total')->max(), 1)) * 100, 100) }}%;"></div>
                                        </div>
                                        <div class="small fw-bold">{{ $mois->total }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center">Aucune donnée</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-pie-chart-fill icon"></i>
                    Répartition par statut
                </div>
                <div class="card-body">
                    @if($stats['alertes']['par_statut'] && count($stats['alertes']['par_statut']) > 0)
                        <div class="row g-2">
                            @foreach($stats['alertes']['par_statut'] as $statut)
                                <div class="col-6">
                                    <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded-3">
                                        <span class="badge-stat bg-{{ $statut->statut == 'envoyee' ? 'warning' : ($statut->statut == 'recue' ? 'primary-custom' : ($statut->statut == 'en_route' ? 'success-custom' : ($statut->statut == 'arrivee' ? 'success-custom' : ($statut->statut == 'terminee' ? 'secondary-custom' : 'danger-custom')))) }} custom">
                                            {{ $statut->statut }}
                                        </span>
                                        <span class="fw-bold">{{ $statut->total }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center">Aucune donnée</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Top étudiants -->
    @if($stats['top_etudiants'] && count($stats['top_etudiants']) > 0)
        <div class="card-modern mt-4">
            <div class="card-header">
                <i class="bi bi-trophy-fill icon" style="color: #F59E0B;"></i>
                Top 10 étudiants avec le plus d'alertes
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Étudiant</th>
                                <th>Code</th>
                                <th class="text-center">Alertes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats['top_etudiants'] as $key => $etudiant)
                                <tr>
                                    <td><span class="badge bg-light text-dark">{{ $key + 1 }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle-sm">
                                                {{ strtoupper(substr($etudiant['nom'], 0, 2)) }}
                                            </div>
                                            {{ $etudiant['nom'] }}
                                        </div>
                                    </td>
                                    <td>{{ $etudiant['code'] }}</td>
                                    <td class="text-center">
                                        <span class="badge" style="background: var(--primary); color: white;">
                                            {{ $etudiant['total'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Top ambulances -->
    @if($stats['top_ambulances'] && count($stats['top_ambulances']) > 0)
        <div class="card-modern mt-4">
            <div class="card-header">
                <i class="bi bi-truck icon"></i>
                Top 10 ambulances les plus utilisées
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Immatriculation</th>
                                <th>Véhicule</th>
                                <th class="text-center">Interventions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stats['top_ambulances'] as $key => $ambulance)
                                <tr>
                                    <td><span class="badge bg-light text-dark">{{ $key + 1 }}</span></td>
                                    <td><span class="fw-bold">{{ $ambulance['immatriculation'] }}</span></td>
                                    <td>{{ $ambulance['marque'] }} {{ $ambulance['modele'] }}</td>
                                    <td class="text-center">
                                        <span class="badge" style="background: var(--primary); color: white;">
                                            {{ $ambulance['total'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
