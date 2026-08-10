<!-- resources/views/alertes/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Alertes')

@section('content')
<style>
    :root {
        --primary: #DC2626;
        --primary-dark: #B91C1C;
        --primary-light: #EF4444;
        --success: #059669;
        --warning: #D97706;
        --info: #0284C7;
        --dark: #1E293B;
        --gray: #64748B;
        --light: #F1F5F9;
        --radius: 20px;
        --radius-sm: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #FEF2F2 0%, #F8FAFC 50%, #F0F9FF 100%);
        min-height: 100vh;
    }

    .page-header {
        background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
        border-radius: var(--radius);
        padding: 32px 40px;
        color: white;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(220, 38, 38, 0.3);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .page-header h2 {
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
    }

    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }

    .stat-card-mini {
        background: white;
        border-radius: var(--radius-sm);
        padding: 20px 24px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: var(--transition);
        border-left: 4px solid var(--primary);
        position: relative;
        overflow: hidden;
    }

    .stat-card-mini::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.05) 0%, transparent 100%);
        opacity: 0;
        transition: var(--transition);
    }

    .stat-card-mini:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }

    .stat-card-mini:hover::before {
        opacity: 1;
    }

    .stat-card-mini .number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .stat-card-mini .label {
        color: var(--gray);
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-card-mini .icon {
        font-size: 2.5rem;
        color: var(--primary);
        opacity: 0.15;
        position: absolute;
        right: 16px;
        top: 16px;
    }

    .btn-primary-custom {
        background: linear-gradient(135deg, #DC2626, #B91C1C);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        color: white;
    }

    .card-modern {
        background: white;
        border: none;
        border-radius: var(--radius);
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: var(--transition);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .card-modern:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .card-modern .card-header {
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        border-bottom: 1px solid rgba(0,0,0,0.08);
        padding: 20px 28px;
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .card-modern .card-body {
        padding: 0;
    }

    .fade-in-up {
        animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .badge-status {
        padding: 6px 16px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
    }

    .badge-envoyee { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #92400E; }
    .badge-recue { background: #DBEAFE; color: #1E40AF; }
    .badge-en_route { background: #D1FAE5; color: #065F46; }
    .badge-arrivee { background: #A7F3D0; color: #065F46; }
    .badge-terminee { background: #E5E7EB; color: #374151; }
    .badge-annulee { background: #FEE2E2; color: #991B1B; }

    .table-hover tbody tr:hover {
        background-color: #FFF5F5 !important;
        transition: all 0.2s ease;
    }

    .btn-outline-primary {
        border-color: #FF3B30;
        color: #FF3B30;
        transition: all 0.2s ease;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: transparent;
        border: 2px solid #FF3B30;
        text-decoration: none;
    }

    .btn-outline-primary:hover {
        background: #FF3B30;
        color: white;
        border-color: #FF3B30;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(255, 59, 48, 0.25);
    }

    .filter-select {
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        padding: 10px 16px;
        width: 100%;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        background: white;
    }

    .filter-select:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.1);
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
        .table thead th {
            font-size: 0.65rem;
            padding: 8px 10px;
        }
        .table tbody td {
            padding: 8px 10px;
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
                <i class="bi bi-exclamation-triangle-fill me-2" style="color: #FF3B30;"></i>Gestion des Alertes
            </h2>
            <p class="text-muted">Liste complète des alertes d'urgence</p>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card-mini">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number">{{ $stats['total'] ?? 0 }}</div>
                        <div class="label">Total alertes</div>
                    </div>
                    <i class="bi bi-exclamation-triangle-fill icon"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #F59E0B;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #F59E0B;">{{ $stats['en_cours'] ?? 0 }}</div>
                        <div class="label">En cours</div>
                    </div>
                    <i class="bi bi-arrow-repeat icon" style="color: #F59E0B;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #10B981;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #10B981;">{{ $stats['terminees'] ?? 0 }}</div>
                        <div class="label">Terminées</div>
                    </div>
                    <i class="bi bi-check-circle-fill icon" style="color: #10B981;"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-mini" style="border-left-color: #EF4444;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #EF4444;">{{ $stats['annulees'] ?? 0 }}</div>
                        <div class="label">Annulées</div>
                    </div>
                    <i class="bi bi-x-circle-fill icon" style="color: #EF4444;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card-modern mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('alertes.index') }}" class="row g-2">
                <div class="col-md-3">
                    <select name="statut" class="filter-select">
                        <option value="">Tous les statuts</option>
                        <option value="envoyee" {{ request('statut') == 'envoyee' ? 'selected' : '' }}>Envoyée</option>
                        <option value="recue" {{ request('statut') == 'recue' ? 'selected' : '' }}>Reçue</option>
                        <option value="en_route" {{ request('statut') == 'en_route' ? 'selected' : '' }}>En route</option>
                        <option value="arrivee" {{ request('statut') == 'arrivee' ? 'selected' : '' }}>Arrivée</option>
                        <option value="terminee" {{ request('statut') == 'terminee' ? 'selected' : '' }}>Terminée</option>
                        <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="niveau_urgence" class="filter-select">
                        <option value="">Tous les niveaux</option>
                        <option value="normale" {{ request('niveau_urgence') == 'normale' ? 'selected' : '' }}>Normale</option>
                        <option value="elevee" {{ request('niveau_urgence') == 'elevee' ? 'selected' : '' }}>Élevée</option>
                        <option value="critique" {{ request('niveau_urgence') == 'critique' ? 'selected' : '' }}>Critique</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date_debut" class="filter-select" value="{{ request('date_debut') }}" placeholder="Date début">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <input type="date" name="date_fin" class="filter-select" value="{{ request('date_fin') }}" placeholder="Date fin">
                        <button type="submit" class="btn-primary-custom" style="padding: 10px 20px;">
                            <i class="bi bi-funnel-fill"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des alertes -->
    <div class="card-modern">
        <div class="card-header">
            <span>
                <i class="bi bi-list-ul me-2" style="color: #FF3B30;"></i>
                Alertes
                <span class="badge bg-light text-dark ms-2">{{ $alertes->total() }}</span>
            </span>
            <div class="d-flex gap-2">
                @if(auth()->user()->isAdmin() || auth()->user()->isEtudiant())
                <a href="{{ route('alertes.create') }}" class="btn btn-sm" style="background: #FF3B30; color: white; border: none; border-radius: 8px; padding: 6px 14px; display: inline-flex; align-items: center; gap: 4px; text-decoration: none;">
                    <i class="bi bi-plus-lg me-1"></i> Nouvelle alerte
                </a>
                @endif
                <span class="text-muted small d-flex align-items-center">
                    <i class="bi bi-printer-fill me-1"></i> Export
                </span>
            </div>
        </div>
        <div class="card-body p-0">
            @if($alertes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="min-width: 800px;">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="min-width: 160px;">Étudiant</th>
                                <th style="min-width: 180px;">Description</th>
                                <th style="min-width: 120px;">Statut</th>
                                <th style="min-width: 100px;">Urgence</th>
                                <th style="min-width: 130px;">Date</th>
                                <th style="width: 100px;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alertes as $alerte)
                                <tr class="border-bottom">
                                    <td class="text-center text-muted fw-bold">#{{ $alerte->id }}</td>
                                    <td>
                                        <div>
                                            <div class="fw-bold">{{ $alerte->etudiant->prenom ?? '' }} {{ $alerte->etudiant->nom ?? '' }}</div>
                                            <small class="text-muted">{{ $alerte->etudiant->code_permanent ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;">
                                            {{ \Illuminate\Support\Str::limit($alerte->description_etat, 50) }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-status badge-{{ $alerte->statut }}">
                                            {{ $alerte->statut_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $alerte->niveau_urgence == 'critique' ? 'danger' : ($alerte->niveau_urgence == 'elevee' ? 'warning' : 'secondary') }}">
                                            {{ $alerte->niveau_urgence_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div>{{ $alerte->date_heure->format('d/m/Y') }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $alerte->date_heure->format('H:i') }}</div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('alertes.show', $alerte->id) }}"
                                           class="btn-outline-primary"
                                           title="Voir">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>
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
                        Affichage de <strong>{{ $alertes->firstItem() ?? 0 }}</strong>
                        à <strong>{{ $alertes->lastItem() ?? 0 }}</strong>
                        sur <strong>{{ $alertes->total() }}</strong> alertes
                        <span class="mx-1">|</span>
                        Page <strong>{{ $alertes->currentPage() }}</strong> / <strong>{{ $alertes->lastPage() }}</strong>
                    </div>
                    <div>
                        {{ $alertes->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-inbox-fill" style="font-size: 4rem; color: #94A3B8; opacity: 0.25;"></i>
                    </div>
                    <h5 class="text-muted">Aucune alerte trouvée</h5>
                    <p class="text-muted small">Aucune alerte enregistrée pour le moment</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
