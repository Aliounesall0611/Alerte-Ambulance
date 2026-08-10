<!-- resources/views/etudiants/create.blade.php -->
@extends('layouts.app')

@section('title', 'Ajouter un étudiant')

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
                <i class="bi bi-person-plus-fill me-2" style="color: #FF3B30;"></i>Ajouter un étudiant
            </h2>
            <p class="text-muted">Créez un nouveau compte étudiant</p>
        </div>
        <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <!-- Formulaire -->
    <div class="card-modern">
        <div class="card-header">
            <i class="bi bi-person-graduate me-2" style="color: #FF3B30;"></i>
            Informations de l'étudiant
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

            <form method="POST" action="{{ route('etudiants.store') }}" id="create-form">
                @csrf

                <div class="row">
                    <!-- Prénom -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="prenom">
                            Prénom <span class="required">*</span>
                        </label>
                        <input id="prenom" type="text"
                               class="form-control-custom @error('prenom') is-invalid @enderror"
                               name="prenom" value="{{ old('prenom') }}"
                               placeholder="Ex: Jean" required>
                        @error('prenom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nom -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="nom">
                            Nom <span class="required">*</span>
                        </label>
                        <input id="nom" type="text"
                               class="form-control-custom @error('nom') is-invalid @enderror"
                               name="nom" value="{{ old('nom') }}"
                               placeholder="Ex: Dupont" required>
                        @error('nom')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="email">
                            Email <span class="required">*</span>
                        </label>
                        <input id="email" type="email"
                               class="form-control-custom @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}"
                               placeholder="exemple@udb.edu.sn" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Code Permanent -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="code_permanent">
                            Code Permanent <span class="required">*</span>
                        </label>
                        <input id="code_permanent" type="text"
                               class="form-control-custom @error('code_permanent') is-invalid @enderror"
                               name="code_permanent" value="{{ old('code_permanent') }}"
                               placeholder="Ex: ETU2024001" required>
                        <small class="text-muted">Le mot de passe initial sera ce code</small>
                        @error('code_permanent')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Téléphone -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="telephone">
                            Téléphone
                        </label>
                        <input id="telephone" type="text"
                               class="form-control-custom @error('telephone') is-invalid @enderror"
                               name="telephone" value="{{ old('telephone') }}"
                               placeholder="+221 77 123 4567">
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date de naissance -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="date_naissance">
                            Date de naissance
                        </label>
                        <input id="date_naissance" type="date"
                               class="form-control-custom @error('date_naissance') is-invalid @enderror"
                               name="date_naissance" value="{{ old('date_naissance') }}">
                        @error('date_naissance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Classe -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="classe">
                            Classe
                        </label>
                        <select id="classe" name="classe" class="form-control-custom @error('classe') is-invalid @enderror">
                            <option value="">Sélectionner une classe</option>
                            <option value="L1" {{ old('classe') == 'L1' ? 'selected' : '' }}>L1</option>
                            <option value="L2" {{ old('classe') == 'L2' ? 'selected' : '' }}>L2</option>
                            <option value="L3" {{ old('classe') == 'L3' ? 'selected' : '' }}>L3</option>
                            <option value="M1" {{ old('classe') == 'M1' ? 'selected' : '' }}>M1</option>
                            <option value="M2" {{ old('classe') == 'M2' ? 'selected' : '' }}>M2</option>
                        </select>
                        @error('classe')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Filière -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="filiere">
                            Filière
                        </label>
                        <select id="filiere" name="filiere" class="form-control-custom @error('filiere') is-invalid @enderror">
                            <option value="">Sélectionner une filière</option>
                            <option value="Informatique" {{ old('filiere') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                            <option value="Mathématiques" {{ old('filiere') == 'Mathématiques' ? 'selected' : '' }}>Mathématiques</option>
                            <option value="Physique" {{ old('filiere') == 'Physique' ? 'selected' : '' }}>Physique</option>
                            <option value="Chimie" {{ old('filiere') == 'Chimie' ? 'selected' : '' }}>Chimie</option>
                            <option value="Biologie" {{ old('filiere') == 'Biologie' ? 'selected' : '' }}>Biologie</option>
                        </select>
                        @error('filiere')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <!-- Lieu de naissance -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="lieu_naissance">
                            Lieu de naissance
                        </label>
                        <input id="lieu_naissance" type="text"
                               class="form-control-custom @error('lieu_naissance') is-invalid @enderror"
                               name="lieu_naissance" value="{{ old('lieu_naissance') }}"
                               placeholder="Ex: Dakar">
                        @error('lieu_naissance')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Contact d'urgence -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="contact_urgence">
                            Contact d'urgence
                        </label>
                        <input id="contact_urgence" type="text"
                               class="form-control-custom @error('contact_urgence') is-invalid @enderror"
                               name="contact_urgence" value="{{ old('contact_urgence') }}"
                               placeholder="+221 77 000 0000">
                        @error('contact_urgence')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Adresse -->
                <div class="mb-3">
                    <label class="form-label-custom" for="adresse">
                        Adresse
                    </label>
                    <textarea id="adresse" name="adresse"
                              class="form-control-custom @error('adresse') is-invalid @enderror"
                              rows="3" placeholder="Adresse complète">{{ old('adresse') }}</textarea>
                    @error('adresse')
                        <div class="invalid-feedback">{{ $message }}</div>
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
    // Loading state on submit
    $('#create-form').on('submit', function() {
        const btn = $('#submit-btn');
        btn.html('<i class="bi bi-arrow-repeat bi-spin me-1"></i> Enregistrement...');
        btn.prop('disabled', true);
    });
</script>
@endpush
@endsection
