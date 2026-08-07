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
</style>

<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="fas fa-user-nurse me-2" style="color: #FF3B30;"></i>Ajouter un ambulancier
            </h2>
            <p class="text-muted">Créez un nouveau compte chauffeur d'ambulance</p>
        </div>
        <a href="{{ route('ambulanciers.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card-modern">
        <div class="card-header">
            <i class="fas fa-info-circle me-2" style="color: #FF3B30;"></i>
            Informations de l'ambulancier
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

            <form method="POST" action="{{ route('ambulanciers.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="name">Nom complet <span class="text-danger">*</span></label>
                        <input id="name" type="text" class="form-control-custom @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Jean Dupont" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="email">Email <span class="text-danger">*</span></label>
                        <input id="email" type="email" class="form-control-custom @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="ambulancier@udb.edu.sn" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="telephone">Téléphone <span class="text-danger">*</span></label>
                        <input id="telephone" type="text" class="form-control-custom @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone') }}" placeholder="+221 77 123 4567" required>
                        @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password">Mot de passe <span class="text-danger">*</span></label>
                        <input id="password" type="password" class="form-control-custom @error('password') is-invalid @enderror" name="password" placeholder="••••••••" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label-custom" for="password_confirmation">Confirmation <span class="text-danger">*</span></label>
                        <input id="password_confirmation" type="password" class="form-control-custom" name="password_confirmation" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="reset" class="btn-secondary-custom">
                        <i class="fas fa-undo me-1"></i> Réinitialiser
                    </button>
                    <button type="submit" class="btn-primary-custom">
                        <i class="fas fa-save me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
