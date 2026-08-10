<!-- resources/views/alertes/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails Alerte #' . $alerte->id)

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
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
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

    .badge-status {
        padding: 6px 16px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-envoyee { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #92400E; }
    .badge-recue { background: #DBEAFE; color: #1E40AF; }
    .badge-en_route { background: #D1FAE5; color: #065F46; }
    .badge-arrivee { background: #A7F3D0; color: #065F46; }
    .badge-terminee { background: #E5E7EB; color: #374151; }
    .badge-annulee { background: #FEE2E2; color: #991B1B; }

    .btn-gradient-success {
        background: linear-gradient(135deg, #10B981, #059669);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-gradient-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .btn-gradient-primary {
        background: linear-gradient(135deg, #3B82F6, #2563EB);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        color: white;
    }

    .btn-outline-danger {
        border: 2px solid #EF4444;
        color: #EF4444;
        background: transparent;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-outline-danger:hover {
        background: #EF4444;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
    }

    .btn-outline-secondary-custom {
        border: 2px solid #E2E8F0;
        color: #64748B;
        background: transparent;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-outline-secondary-custom:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
        color: #1E293B;
    }

    .timeline-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .timeline-item:last-child {
        border-bottom: none;
    }

    .timeline-item .icon-wrapper {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .timeline-item .icon-wrapper.bg-primary-light { background: rgba(59, 130, 246, 0.12); color: #3B82F6; }
    .timeline-item .icon-wrapper.bg-success-light { background: rgba(16, 185, 129, 0.12); color: #10B981; }
    .timeline-item .icon-wrapper.bg-secondary-light { background: rgba(100, 116, 139, 0.12); color: #64748B; }
    .timeline-item .icon-wrapper.bg-warning-light { background: rgba(245, 158, 11, 0.12); color: #F59E0B; }

    .timeline-item .content {
        flex: 1;
    }

    .timeline-item .content .time {
        font-size: 0.75rem;
        color: #94A3B8;
        display: block;
    }

    .timeline-item .content .label {
        font-weight: 600;
        color: #1E293B;
        margin-bottom: 0;
    }

    .timeline-item .content .sub {
        font-size: 0.85rem;
        color: #64748B;
    }

    #map {
        height: 300px;
        border-radius: 0 0 16px 16px;
        width: 100%;
    }

    @media (max-width: 768px) {
        .card-modern .card-body {
            padding: 16px;
        }
        .btn-gradient-success, .btn-gradient-primary, .btn-outline-danger {
            width: 100%;
            justify-content: center;
        }
        .d-flex.flex-wrap.gap-2.justify-content-center {
            flex-direction: column;
        }
        .card-modern .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                Alerte #{{ $alerte->id }}
            </h2>
            <p class="text-muted">Détails complets de l'intervention</p>
        </div>
        <a href="{{ url()->previous() }}" class="btn-outline-secondary-custom">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="row g-4">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header">
                    <span>
                        <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                        Informations
                    </span>
                    <div>
                        <span class="badge-status {{ $alerte->statut_color == 'warning' ? 'badge-envoyee' : ($alerte->statut_color == 'info' ? 'badge-recue' : ($alerte->statut_color == 'primary' ? 'badge-en_route' : ($alerte->statut_color == 'success' ? 'badge-arrivee' : ($alerte->statut_color == 'secondary' ? 'badge-terminee' : 'badge-annulee')))) }}">
                            <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i>
                            {{ $alerte->statut_label }}
                        </span>
                        <span class="badge bg-{{ $alerte->niveau_urgence == 'critique' ? 'danger' : ($alerte->niveau_urgence == 'elevee' ? 'warning' : 'secondary') }} ms-2">
                            {{ $alerte->niveau_urgence_label }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">Étudiant</label>
                            <p class="fw-bold mb-0">
                                {{ $alerte->etudiant->prenom ?? '' }} {{ $alerte->etudiant->nom ?? '' }}
                            </p>
                            <small class="text-muted">{{ $alerte->etudiant->code_permanent ?? '' }}</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">Téléphone</label>
                            <p class="mb-0">{{ $alerte->telephone_contact ?? 'Non renseigné' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small text-uppercase fw-bold">Description de l'état</label>
                        <p class="mb-0">{{ $alerte->description_etat }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">
                                <i class="bi bi-geo-alt-fill me-1"></i> Localisation
                            </label>
                            <p class="mb-0">{{ $alerte->localisation }}</p>
                            @if($alerte->latitude && $alerte->longitude)
                                <small class="text-muted">
                                    Lat: {{ $alerte->latitude }}, Lng: {{ $alerte->longitude }}
                                </small>
                            @endif
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase fw-bold">
                                <i class="bi bi-flag-fill me-1"></i> Point de rendez-vous
                            </label>
                            <p class="mb-0">{{ $alerte->point_rdv ?? 'Non spécifié' }}</p>
                        </div>
                    </div>

                    @if($alerte->premiers_soins)
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold">
                                <i class="bi bi-heart-pulse-fill me-1"></i> Premiers soins suggérés
                            </label>
                            <p class="mb-0">{{ $alerte->premiers_soins }}</p>
                        </div>
                    @endif

                    @if($alerte->notes)
                        <div class="mb-0">
                            <label class="text-muted small text-uppercase fw-bold">Notes</label>
                            <p class="mb-0">{{ $alerte->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Ambulance -->
            <div class="card-modern mb-4">
                <div class="card-header">
                    <i class="bi bi-truck me-2 text-primary"></i>
                    Ambulance
                </div>
                <div class="card-body">
                    @if($alerte->ambulance)
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-truck" style="font-size: 2rem; color: var(--primary); margin-right: 12px;"></i>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $alerte->ambulance->immatriculation }}</h6>
                                <small class="text-muted">{{ $alerte->ambulance->marque }} {{ $alerte->ambulance->modele }}</small>
                            </div>
                        </div>
                        @if($alerte->ambulance->chauffeur)
                            <hr>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-fill" style="font-size: 2rem; color: #94A3B8; margin-right: 12px;"></i>
                                <div>
                                    <h6 class="mb-0">{{ $alerte->ambulance->chauffeur->name }}</h6>
                                    <small class="text-muted">Chauffeur</small>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-truck" style="font-size: 3rem; color: #94A3B8; opacity: 0.25; display: block; margin-bottom: 8px;"></i>
                            <p class="text-muted mb-0">Aucune ambulance assignée</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Chronologie -->
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-clock-fill me-2 text-primary"></i>
                    Chronologie
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="icon-wrapper bg-primary-light">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div class="content">
                                <span class="time">{{ $alerte->date_heure->format('d/m/Y H:i') }}</span>
                                <p class="label">Alerte envoyée</p>
                            </div>
                        </div>

                        @if($alerte->prise_en_charge_at)
                            <div class="timeline-item">
                                <div class="icon-wrapper bg-success-light">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                                <div class="content">
                                    <span class="time">{{ $alerte->prise_en_charge_at->format('d/m/Y H:i') }}</span>
                                    <p class="label">Prise en charge</p>
                                </div>
                            </div>
                        @endif

                        @if($alerte->depart_ambulance_at)
                            <div class="timeline-item">
                                <div class="icon-wrapper bg-primary-light">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <div class="content">
                                    <span class="time">{{ $alerte->depart_ambulance_at->format('d/m/Y H:i') }}</span>
                                    <p class="label">Départ de l'ambulance</p>
                                </div>
                            </div>
                        @endif

                        @if($alerte->arrivee_sur_place_at)
                            <div class="timeline-item">
                                <div class="icon-wrapper bg-success-light">
                                    <i class="bi bi-flag-fill"></i>
                                </div>
                                <div class="content">
                                    <span class="time">{{ $alerte->arrivee_sur_place_at->format('d/m/Y H:i') }}</span>
                                    <p class="label">Arrivée sur place</p>
                                </div>
                            </div>
                        @endif

                        @if($alerte->terminee_at)
                            <div class="timeline-item">
                                <div class="icon-wrapper bg-success-light">
                                    <i class="bi bi-check2-all"></i>
                                </div>
                                <div class="content">
                                    <span class="time">{{ $alerte->terminee_at->format('d/m/Y H:i') }}</span>
                                    <p class="label">Intervention terminée</p>
                                </div>
                            </div>
                        @endif

                        {{-- Journal des changements (HistoriqueAlerte) --}}
                        @if($alerte->historique && $alerte->historique->count() > 0)
                            <hr>
                            @foreach($alerte->historique as $h)
                                <div class="timeline-item">
                                    <div class="icon-wrapper bg-secondary-light">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <div class="content">
                                        <span class="time">{{ $h->created_at ? $h->created_at->format('d/m/Y H:i') : '' }} • {{ $h->utilisateur ? $h->utilisateur->name : 'Système' }}</span>
                                        <p class="label"><strong>{{ $h->ancien_statut_label ?? $h->ancien_statut }} → {{ $h->nouveau_statut_label ?? $h->nouveau_statut }}</strong>@if($h->commentaire) — <em>{{ $h->commentaire }}</em>@endif</p>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center text-muted py-2">
                                <small>Aucun historique d'état disponible pour cette alerte.</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Carte -->
    @if($alerte->latitude && $alerte->longitude)
        <div class="card-modern mt-4">
            <div class="card-header">
                <i class="bi bi-map-fill me-2 text-primary"></i>
                Localisation
            </div>
            <div class="card-body p-0">
                <div id="map" style="height: 300px;"></div>
            </div>
        </div>
    @endif

    <!-- Actions -->
    @if(auth()->user()->role === 'ambulancier' && in_array($alerte->statut, ['envoyee', 'recue', 'en_route', 'arrivee']))
        <div class="card-modern mt-4">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    @if($alerte->statut === 'envoyee')
                        <button class="btn-gradient-success" onclick="acceptAlerte({{ $alerte->id }})">
                            <i class="bi bi-check-lg me-1"></i> Prendre en charge
                        </button>
                    @endif
                    @if($alerte->statut === 'recue')
                        <button class="btn-gradient-primary" onclick="startIntervention({{ $alerte->id }})">
                            <i class="bi bi-play-fill me-1"></i> Démarrer l'intervention
                        </button>
                    @endif
                    @if($alerte->statut === 'en_route')
                        <button class="btn-gradient-success" onclick="arriveIntervention({{ $alerte->id }})">
                            <i class="bi bi-flag-fill me-1"></i> Arrivée sur place
                        </button>
                    @endif
                    @if($alerte->statut === 'arrivee')
                        <button class="btn-gradient-success" onclick="completeIntervention({{ $alerte->id }})">
                            <i class="bi bi-check2-all me-1"></i> Terminer
                        </button>
                    @endif
                    <button class="btn-outline-danger" onclick="cancelAlerte({{ $alerte->id }})">
                        <i class="bi bi-x-lg me-1"></i> Annuler
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script>
$(document).ready(function() {
    @if($alerte->latitude && $alerte->longitude)
        const map = L.map('map').setView([{{ $alerte->latitude }}, {{ $alerte->longitude }}], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        L.marker([{{ $alerte->latitude }}, {{ $alerte->longitude }}])
            .addTo(map)
            .bindPopup('📍 {{ $alerte->localisation }}')
            .openPopup();
    @endif
});

function acceptAlerte(id) {
    if (confirm('Prendre en charge cette alerte ?')) {
        $.ajax({
            url: `/alertes/${id}/accept`,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {},
            success: function() {
                if (window.NotificationSystem?.success) {
                    NotificationSystem.success('Alerte prise en charge');
                } else {
                    showToast('Alerte prise en charge', 'success');
                }
                location.reload();
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Erreur lors de la prise en charge';
                if (window.NotificationSystem?.error) {
                    NotificationSystem.error(message);
                } else {
                    showToast(message, 'danger');
                }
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
            if (window.NotificationSystem?.success) {
                NotificationSystem.success('Départ vers l\'intervention');
            } else {
                showToast('Départ vers l\'intervention', 'success');
            }
            location.reload();
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Erreur lors du départ';
            if (window.NotificationSystem?.error) {
                NotificationSystem.error(message);
            } else {
                showToast(message, 'danger');
            }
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
            if (window.NotificationSystem?.success) {
                NotificationSystem.success('Arrivée sur place');
            } else {
                showToast('Arrivée sur place', 'success');
            }
            location.reload();
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Erreur lors de l\'arrivée';
            if (window.NotificationSystem?.error) {
                NotificationSystem.error(message);
            } else {
                showToast(message, 'danger');
            }
        }
    });
}

function completeIntervention(id) {
    if (confirm('Marquer cette intervention comme terminée ?')) {
        $.ajax({
            url: `/alertes/${id}/complete`,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {},
            success: function() {
                if (window.NotificationSystem?.success) {
                    NotificationSystem.success('Intervention terminée avec succès');
                } else {
                    showToast('Intervention terminée avec succès', 'success');
                }
                location.reload();
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Erreur lors de la clôture de l\'intervention';
                if (window.NotificationSystem?.error) {
                    NotificationSystem.error(message);
                } else {
                    showToast(message, 'danger');
                }
            }
        });
    }
}

function cancelAlerte(id) {
    if (confirm('Annuler cette intervention ?')) {
        $.ajax({
            url: `/alertes/${id}/cancel`,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                commentaire: 'Annulée par l\'utilisateur'
            },
            success: function() {
                if (window.NotificationSystem?.success) {
                    NotificationSystem.success('Alerte annulée');
                } else {
                    showToast('Alerte annulée', 'success');
                }
                location.reload();
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Erreur lors de l\'annulation';
                if (window.NotificationSystem?.error) {
                    NotificationSystem.error(message);
                } else {
                    showToast(message, 'danger');
                }
            }
        });
    }
}

// Toast fallback
function showToast(message, type = 'success') {
    const colors = {
        success: '#10B981',
        danger: '#EF4444',
        warning: '#F59E0B',
        info: '#3B82F6'
    };
    const html = `
        <div class="toast align-items-center text-white border-0 mb-2" style="background: ${colors[type]};">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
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
