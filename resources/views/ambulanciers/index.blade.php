<!-- resources/views/ambulanciers/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Ambulanciers')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
    }

    .btn-primary-custom {
        background: var(--primary);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 59, 48, 0.3);
        color: white;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .card-modern .card-body {
        padding: 0;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 4px;
        width: 100%;
    }

    .table-modern thead th {
        border: none;
        background: #F8FAFC;
        padding: 12px 16px;
        font-weight: 600;
        font-size: 0.75rem;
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
        padding: 12px 16px;
        border: none;
        vertical-align: middle;
    }

    .btn-sm-action {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        text-decoration: none;
        width: 34px;
        height: 34px;
    }

    .btn-sm-action.primary {
        background: #EFF6FF;
        color: #3B82F6;
    }

    .btn-sm-action.primary:hover {
        background: #3B82F6;
        color: white;
        transform: scale(1.05);
    }

    .btn-sm-action.success {
        background: #D1FAE5;
        color: #065F46;
    }

    .btn-sm-action.success:hover {
        background: #10B981;
        color: white;
        transform: scale(1.05);
    }

    .btn-sm-action.danger {
        background: #FEF2F2;
        color: #EF4444;
    }

    .btn-sm-action.danger:hover {
        background: #EF4444;
        color: white;
        transform: scale(1.05);
    }

    .btn-sm-action.warning {
        background: #FEF3C7;
        color: #92400E;
    }

    .btn-sm-action.warning:hover {
        background: #F59E0B;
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

    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .badge-status {
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.7rem;
    }

    .badge-status.active { background: #D1FAE5; color: #065F46; }
    .badge-status.inactive { background: #FEE2E2; color: #991B1B; }

    @media (max-width: 768px) {
        .table-modern {
            font-size: 0.85rem;
        }
        .table-modern tbody td {
            padding: 8px 12px;
        }
        .btn-sm-action {
            width: 30px;
            height: 30px;
            padding: 4px;
            font-size: 0.65rem;
        }
        .card-modern .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-heart me-2" style="color: #FF3B30;"></i>Gestion des Ambulanciers
            </h2>
            <p class="text-muted">Liste des chauffeurs d'ambulance</p>
        </div>
        <a href="{{ route('ambulanciers.create') }}" class="btn-primary-custom">
            <i class="bi bi-person-plus-fill me-1"></i> Ajouter un ambulancier
        </a>
    </div>

    <!-- Liste -->
    <div class="card-modern">
        <div class="card-header">
            <span>
                <i class="bi bi-list-ul me-2" style="color: #FF3B30;"></i>
                Ambulanciers
                <span class="badge bg-light text-dark ms-2">{{ $ambulanciers->total() }}</span>
            </span>
            <span class="text-muted small">
                <i class="bi bi-printer-fill me-1"></i> Export
            </span>
        </div>
        <div class="card-body p-0">
            @if($ambulanciers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="min-width: 180px;">Nom</th>
                                <th style="min-width: 200px;">Email</th>
                                <th style="min-width: 130px;">Téléphone</th>
                                <th style="min-width: 100px;">Statut</th>
                                <th style="width: 200px;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ambulanciers as $ambulancier)
                                <tr>
                                    <td><strong>{{ $ambulanciers->firstItem() + $loop->index }}</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle">
                                                {{ strtoupper(substr($ambulancier->name, 0, 2)) }}
                                            </div>
                                            {{ $ambulancier->name }}
                                        </div>
                                    </td>
                                    <td>{{ $ambulancier->email }}</td>
                                    <td>{{ $ambulancier->telephone ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge-status {{ $ambulancier->is_active ? 'active' : 'inactive' }}">
                                            <i class="bi bi-{{ $ambulancier->is_active ? 'check-circle-fill' : 'x-circle-fill' }} me-1"></i>
                                            {{ $ambulancier->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                                            <!-- Voir -->
                                            <a href="{{ route('ambulanciers.show', $ambulancier->id) }}"
                                               class="btn-sm-action primary"
                                               title="Voir les détails">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>

                                            <!-- Modifier -->
                                            <a href="{{ route('ambulanciers.edit', $ambulancier->id) }}"
                                               class="btn-sm-action primary"
                                               title="Modifier">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>

                                            <!-- Activer/Désactiver -->
                                            <form method="POST" action="{{ route('ambulanciers.toggle', $ambulancier->id) }}"
                                                  style="display: inline-block;">
                                                @csrf
                                                <button type="submit"
                                                        class="btn-sm-action {{ $ambulancier->is_active ? 'warning' : 'success' }}"
                                                        title="{{ $ambulancier->is_active ? 'Désactiver' : 'Activer' }}">
                                                    <i class="bi bi-{{ $ambulancier->is_active ? 'pause-circle-fill' : 'play-circle-fill' }}"></i>
                                                </button>
                                            </form>

                                            <!-- Supprimer -->
                                            <form method="POST" action="{{ route('ambulanciers.destroy', $ambulancier->id) }}"
                                                  style="display: inline-block;"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet ambulancier ? Cette action est irréversible.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn-sm-action danger"
                                                        title="Supprimer">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination avec informations -->
                <div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top bg-light">
                    <div class="text-muted small">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Affichage de <strong>{{ $ambulanciers->firstItem() ?? 0 }}</strong>
                        à <strong>{{ $ambulanciers->lastItem() ?? 0 }}</strong>
                        sur <strong>{{ $ambulanciers->total() }}</strong> ambulanciers
                        <span class="mx-1">|</span>
                        Page <strong>{{ $ambulanciers->currentPage() }}</strong> / <strong>{{ $ambulanciers->lastPage() }}</strong>
                    </div>
                    <div>
                        {{ $ambulanciers->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-person-heart" style="font-size: 4rem; color: #94A3B8; opacity: 0.25;"></i>
                    </div>
                    <h5 class="text-muted">Aucun ambulancier trouvé</h5>
                    <p class="text-muted small">Commencez par ajouter votre premier ambulancier</p>
                    <a href="{{ route('ambulanciers.create') }}" class="btn btn-primary mt-2" style="background: #FF3B30; border: none; border-radius: 10px;">
                        <i class="bi bi-person-plus-fill me-1"></i> Ajouter un ambulancier
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
