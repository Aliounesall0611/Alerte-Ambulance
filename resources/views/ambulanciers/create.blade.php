<!-- resources/views/ambulanciers/create.blade.php -->
@extends('layouts.app')

@section('title', 'Ajouter un ambulancier')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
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
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-modern .card-header i {
        color: var(--primary);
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
        .d-flex.justify-content-end {
            flex-direction: column;
            gap: 8px;
        }
    }
</style>

<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-heart me-2" style="color: #FF3B30;"></i>Ajouter un ambulancier
            </h2>
            <p class="text-muted">Créez un nouveau compte chauffeur d'ambulance</p>
        </div>
        <a href="{{ route('ambulanciers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card-modern">
        <div class="card-header">
            <i class="bi bi-info-circle-fill me-2"></i>
            Informations de l'ambulancier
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

            <form method="POST" action="{{ route('ambulanciers.store') }}" id="create-form">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="name">
                            Nom complet <span class="required">*</span>
                        </label>
                        <input id="name" type="text"
                               class="form-control-custom @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name') }}"
                               placeholder="Jean Dupont" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="email">
                            Email <span class="required">*</span>
                        </label>
                        <input id="email" type="email"
                               class="form-control-custom @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}"
                               placeholder="ambulancier@udb.edu.sn" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="telephone">
                            Téléphone <span class="required">*</span>
                        </label>
                        <input id="telephone" type="text"
                               class="form-control-custom @error('telephone') is-invalid @enderror"
                               name="telephone" value="{{ old('telephone') }}"
                               placeholder="+221 77 123 4567" required>
                        @error('telephone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="adresse">
                            Adresse
                        </label>
                        <input id="adresse" type="text"
                               class="form-control-custom @error('adresse') is-invalid @enderror"
                               name="adresse" value="{{ old('adresse') }}"
                               placeholder="Ex: Dakar, Sicap Liberté">
                        @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password">
                            Mot de passe <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <input id="password" type="password"
                                   class="form-control-custom @error('password') is-invalid @enderror"
                                   name="password" placeholder="••••••••" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword" style="border-radius: 0 12px 12px 0;">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password_confirmation">
                            Confirmation <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <input id="password_confirmation" type="password"
                                   class="form-control-custom"
                                   name="password_confirmation" placeholder="••••••••" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePasswordConfirm" style="border-radius: 0 12px 12px 0;">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end mt-3">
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
    // Toggle password visibility
    document.getElementById('togglePassword')?.addEventListener('click', function() {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-fill');
            icon.classList.add('bi-eye-slash-fill');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash-fill');
            icon.classList.add('bi-eye-fill');
        }
    });

    document.getElementById('togglePasswordConfirm')?.addEventListener('click', function() {
        const input = document.getElementById('password_confirmation');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-fill');
            icon.classList.add('bi-eye-slash-fill');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash-fill');
            icon.classList.add('bi-eye-fill');
        }
    });

    // Loading state on submit
    document.getElementById('create-form')?.addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.innerHTML = '<i class="bi bi-arrow-repeat bi-spin me-1"></i> Enregistrement...';
        btn.disabled = true;
    });
</script>
@endpush
@endsection
