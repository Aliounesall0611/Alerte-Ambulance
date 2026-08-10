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

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        align-items: center;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row .label {
        color: #94A3B8;
        font-weight: 500;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-row .label i {
        color: var(--primary);
        width: 18px;
        text-align: center;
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
        transition: all 0.3s ease;
    }

    .avatar-large:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 35px rgba(255, 59, 48, 0.35);
    }

    .badge-status {
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-status.active { background: #D1FAE5; color: #065F46; }
    .badge-status.inactive { background: #FEE2E2; color: #991B1B; }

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

    .btn-sm-outline-primary {
        border: 2px solid #FF3B30;
        color: #FF3B30;
        background: transparent;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }

    .btn-sm-outline-primary:hover {
        background: #FF3B30;
        color: white;
        transform: scale(1.05);
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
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
        .info-row {
            flex-direction: column;
            align-items: flex-start;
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
        .avatar-large {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-heart me-2" style="color: #FF3B30;"></i>
                Détails de l'ambulancier
            </h2>
            <p class="text-muted">{{ $ambulancier->name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ambulanciers.edit', $ambulancier->id) }}" class="btn-warning-custom">
                <i class="bi bi-pencil-fill me-1"></i> Modifier
            </a>
            <a href="{{ route('ambulanciers.index') }}" class="btn-outline-secondary-custom">
                <i class="bi bi-arrow-left me-1"></i> Retour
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
                        <span class="badge-status {{ $ambulancier->is_active ? 'active' : 'inactive' }}">
                            <i class="bi bi-{{ $ambulancier->is_active ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                            {{ $ambulancier->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </p>
                    <hr>
                    <div class="text-start">
                        <div class="info-row">
                            <span class="label"><i class="bi bi-envelope-fill"></i>Email</span>
                            <span class="value">{{ $ambulancier->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="bi bi-telephone-fill"></i>Téléphone</span>
                            <span class="value">{{ $ambulancier->telephone ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="bi bi-calendar3-fill"></i>Inscription</span>
                            <span class="value">{{ $ambulancier->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label"><i class="bi bi-clock-fill"></i>Dernière connexion</span>
                            <span class="value">{{ $ambulancier->last_login_at ? $ambulancier->last_login_at->diffForHumans() : 'Jamais' }}</span>
                        </div>
                        @if($ambulancier->adresse)
                        <div class="info-row">
                            <span class="label"><i class="bi bi-house-fill"></i>Adresse</span>
                            <span class="value">{{ $ambulancier->adresse }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Ambulances assignées -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-truck"></i>
                    Ambulances assignées
                    <span class="badge bg-light text-dark ms-2">{{ $ambulancier->ambulances->count() }}</span>
                </div>
                <div class="card-body">
                    @if($ambulancier->ambulances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-modern">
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
                                                    {{ $ambulance->statut_label ?? $ambulance->statut }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('ambulances.show', $ambulance->id) }}" class="btn-sm-outline-primary">
                                                    <i class="bi bi-eye-fill"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-truck" style="font-size: 3rem; color: #94A3B8; opacity: 0.25; display: block; margin-bottom: 12px;"></i>
                            <p class="text-muted">Aucune ambulance assignée à cet ambulancier</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
