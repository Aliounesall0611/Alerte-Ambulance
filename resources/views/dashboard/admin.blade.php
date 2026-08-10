<!-- resources/views/dashboard/admin.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de bord - Administration')

@section('content')
<style>
    :root {
        --primary: #DC2626;
        --primary-dark: #B91C1C;
        --primary-light: #EF4444;
        --secondary: #7C3AED;
        --success: #059669;
        --warning: #D97706;
        --info: #0284C7;
        --dark: #1E293B;
        --gray: #64748B;
        --light: #F1F5F9;
        --white: #FFFFFF;
        --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
        --shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        --radius: 20px;
        --radius-sm: 12px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #FEF2F2 0%, #F8FAFC 50%, #F0F9FF 100%);
        min-height: 100vh;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
        border-radius: var(--radius);
        padding: 32px 40px;
        color: white;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .dashboard-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }

    .dashboard-header h2 {
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
    }

    .dashboard-header p {
        opacity: 0.9;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
    }

    .stat-card {
        padding: 28px;
        border-radius: var(--radius);
        color: white;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        cursor: pointer;
        border: none;
        box-shadow: var(--shadow);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 100%);
        opacity: 0;
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: var(--shadow-xl);
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card .stat-icon {
        position: absolute;
        right: 20px;
        top: 20px;
        font-size: 3.5rem;
        opacity: 0.2;
        transition: var(--transition);
    }

    .stat-card:hover .stat-icon {
        opacity: 0.3;
        transform: scale(1.1) rotate(5deg);
    }

    .stat-card .stat-number {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 8px;
    }

    .stat-card .stat-label {
        font-size: 0.9rem;
        opacity: 0.95;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .stat-card .stat-change {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 16px;
        border-radius: 25px;
        font-size: 0.8rem;
        font-weight: 700;
        background: rgba(255,255,255,0.2);
        margin-top: 12px;
        backdrop-filter: blur(10px);
    }

    .stat-card.alert { background: linear-gradient(135deg, #DC2626, #B91C1C); }
    .stat-card.processing { background: linear-gradient(135deg, #F59E0B, #D97706); }
    .stat-card.available { background: linear-gradient(135deg, #059669, #047857); }
    .stat-card.students { background: linear-gradient(135deg, #0284C7, #0369A1); }

    .card-modern {
        background: white;
        border: none;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        transition: var(--transition);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .card-modern:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }

    .card-modern .card-header {
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        border-bottom: 1px solid rgba(0,0,0,0.08);
        padding: 20px 28px;
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-modern .card-header span {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.1rem;
    }

    .card-modern .card-header i {
        color: #DC2626;
        font-size: 1.3rem;
    }

    .card-modern .card-body {
        padding: 28px;
    }

    .btn-outline-primary-custom {
        border: 2px solid #DC2626;
        color: #DC2626;
        background: transparent;
        padding: 8px 20px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 0.9rem;
        transition: var(--transition);
    }

    .btn-outline-primary-custom:hover {
        background: #DC2626;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
    }

    .btn-sm-success {
        background: #059669;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: var(--transition);
    }

    .btn-sm-success:hover {
        background: #047857;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
    }

    .badge-status {
        padding: 6px 16px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .badge-envoyee { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #92400E; }
    .badge-recue { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1E40AF; }
    .badge-en_route { background: linear-gradient(135deg, #D1FAE5, #A7F3D0); color: #065F46; }
    .badge-arrivee { background: linear-gradient(135deg, #A7F3D0, #6EE7B7); color: #065F46; }
    .badge-terminee { background: linear-gradient(135deg, #E5E7EB, #D1D5DB); color: #374151; }
    .badge-annulee { background: linear-gradient(135deg, #FEE2E2, #FECACA); color: #991B1B; }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
        width: 100%;
    }

    .table-modern thead th {
        border: none;
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        padding: 16px 20px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #64748B;
    }

    .table-modern tbody tr {
        background: white;
        border-radius: var(--radius-sm);
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
    }

    .table-modern tbody tr:hover {
        box-shadow: var(--shadow);
        transform: scale(1.01);
        background: linear-gradient(135deg, #FEF2F2 0%, #FFFFFF 100%);
    }

    .table-modern tbody td {
        padding: 16px 20px;
        border: none;
        vertical-align: middle;
    }

    .btn-sm-outline-primary {
        border: 2px solid #DC2626;
        color: #DC2626;
        background: transparent;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        transition: var(--transition);
    }

    .btn-sm-outline-primary:hover {
        background: #DC2626;
        color: white;
        transform: scale(1.05);
    }

    .period-btn {
        border: 2px solid #E2E8F0;
        color: #64748B;
        background: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition);
    }

    .period-btn:hover {
        border-color: #DC2626;
        color: #DC2626;
    }

    .period-btn.active {
        background: #DC2626;
        color: white;
        border-color: #DC2626;
    }

    .fade-in-up {
        animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pulse-animation {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .stat-card .stat-number {
            font-size: 2.2rem;
        }
        .stat-card {
            padding: 24px;
        }
        .dashboard-header {
            padding: 24px 32px;
        }
        .dashboard-header h2 {
            font-size: 1.6rem;
        }
    }

    @media (max-width: 768px) {
        .stat-card .stat-number {
            font-size: 1.8rem;
        }
        .stat-card {
            padding: 20px;
        }
        .stat-card .stat-icon {
            font-size: 2.5rem;
        }
        .card-modern .card-body {
            padding: 20px;
        }
        .card-modern .card-header {
            padding: 16px 20px;
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        .table-modern {
            font-size: 0.85rem;
        }
        .table-modern thead th,
        .table-modern tbody td {
            padding: 12px 16px;
        }
        .dashboard-header {
            padding: 20px 24px;
        }
        .dashboard-header h2 {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 576px) {
        .stat-card .stat-number {
            font-size: 1.5rem;
        }
        .stat-card {
            padding: 16px;
        }
        .stat-card .stat-icon {
            font-size: 2rem;
            right: 12px;
            top: 12px;
        }
        .card-modern .card-body {
            padding: 16px;
        }
        .dashboard-header {
            padding: 16px 20px;
        }
        .dashboard-header h2 {
            font-size: 1.2rem;
        }
        .table-modern {
            font-size: 0.8rem;
        }
        .btn-outline-primary-custom,
        .btn-sm-success,
        .btn-sm-outline-primary {
            padding: 6px 12px;
            font-size: 0.75rem;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="dashboard-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>
                    <i class="bi bi-heart-pulse-fill me-3"></i>Centre de Commandement
                </h2>
                <p>Système de gestion des urgences médicales en temps réel</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="d-flex align-items-center justify-content-md-end gap-3">
                    <button class="btn btn-light btn-sm rounded-circle pulse-animation" onclick="location.reload()" style="width: 40px; height: 40px;">
                        <i class="bi bi-arrow-repeat"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-lg-3">
            <div class="stat-card alert">
                <i class="bi bi-exclamation-circle-fill stat-icon"></i>
                <div class="stat-number" id="total-alertes">0</div>
                <div class="stat-label">Alertes totales</div>
                <div class="stat-change">
                    <i class="bi bi-arrow-up"></i> +12%
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card processing">
                <i class="bi bi-truck stat-icon"></i>
                <div class="stat-number" id="alertes-en-cours">0</div>
                <div class="stat-label">En cours</div>
                <div class="stat-change">
                    <i class="bi bi-arrow-up"></i> +5%
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card available">
                <i class="bi bi-truck stat-icon"></i>
                <div class="stat-number" id="ambulances-disponibles">0</div>
                <div class="stat-label">Ambulances disponibles</div>
                <div class="stat-change">
                    <i class="bi bi-check-circle-fill"></i> Prêtes
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card students">
                <i class="bi bi-person-graduate stat-icon"></i>
                <div class="stat-number" id="total-etudiants">0</div>
                <div class="stat-label">Étudiants inscrits</div>
                <div class="stat-change">
                    <i class="bi bi-people-fill"></i> Actifs
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-lg-6">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-graph-up-arrow me-2"></i>
                        Évolution des alertes
                    </span>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-secondary period-btn" data-period="7">7j</button>
                        <button class="btn btn-outline-secondary period-btn" data-period="30">30j</button>
                        <button class="btn btn-outline-secondary period-btn" data-period="90">90j</button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="chartAlertes" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-pie-chart-fill me-2"></i>
                        Répartition des statuts
                    </span>
                </div>
                <div class="card-body">
                    <canvas id="chartStatuts" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableaux d'état de l'application -->
    <div class="row g-3 g-md-4 mb-4">
        <!-- Ambulances disponibles -->
        <div class="col-lg-6">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-truck me-2"></i>
                        Ambulances disponibles
                    </span>
                    <span class="badge bg-success" id="ambulances-count-badge">0</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Immatriculation</th>
                                    <th>Chauffeur</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ambulances-table">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-arrow-repeat bi-spin"></i> Chargement...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alertes critiques -->
        <div class="col-lg-6">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Alertes critiques
                    </span>
                    <span class="badge bg-danger" id="alertes-critiques-badge">0</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Étudiant</th>
                                    <th>Localisation</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="alertes-critiques-table">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-arrow-repeat bi-spin"></i> Chargement...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- État du système -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-server me-2"></i>
                        État du système
                    </span>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1 fw-bold">Système opérationnel</h6>
                            <small class="text-muted">Tous les services actifs</small>
                        </div>
                    </div>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: 95%"></div>
                    </div>
                    <small class="text-muted">Performance: 95%</small>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-database-fill me-2"></i>
                        Base de données
                    </span>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-database-fill text-info" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1 fw-bold">Connexion active</h6>
                            <small class="text-muted">Dernier sync: il y a 2 min</small>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="fw-bold text-success" id="db-queries">1.2k</div>
                            <small class="text-muted">Requêtes</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-info" id="db-latency">12ms</div>
                            <small class="text-muted">Latence</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-warning" id="db-size">45MB</div>
                            <small class="text-muted">Taille</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-people-fill me-2"></i>
                        Utilisateurs actifs
                    </span>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-people-fill text-primary" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1 fw-bold" id="active-users-count">0</h6>
                            <small class="text-muted">Utilisateurs connectés</small>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="fw-bold text-danger" id="admins-count">0</div>
                            <small class="text-muted">Admins</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-warning" id="ambulanciers-count">0</div>
                            <small class="text-muted">Ambulanciers</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-success" id="etudiants-count">0</div>
                            <small class="text-muted">Étudiants</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Alerts -->
    <div class="card-modern">
        <div class="card-header">
            <span>
                <i class="bi bi-bell-fill me-2"></i>
                Alertes récentes
            </span>
            <div class="d-flex gap-2 flex-wrap">
                @if(auth()->user()->isAdmin() || auth()->user()->isEtudiant())
                <a href="{{ route('alertes.create') }}" class="btn btn-sm text-white" style="background: linear-gradient(135deg, #DC2626, #B91C1C); border: none; padding: 8px 20px; border-radius: 25px; font-weight: 700;">
                    <i class="bi bi-plus-circle-fill me-2"></i> Nouvelle alerte
                </a>
                @endif
                <a href="{{ route('alertes.index') }}" class="btn-outline-primary-custom">
                    Voir tout <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Étudiant</th>
                            <th>Description</th>
                            <th>Statut</th>
                            <th>Urgence</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="alertes-list">
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-arrow-repeat bi-spin" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                                Chargement...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Dashboard chargé');
    loadStats();
    loadAlertesRecentes();
    loadDashboardData();
    initCharts();

    setInterval(() => {
        loadStats();
        loadAlertesRecentes();
        loadDashboardData();
    }, 30000);
});

function loadDashboardData() {
    $.ajax({
        url: '/dashboard/data',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            console.log('Dashboard data:', response);
            if (response.success && response.data) {
                updateAmbulancesTable(response.data.ambulances_disponibles);
                updateAlertesCritiquesTable(response.data.alertes_critiques);
                updateSystemStats(response.data.stats);
            }
        },
        error: function(xhr) {
            console.log('Erreur lors du chargement des données dashboard:', xhr);
        }
    });
}

function updateAmbulancesTable(ambulances) {
    const tbody = $('#ambulances-table');
    tbody.empty();

    $('#ambulances-count-badge').text(ambulances.length);

    if (ambulances.length > 0) {
        ambulances.forEach(amb => {
            tbody.append(`
                <tr>
                    <td><strong>${amb.immatriculation}</strong></td>
                    <td>${amb.chauffeur ? amb.chauffeur.name : 'Non assigné'}</td>
                    <td>
                        <span class="badge bg-success">Disponible</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="viewAmbulance(${amb.id})">
                            <i class="bi bi-eye-fill"></i>
                        </button>
                    </td>
                </tr>
            `);
        });
    } else {
        tbody.html(`
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    <i class="bi bi-truck" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                    Aucune ambulance disponible
                </td>
            </tr>
        `);
    }
}

function updateAlertesCritiquesTable(alertes) {
    const tbody = $('#alertes-critiques-table');
    tbody.empty();

    $('#alertes-critiques-badge').text(alertes.length);

    if (alertes.length > 0) {
        alertes.forEach(alerte => {
            tbody.append(`
                <tr>
                    <td><strong>#${alerte.id}</strong></td>
                    <td>${alerte.etudiant ? alerte.etudiant.full_name : 'Inconnu'}</td>
                    <td>${alerte.localisation}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-danger" onclick="viewAlerte(${alerte.id})">
                            <i class="bi bi-eye-fill"></i> Voir
                        </button>
                    </td>
                </tr>
            `);
        });
    } else {
        tbody.html(`
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    <i class="bi bi-check-circle-fill" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                    Aucune alerte critique
                </td>
            </tr>
        `);
    }
}

function updateSystemStats(stats) {
    if (stats) {
        $('#active-users-count').text(stats.total_users || 0);
        $('#admins-count').text(stats.admins || 0);
        $('#ambulanciers-count').text(stats.ambulanciers || 0);
        $('#etudiants-count').text(stats.etudiants || 0);
    }
}

function viewAmbulance(id) {
    window.location.href = `/ambulances/${id}`;
}

function viewAlerte(id) {
    window.location.href = `/alertes/${id}`;
}

function loadStats() {
    $.ajax({
        url: '/dashboard/stats',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            console.log('Stats response:', response);
            if (response.success) {
                const stats = response.data;
                $('#total-alertes').text(stats.alertes?.total || 0);
                $('#alertes-en-cours').text(stats.alertes?.en_cours || 0);
                $('#ambulances-disponibles').text(stats.ambulances?.disponibles || 0);
                $('#total-etudiants').text(stats.etudiants?.total || 0);
            }
        },
        error: function(xhr) {
            console.log('Erreur stats:', xhr);
            $('#total-alertes').text('0');
            $('#alertes-en-cours').text('0');
            $('#ambulances-disponibles').text('0');
            $('#total-etudiants').text('0');
        }
    });
}

function loadAlertesRecentes() {
    $.ajax({
        url: '/dashboard/activite-recente',
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            const tbody = $('#alertes-list');
            tbody.empty();

            if (response.success && response.data && Array.isArray(response.data)) {
                const alertes = response.data.slice(0, 5);

                if (alertes.length > 0) {
                    alertes.forEach(alerte => {
                        const statusMap = {
                            'envoyee': 'badge-envoyee',
                            'recue': 'badge-recue',
                            'en_route': 'badge-en_route',
                            'arrivee': 'badge-arrivee',
                            'terminee': 'badge-terminee',
                            'annulee': 'badge-annulee'
                        };
                        const urgencyMap = {
                            'normale': 'secondary',
                            'elevee': 'warning',
                            'critique': 'danger'
                        };
                        tbody.append(`
                            <tr>
                                <td><strong>#${alerte.id || ''}</strong></td>
                                <td>
                                    <strong>${alerte.message?.split(' - ')[1] || 'Utilisateur inconnu'}</strong>
                                </td>
                                <td>Alerte d'urgence</td>
                                <td>
                                    <span class="badge-status ${statusMap[alerte.statut] || 'badge-terminee'}">
                                        ${alerte.statut || 'N/A'}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">Normale</span>
                                </td>
                                <td>
                                    <small>${alerte.date || 'N/A'}</small>
                                </td>
                                <td class="text-center">
                                    <button class="btn-sm-outline-primary">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        `);
                    });
                } else {
                    tbody.html(`
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-inbox-fill" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                                Aucune alerte récente
                            </td>
                        </tr>
                    `);
                }
            } else {
                tbody.html(`
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="bi bi-inbox-fill" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                            Aucune alerte récente
                        </td>
                    </tr>
                `);
            }
        },
        error: function(xhr) {
            console.log('Erreur lors du chargement des alertes:', xhr);
            const tbody = $('#alertes-list');
            tbody.html(`
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="bi bi-inbox-fill" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                        Aucune alerte récente
                    </td>
                </tr>
            `);
        }
    });
}

function initCharts() {
    // Charger les données dynamiques
    loadChartData('7'); // Par défaut 7 jours

    // Gestion des boutons de période
    $('.period-btn').on('click', function() {
        $('.period-btn').removeClass('active').removeClass('btn-primary').addClass('btn-outline-secondary');
        $(this).addClass('active').removeClass('btn-outline-secondary').addClass('btn-primary');
        const period = $(this).data('period');
        loadChartData(period);
    });

    // Activer le bouton par défaut
    $('.period-btn[data-period="7"]').addClass('active').removeClass('btn-outline-secondary').addClass('btn-primary');
}

let chartAlertes = null;
let chartStatuts = null;

function loadChartData(period) {
    console.log('Chargement des graphiques pour période:', period);

    $.ajax({
        url: '/dashboard/graphiques',
        method: 'GET',
        data: { periode: period },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            console.log('Réponse graphiques:', response);
            if (response.success && response.data) {
                updateChartAlertes(response.data.alertes_par_jour || []);
                updateChartStatuts(response.data.alertes_par_statut || []);
            } else {
                console.error('Format de réponse invalide:', response);
            }
        },
        error: function(xhr) {
            console.error('Erreur lors du chargement des graphiques:', xhr);
            // Données de démonstration en cas d'erreur
            updateChartAlertes([
                {date: '2026-08-01', total: 3},
                {date: '2026-08-02', total: 5},
                {date: '2026-08-03', total: 2},
                {date: '2026-08-04', total: 4},
                {date: '2026-08-05', total: 6},
                {date: '2026-08-06', total: 3},
                {date: '2026-08-07', total: 2}
            ]);
            updateChartStatuts([
                {statut: 'envoyee', total: 3},
                {statut: 'recue', total: 2},
                {statut: 'en_route', total: 1},
                {statut: 'terminee', total: 5}
            ]);
        }
    });
}

function updateChartAlertes(data) {
    console.log('updateChartAlertes appelé avec:', data);

    const canvas = document.getElementById('chartAlertes');
    if (!canvas) {
        console.error('Canvas chartAlertes non trouvé');
        return;
    }

    const ctx = canvas.getContext('2d');

    const labels = data.map(item => {
        const date = new Date(item.date);
        return date.toLocaleDateString('fr-FR', { day: '2-digit', month: 'short' });
    });
    const values = data.map(item => item.total);

    console.log('Labels:', labels, 'Values:', values);

    if (chartAlertes) {
        chartAlertes.destroy();
    }

    chartAlertes = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Alertes',
                data: values,
                borderColor: '#DC2626',
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#DC2626',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 13 },
                    callbacks: {
                        label: function(context) {
                            return `Alertes: ${context.parsed.y}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
}

function updateChartStatuts(data) {
    console.log('updateChartStatuts appelé avec:', data);

    const canvas = document.getElementById('chartStatuts');
    if (!canvas) {
        console.error('Canvas chartStatuts non trouvé');
        return;
    }

    const ctx = canvas.getContext('2d');

    const labels = data.map(item => {
        const statutLabels = {
            'envoyee': 'Envoyée',
            'recue': 'Reçue',
            'en_route': 'En route',
            'arrivee': 'Arrivée',
            'terminee': 'Terminée',
            'annulee': 'Annulée'
        };
        return statutLabels[item.statut] || item.statut;
    });
    const values = data.map(item => item.total);

    const colors = {
        'envoyee': '#FF6B6B',
        'recue': '#FF9F43',
        'en_route': '#FECA57',
        'arrivee': '#10B981',
        'terminee': '#94A3B8',
        'annulee': '#EF4444'
    };

    const backgroundColors = data.map(item => colors[item.statut] || '#6B7280');

    if (chartStatuts) {
        chartStatuts.destroy();
    }

    chartStatuts = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: backgroundColors,
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 12 }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return `${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '65%'
        }
    });
}
</script>
@endpush
@endsection
