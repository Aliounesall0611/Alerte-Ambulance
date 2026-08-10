<!-- resources/views/etudiants/index.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Étudiants')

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

    .search-box {
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        padding: 10px 16px;
        width: 100%;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .search-box:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.1);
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

    /* ===== AMÉLIORATIONS TABLE ===== */
    .badge {
        font-weight: 600;
        border-radius: 8px;
    }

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

    .avatar-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        color: white;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(255, 59, 48, 0.2);
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #F8FAFC;
        color: #64748B;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 14px 16px;
        border-bottom: 2px solid #E2E8F0;
    }

    .table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:last-child {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: #FFF5F5;
    }

    /* Pagination personnalisée */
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

    .pagination .page-item.disabled .page-link {
        color: #94A3B8;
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
            padding: 10px 12px;
        }
        .table tbody td {
            padding: 10px 12px;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            font-size: 0.8rem;
        }
        .btn-outline-primary,
        .btn-outline-warning,
        .btn-outline-danger {
            width: 30px;
            height: 30px;
            font-size: 0.75rem;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-people-fill me-2" style="color: #FF3B30;"></i>Gestion des Étudiants
            </h2>
            <p class="text-muted">Liste complète des étudiants inscrits</p>
        </div>
        <div>
            <a href="{{ route('etudiants.create') }}" class="btn-primary-custom">
                <i class="bi bi-person-plus-fill me-1"></i> Ajouter un étudiant
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card-mini">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number">{{ $stats['total'] ?? 0 }}</div>
                        <div class="label">Total étudiants</div>
                    </div>
                    <i class="bi bi-person-graduate icon"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card-mini" style="border-left-color: #3B82F6;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #3B82F6;">{{ $stats['par_classe']->count() }}</div>
                        <div class="label">Classes différentes</div>
                    </div>
                    <i class="bi bi-building-fill icon" style="color: #3B82F6;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card-mini" style="border-left-color: #10B981;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #10B981;">{{ $stats['par_filiere']->count() }}</div>
                        <div class="label">Filières différentes</div>
                    </div>
                    <i class="bi bi-book-fill icon" style="color: #10B981;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card-mini" style="border-left-color: #F59E0B;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="number" style="color: #F59E0B;">{{ $etudiants->total() }}</div>
                        <div class="label">Affichés</div>
                    </div>
                    <i class="bi bi-list-ul icon" style="color: #F59E0B;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres et Recherche -->
    <div class="card-modern mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('etudiants.index') }}">
                <div class="row g-2 align-items-end">
                    <!-- Recherche -->
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-2" style="border-color: #E2E8F0; border-radius: 10px 0 0 10px;">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-2"
                                   placeholder="Rechercher par nom, prénom, code..."
                                   value="{{ request('search') }}"
                                   style="border-color: #E2E8F0; border-radius: 0 10px 10px 0; padding: 10px 16px; font-size: 0.95rem; height: 100%;">
                        </div>
                    </div>

                    <!-- Classe -->
                    <div class="col-6 col-md-3">
                        <select name="classe" class="form-select border-2" style="border-color: #E2E8F0; border-radius: 10px; padding: 10px 16px; font-size: 0.95rem; height: 100%;">
                            <option value="">Toutes les classes</option>
                            @foreach(['L1', 'L2', 'L3', 'M1', 'M2'] as $classe)
                                <option value="{{ $classe }}" {{ request('classe') == $classe ? 'selected' : '' }}>
                                    {{ $classe }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filière -->
                    <div class="col-6 col-md-3">
                        <select name="filiere" class="form-select border-2" style="border-color: #E2E8F0; border-radius: 10px; padding: 10px 16px; font-size: 0.95rem; height: 100%;">
                            <option value="">Toutes les filières</option>
                            @foreach(['Informatique', 'Mathématiques', 'Physique', 'Chimie', 'Biologie'] as $filiere)
                                <option value="{{ $filiere }}" {{ request('filiere') == $filiere ? 'selected' : '' }}>
                                    {{ $filiere }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bouton Filtrer -->
                    <div class="col-12 col-md-1">
                        <button type="submit" class="btn-primary-custom w-100" style="padding: 10px; border-radius: 10px; height: 100%; min-height: 46px;">
                            <i class="bi bi-funnel-fill"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des étudiants -->
    <div class="card-modern">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-people-fill me-2" style="color: #FF3B30;"></i>
                Liste des étudiants
                <span class="badge bg-light text-dark ms-2">{{ $etudiants->total() }}</span>
            </span>
            <span class="text-muted small">
                <i class="bi bi-printer-fill me-1"></i> Export
            </span>
        </div>
        <div class="card-body p-0">
            @if($etudiants->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th style="min-width: 220px;">Étudiant</th>
                                <th style="min-width: 120px;">Code</th>
                                <th style="min-width: 100px;">Classe</th>
                                <th style="min-width: 140px;">Filière</th>
                                <th style="min-width: 130px;">Contact</th>
                                <th style="min-width: 100px;">Inscription</th>
                                <th style="width: 120px;" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($etudiants as $etudiant)
                                <tr class="border-bottom">
                                    <td class="text-center text-muted fw-bold">{{ $etudiants->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-circle" style="background: linear-gradient(135deg, #FF3B30, #D63031);">
                                                {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $etudiant->prenom }} {{ $etudiant->nom }}</div>
                                                <div class="text-muted small">
                                                    <i class="bi bi-envelope-fill me-1" style="font-size: 10px;"></i>
                                                    {{ $etudiant->user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark px-3 py-2" style="font-weight: 600; font-size: 0.8rem; border: 1px solid #e2e8f0;">
                                            {{ $etudiant->code_permanent }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($etudiant->classe)
                                            <span class="badge" style="background: #FF3B30; color: white; font-weight: 600; padding: 6px 14px;">
                                                {{ $etudiant->classe }}
                                            </span>
                                        @else
                                            <span class="text-muted small">Non défini</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($etudiant->filiere)
                                            <span class="badge" style="background: #E2E8F0; color: #1E293B; font-weight: 500; padding: 6px 14px;">
                                                {{ $etudiant->filiere }}
                                            </span>
                                        @else
                                            <span class="text-muted small">Non défini</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($etudiant->telephone)
                                            <div>
                                                <i class="bi bi-telephone-fill text-muted me-1" style="font-size: 11px;"></i>
                                                <span>{{ $etudiant->telephone }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted small">
                                                <i class="bi bi-telephone-fill text-muted me-1" style="font-size: 11px;"></i>
                                                Non renseigné
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div class="text-dark">{{ $etudiant->created_at->format('d/m/Y') }}</div>
                                            <div class="text-muted" style="font-size: 0.7rem;">{{ $etudiant->created_at->format('H:i') }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 justify-content-center">
                                            <!-- Voir -->
                                            <a href="{{ route('etudiants.show', $etudiant->id) }}"
                                               class="btn btn-sm btn-outline-primary rounded-3"
                                               style="border-color: #FF3B30; color: #FF3B30;"
                                               onmouseover="this.style.background='#FF3B30'; this.style.color='white';"
                                               onmouseout="this.style.background='transparent'; this.style.color='#FF3B30';"
                                               title="Voir">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            <!-- Modifier -->
                                            <a href="{{ route('etudiants.edit', $etudiant->id) }}"
                                               class="btn btn-sm btn-outline-warning rounded-3"
                                               title="Modifier">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <!-- Supprimer - Formulaire -->
                                            <form method="POST" action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                                  style="display: inline-block;"
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-3"
                                                        title="Supprimer"
                                                        style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;">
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
                        Affichage de
                        <strong>{{ $etudiants->firstItem() ?? 0 }}</strong>
                        à <strong>{{ $etudiants->lastItem() ?? 0 }}</strong>
                        sur <strong>{{ $etudiants->total() }}</strong> étudiants
                        <span class="mx-1">|</span>
                        Page <strong>{{ $etudiants->currentPage() }}</strong> / <strong>{{ $etudiants->lastPage() }}</strong>
                    </div>
                    <div>
                        {{ $etudiants->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-people-fill" style="font-size: 4rem; color: #94A3B8; opacity: 0.25;"></i>
                    </div>
                    <h5 class="text-muted">Aucun étudiant trouvé</h5>
                    <p class="text-muted small">Commencez par ajouter votre premier étudiant</p>
                    <a href="{{ route('etudiants.create') }}" class="btn btn-primary mt-2" style="background: #FF3B30; border: none; border-radius: 10px;">
                        <i class="bi bi-person-plus-fill me-1"></i> Ajouter un étudiant
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function deleteEtudiant(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')) {
        $.ajax({
            url: `/api/etudiants/${id}`,
            method: 'DELETE',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token'),
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function() {
                showToast('Étudiant supprimé avec succès', 'success');
                location.reload();
            },
            error: function() {
                showToast('Erreur lors de la suppression', 'danger');
            }
        });
    }
}
</script>
@endpush
@endsection
