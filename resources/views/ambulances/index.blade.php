<!-- resources/views/ambulances/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Ambulances')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
    }

    .stat-card-mini {
        background: white;
        border-radius: 12px;
        padding: 16px 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary);
    }

    .stat-card-mini:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .stat-card-mini .number {
        font-size: 1.8rem;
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

    .card-modern:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .card-modern .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        padding: 16px 24px;
        font-weight: 600;
    }

    .card-modern .card-body {
        padding: 0;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .badge-statut {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-statut.disponible { background: #D1FAE5; color: #065F46; }
    .badge-statut.en_service { background: #FEF3C7; color: #92400E; }
    .badge-statut.hors_service { background: #FEE2E2; color: #991B1B; }
    .badge-statut.en_maintenance { background: #E5E7EB; color: #374151; }

    .btn-outline-primary {
        border-color: #FF3B30;
        color: #FF3B30;
        transition: all 0.2s ease;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-outline-primary:hover {
        background: #FF3B30;
        color: white;
        border-color: #FF3B30;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 59, 48, 0.25);
    }

    .btn-outline-warning {
        border-color: #F59E0B;
        color: #F59E0B;
        transition: all 0.2s ease;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-outline-warning:hover {
        background: #F59E0B;
        color: white;
        border-color: #F59E0B;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
    }

    .btn-outline-danger {
        border-color: #EF4444;
        color: #EF4444;
        transition: all 0.2s ease;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-outline-danger:hover {
        background: #EF4444;
        color: white;
        border-color: #EF4444;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
    }

    .table-hover tbody tr:hover {
        background-color: #FFF5F5 !important;
        transition: all 0.2s ease;
    }

    .pagination .page-item .page-link {
        color: #1E293B;
        border: 1px solid #E2E8F0;
        padding: 8px 14px;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }

    .pagination .page-item .page-link:hover {
        background: #FF3B30;
        color: white;
        border-color: #FF3B30;
    }

    .pagination .page-item.active .page-link {
        background: #FF3B30;
        border-color: #FF3B30;
        color: white;
    }

    @media (max-width: 768px) {
        .stat-card-mini .number {
            font-size: 1.4rem;
        }
        .table-responsive {
            font-size: 0.85rem;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-truck me-2" style="color: #FF3B30;"></i>Gestion des Ambulances
            </h2>
            <p class="text-muted">Liste complète du parc ambulancier</p>
        </div>
        <div>
            <a href="{{ route('ambulances.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg me-1"></i> Ajouter une ambulance
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card-mini">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number">{{ $stats['total'] ?? 0 }}</div>
                        <div class="label">Total ambulances</div>
                    </div>
                    <i class="bi bi-truck icon"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #10B981;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #10B981;">{{ $stats['disponibles'] ?? 0 }}</div>
                        <div class="label">Disponibles</div>
                    </div>
                    <i class="bi bi-check-circle-fill icon" style="color: #10B981;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #F59E0B;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #F59E0B;">{{ $stats['en_service'] ?? 0 }}</div>
                        <div class="label">En service</div>
                    </div>
                    <i class="bi bi-arrow-repeat icon" style="color: #F59E0B;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #EF4444;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #EF4444;">{{ ($stats['hors_service'] ?? 0) + ($stats['maintenance'] ?? 0) }}</div>
                        <div class="label">Indisponibles</div>
                    </div>
                    <i class="bi bi-x-circle-fill icon" style="color: #EF4444;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des ambulances -->
    <div class="card-modern">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-list-ul me-2" style="color: #FF3B30;"></i>
                Liste des ambulances
                <span class="badge bg-light text-dark ms-2">{{ $ambulances->total() }}</span>
            </span>
        </div>
        <div class="card-body p-0">
            @if($ambulances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="min-width: 150px;">Immatriculation</th>
                                <th style="min-width: 180px;">Véhicule</th>
                                <th style="min-width: 120px;">Statut</th>
                                <th style="min-width: 150px;">Chauffeur</th>
                                <th style="min-width: 100px;">Année</th>
                                <th style="width: 120px;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ambulances as $ambulance)
                                <tr class="border-bottom">
                                    <td class="text-center text-muted fw-bold">{{ $ambulances->firstItem() + $loop->index }}</td>
                                    <td>
                                        <span class="fw-bold">{{ $ambulance->immatriculation }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-bold">{{ $ambulance->marque }}</div>
                                            <div class="text-muted small">{{ $ambulance->modele }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-statut {{ $ambulance->statut }}">
                                            {{ $ambulance->statut_label ?? $ambulance->statut }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($ambulance->chauffeur)
                                            <span>{{ $ambulance->chauffeur->name }}</span>
                                        @else
                                            <span class="text-muted small">Non assigné</span>
                                        @endif
                                    </td>
                                    <td>{{ $ambulance->annee_fabrication ?? 'N/A' }}</td>
                                    <td>
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="{{ route('ambulances.show', $ambulance->id) }}"
                                               class="btn btn-sm btn-outline-primary rounded-3"
                                               title="Voir">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            <a href="{{ route('ambulances.edit', $ambulance->id) }}"
                                               class="btn btn-sm btn-outline-warning rounded-3"
                                               title="Modifier">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <form method="POST" action="{{ route('ambulances.destroy', $ambulance->id) }}"
                                                  style="display: inline-block;"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette ambulance ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-3"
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

                <!-- Pagination -->
                <div class="d-flex flex-wrap justify-content-between align-items-center p-3 border-top bg-light">
                    <div class="text-muted small">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Affichage de <strong>{{ $ambulances->firstItem() ?? 0 }}</strong>
                        à <strong>{{ $ambulances->lastItem() ?? 0 }}</strong>
                        sur <strong>{{ $ambulances->total() }}</strong> ambulances
                        <span class="mx-1">|</span>
                        Page <strong>{{ $ambulances->currentPage() }}</strong> / <strong>{{ $ambulances->lastPage() }}</strong>
                    </div>
                    <div>
                        {{ $ambulances->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-truck" style="font-size: 4rem; color: #94A3B8; opacity: 0.25;"></i>
                    </div>
                    <h5 class="text-muted">Aucune ambulance trouvée</h5>
                    <p class="text-muted small">Commencez par ajouter votre première ambulance</p>
                    <a href="{{ route('ambulances.create') }}" class="btn btn-primary mt-2" style="background: #FF3B30; border: none; border-radius: 10px;">
                        <i class="bi bi-plus-lg me-1"></i> Ajouter une ambulance
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
