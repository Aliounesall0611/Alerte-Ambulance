<!-- resources/views/ambulances/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails de l\'ambulance')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
    }

    .card-modern {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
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

    .card-modern .card-header i {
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

    .badge-statut {
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .badge-statut.disponible { background: #D1FAE5; color: #065F46; }
    .badge-statut.en_service { background: #FEF3C7; color: #92400E; }
    .badge-statut.hors_service { background: #FEE2E2; color: #991B1B; }
    .badge-statut.en_maintenance { background: #E5E7EB; color: #374151; }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row .label {
        color: #94A3B8;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .info-row .value {
        font-weight: 600;
        font-size: 0.95rem;
        color: #1E293B;
    }

    .equipement-tag {
        background: #F1F5F9;
        color: #475569;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        margin: 2px;
    }

    .btn-warning-custom {
        background: #F59E0B;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-warning-custom:hover {
        background: #D97706;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        color: white;
    }

    .btn-outline-secondary-custom {
        background: transparent;
        color: #64748B;
        border: 2px solid #E2E8F0;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-outline-secondary-custom:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
        color: #1E293B;
    }

    .list-group-item {
        padding: 12px 0;
        border: none;
        border-bottom: 1px solid #f1f5f9;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    @media (max-width: 768px) {
        .info-row {
            flex-direction: column;
            gap: 4px;
        }
        .card-modern .card-body {
            padding: 16px;
        }
        .d-flex.gap-2 {
            flex-wrap: wrap;
        }
        .btn-warning-custom, .btn-outline-secondary-custom {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-truck me-2" style="color: #FF3B30;"></i>Détails de l'ambulance
            </h2>
            <p class="text-muted">{{ $ambulance->immatriculation }} - {{ $ambulance->marque }} {{ $ambulance->modele }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ambulances.edit', $ambulance->id) }}" class="btn-warning-custom">
                <i class="bi bi-pencil-fill me-1"></i> Modifier
            </a>
            <a href="{{ route('ambulances.index') }}" class="btn-outline-secondary-custom">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-info-circle-fill"></i>
                    Informations du véhicule
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-row">
                                <span class="label">Immatriculation</span>
                                <span class="value">{{ $ambulance->immatriculation }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Marque</span>
                                <span class="value">{{ $ambulance->marque }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Modèle</span>
                                <span class="value">{{ $ambulance->modele }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-row">
                                <span class="label">Statut</span>
                                <span class="badge-statut {{ $ambulance->statut }}">
                                    {{ $ambulance->statut_label ?? $ambulance->statut }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="label">Année de fabrication</span>
                                <span class="value">{{ $ambulance->annee_fabrication ?? 'N/A' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="label">Capacité</span>
                                <span class="value">{{ $ambulance->capacite ?? 'N/A' }} places</span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-row">
                                <span class="label">Kilométrage</span>
                                <span class="value">{{ number_format($ambulance->kilometrage ?? 0, 0, ',', ' ') }} km</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-row">
                                <span class="label">Chauffeur</span>
                                <span class="value">
                                    @if($ambulance->chauffeur)
                                        {{ $ambulance->chauffeur->name }}
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Équipements -->
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-tools"></i>
                    Équipements
                </div>
                <div class="card-body">
                    @php
                        $equipements = is_array($ambulance->equipements) ? $ambulance->equipements : json_decode($ambulance->equipements, true) ?? [];
                    @endphp
                    @if(count($equipements) > 0)
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($equipements as $equipement)
                                <span class="equipement-tag">
                                    <i class="bi bi-check-circle-fill text-success me-1" style="font-size: 0.7rem;"></i>
                                    {{ ucfirst(str_replace('_', ' ', $equipement)) }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-2">Aucun équipement enregistré</p>
                    @endif
                </div>
            </div>

            <!-- Interventions -->
            <div class="card-modern mt-4">
                <div class="card-header">
                    <i class="bi bi-clock-history"></i>
                    Dernières interventions
                </div>
                <div class="card-body">
                    @if($ambulance->alertes->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($ambulance->alertes as $alerte)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted">#{{ $alerte->id }}</small>
                                            <div class="small">{{ \Illuminate\Support\Str::limit($alerte->description_etat, 30) }}</div>
                                        </div>
                                        <span class="badge bg-{{ $alerte->statut == 'terminee' ? 'success' : ($alerte->statut == 'annulee' ? 'danger' : 'warning') }}">
                                            {{ $alerte->statut_label ?? $alerte->statut }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center py-2">Aucune intervention</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
