<!-- resources/views/dashboard/ambulancier.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de bord - Ambulancier')

@section('content')
<style>
    .stat-card {
        padding: 24px;
        border-radius: var(--radius, 16px);
        color: white;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: default;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
    }

    .stat-card .stat-icon {
        position: absolute;
        right: 16px;
        top: 16px;
        font-size: 2.8rem;
        opacity: 0.2;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        opacity: 0.3;
        transform: scale(1.1) rotate(5deg);
    }

    .stat-card .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .stat-card .stat-label {
        font-size: 0.85rem;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .card-modern {
        background: white;
        border: none;
        border-radius: var(--radius, 16px);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .card-modern:hover {
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .card-modern .card-header {
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        border-bottom: 1px solid rgba(0,0,0,0.08);
        padding: 16px 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.05rem;
    }

    .card-modern .card-header i {
        color: #DC2626;
        font-size: 1.2rem;
    }

    .card-modern .card-body {
        padding: 0;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
        width: 100%;
    }

    .table-modern thead th {
        border: none;
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        padding: 12px 16px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #64748B;
    }

    .table-modern tbody tr {
        background: white;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    .table-modern tbody tr:hover {
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        transform: scale(1.01);
    }

    .table-modern tbody td {
        padding: 12px 16px;
        border: none;
        vertical-align: middle;
    }

    .badge-status {
        padding: 4px 14px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
    }

    .badge-envoyee { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #92400E; }
    .badge-recue { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1E40AF; }
    .badge-en_route { background: linear-gradient(135deg, #D1FAE5, #A7F3D0); color: #065F46; }
    .badge-arrivee { background: linear-gradient(135deg, #A7F3D0, #6EE7B7); color: #065F46; }
    .badge-terminee { background: linear-gradient(135deg, #E5E7EB, #D1D5DB); color: #374151; }
    .badge-annulee { background: linear-gradient(135deg, #FEE2E2, #FECACA); color: #991B1B; }

    .btn-sm-outline-primary {
        border: 2px solid #DC2626;
        color: #DC2626;
        background: transparent;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-sm-outline-primary:hover {
        background: #DC2626;
        color: white;
        transform: scale(1.05);
    }

    .btn-sm-success {
        background: #059669;
        color: white;
        border: none;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-sm-success:hover {
        background: #047857;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
    }

    .btn-sm-primary {
        background: #3B82F6;
        color: white;
        border: none;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-sm-primary:hover {
        background: #2563EB;
        transform: scale(1.05);
    }

    .btn-sm-info {
        background: #8B5CF6;
        color: white;
        border: none;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-sm-info:hover {
        background: #7C3AED;
        transform: scale(1.05);
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    #map {
        height: 350px;
        border-radius: 0 0 var(--radius, 16px) var(--radius, 16px);
        width: 100%;
    }

    @media (max-width: 768px) {
        .stat-card .stat-number {
            font-size: 1.6rem;
        }
        .stat-card .stat-icon {
            font-size: 2rem;
        }
        .stat-card {
            padding: 16px;
        }
        .table-modern {
            font-size: 0.8rem;
        }
        .table-modern thead th,
        .table-modern tbody td {
            padding: 8px 12px;
        }
    }

    @media (max-width: 576px) {
        .stat-card .stat-number {
            font-size: 1.3rem;
        }
        .stat-card .stat-icon {
            font-size: 1.6rem;
            right: 10px;
            top: 10px;
        }
        .card-modern .card-header {
            padding: 12px 16px;
            font-size: 0.9rem;
        }
        .btn-sm-success,
        .btn-sm-primary,
        .btn-sm-info,
        .btn-sm-outline-primary {
            padding: 2px 8px;
            font-size: 0.65rem;
        }
        #map {
            height: 250px;
        }
    }
</style>

<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-truck text-primary me-2"></i>Tableau de bord
            </h2>
            <p class="text-muted">Suivez vos interventions en temps réel</p>
        </div>
        <div>
            <span class="badge bg-light text-dark p-2 me-2">
                <i class="bi bi-calendar3 me-1"></i>
                {{ now()->format('d/m/Y H:i') }}
            </span>
            <button class="btn btn-outline-primary btn-sm" onclick="location.reload()">
                <i class="bi bi-arrow-repeat"></i>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4F46E5, #7C3AED);">
                <i class="bi bi-exclamation-triangle-fill stat-icon"></i>
                <div class="stat-number" id="interventions-total">0</div>
                <div class="stat-label">Interventions totales</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #EF4444, #DC2626);">
                <i class="bi bi-arrow-repeat stat-icon"></i>
                <div class="stat-number" id="interventions-en-cours">0</div>
                <div class="stat-label">En cours</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #10B981, #059669);">
                <i class="bi bi-check-circle-fill stat-icon"></i>
                <div class="stat-number" id="interventions-terminees">0</div>
                <div class="stat-label">Terminées</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                <i class="bi bi-clock-fill stat-icon"></i>
                <div class="stat-number" id="temps-moyen">--</div>
                <div class="stat-label">Temps moyen (min)</div>
            </div>
        </div>
    </div>

    <!-- Alertes en cours -->
    <div class="card-modern mb-4">
        <div class="card-header">
            <i class="bi bi-truck me-2 text-primary"></i>
            Interventions en cours
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Patient</th>
                            <th>Localisation</th>
                            <th>Urgence</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="interventions-list">
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-arrow-repeat bi-spin" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                                Chargement...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Carte des interventions -->
    <div class="card-modern">
        <div class="card-header">
            <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
            Interventions en temps réel
        </div>
        <div class="card-body p-0">
            <div id="map" style="height: 350px;"></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script>
let map;
let markers = [];

$(document).ready(function() {
    loadStats();
    loadInterventions();
    initMap();

    setInterval(() => {
        loadStats();
        loadInterventions();
    }, 30000);
});

function loadStats() {
    $.ajax({
        url: '/dashboard/stats',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            if (response.success) {
                const stats = response.data;
                const ambStats = stats.ambulancier || {};
                $('#interventions-total').text(ambStats.interventions_totales ?? stats.alertes?.total ?? 0);
                $('#interventions-en-cours').text(ambStats.interventions_en_cours ?? stats.alertes?.en_cours ?? 0);
                $('#interventions-terminees').text(ambStats.interventions_terminees ?? stats.alertes?.terminees ?? 0);
                $('#temps-moyen').text(ambStats.temps_moyen_intervention ?? '--');
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur loadStats:', status, error, xhr.responseText);
            $('#interventions-total').text('0');
            $('#interventions-en-cours').text('0');
            $('#interventions-terminees').text('0');
            $('#temps-moyen').text('--');
        }
    });
}

function loadInterventions() {
    $.ajax({
        url: '/alertes/en-cours',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            const tbody = $('#interventions-list');
            tbody.empty();

            if (response.success && response.data.length > 0) {
                response.data.forEach(alerte => {
                    const statusMap = {
                        'envoyee': 'badge-envoyee',
                        'recue': 'badge-recue',
                        'en_route': 'badge-en_route',
                        'arrivee': 'badge-arrivee'
                    };
                    const urgencyMap = {
                        'normale': 'secondary',
                        'elevee': 'warning',
                        'critique': 'danger'
                    };

                    const actions = alerte.statut === 'envoyee' ? `
                        <button class="btn btn-sm btn-success me-1" onclick="acceptAlerte(${alerte.id})">
                            <i class="bi bi-check-lg"></i>
                        </button>
                    ` : alerte.statut === 'recue' ? `
                        <button class="btn btn-sm btn-primary me-1" onclick="startIntervention(${alerte.id})">
                            <i class="bi bi-play-fill"></i>
                        </button>
                    ` : alerte.statut === 'en_route' ? `
                        <button class="btn btn-sm btn-info me-1" onclick="arriveIntervention(${alerte.id})">
                            <i class="bi bi-flag-fill"></i>
                        </button>
                    ` : alerte.statut === 'arrivee' ? `
                        <button class="btn btn-sm btn-success me-1" onclick="completeIntervention(${alerte.id})">
                            <i class="bi bi-check-circle-fill"></i>
                        </button>
                    ` : '';

                    tbody.append(`
                        <tr>
                            <td><strong>#${alerte.id}</strong></td>
                            <td>
                                <strong>${alerte.etudiant?.prenom || ''} ${alerte.etudiant?.nom || ''}</strong>
                                <br>
                                <small class="text-muted">${alerte.etudiant?.code_permanent || ''}</small>
                            </td>
                            <td>
                                <i class="bi bi-geo-alt-fill text-muted me-1"></i>
                                ${(alerte.localisation || '').substring(0, 30)}${(alerte.localisation || '').length > 30 ? '...' : ''}
                            </td>
                            <td>
                                <span class="badge bg-${urgencyMap[alerte.niveau_urgence] || 'secondary'}">
                                    ${alerte.niveau_urgence_label || alerte.niveau_urgence}
                                </span>
                            </td>
                            <td>
                                <span class="badge-status ${statusMap[alerte.statut] || 'badge-terminee'}">
                                    ${alerte.statut_label || alerte.statut}
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="viewAlerte(${alerte.id})">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                ${actions}
                            </td>
                        </tr>
                    `);

                    // Ajouter le marqueur sur la carte
                    if (alerte.latitude && alerte.longitude) {
                        addMarker(alerte);
                    }
                });
            } else {
                tbody.html(`
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-check-circle-fill" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                            Aucune intervention en cours
                        </td>
                    </tr>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error('Erreur loadInterventions:', status, error, xhr.responseText);
            const message = xhr.responseJSON?.message || 'Impossible de charger les interventions';
            if (window.NotificationSystem?.error) {
                window.NotificationSystem.error(message);
            } else {
                showToast(message, 'danger');
            }
            const tbody = $('#interventions-list');
            tbody.html(`
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                        Une erreur est survenue lors du chargement.
                    </td>
                </tr>
            `);
        }
    });
}

function initMap() {
    map = L.map('map').setView([14.7167, -17.4677], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);
}

function addMarker(alerte) {
    const statusColors = {
        'envoyee': '#F59E0B',
        'recue': '#3B82F6',
        'en_route': '#8B5CF6',
        'arrivee': '#10B981'
    };

    const statusIcons = {
        'envoyee': 'bi-exclamation-triangle-fill',
        'recue': 'bi-check-circle-fill',
        'en_route': 'bi-truck',
        'arrivee': 'bi-flag-fill'
    };

    const marker = L.marker([alerte.latitude, alerte.longitude], {
        icon: L.divIcon({
            className: 'custom-marker',
            html: `<i class="bi ${statusIcons[alerte.statut] || 'bi-circle-fill'} text-white" style="font-size: 1.2rem;"></i>`,
            iconSize: [30, 30],
            iconAnchor: [15, 15],
            popupAnchor: [0, -15]
        })
    }).addTo(map);

    marker.bindPopup(`
        <div class="p-2">
            <h6 class="mb-1">Alerte #${alerte.id}</h6>
            <p class="mb-1"><strong>Patient:</strong> ${alerte.etudiant?.prenom || ''} ${alerte.etudiant?.nom || ''}</p>
            <p class="mb-1"><strong>Statut:</strong> ${alerte.statut_label || alerte.statut}</p>
            <p class="mb-1"><strong>Urgence:</strong> ${alerte.niveau_urgence_label || alerte.niveau_urgence}</p>
            <button class="btn btn-sm btn-primary mt-2" onclick="viewAlerte(${alerte.id})">Voir</button>
        </div>
    `);

    markers.push(marker);

    // Recentrer si plusieurs marqueurs
    if (markers.length > 0) {
        const group = L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.2));
    }
}

function acceptAlerte(id) {
    if (confirm('Prendre en charge cette alerte ?')) {
        $.ajax({
            url: `/alertes/${id}/accept`,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {},
            success: function() {
                const notify = window.NotificationSystem || { success: (msg) => showToast(msg, 'success') };
                notify.success('Alerte #' + id + ' prise en charge');
                loadInterventions();
                loadStats();
            },
            error: function(xhr, status, error) {
                console.error('Erreur acceptAlerte:', status, error, xhr.responseText);
                const message = xhr.responseJSON?.message || 'Erreur lors de la prise en charge';
                const notify = window.NotificationSystem || { error: (msg) => showToast(msg, 'danger') };
                notify.error(message);
            }
        });
    }
}

function startIntervention(id) {
    $.ajax({
        url: `/alertes/${id}/start`,
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: {},
        success: function() {
            const notify = window.NotificationSystem || { success: (msg) => showToast(msg, 'success') };
            notify.success('Départ vers l\'intervention #' + id);
            loadInterventions();
            loadStats();
        },
        error: function(xhr, status, error) {
            console.error('Erreur startIntervention:', status, error, xhr.responseText);
            const message = xhr.responseJSON?.message || 'Impossible de démarrer l\'intervention';
            const notify = window.NotificationSystem || { error: (msg) => showToast(msg, 'danger') };
            notify.error(message);
        }
    });
}

function arriveIntervention(id) {
    $.ajax({
        url: `/alertes/${id}/arrive`,
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: {},
        success: function() {
            const notify = window.NotificationSystem || { success: (msg) => showToast(msg, 'success') };
            notify.success('Arrivée sur place #' + id);
            loadInterventions();
            loadStats();
        },
        error: function(xhr, status, error) {
            console.error('Erreur arriveIntervention:', status, error, xhr.responseText);
            const message = xhr.responseJSON?.message || 'Impossible de mettre à jour l\'intervention';
            const notify = window.NotificationSystem || { error: (msg) => showToast(msg, 'danger') };
            notify.error(message);
        }
    });
}

function completeIntervention(id) {
    $.ajax({
        url: `/alertes/${id}/complete`,
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: {},
        success: function() {
            const notify = window.NotificationSystem || { success: (msg) => showToast(msg, 'success') };
            notify.success('Intervention terminée #' + id);
            loadInterventions();
            loadStats();
        },
        error: function(xhr, status, error) {
            console.error('Erreur completeIntervention:', status, error, xhr.responseText);
            const message = xhr.responseJSON?.message || 'Impossible de terminer l\'intervention';
            const notify = window.NotificationSystem || { error: (msg) => showToast(msg, 'danger') };
            notify.error(message);
        }
    });
}

function viewAlerte(id) {
    window.location.href = `/alertes/${id}`;
}

// Toast notification fallback
function showToast(message, type = 'success') {
    const colors = {
        success: '#10B981',
        danger: '#EF4444',
        warning: '#F59E0B',
        info: '#3B82F6'
    };

    const icons = {
        success: 'bi-check-circle-fill',
        danger: 'bi-exclamation-circle-fill',
        warning: 'bi-exclamation-triangle-fill',
        info: 'bi-info-circle-fill'
    };

    const html = `
        <div class="toast align-items-center text-white border-0 mb-2" style="background: ${colors[type]};">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ${icons[type]} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    let container = $('#toast-container');
    if (!container.length) {
        $('body').append('<div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index:9999;"></div>');
        container = $('#toast-container');
    }

    const toast = $(html);
    container.prepend(toast);
    const bsToast = new bootstrap.Toast(toast[0], { autohide: true, delay: 4000 });
    bsToast.show();
}
</script>
@endpush
@endsection
