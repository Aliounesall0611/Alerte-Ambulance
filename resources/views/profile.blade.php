<!-- resources/views/profile.blade.php -->
@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
        --primary-gradient: linear-gradient(135deg, #FF3B30 0%, #D63031 100%);
    }

    .profile-header {
        background: var(--primary-gradient);
        border-radius: 16px;
        padding: 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    .profile-header::after {
        content: '';
        position: absolute;
        bottom: -50%;
        left: -10%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }

    .profile-header .avatar-large {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
        object-fit: cover;
        position: relative;
        z-index: 2;
    }

    .profile-header .avatar-large-wrapper {
        position: relative;
        display: inline-block;
        z-index: 2;
    }

    .profile-header .avatar-large-wrapper .edit-photo-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: white;
        color: var(--primary);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 3;
    }

    .profile-header .avatar-large-wrapper .edit-photo-btn:hover {
        transform: scale(1.1);
    }

    .profile-header .user-info {
        position: relative;
        z-index: 2;
    }

    .profile-header .user-info h3 {
        font-weight: 700;
        margin-bottom: 4px;
    }

    .profile-header .user-info .role-badge {
        background: rgba(255,255,255,0.2);
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(10px);
    }

    .profile-header .user-info .status-badge {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .profile-header .user-info .status-badge.active {
        background: rgba(16, 185, 129, 0.3);
        color: #6EE7B7;
    }

    .profile-header .user-info .status-badge.inactive {
        background: rgba(239, 68, 68, 0.3);
        color: #FCA5A5;
    }

    .profile-header .stat-item {
        text-align: center;
        padding: 12px 20px;
        background: rgba(255,255,255,0.1);
        border-radius: 12px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.05);
        min-width: 100px;
        z-index: 2;
        position: relative;
    }

    .profile-header .stat-item .number {
        font-size: 1.5rem;
        font-weight: 700;
        display: block;
    }

    .profile-header .stat-item .label {
        font-size: 0.75rem;
        opacity: 0.7;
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
        padding: 18px 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .card-modern .card-header .icon {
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

    .form-control-custom {
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        padding: 10px 16px;
        width: 100%;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        background: white;
        color: #1E293B;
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
        font-size: 0.85rem;
        color: #1E293B;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-label-custom i {
        color: var(--primary);
    }

    .btn-primary-custom {
        background: var(--primary-gradient);
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 59, 48, 0.3);
        color: white;
    }

    .btn-outline-secondary-custom {
        border: 2px solid #E2E8F0;
        color: #64748B;
        background: transparent;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-outline-secondary-custom:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item .icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 59, 48, 0.1);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .info-item .content .label {
        font-size: 0.75rem;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .info-item .content .value {
        font-weight: 600;
        color: #1E293B;
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
        .profile-header {
            padding: 24px;
        }
        .profile-header .stat-item {
            min-width: 80px;
            padding: 8px 12px;
        }
        .profile-header .stat-item .number {
            font-size: 1.2rem;
        }
        .card-modern .card-body {
            padding: 16px;
        }
        .profile-header .avatar-large {
            width: 80px;
            height: 80px;
        }
    }

    @media (max-width: 576px) {
        .profile-header {
            text-align: center;
        }
        .profile-header .stat-items {
            justify-content: center;
        }
    }
</style>

<div class="fade-in-up">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="row align-items-center g-4">
            <div class="col-md-3 text-center text-md-start">
                <div class="avatar-large-wrapper">
                    <img src="{{ $user->photo_url }}"
                         alt="{{ $user->name }}"
                         class="avatar-large">
                    <button class="edit-photo-btn" onclick="$('#photo-input').click()">
                        <i class="bi bi-camera-fill" style="font-size: 0.8rem;"></i>
                    </button>
                    <input type="file" id="photo-input" class="d-none" accept="image/*">
                </div>
            </div>
            <div class="col-md-5">
                <div class="user-info">
                    <h3>{{ $user->name }}</h3>
                    <div class="d-flex flex-wrap gap-2 align-items-center mt-1">
                        <span class="role-badge">
                            <i class="bi bi-{{ $user->role == 'administrateur' ? 'shield-fill' : ($user->role == 'ambulancier' ? 'truck' : 'person-graduate') }} me-1"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                        <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                            <i class="bi bi-circle-fill me-1" style="font-size: 6px;"></i>
                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                        <span class="role-badge" style="background: rgba(255,255,255,0.1);">
                            <i class="bi bi-clock-fill me-1"></i>
                            Membre depuis {{ $user->created_at->format('M Y') }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-2 justify-content-md-end stat-items">
                    <div class="stat-item">
                        <span class="number">
                            @if($user->role == 'etudiant' && $user->etudiant)
                                {{ $user->etudiant->alertes->count() }}
                            @elseif($user->role == 'ambulancier')
                                {{ $user->ambulances->count() }}
                            @else
                                {{ $user->alertesPriseEnCharge->count() }}
                            @endif
                        </span>
                        <span class="label">
                            @if($user->role == 'etudiant')
                                Alertes
                            @elseif($user->role == 'ambulancier')
                                Ambulances
                            @else
                                Interventions
                            @endif
                        </span>
                    </div>
                    <div class="stat-item">
                        <span class="number">{{ $user->last_login_at ? $user->last_login_at->diffInDays() : 0 }}j</span>
                        <span class="label">Dernière connexion</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informations -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-info-circle-fill icon"></i>
                    Informations
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <div class="icon"><i class="bi bi-envelope-fill"></i></div>
                        <div class="content">
                            <div class="label">Email</div>
                            <div class="value">{{ $user->email }}</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon"><i class="bi bi-telephone-fill"></i></div>
                        <div class="content">
                            <div class="label">Téléphone</div>
                            <div class="value">{{ $user->telephone ?? 'Non renseigné' }}</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon"><i class="bi bi-clock-fill"></i></div>
                        <div class="content">
                            <div class="label">Dernière connexion</div>
                            <div class="value">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Jamais' }}</div>
                        </div>
                    </div>
                    @if($user->role === 'etudiant' && $user->etudiant)
                        <div class="info-item">
                            <div class="icon"><i class="bi bi-person-vcard-fill"></i></div>
                            <div class="content">
                                <div class="label">Code permanent</div>
                                <div class="value">{{ $user->etudiant->code_permanent }}</div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="icon"><i class="bi bi-mortarboard-fill"></i></div>
                            <div class="content">
                                <div class="label">Classe / Filière</div>
                                <div class="value">{{ $user->etudiant->classe ?? 'N/A' }} - {{ $user->etudiant->filiere ?? 'N/A' }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Formulaire de mise à jour -->
        <div class="col-lg-8">
            <div class="card-modern">
                <div class="card-header">
                    <i class="bi bi-pencil-fill icon"></i>
                    Modifier mes informations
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

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom" for="name">
                                    <i class="bi bi-person-fill"></i>
                                    Nom complet
                                </label>
                                <input id="name" type="text"
                                       class="form-control-custom @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label-custom" for="email">
                                    <i class="bi bi-envelope-fill"></i>
                                    Email
                                </label>
                                <input id="email" type="email"
                                       class="form-control-custom @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom" for="telephone">
                                <i class="bi bi-telephone-fill"></i>
                                Téléphone
                            </label>
                            <input id="telephone" type="text"
                                   class="form-control-custom @error('telephone') is-invalid @enderror"
                                   name="telephone" value="{{ old('telephone', $user->telephone) }}"
                                   placeholder="+221 77 123 4567">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-key-fill me-2" style="color: var(--primary);"></i>
                            Changer le mot de passe
                        </h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label-custom" for="current_password">
                                    Mot de passe actuel
                                </label>
                                <input id="current_password" type="password"
                                       class="form-control-custom @error('current_password') is-invalid @enderror"
                                       name="current_password" placeholder="••••••••">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label-custom" for="password">
                                    Nouveau mot de passe
                                </label>
                                <input id="password" type="password"
                                       class="form-control-custom @error('password') is-invalid @enderror"
                                       name="password" placeholder="••••••••">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label-custom" for="password_confirmation">
                                    Confirmation
                                </label>
                                <input id="password_confirmation" type="password"
                                       class="form-control-custom"
                                       name="password_confirmation" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-end mt-3">
                            <button type="reset" class="btn-outline-secondary-custom">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                            </button>
                            <button type="submit" class="btn-primary-custom">
                                <i class="bi bi-save me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $('#photo-input').on('change', function() {
        const file = this.files[0];
        if (file) {
            const formData = new FormData();
            formData.append('photo', file);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            $.ajax({
                url: '{{ route("profile.photo") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Erreur: ' + response.message);
                    }
                },
                error: function(xhr) {
                    alert('Erreur lors du téléchargement');
                }
            });
        }
    });
</script>
@endpush
@endsection
