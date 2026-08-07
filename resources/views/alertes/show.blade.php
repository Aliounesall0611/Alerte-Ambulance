<!-- resources/views/alertes/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails Alerte #' . $alerte->id)

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                Alerte #{{ $alerte->id }}
            </h2>
            <p class="text-muted">Détails complets de l'intervention</p>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="row g-4">
        <!-- Informations principales -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span>
                            <i class="fas fa-info-circle me-2 text-primary"></i>
                            Informations
                        </span>
                        <div>
                            <span class="badge-status {{ $alerte->statut_color == 'warning' ? 'badge-envoyee' : ($alerte->statut_color == 'info' ? 'badge-recue' : ($alerte->statut_color == 'primary' ? 'badge-en_route' : ($alerte->statut_color == 'success' ? 'badge-arrivee' : ($alerte->statut_color == 'secondary' ? 'badge-terminee' : 'badge-annulee')))) }}">
                                <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                {{ $alerte->statut_label }}
                            </span>
                            <span class="badge bg-{{ $alerte->niveau_urgence == 'critique' ? 'danger' : ($alerte->niveau_urgence == 'elevee' ? 'warning' : 'secondary') }} ms-2">
                                {{ $alerte->niveau_urgence_label }}
                            </span>
                        </div>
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
                                <i class="fas fa-map-marker-alt me-1"></i> Localisation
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
                                <i class="fas fa-flag me-1"></i> Point de rendez-vous
                            </label>
                            <p class="mb-0">{{ $alerte->point_rdv ?? 'Non spécifié' }}</p>
                        </div>
                    </div>

                    @if($alerte->premiers_soins)
                        <div class="mb-3">
                            <label class="text-muted small text-uppercase fw-bold">
                                <i class="fas fa-first-aid me-1"></i> Premiers soins suggérés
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
                    <i class="fas fa-truck-medical me-2 text-primary"></i>
                    Ambulance
                </div>
                <div class="card-body">
                    @if($alerte->ambulance)
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-ambulance fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0">{{ $alerte->ambulance->immatriculation }}</h6>
                                <small class="text-muted">{{ $alerte->ambulance->marque }} {{ $alerte->ambulance->modele }}</small>
                            </div>
                        </div>
                        @if($alerte->ambulance->chauffeur)
                            <hr>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user fa-2x text-muted me-3"></i>
                                <div>
                                    <h6 class="mb-0">{{ $alerte->ambulance->chauffeur->name }}</h6>
                                    <small class="text-muted">Chauffeur</small>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-truck-medical fa-3x text-muted mb-2 d-block"></i>
                            <p class="text-muted mb-0">Aucune ambulance assignée</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Chronologie -->
            <div class="card-modern">
                <div class="card-header">
                    <i class="fas fa-clock me-2 text-primary"></i>
                    Chronologie
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="d-flex mb-3">
                            <div class="me-3 text-center">
                                <i class="fas fa-clock text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted">{{ $alerte->date_heure->format('d/m/Y H:i') }}</small>
                                <p class="mb-0">Alerte envoyée</p>
                            </div>
                        </div>

                        @if($alerte->prise_en_charge_at)
                            <div class="d-flex mb-3">
                                <div class="me-3 text-center">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted">{{ $alerte->prise_en_charge_at->format('d/m/Y H:i') }}</small>
                                    <p class="mb-0">Prise en charge</p>
                                </div>
                            </div>
                        @endif

                        @if($alerte->depart_ambulance_at)
                            <div class="d-flex mb-3">
                                <div class="me-3 text-center">
                                    <i class="fas fa-truck-moving text-primary"></i>
                                </div>
                                <div>
                                    <small class="text-muted">{{ $alerte->depart_ambulance_at->format('d/m/Y H:i') }}</small>
                                    <p class="mb-0">Départ de l'ambulance</p>
                                </div>
                            </div>
                        @endif

                        @if($alerte->arrivee_sur_place_at)
                            <div class="d-flex mb-3">
                                <div class="me-3 text-center">
                                    <i class="fas fa-flag-checkered text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted">{{ $alerte->arrivee_sur_place_at->format('d/m/Y H:i') }}</small>
                                    <p class="mb-0">Arrivée sur place</p>
                                </div>
                            </div>
                        @endif

                        @if($alerte->terminee_at)
                            <div class="d-flex">
                                <div class="me-3 text-center">
                                    <i class="fas fa-check-double text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted">{{ $alerte->terminee_at->format('d/m/Y H:i') }}</small>
                                    <p class="mb-0">Intervention terminée</p>
                                </div>
                            </div>
                        @endif

                        {{-- Journal des changements (HistoriqueAlerte) --}}
                        @if($alerte->historique && $alerte->historique->count() > 0)
                            <hr>
                            @foreach($alerte->historique as $h)
                                <div class="d-flex mb-3">
                                    <div class="me-3 text-center">
                                        <i class="fas fa-history text-secondary"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">{{ $h->created_at ? $h->created_at->format('d/m/Y H:i') : '' }} • {{ $h->utilisateur ? $h->utilisateur->name : 'Système' }}</small>
                                        <p class="mb-0"><strong>{{ $h->ancien_statut_label ?? $h->ancien_statut }} → {{ $h->nouveau_statut_label ?? $h->nouveau_statut }}</strong>@if($h->commentaire) — <em>{{ $h->commentaire }}</em>@endif</p>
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
                <i class="fas fa-map-marked-alt me-2 text-primary"></i>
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
                            <i class="fas fa-check me-1"></i> Prendre en charge
                        </button>
                    @endif
                    @if($alerte->statut === 'recue')
                        <button class="btn-gradient-primary" onclick="startIntervention({{ $alerte->id }})">
                            <i class="fas fa-play me-1"></i> Démarrer l'intervention
                        </button>
                    @endif
                    @if($alerte->statut === 'en_route')
                        <button class="btn-gradient-success" onclick="arriveIntervention({{ $alerte->id }})">
                            <i class="fas fa-flag-checkered me-1"></i> Arrivée sur place
                        </button>
                    @endif
                    @if($alerte->statut === 'arrivee')
                        <button class="btn-gradient-success" onclick="completeIntervention({{ $alerte->id }})">
                            <i class="fas fa-check-double me-1"></i> Terminer
                        </button>
                    @endif
                    <button class="btn btn-outline-danger" onclick="cancelAlerte({{ $alerte->id }})">
                        <i class="fas fa-times me-1"></i> Annuler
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
                NotificationSystem.success('Alerte prise en charge');
                location.reload();
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Erreur lors de la prise en charge';
                NotificationSystem.error(message);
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
            NotificationSystem.success('Départ vers l\'intervention');
            location.reload();
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Erreur lors du départ';
            NotificationSystem.error(message);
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
            NotificationSystem.success('Arrivée sur place');
            location.reload();
        },
        error: function(xhr) {
            const message = xhr.responseJSON?.message || 'Erreur lors de l\'arrivée';
            NotificationSystem.error(message);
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
                }
                location.reload();
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Erreur lors de la clôture de l\'intervention';
                if (window.NotificationSystem?.error) {
                    NotificationSystem.error(message);
                } else {
                    alert(message);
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
                NotificationSystem.success('Alerte annulée');
                location.reload();
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Erreur lors de l\'annulation';
                NotificationSystem.error(message);
            }
        });
    }
}
</script>
@endpush
@endsection
