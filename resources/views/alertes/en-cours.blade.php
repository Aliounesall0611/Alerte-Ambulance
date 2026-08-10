<!-- resources/views/alertes/en-cours.blade.php -->
@extends('layouts.app')

@section('title', 'Mes interventions')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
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
        font-size: 2rem;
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

    .card-intervention {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
        border-top: 4px solid var(--primary);
    }

    .card-intervention:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.12);
    }

    .card-intervention .card-body {
        padding: 20px;
    }

    .card-intervention .urgence-badge {
        padding: 4px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .card-intervention .urgence-badge.critique {
        background: #FEE2E2;
        color: #991B1B;
    }

    .card-intervention .urgence-badge.elevee {
        background: #FEF3C7;
        color: #92400E;
    }

    .card-intervention .urgence-badge.normale {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .card-intervention .statut-badge {
        padding: 4px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.7rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .card-intervention .statut-badge.envoyee {
        background: #FEF3C7;
        color: #92400E;
    }

    .card-intervention .statut-badge.recue {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .card-intervention .statut-badge.en_route {
        background: #D1FAE5;
        color: #065F46;
    }

    .card-intervention .statut-badge.arrivee {
        background: #A7F3D0;
        color: #065F46;
    }

    .card-intervention .statut-badge.terminee {
        background: #E5E7EB;
        color: #374151;
    }

    .card-intervention .info-row {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 0;
        color: #64748B;
        font-size: 0.85rem;
    }

    .card-intervention .info-row i {
        width: 18px;
        color: var(--primary);
    }

    .btn-primary-custom {
        background: var(--primary);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 59, 48, 0.3);
        color: white;
    }

    .btn-success-custom {
        background: #10B981;
        color: white;
        border: none;
        padding: 6px 16px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        width: 100%;
    }

    .btn-success-custom:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .btn-warning-custom {
        background: #F59E0B;
        color: white;
        border: none;
        padding: 6px 16px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        width: 100%;
    }

    .btn-warning-custom:hover {
        background: #D97706;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-info-custom {
        background: #3B82F6;
        color: white;
        border: none;
        padding: 6px 16px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        width: 100%;
    }

    .btn-info-custom:hover {
        background: #2563EB;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        color: white;
    }

    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse-dot 1.5s ease-in-out infinite;
        margin-right: 6px;
    }

    .pulse-dot.red { background: #EF4444; }
    .pulse-dot.orange { background: #F59E0B; }
    .pulse-dot.green { background: #10B981; }
    .pulse-dot.blue { background: #3B82F6; }
    .pulse-dot.gray { background: #94A3B8; }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    .btn-outline-dark-custom {
        border: 2px solid #1E293B;
        color: #1E293B;
        background: transparent;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 0.85rem;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-outline-dark-custom:hover {
        background: #1E293B;
        color: white;
        transform: translateY(-2px);
    }

    .banner-urgence {
        background: linear-gradient(135deg, #FFF5F5 0%, #FED7D7 100%);
        border-left: 6px solid #E53E3E !important;
        border-radius: 16px;
    }

    @media (max-width: 768px) {
        .stat-card-mini .number {
            font-size: 1.6rem;
        }
        .card-intervention .card-body {
            padding: 16px;
        }
        .banner-urgence .d-flex {
            flex-direction: column;
            align-items: stretch !important;
        }
        .banner-urgence .d-flex .d-flex.gap-2 {
            flex-direction: column;
        }
        .banner-urgence .d-flex .d-flex.gap-2 .btn {
            width: 100%;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-truck me-2" style="color: #FF3B30;"></i>
                Mes interventions
            </h2>
            <p class="text-muted">Liste des interventions qui vous concernent, en cours ou terminées.</p>
        </div>
        <div>
            <span class="badge bg-light text-dark p-2 me-2">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->format('d/m/Y H:i') }}
            </span>
            <button class="btn btn-sm" style="background: #FF3B30; color: white; border: none;" onclick="location.reload()">
                <i class="bi bi-arrow-repeat"></i>
            </button>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card-mini">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number">{{ $alertes->count() }}</div>
                        <div class="label">Interventions actives</div>
                    </div>
                    <i class="bi bi-truck icon"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #F59E0B;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #F59E0B;">{{ $alertes->where('statut', 'envoyee')->count() }}</div>
                        <div class="label">En attente</div>
                    </div>
                    <i class="bi bi-clock-fill icon" style="color: #F59E0B;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #3B82F6;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #3B82F6;">{{ $alertes->where('statut', 'recue')->count() }}</div>
                        <div class="label">En attente de départ</div>
                    </div>
                    <i class="bi bi-hourglass-split icon" style="color: #3B82F6;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #10B981;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #10B981;">{{ $alertes->where('statut', 'recue')->count() + $alertes->where('statut', 'en_route')->count() + $alertes->where('statut', 'arrivee')->count() }}</div>
                        <div class="label">Prises en charge</div>
                    </div>
                    <i class="bi bi-hand-index-thumb-fill icon" style="color: #10B981;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #6C757D;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="number" style="color: #6C757D;">{{ $alertes->where('statut', 'terminee')->count() }}</div>
                        <div class="label">Terminées</div>
                    </div>
                    <i class="bi bi-check-circle-fill icon" style="color: #6C757D;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Urgence Affectée (si intervention active) -->
    @php
        $activeAlerte = $alertes->filter(fn($a) => in_array($a->statut, ['recue', 'en_route', 'arrivee']))->first();
    @endphp

    @if($activeAlerte)
        <div class="card mb-4 border-0 shadow-sm banner-urgence">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <span class="badge bg-danger text-uppercase px-3 py-2 rounded-pill mb-2">
                            <i class="bi bi-bell-fill me-1"></i> Urgence Affectée En Cours
                        </span>
                        <h4 class="fw-bold text-dark mb-1">
                            Alerte #{{ $activeAlerte->id }} — {{ $activeAlerte->etudiant->prenom ?? '' }} {{ $activeAlerte->etudiant->nom ?? '' }}
                        </h4>
                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> <strong>Lieu:</strong> {{ $activeAlerte->localisation }}
                        </p>
                        <p class="small text-secondary mb-0">
                            <strong>Description:</strong> {{ $activeAlerte->description_etat }}
                        </p>
                    </div>
                    <div class="d-flex flex-column gap-2 align-items-end">
                        <span class="statut-badge {{ $activeAlerte->statut }} fs-6 px-3 py-2">
                            <span class="pulse-dot
                                @if($activeAlerte->statut == 'recue') blue
                                @elseif($activeAlerte->statut == 'en_route') green
                                @elseif($activeAlerte->statut == 'arrivee') green
                                @else gray @endif">
                            </span>
                            Statut actuel: {{ $activeAlerte->statut_label }}
                        </span>
                        <div class="d-flex gap-2">
                            @if($activeAlerte->statut === 'recue')
                                <form method="POST" action="{{ route('alertes.start', $activeAlerte->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary fw-bold px-3 shadow-sm">
                                        <i class="bi bi-truck me-1"></i> Prendre la route
                                    </button>
                                </form>
                            @elseif($activeAlerte->statut === 'en_route')
                                <form method="POST" action="{{ route('alertes.arrive', $activeAlerte->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-warning text-white fw-bold px-3 shadow-sm">
                                        <i class="bi bi-pin-map-fill me-1"></i> Signaler l'arrivée sur place
                                    </button>
                                </form>
                            @elseif($activeAlerte->statut === 'arrivee')
                                <form method="POST" action="{{ route('alertes.complete', $activeAlerte->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success fw-bold px-3 shadow-sm">
                                        <i class="bi bi-check-circle-fill me-1"></i> Terminer l'intervention
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('alertes.show', $activeAlerte->id) }}" class="btn btn-outline-dark fw-bold px-3">
                                <i class="bi bi-eye-fill me-1"></i> Détails
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Liste des interventions -->
    @if($alertes->count() > 0)
        <div class="row g-4">
            @foreach($alertes as $alerte)
                <div class="col-md-6 col-lg-4">
                    <div class="card-intervention">
                        <div class="card-body">
                            <!-- Entête -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle">
                                        {{ strtoupper(substr($alerte->etudiant->prenom ?? '', 0, 1)) }}{{ strtoupper(substr($alerte->etudiant->nom ?? '', 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">#{{ $alerte->id }}</h6>
                                        <small class="text-muted">{{ $alerte->etudiant->prenom ?? '' }} {{ $alerte->etudiant->nom ?? '' }}</small>
                                    </div>
                                </div>
                                <span class="statut-badge {{ $alerte->statut }}">
                                    <span class="pulse-dot
                                        @if($alerte->statut == 'envoyee') orange
                                        @elseif($alerte->statut == 'recue') blue
                                        @elseif($alerte->statut == 'en_route') green
                                        @elseif($alerte->statut == 'arrivee') green
                                        @elseif($alerte->statut == 'terminee') gray
                                        @else red @endif">
                                    </span>
                                    {{ $alerte->statut_label }}
                                </span>
                            </div>

                            <!-- Urgence -->
                            <div class="mb-3">
                                <span class="urgence-badge {{ $alerte->niveau_urgence }}">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                    {{ $alerte->niveau_urgence_label }}
                                </span>
                            </div>

                            <!-- Description -->
                            <p class="small text-muted mb-2">
                                {{ \Illuminate\Support\Str::limit($alerte->description_etat, 80) }}
                            </p>

                            <!-- Informations -->
                            <div class="info-row">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>{{ \Illuminate\Support\Str::limit($alerte->localisation, 30) }}</span>
                            </div>
                            <div class="info-row">
                                <i class="bi bi-person-fill"></i>
                                <span>{{ $alerte->etudiant->prenom ?? '' }} {{ $alerte->etudiant->nom ?? '' }}</span>
                            </div>
                            <div class="info-row">
                                <i class="bi bi-clock-fill"></i>
                                <span>{{ $alerte->date_heure->diffForHumans() }}</span>
                            </div>
                            @if($alerte->ambulance)
                                <div class="info-row">
                                    <i class="bi bi-truck"></i>
                                    <span>{{ $alerte->ambulance->immatriculation }}</span>
                                </div>
                            @endif

                            <!-- Actions -->
                            <div class="d-flex flex-column gap-2 mt-3">
                                @if($alerte->statut === 'recue')
                                    <form method="POST" action="{{ route('alertes.start', $alerte->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold">
                                            <i class="bi bi-truck me-1"></i> Prendre la route
                                        </button>
                                    </form>
                                @elseif($alerte->statut === 'en_route')
                                    <form method="POST" action="{{ route('alertes.arrive', $alerte->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-warning text-white btn-sm w-100 fw-bold">
                                            <i class="bi bi-pin-map-fill me-1"></i> Arrivé sur place
                                        </button>
                                    </form>
                                @elseif($alerte->statut === 'arrivee')
                                    <form method="POST" action="{{ route('alertes.complete', $alerte->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Terminer l'intervention
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('alertes.show', $alerte->id) }}" class="btn-primary-custom text-center">
                                    <i class="bi bi-eye-fill me-1"></i> Voir les détails
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="bi bi-check-circle-fill" style="font-size: 4rem; color: #94A3B8; opacity: 0.25;"></i>
            </div>
            <h5 class="text-muted">Aucune intervention trouvée</h5>
            <p class="text-muted small">Vous n'avez pas encore pris en charge d'intervention.</p>
        </div>
    @endif
</div>
@endsection
