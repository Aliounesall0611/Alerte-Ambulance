<!-- resources/views/ambulanciers/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails Ambulancier')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
    }

    .card-modern {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card-modern .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        padding: 16px 24px;
        font-weight: 600;
    }

    .card-modern .card-body {
        padding: 24px;
    }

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

    .avatar-large {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF3B30, #D63031);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 2.5rem;
        margin: 0 auto 16px;
        box-shadow: 0 8px 25px rgba(255, 59, 48, 0.25);
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .info-row {
            flex-direction: column;
            gap: 4px;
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
                <i class="fas fa-user-nurse me-2" style="color: #FF3B30;"></i>
                Détails de l'ambulancier
            </h2>
            <p class="text-muted">{{ $ambulancier->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ambulanciers.edit', $ambulancier->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Modifier
            </a>
            <a href="{{ route('ambulanciers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Retour
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profil -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-body text-center">
                    <div class="avatar-large">
                        {{ strtoupper(substr($ambulancier->name, 0, 2)) }}
                    </div>
                    <h4 class="mb-1">{{ $ambulancier->name }}</h4>
                    <p class="text-muted">
                        <span class="badge bg-{{ $ambulancier->is_active ? 'success' : 'danger' }}">
                            {{ $ambulancier->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </p>
                    <hr>
                    <div class="text-start">
                        <div class="info-row">
                            <span class="label"><i class="fas fa-envelope me-2"></i>Email</span>
                            <span class="value">{{ $ambulancier->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="fas fa-phone me-2"></i>Téléphone</span>
                            <span class="value">{{ $ambulancier->telephone ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="fas fa-calendar-alt me-2"></i>Inscription</span>
                            <span class="value">{{ $ambulancier->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="fas fa-clock me-2"></i>Dernière connexion</span>
                            <span class="value">{{ $ambulancier->last_login_at ? $ambulancier->last_login_at->diffForHumans() : 'Jamais' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ambulances assignées -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header">
                    <i class="fas fa-truck-medical me-2" style="color: #FF3B30;"></i>
                    Ambulances assignées
                    <span class="badge bg-light text-dark ms-2">{{ $ambulancier->ambulances->count() }}</span>
                </div>
                <div class="card-body">
                    @if($ambulancier->ambulances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Immatriculation</th>
                                        <th>Marque / Modèle</th>
                                        <th>Statut</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ambulancier->ambulances as $ambulance)
                                        <tr>
                                            <td><strong>{{ $ambulance->immatriculation }}</strong></td>
                                            <td>{{ $ambulance->marque }} {{ $ambulance->modele }}</td>
                                            <td>
                                                <span class="badge bg-{{ $ambulance->statut == 'disponible' ? 'success' : ($ambulance->statut == 'en_service' ? 'warning' : 'secondary') }}">
                                                    {{ $ambulance->statut_label }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('ambulances.show', $ambulance->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-truck-medical fa-3x text-muted opacity-25 mb-3 d-block"></i>
                            <p class="text-muted">Aucune ambulance assignée à cet ambulancier</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
