<!-- resources/views/etudiants/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier un étudiant')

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

    .btn-danger-custom {
        background: #EF4444;
        color: white;
        border: none;
        padding: 12px 32px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-danger-custom:hover {
        background: #DC2626;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
        color: white;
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

    .avatar-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 2rem;
        margin: 0 auto 16px;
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
        .btn-primary-custom, .btn-secondary-custom, .btn-danger-custom {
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
                <i class="bi bi-person-fill-gear me-2" style="color: #FF3B30;"></i>Modifier un étudiant
            </h2>
            <p class="text-muted">Mettez à jour les informations de l'étudiant</p>
        </div>
        <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <!-- Formulaire -->
    <div class="card-modern">
        <div class="card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-circle">
                    {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                </div>
                <div>
                    <h5 class="mb-0">{{ $etudiant->prenom }} {{ $etudiant->nom }}</h5>
                    <small class="text-muted">Code: {{ $etudiant->code_permanent }}</small>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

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

            <form method="POST" action="{{ route('etudiants.update', $etudiant->id) }}" id="edit-form">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Prénom -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="prenom">
                            Prénom <span class="required">*</span>
                        </label>
                        <input id="prenom" type="text"
                               class="form-control-custom @error('prenom') is-invalid @enderror"
                               name="prenom" value="{{ old('prenom', $etudiant->prenom) }}"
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
                               name="nom" value="{{ old('nom', $etudiant->nom) }}"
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
                               name="email" value="{{ old('email', $etudiant->email) }}"
                               placeholder="exemple@udb.edu.sn" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Code Permanent (lecture seule) -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="code_permanent">
                            Code Permanent
                        </label>
                        <input id="code_permanent" type="text"
                               class="form-control-custom"
                               value="{{ $etudiant->code_permanent }}"
                               readonly disabled>
                        <small class="text-muted">Le code permanent ne peut pas être modifié</small>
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
                               name="telephone" value="{{ old('telephone', $etudiant->telephone) }}"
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
                               name="date_naissance" value="{{ old('date_naissance', $etudiant->date_naissance) }}">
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
                            <option value="L1" {{ old('classe', $etudiant->classe) == 'L1' ? 'selected' : '' }}>L1</option>
                            <option value="L2" {{ old('classe', $etudiant->classe) == 'L2' ? 'selected' : '' }}>L2</option>
                            <option value="L3" {{ old('classe', $etudiant->classe) == 'L3' ? 'selected' : '' }}>L3</option>
                            <option value="M1" {{ old('classe', $etudiant->classe) == 'M1' ? 'selected' : '' }}>M1</option>
                            <option value="M2" {{ old('classe', $etudiant->classe) == 'M2' ? 'selected' : '' }}>M2</option>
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
                            <option value="Informatique" {{ old('filiere', $etudiant->filiere) == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                            <option value="Mathématiques" {{ old('filiere', $etudiant->filiere) == 'Mathématiques' ? 'selected' : '' }}>Mathématiques</option>
                            <option value="Physique" {{ old('filiere', $etudiant->filiere) == 'Physique' ? 'selected' : '' }}>Physique</option>
                            <option value="Chimie" {{ old('filiere', $etudiant->filiere) == 'Chimie' ? 'selected' : '' }}>Chimie</option>
                            <option value="Biologie" {{ old('filiere', $etudiant->filiere) == 'Biologie' ? 'selected' : '' }}>Biologie</option>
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
                               name="lieu_naissance" value="{{ old('lieu_naissance', $etudiant->lieu_naissance) }}"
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
                               name="contact_urgence" value="{{ old('contact_urgence', $etudiant->contact_urgence) }}"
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
                              rows="3" placeholder="Adresse complète">{{ old('adresse', $etudiant->adresse) }}</textarea>
                    @error('adresse')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Boutons -->
                <div class="d-flex flex-wrap gap-2 justify-content-between mt-4">
                    <button type="button" class="btn-danger-custom" onclick="deleteEtudiant({{ $etudiant->id }})">
                        <i class="bi bi-trash3-fill me-1"></i> Supprimer
                    </button>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="reset" class="btn-secondary-custom">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                        </button>
                        <button type="submit" class="btn-primary-custom" id="submit-btn">
                            <i class="bi bi-save me-1"></i> Mettre à jour
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Loading state on submit
    $('#edit-form').on('submit', function() {
        const btn = $('#submit-btn');
        btn.html('<i class="bi bi-arrow-repeat bi-spin me-1"></i> Mise à jour...');
        btn.prop('disabled', true);
    });

    function deleteEtudiant(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ? Cette action est irréversible.')) {
            $.ajax({
                url: `/api/etudiants/${id}`,
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token'),
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    showToast('Étudiant supprimé avec succès', 'success');
                    window.location.href = '{{ route("etudiants.index") }}';
                },
                error: function() {
                    showToast('Erreur lors de la suppression', 'danger');
                }
            });
        }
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
