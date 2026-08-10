<!-- resources/views/ambulances/create.blade.php -->
@extends('layouts.app')

@section('title', 'Ajouter une ambulance')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
    }

    .form-control-custom {
        border: 2px solid #E2E8F0;
        border-radius: 12px;
        padding: 12px 16px;
        width: 100%;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        background: white;
    }

    .form-control-custom:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.1);
    }

    .form-control-custom.is-invalid {
        border-color: #EF4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .form-label-custom {
        font-weight: 600;
        font-size: 0.9rem;
        color: #1E293B;
        margin-bottom: 6px;
    }

    .form-label-custom .required {
        color: var(--primary);
        margin-left: 2px;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: var(--primary);
    }

    .form-check-label {
        font-size: 0.9rem;
        color: #1E293B;
    }

    .btn-primary-custom {
        background: var(--primary);
        color: white;
        border: none;
        padding: 12px 32px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary-custom:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 59, 48, 0.3);
        color: white;
    }

    .btn-secondary-custom {
        background: #F1F5F9;
        color: #475569;
        border: none;
        padding: 12px 32px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-secondary-custom:hover {
        background: #E2E8F0;
        transform: translateY(-2px);
        color: #1E293B;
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
        padding: 20px 24px;
        font-weight: 600;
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

    @media (max-width: 768px) {
        .card-modern .card-body {
            padding: 16px;
        }
        .btn-primary-custom, .btn-secondary-custom {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-truck me-2" style="color: #FF3B30;"></i>Ajouter une ambulance
            </h2>
            <p class="text-muted">Enregistrez un nouveau véhicule dans le parc</p>
        </div>
        <a href="{{ route('ambulances.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <!-- Formulaire -->
    <div class="card-modern">
        <div class="card-header">
            <i class="bi bi-info-circle-fill me-2" style="color: #FF3B30;"></i>
            Informations du véhicule
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    Veuillez corriger les erreurs ci-dessous
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <ul class="mt-2 mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('ambulances.store') }}" id="create-form">
                @csrf

                <div class="row">
                    <!-- Immatriculation -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="immatriculation">
                            Immatriculation <span class="required">*</span>
                        </label>
                        <input id="immatriculation" type="text"
                               class="form-control-custom @error('immatriculation') is-invalid @enderror"
                               name="immatriculation" value="{{ old('immatriculation') }}"
                               placeholder="Ex: AB-123-CD" required>
                        @error('immatriculation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Marque -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="marque">
                            Marque <span class="required">*</span>
                        </label>
                        <input id="marque" type="text"
                               class="form-control-custom @error('marque') is-invalid @enderror"
                               name="marque" value="{{ old('marque') }}"
                               placeholder="Ex: Mercedes-Benz" required>
                        @error('marque')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Modèle -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="modele">
                            Modèle <span class="required">*</span>
                        </label>
                        <input id="modele" type="text"
                               class="form-control-custom @error('modele') is-invalid @enderror"
                               name="modele" value="{{ old('modele') }}"
                               placeholder="Ex: Sprinter" required>
                        @error('modele')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Année de fabrication -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="annee_fabrication">
                            Année de fabrication
                        </label>
                        <input id="annee_fabrication" type="number"
                               class="form-control-custom @error('annee_fabrication') is-invalid @enderror"
                               name="annee_fabrication" value="{{ old('annee_fabrication') }}"
                               placeholder="Ex: 2022" min="1900" max="{{ date('Y') }}">
                        @error('annee_fabrication')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Capacité -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="capacite">
                            Capacité (places)
                        </label>
                        <input id="capacite" type="number"
                               class="form-control-custom @error('capacite') is-invalid @enderror"
                               name="capacite" value="{{ old('capacite', 6) }}"
                               placeholder="Ex: 6" min="1">
                        @error('capacite')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Statut -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="statut">
                            Statut
                        </label>
                        <select id="statut" name="statut" class="form-control-custom @error('statut') is-invalid @enderror">
                            <option value="disponible" {{ old('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="en_service" {{ old('statut') == 'en_service' ? 'selected' : '' }}>En service</option>
                            <option value="hors_service" {{ old('statut') == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                            <option value="en_maintenance" {{ old('statut') == 'en_maintenance' ? 'selected' : '' }}>En maintenance</option>
                        </select>
                        @error('statut')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Chauffeur -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="chauffeur_id">
                            Chauffeur assigné
                        </label>
                        <select id="chauffeur_id" name="chauffeur_id" class="form-control-custom @error('chauffeur_id') is-invalid @enderror">
                            <option value="">Aucun chauffeur</option>
                            @foreach($chauffeurs ?? [] as $chauffeur)
                                <option value="{{ $chauffeur->id }}" {{ old('chauffeur_id') == $chauffeur->id ? 'selected' : '' }}>
                                    {{ $chauffeur->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('chauffeur_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kilométrage -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="kilometrage">
                            Kilométrage (km)
                        </label>
                        <input id="kilometrage" type="number"
                               class="form-control-custom @error('kilometrage') is-invalid @enderror"
                               name="kilometrage" value="{{ old('kilometrage', 0) }}"
                               placeholder="Ex: 15000" min="0">
                        @error('kilometrage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Équipements -->
                <div class="mb-3">
                    <label class="form-label-custom" for="equipements">
                        Équipements
                    </label>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="equipements[]" value="brancard" id="equip_brancard">
                                <label class="form-check-label" for="equip_brancard">Brancard</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="equipements[]" value="oxygene" id="equip_oxygene">
                                <label class="form-check-label" for="equip_oxygene">Oxygène</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="equipements[]" value="defibrillateur" id="equip_defibrillateur">
                                <label class="form-check-label" for="equip_defibrillateur">Défibrillateur</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="equipements[]" value="trousse_medicale" id="equip_trousse">
                                <label class="form-check-label" for="equip_trousse">Trousse médicale</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="equipements[]" value="moniteur_cardiaque" id="equip_moniteur">
                                <label class="form-check-label" for="equip_moniteur">Moniteur cardiaque</label>
                            </div>
                        </div>
                    </div>
                    @error('equipements')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Boutons -->
                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                    <button type="reset" class="btn-secondary-custom">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                    </button>
                    <button type="submit" class="btn-primary-custom" id="submit-btn">
                        <i class="bi bi-save me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $('#create-form').on('submit', function() {
        const btn = $('#submit-btn');
        btn.html('<i class="bi bi-arrow-repeat bi-spin me-1"></i> Enregistrement...');
        btn.prop('disabled', true);
    });
</script>
@endpush
@endsection
