<!-- resources/views/ambulanciers/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Modifier un ambulancier')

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
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .card-modern .card-body {
        padding: 24px;
    }

    .avatar-edit {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF3B30, #D63031);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-status.active { background: #D1FAE5; color: #065F46; }
    .badge-status.inactive { background: #FEE2E2; color: #991B1B; }

    .input-group-custom {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-group-custom .form-control-custom {
        padding-right: 48px;
    }

    .input-group-custom .btn-toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #94A3B8;
        padding: 4px;
        cursor: pointer;
        transition: color 0.2s;
        z-index: 10;
    }

    .input-group-custom .btn-toggle-password:hover {
        color: var(--primary);
    }

    @media (max-width: 768px) {
        .card-modern .card-body {
            padding: 16px;
        }
        .btn-primary-custom, .btn-secondary-custom, .btn-danger-custom {
            width: 100%;
            text-align: center;
        }
        .d-flex.flex-wrap.gap-2.justify-content-between {
            flex-direction: column;
        }
        .card-modern .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .card-modern .card-header .badge-status {
            align-self: flex-start;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-pencil-fill me-2" style="color: #FF3B30;"></i>Modifier un ambulancier
            </h2>
            <p class="text-muted">Mettez à jour les informations de l'ambulancier</p>
        </div>
        <a href="{{ route('ambulanciers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card-modern">
        <div class="card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="avatar-edit">
                    {{ strtoupper(substr($ambulancier->name, 0, 2)) }}
                </div>
                <div>
                    <h5 class="mb-0">{{ $ambulancier->name }}</h5>
                    <small class="text-muted">{{ $ambulancier->email }}</small>
                </div>
            </div>
            <span class="badge-status {{ $ambulancier->is_active ? 'active' : 'inactive' }}">
                <i class="bi bi-{{ $ambulancier->is_active ? 'check-circle-fill' : 'x-circle-fill' }} me-1"></i>
                {{ $ambulancier->is_active ? 'Actif' : 'Inactif' }}
            </span>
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

            <form method="POST" action="{{ route('ambulanciers.update', $ambulancier->id) }}" id="edit-form">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="name">
                            Nom complet <span class="required">*</span>
                        </label>
                        <input id="name" type="text"
                               class="form-control-custom @error('name') is-invalid @enderror"
                               name="name" value="{{ old('name', $ambulancier->name) }}"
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
                               name="email" value="{{ old('email', $ambulancier->email) }}"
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
                               name="telephone" value="{{ old('telephone', $ambulancier->telephone) }}"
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
                               name="adresse" value="{{ old('adresse', $ambulancier->adresse ?? '') }}"
                               placeholder="Ex: Dakar, Sicap Liberté">
                        @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                <h6 class="fw-bold mb-3">
                    <i class="bi bi-key-fill me-2" style="color: var(--primary);"></i>
                    Changer le mot de passe (optionnel)
                </h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password">Nouveau mot de passe</label>
                        <div class="input-group-custom">
                            <input id="password" type="password"
                                   class="form-control-custom @error('password') is-invalid @enderror"
                                   name="password" placeholder="••••••••">
                            <button type="button" class="btn-toggle-password" id="togglePassword" tabindex="-1">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password_confirmation">Confirmation</label>
                        <div class="input-group-custom">
                            <input id="password_confirmation" type="password"
                                   class="form-control-custom"
                                   name="password_confirmation" placeholder="••••••••">
                            <button type="button" class="btn-toggle-password" id="togglePasswordConfirm" tabindex="-1">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-between mt-3">
                    <button type="button" class="btn-danger-custom" onclick="deleteAmbulancier({{ $ambulancier->id }})">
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
    document.getElementById('edit-form')?.addEventListener('submit', function() {
        const btn = document.getElementById('submit-btn');
        btn.innerHTML = '<i class="bi bi-arrow-repeat bi-spin me-1"></i> Mise à jour...';
        btn.disabled = true;
    });

    function deleteAmbulancier(id) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cet ambulancier ? Cette action est irréversible.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/ambulanciers/${id}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endpush
@endsection
