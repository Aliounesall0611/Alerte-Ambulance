<!-- resources/views/dashboard/ambulancier.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de bord - Ambulancier')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="fas fa-truck-medical text-primary me-2"></i>Tableau de bord
            </h2>
            <p class="text-muted">Suivez vos interventions en temps réel</p>
        </div>
        <div>
            <span class="badge bg-light text-dark p-2 me-2">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ now()->format('d/m/Y H:i') }}
            </span>
            <button class="btn btn-outline-primary btn-sm" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #4F46E5, #7C3AED);">
                <i class="fas fa-exclamation-triangle stat-icon"></i>
                <div class="stat-number" id="interventions-total">0</div>
                <div class="stat-label">Interventions totales</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #EF4444, #DC2626);">
                <i class="fas fa-spinner stat-icon"></i>
                <div class="stat-number" id="interventions-en-cours">0</div>
                <div class="stat-label">En cours</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #10B981, #059669);">
                <i class="fas fa-check-circle stat-icon"></i>
                <div class="stat-number" id="interventions-terminees">0</div>
                <div class="stat-label">Terminées</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #F59E0B, #D97706);">
                <i class="fas fa-clock stat-icon"></i>
                <div class="stat-number" id="temps-moyen">--</div>
                <div class="stat-label">Temps moyen (min)</div>
            </div>
        </div>
    </div>

    <!-- Alertes en cours -->
    <div class="card-modern mb-4">
        <div class="card-header">
            <i class="fas fa-truck-medical me-2 text-primary"></i>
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
                                <i class="fas fa-spinner fa-spin fa-2x d-block mb-2"></i>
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
            <i class="fas fa-map-marked-alt me-2 text-primary"></i>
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
                            <i class="fas fa-check"></i>
                        </button>
                    ` : alerte.statut === 'recue' ? `
                        <button class="btn btn-sm btn-primary me-1" onclick="startIntervention(${alerte.id})">
                            <i class="fas fa-play"></i>
                        </button>
                    ` : alerte.statut === 'en_route' ? `
                        <button class="btn btn-sm btn-info me-1" onclick="arriveIntervention(${alerte.id})">
                            <i class="fas fa-flag-checkered"></i>
                        </button>
                    ` : alerte.statut === 'arrivee' ? `
                        <button class="btn btn-sm btn-success me-1" onclick="completeIntervention(${alerte.id})">
                            <i class="fas fa-check-circle"></i>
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
                                <i class="fas fa-map-marker-alt text-muted me-1"></i>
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
                                    <i class="fas fa-eye"></i>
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
                            <i class="fas fa-check-circle fa-2x text-success d-block mb-2"></i>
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
            tbody.html(`
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning d-block mb-2"></i>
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
        'envoyee': 'fa-exclamation-triangle',
        'recue': 'fa-check-circle',
        'en_route': 'fa-truck-medical',
        'arrivee': 'fa-flag-checkered'
    };

    const marker = L.marker([alerte.latitude, alerte.longitude], {
        icon: L.divIcon({
            className: 'custom-marker',
            html: `<i class="fas ${statusIcons[alerte.statut] || 'fa-circle'} text-white" style="font-size: 1.2rem;"></i>`,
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
</script>
@endpush
@endsection
