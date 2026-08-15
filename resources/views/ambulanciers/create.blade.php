{{-- resources/views/ambulanciers/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Ajouter un ambulancier')

@section('content')

<style>
    .amb-form-page {
        animation: ambFormFade .45s ease both;
    }

    @keyframes ambFormFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .amb-form-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .amb-form-title {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .amb-form-icon {
        width: 49px;
        height: 49px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        font-size: 1.2rem;
    }

    .amb-form-title h1 {
        margin: 0;
        color: var(--app-slate-900);
        font-size: 1.3rem;
        font-weight: 900;
    }

    .amb-form-title p {
        margin: 4px 0 0;
        color: var(--app-slate-500);
        font-size: .72rem;
    }

    .amb-form-back,
    .amb-form-button {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 11px;
        font-size: .71rem;
        font-weight: 850;
        text-decoration: none;
    }

    .amb-form-back {
        border: 1px solid var(--app-slate-200);
        color: var(--app-slate-600);
        background: white;
    }

    .amb-form-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-xl);
        background: white;
        box-shadow: var(--app-shadow);
    }

    .amb-form-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-800);
        font-size: .76rem;
        font-weight: 900;
    }

    .amb-form-body {
        padding: 22px;
    }

    .amb-field {
        margin-bottom: 17px;
    }

    .amb-field label {
        display: block;
        margin-bottom: 6px;
        color: var(--app-slate-700);
        font-size: .69rem;
        font-weight: 850;
    }

    .amb-required {
        color: var(--app-primary);
    }

    .amb-input {
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1.5px solid var(--app-slate-200);
        border-radius: 11px;
        color: var(--app-slate-800);
        background: white;
        font-size: .75rem;
        outline: none;
    }

    .amb-input:focus {
        border-color: var(--app-primary);
        box-shadow: 0 0 0 3px rgba(239,68,68,.08);
    }

    .amb-input.is-invalid {
        border-color: #ef4444;
    }

    .amb-password {
        position: relative;
    }

    .amb-password .amb-input {
        padding-right: 44px;
    }

    .amb-password-toggle {
        position: absolute;
        top: 50%;
        right: 11px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: var(--app-slate-400);
    }

    .amb-form-note {
        display: flex;
        gap: 9px;
        margin-bottom: 20px;
        padding: 12px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        color: #1e40af;
        background: #eff6ff;
        font-size: .64rem;
        line-height: 1.5;
    }

    .amb-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 16px 20px;
        border-top: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
    }

    .amb-form-button.secondary {
        border: 1px solid var(--app-slate-200);
        color: var(--app-slate-600);
        background: white;
    }

    .amb-form-button.primary {
        border: none;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
    }

    @media(max-width:767px) {
        .amb-form-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .amb-form-back {
            width: 100%;
        }

        .amb-form-actions {
            flex-direction: column-reverse;
        }

        .amb-form-button {
            width: 100%;
        }
    }
</style>

<div class="amb-form-page">

    <header class="amb-form-header">

        <div class="amb-form-title">

            <div class="amb-form-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div>
                <h1>Ajouter un ambulancier</h1>
                <p>
                    Créez un nouveau compte opérationnel.
                </p>
            </div>

        </div>

        <a
            href="{{ route('ambulanciers.index') }}"
            class="amb-form-back"
        >
            <i class="bi bi-arrow-left"></i>
            Retour
        </a>

    </header>


    <form
        method="POST"
        action="{{ route('ambulanciers.store') }}"
        id="ambulancier-create-form"
    >
        @csrf

        <section class="amb-form-card">

            <div class="amb-form-card-header">
                <i class="bi bi-person-vcard-fill me-2 text-danger"></i>
                Informations du compte
            </div>

            <div class="amb-form-body">

                <div class="amb-form-note">
                    <i class="bi bi-info-circle-fill"></i>

                    <div>
                        La création du compte ne rattache pas directement
                        l'ambulancier à une ambulance. Cette relation est
                        désormais gérée par une affectation de service V2.
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="amb-field">
                            <label for="name">
                                Nom complet
                                <span class="amb-required">*</span>
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                class="amb-input @error('name') is-invalid @enderror"
                                maxlength="255"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="amb-field">
                            <label for="email">
                                Email
                                <span class="amb-required">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="amb-input @error('email') is-invalid @enderror"
                                maxlength="255"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="amb-field">
                            <label for="telephone">
                                Téléphone
                                <span class="amb-required">*</span>
                            </label>

                            <input
                                type="tel"
                                id="telephone"
                                name="telephone"
                                value="{{ old('telephone') }}"
                                class="amb-input @error('telephone') is-invalid @enderror"
                                maxlength="20"
                                placeholder="+221 77 123 45 67"
                                required
                            >

                            @error('telephone')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="amb-field">
                            <label for="adresse">
                                Adresse
                            </label>

                            <input
                                type="text"
                                id="adresse"
                                name="adresse"
                                value="{{ old('adresse') }}"
                                class="amb-input @error('adresse') is-invalid @enderror"
                                maxlength="255"
                            >

                            @error('adresse')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="amb-field">

                            <label for="password">
                                Mot de passe
                                <span class="amb-required">*</span>
                            </label>

                            <div class="amb-password">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="amb-input @error('password') is-invalid @enderror"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    class="amb-password-toggle"
                                    data-password-target="password"
                                    tabindex="-1"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </button>

                            </div>

                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="amb-field">

                            <label for="password_confirmation">
                                Confirmation
                                <span class="amb-required">*</span>
                            </label>

                            <div class="amb-password">

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="amb-input"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    class="amb-password-toggle"
                                    data-password-target="password_confirmation"
                                    tabindex="-1"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </button>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

            <div class="amb-form-actions">

                <button
                    type="reset"
                    class="amb-form-button secondary"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Réinitialiser
                </button>

                <button
                    type="submit"
                    id="submit-btn"
                    class="amb-form-button primary"
                >
                    <i class="bi bi-check-lg"></i>
                    Créer le compte
                </button>

            </div>

        </section>

    </form>

</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    document
        .querySelectorAll('[data-password-target]')
        .forEach(button => {
            button.addEventListener('click', () => {

                const input =
                    document.getElementById(
                        button.dataset.passwordTarget
                    );

                if (!input) {
                    return;
                }

                input.type =
                    input.type === 'password'
                        ? 'text'
                        : 'password';

                const icon =
                    button.querySelector('i');

                icon?.classList.toggle('bi-eye-fill');
                icon?.classList.toggle('bi-eye-slash-fill');
            });
        });

    const form =
        document.getElementById('ambulancier-create-form');

    const submit =
        document.getElementById('submit-btn');

    form?.addEventListener('submit', () => {
        submit.disabled = true;

        submit.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> Création...';
    });
});
</script>
@endpush
