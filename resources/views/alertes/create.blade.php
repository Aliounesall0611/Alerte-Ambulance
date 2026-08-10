<!-- resources/views/alertes/create.blade.php -->
@extends('layouts.app')

@section('title', 'Nouvelle Alerte - Gestion des Urgences')

@section('content')
<style>
    :root {
        --primary: #DC2626;
        --primary-dark: #B91C1C;
        --primary-light: #EF4444;
        --primary-gradient: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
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

    .alert-header {
        background: var(--primary-gradient);
        border-radius: var(--radius);
        padding: 40px 48px;
        color: white;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(220, 38, 38, 0.3);
    }

    .alert-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .alert-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }

    .alert-header h2 {
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 8px;
        position: relative;
        z-index: 2;
    }

    .alert-header p {
        opacity: 0.9;
        margin-bottom: 0;
        position: relative;
        z-index: 2;
        font-size: 1.1rem;
    }

    .alert-header .badge-urgence {
        background: rgba(255,255,255,0.2);
        padding: 8px 24px;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 700;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 2;
        text-transform: uppercase;
        letter-spacing: 0.05em;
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

    .card-modern .card-body {
        padding: 36px;
    }

    .card-modern .card-header {
        background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
        border-bottom: 1px solid rgba(0,0,0,0.08);
        padding: 20px 28px;
        font-weight: 700;
    }

    .form-label-custom {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--dark);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-label-custom .required {
        color: var(--primary);
        font-size: 1.2rem;
    }

    .form-control-custom {
        border: 2px solid #E2E8F0;
        border-radius: var(--radius-sm);
        padding: 14px 18px;
        width: 100%;
        transition: var(--transition);
        font-size: 1rem;
        background: white;
        color: var(--dark);
    }

    .form-control-custom:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
    }

    .form-control-custom.is-invalid {
        border-color: #EF4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .form-control-custom::placeholder {
        color: #94A3B8;
    }

    textarea.form-control-custom {
        resize: vertical;
        min-height: 120px;
    }

    .btn-submit {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 16px 48px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 1.1rem;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 12px;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(220, 38, 38, 0.4);
        color: white;
    }

    .btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    .btn-outline-secondary-custom {
        border: 2px solid #E2E8F0;
        color: var(--gray);
        background: transparent;
        padding: 14px 32px;
        border-radius: var(--radius-sm);
        font-weight: 700;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-outline-secondary-custom:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
        border-color: #CBD5E1;
    }

    .ambulance-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
        color: #065F46;
        padding: 8px 18px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.85rem;
        box-shadow: 0 2px 8px rgba(5, 150, 105, 0.2);
    }

    .ambulance-pill .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #059669;
        animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }

    .ambulance-pill.warning {
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        color: #92400E;
    }

    .ambulance-pill.warning .dot {
        background: #D97706;
    }

    #map {
        height: 320px;
        border-radius: var(--radius-sm);
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    .fade-in-up {
        animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .slide-in-right {
        animation: slideInRight 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(30px); }
        to { opacity: 1; transform: translateX(0); }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .alert-header {
            padding: 32px 36px;
        }
        .alert-header h2 {
            font-size: 1.6rem;
        }
        .card-modern .card-body {
            padding: 28px;
        }
    }

    @media (max-width: 768px) {
        .alert-header {
            padding: 24px 28px;
        }
        .alert-header::before {
            width: 300px;
            height: 300px;
        }
        .alert-header h2 {
            font-size: 1.4rem;
        }
        .alert-header p {
            font-size: 1rem;
        }
        .card-modern .card-body {
            padding: 24px;
        }
        .btn-submit, .btn-outline-secondary-custom {
            width: 100%;
            justify-content: center;
        }
        .form-control-custom {
            padding: 12px 16px;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 576px) {
        .alert-header {
            padding: 20px 24px;
        }
        .alert-header h2 {
            font-size: 1.2rem;
        }
        .card-modern .card-body {
            padding: 20px;
        }
        .btn-submit, .btn-outline-secondary-custom {
            padding: 12px 24px;
            font-size: 1rem;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="alert-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Nouvelle alerte
                </h2>
                <p>Signalez une urgence rapidement et précisément</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="badge-urgence">
                    <i class="bi bi-circle-fill text-danger me-1" style="font-size: 8px;"></i>
                    URGENCE 24/7
                </span>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light ms-2" style="border-radius: 20px;">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Formulaire -->
            <div class="card-modern">
                <div class="card-body">
                    @if(auth()->user()->isAdmin())
                    <!-- Section pour admins : Sélection du patient -->
                    <div class="mb-4 p-3 bg-info bg-opacity-10 rounded-3">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-person-plus-fill me-2"></i>Informations du patient
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">
                                    <span class="required">*</span> Sélectionner un étudiant existant
                                </label>
                                <select class="form-control-custom" name="etudiant_id" id="etudiant_id">
                                    <option value="">-- Choisir un étudiant --</option>
                                    @if(isset($etudiants))
                                        @foreach($etudiants as $etudiant)
                                            <option value="{{ $etudiant->id }}">
                                                {{ $etudiant->full_name }} ({{ $etudiant->code_permanent }})
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="text-center text-muted py-2">
                                    <small>OU créer un nouveau profil patient</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Nom du patient</label>
                                <input type="text" class="form-control-custom" name="nom_patient" id="nom_patient" placeholder="Nom du patient">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Prénom du patient</label>
                                <input type="text" class="form-control-custom" name="prenom_patient" id="prenom_patient" placeholder="Prénom du patient">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Email de contact</label>
                                <input type="email" class="form-control-custom" name="email_contact" id="email_contact" placeholder="email@exemple.com">
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- Statut ambulances + sélection -->
                    <div class="mb-4 p-3 bg-light rounded-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <span class="fw-bold">
                                <i class="bi bi-truck" style="color: var(--primary);"></i>
                                Ambulances disponibles
                            </span>
                            <small class="text-muted">Choisissez une ambulance si vous souhaitez l'affecter directement</small>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex flex-wrap gap-2" id="ambulance-status">
                                @if(isset($ambulances) && $ambulances->count() > 0)
                                    @foreach($ambulances as $amb)
                                        <span class="ambulance-pill" title="{{ $amb->immatriculation }}">
                                            <span class="dot"></span>
                                            {{ $amb->immatriculation }} @if($amb->chauffeur) — {{ $amb->chauffeur->name }}@endif
                                        </span>
                                    @endforeach
                                @else
                                    <span class="ambulance-pill warning">
                                        <span class="dot"></span>
                                        Aucune ambulance disponible
                                    </span>
                                @endif
                            </div>

                            <div class="mt-2">
                                <label class="form-label-custom" for="ambulance_id">Affecter une ambulance (optionnel)</label>
                                <select id="ambulance_id" name="ambulance_id" class="form-control-custom">
                                    <option value="">Aucune (laisser le système affecter)</option>
                                    @if(isset($ambulances))
                                        @foreach($ambulances as $amb)
                                            <option value="{{ $amb->id }}">{{ $amb->immatriculation }} @if($amb->chauffeur) — {{ $amb->chauffeur->name }}@endif</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    <form id="alerte-form">
                        @csrf
                        <div id="gps-message"></div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label-custom" for="description_etat">
                                <i class="bi bi-file-medical-fill" style="color: var(--primary);"></i>
                                Description de l'état
                                <span class="required">*</span>
                            </label>
                            <textarea id="description_etat" name="description_etat" rows="4"
                                      class="form-control-custom"
                                      placeholder="Décrivez précisément les symptômes, le type de malaise, l'état de la victime..."
                                      required></textarea>
                            <div class="mt-1">
                                <small class="text-muted"><i class="bi bi-info-circle-fill me-1"></i> Minimum 10 caractères</small>
                                <span class="text-muted float-end" id="char-count">0 / 1000</span>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Localisation -->
                            <div class="col-md-7 mb-3">
                                <label class="form-label-custom" for="localisation">
                                    <i class="bi bi-geo-alt-fill" style="color: var(--primary);"></i>
                                    Localisation
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input id="localisation" name="localisation" type="text"
                                           class="form-control-custom"
                                           placeholder="Adresse ou lieu précis"
                                           style="border-radius: 12px 0 0 12px;" required>
                                    <button type="button" class="btn" style="background: var(--primary); color: white; border-radius: 0 12px 12px 0; padding: 0 16px;" onclick="getLocation()">
                                        <i class="bi bi-crosshair"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Niveau d'urgence -->
                            <div class="col-md-5 mb-3">
                                <label class="form-label-custom" for="niveau_urgence">
                                    <i class="bi bi-exclamation-triangle-fill" style="color: var(--primary);"></i>
                                    Niveau d'urgence
                                </label>
                                <select id="niveau_urgence" name="niveau_urgence" class="form-control-custom">
                                    <option value="normale">🟢 Normale</option>
                                    <option value="elevee">🟡 Élevée</option>
                                    <option value="critique" selected>🔴 Critique</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Téléphone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom" for="telephone_contact">
                                    <i class="bi bi-telephone-fill" style="color: var(--primary);"></i>
                                    Téléphone de contact
                                </label>
                                <input id="telephone_contact" name="telephone_contact" type="text"
                                       class="form-control-custom"
                                       placeholder="+221 77 123 4567">
                            </div>

                            <!-- Point de rendez-vous -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom" for="point_rdv">
                                    <i class="bi bi-flag-fill" style="color: var(--primary);"></i>
                                    Point de rendez-vous
                                </label>
                                <input id="point_rdv" name="point_rdv" type="text"
                                       class="form-control-custom"
                                       placeholder="Entrée principale, porte B...">
                            </div>
                        </div>

                        <!-- Premiers soins -->
                        <div class="mb-3">
                            <label class="form-label-custom" for="premiers_soins">
                                <i class="bi bi-heart-pulse-fill" style="color: #10B981;"></i>
                                Premiers soins suggérés
                            </label>
                            <input id="premiers_soins" name="premiers_soins" type="text"
                                   class="form-control-custom"
                                   placeholder="Position latérale de sécurité, massage cardiaque...">
                        </div>

                        <!-- GPS Coordinates -->
                        <input type="hidden" id="latitude" name="latitude">
                        <input type="hidden" id="longitude" name="longitude">

                        <!-- Actions -->
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <button type="reset" class="btn-outline-secondary-custom">
                                <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                            </button>
                            <button type="submit" class="btn-submit flex-grow-1" id="submit-alerte">
                                <i class="bi bi-send-fill"></i> Envoyer l'alerte
                            </button>
                        </div>
                    </form>

                    <div id="form-messages" class="mt-3"></div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Carte -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-map-fill" style="color: var(--primary);"></i>
                    Localisation
                    <span class="badge bg-light text-dark ms-auto" id="gps-status">
                        <i class="bi bi-satellite-fill me-1"></i> GPS
                    </span>
                </div>
                <div class="card-body p-0">
                    <div id="map"></div>
                </div>
                <div class="p-3 bg-light border-top">
                    <small class="text-muted">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Cliquez sur la carte pour ajuster la position
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<script>
let map, marker;

// Initialiser la carte
function initMap(lat = 14.7167, lng = -17.4677) {
    map = L.map('map').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const redIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    marker = L.marker([lat, lng], { draggable: true, icon: redIcon }).addTo(map);

    marker.on('dragend', function(e) {
        const pos = marker.getLatLng();
        updateLocation(pos.lat, pos.lng);
    });

    map.on('click', function(e) {
        const pos = e.latlng;
        marker.setLatLng(pos);
        updateLocation(pos.lat, pos.lng);
    });
}

// Mettre à jour la position
function updateLocation(lat, lng) {
    $('#latitude').val(lat);
    $('#longitude').val(lng);
    $('#gps-status').html('<i class="bi bi-check-circle-fill text-success me-1"></i> Position définie');

    $.get(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18`)
        .done(function(data) {
            if (data.display_name) {
                $('#localisation').val(data.display_name);
            }
        })
        .fail(function() {
            $('#localisation').val(`${lat}, ${lng}`);
        });
}

// Obtenir la position GPS
function showGpsMessage(type, message) {
    const alertClass = type === 'error' ? 'alert-danger' : 'alert-success';
    $('#gps-message').html(`
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `);
}

function getLocation() {
    if (!navigator.geolocation) {
        showGpsMessage('error', 'Votre navigateur ne supporte pas la géolocalisation. Activez-la pour envoyer la position exacte de l’appareil.');
        $('#gps-status').html('<i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> GPS non supporté');
        return;
    }

    $('#gps-status').html('<i class="bi bi-arrow-repeat bi-spin me-1"></i> Recherche...');

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;

            map.setView([lat, lng], 15);
            marker.setLatLng([lat, lng]);
            updateLocation(lat, lng);

            $('#gps-status').html('<i class="bi bi-check-circle-fill text-success me-1"></i> Position exacte capturée');
            showGpsMessage('success', 'Position GPS exacte enregistrée. L’alerte sera envoyée avec la position de l’appareil.');
        },
        function(err) {
            $('#gps-status').html('<i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Position impossible');
            showGpsMessage('error', 'Impossible de récupérer la position GPS. Vérifiez les permissions de géolocalisation dans le navigateur.');
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

// La liste des ambulances est rendue côté serveur via la variable $ambulances

// Compteur de caractères
$('#description_etat').on('input', function() {
    const count = $(this).val().length;
    $('#char-count').text(count + ' / 1000');
    if (count > 1000) {
        $('#char-count').css('color', '#EF4444');
    } else {
        $('#char-count').css('color', '#94A3B8');
    }
});

// Soumettre le formulaire
$('#alerte-form').on('submit', function(e) {
    e.preventDefault();

    const btn = $('#submit-alerte');
    btn.prop('disabled', true).html(
        '<i class="bi bi-arrow-repeat bi-spin me-2"></i> Envoi en cours...'
    );

    const latitude = $('#latitude').val();
    const longitude = $('#longitude').val();

    if (!latitude || !longitude) {
        showGpsMessage('error', 'La position GPS de l’appareil est requise. Activez la géolocalisation et rechargez la page si nécessaire.');
        btn.prop('disabled', false).html(
            '<i class="bi bi-send-fill me-2"></i> Envoyer l\'alerte'
        );
        return;
    }

    const data = {
        description_etat: $('#description_etat').val(),
        localisation: $('#localisation').val(),
        latitude: latitude,
        longitude: longitude,
        niveau_urgence: $('#niveau_urgence').val(),
        telephone_contact: $('#telephone_contact').val(),
        point_rdv: $('#point_rdv').val(),
        premiers_soins: $('#premiers_soins').val(),
        ambulance_id: $('#ambulance_id').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };

    $.ajax({
        url: '/alertes',
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        data: data,
        statusCode: {
            401: function() {
                showGpsMessage('error', 'Vous devez être connecté pour envoyer une alerte.');
            },
            419: function() {
                showGpsMessage('error', 'Session expirée ou jeton CSRF invalide. Rechargez la page et réessayez.');
            }
        },
        success: function(response) {
            $('#form-messages').html(`
                <div class="alert alert-success alert-dismissible fade show slide-in-right">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    ${response.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
            $('#alerte-form')[0].reset();
            $('#char-count').text('0 / 1000');
            showToast('✅ Alerte envoyée avec succès !', 'success');
            setTimeout(() => {
                window.location.href = '{{ route("alertes.index") }}';
            }, 3000);
        },
        error: function(xhr) {
            console.error('Alerte create error', xhr.status, xhr.statusText, xhr.responseText);

            let errors = '<li>Une erreur est survenue</li>';
            if (xhr.status === 419) {
                errors = '<li>Session expirée ou jeton CSRF invalide. Rechargez la page et réessayez.</li>';
            } else if (xhr.status === 401) {
                errors = '<li>Vous devez être connecté pour envoyer une alerte.</li>';
            } else if (xhr.responseJSON?.errors) {
                errors = Object.values(xhr.responseJSON.errors)
                    .map(e => `<li>${e[0]}</li>`)
                    .join('');
            } else if (xhr.responseJSON?.message) {
                errors = `<li>${xhr.responseJSON.message}</li>`;
            } else if (xhr.responseText) {
                const trimmed = xhr.responseText.substring(0, 400);
                errors = `<li>${xhr.status} ${xhr.statusText}: ${trimmed}</li>`;
            }
            $('#form-messages').html(`
                <div class="alert alert-danger alert-dismissible fade show slide-in-right">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <ul class="mb-0">${errors}</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
        },
        complete: function() {
            btn.prop('disabled', false).html(
                '<i class="bi bi-send-fill me-2"></i> Envoyer l\'alerte'
            );
        }
    });
});

// Initialisation
$(document).ready(function() {
    initMap();
    getLocation();
});
</script>
@endpush
@endsection
