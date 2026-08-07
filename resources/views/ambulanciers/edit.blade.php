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

    .form-label-custom {
        font-weight: 600;
        font-size: 0.9rem;
        color: #1E293B;
        margin-bottom: 6px;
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

    .card-modern .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        padding: 20px 24px;
        font-weight: 600;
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
                <i class="fas fa-edit me-2" style="color: #FF3B30;"></i>Modifier un ambulancier
            </h2>
            <p class="text-muted">Mettez à jour les informations de l'ambulancier</p>
        </div>
        <a href="{{ route('ambulanciers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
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
                <span class="badge bg-{{ $ambulancier->is_active ? 'success' : 'danger' }} ms-auto">
                    {{ $ambulancier->is_active ? 'Actif' : 'Inactif' }}
                </span>
            </div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('ambulanciers.update', $ambulancier->id) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="name">Nom complet <span class="text-danger">*</span></label>
                        <input id="name" type="text" class="form-control-custom @error('name') is-invalid @enderror" name="name" value="{{ old('name', $ambulancier->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="email">Email <span class="text-danger">*</span></label>
                        <input id="email" type="email" class="form-control-custom @error('email') is-invalid @enderror" name="email" value="{{ old('email', $ambulancier->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom" for="telephone">Téléphone <span class="text-danger">*</span></label>
                    <input id="telephone" type="text" class="form-control-custom @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone', $ambulancier->telephone) }}" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <hr>

                <h6 class="fw-bold mb-3">Changer le mot de passe (optionnel)</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password">Nouveau mot de passe</label>
                        <input id="password" type="password" class="form-control-custom @error('password') is-invalid @enderror" name="password" placeholder="••••••••">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password_confirmation">Confirmation</label>
                        <input id="password_confirmation" type="password" class="form-control-custom" name="password_confirmation" placeholder="••••••••">
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-between mt-3">
                    <button type="button" class="btn-danger-custom" onclick="deleteAmbulancier({{ $ambulancier->id }})">
                        <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="reset" class="btn-secondary-custom">
                            <i class="fas fa-undo me-1"></i> Réinitialiser
                        </button>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-save me-1"></i> Mettre à jour
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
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
