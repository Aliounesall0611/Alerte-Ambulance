@extends('layouts.app')

@section('title', 'Ajouter un étudiant')

@section('content')

<style>
    .student-form-page {
        animation: studentFade .45s ease both;
    }

    @keyframes studentFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .student-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .student-form-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .student-form-icon {
        width: 50px;
        height: 50px;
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
        box-shadow: 0 9px 23px rgba(239,68,68,.2);
    }

    .student-form-heading h1 {
        margin: 0;
        color: var(--app-slate-900);
        font-size: 1.3rem;
        font-weight: 900;
    }

    .student-form-heading p {
        margin: 4px 0 0;
        color: var(--app-slate-500);
        font-size: .72rem;
    }

    .student-back {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 14px;
        border: 1px solid var(--app-slate-200);
        border-radius: 11px;
        background: white;
        color: var(--app-slate-600);
        text-decoration: none;
        font-size: .69rem;
        font-weight: 850;
    }

    .student-layout {
        display: grid;
        grid-template-columns: minmax(0,1fr) 300px;
        gap: 20px;
        align-items: start;
    }

    .student-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .student-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .student-card-header {
        padding: 15px 19px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-800);
        font-size: .74rem;
        font-weight: 900;
    }

    .student-card-header i {
        color: var(--app-primary);
    }

    .student-card-body {
        padding: 20px;
    }

    .student-field {
        margin-bottom: 17px;
    }

    .student-field:last-child {
        margin-bottom: 0;
    }

    .student-label {
        display: block;
        margin-bottom: 6px;
        color: var(--app-slate-700);
        font-size: .69rem;
        font-weight: 850;
    }

    .student-required {
        color: var(--app-primary);
    }

    .student-input {
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1.5px solid var(--app-slate-200);
        border-radius: 11px;
        color: var(--app-slate-800);
        background: white;
        font-size: .74rem;
        outline: none;
        transition: var(--app-transition);
    }

    textarea.student-input {
        min-height: 90px;
        resize: vertical;
    }

    .student-input:focus {
        border-color: var(--app-primary);
        box-shadow: 0 0 0 3px rgba(239,68,68,.08);
    }

    .student-input.is-invalid {
        border-color: #ef4444;
    }

    .student-help {
        margin-top: 5px;
        color: var(--app-slate-400);
        font-size: .59rem;
        line-height: 1.45;
    }

    .student-info {
        display: flex;
        gap: 9px;
        padding: 11px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #eff6ff;
        color: #1e40af;
        font-size: .62rem;
        line-height: 1.5;
    }

    .student-password {
        position: relative;
    }

    .student-password .student-input {
        padding-right: 44px;
    }

    .student-password button {
        position: absolute;
        right: 11px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: var(--app-slate-400);
    }

    .student-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 16px 19px;
        border-top: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
    }

    .student-btn {
        min-height: 41px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 8px 15px;
        border-radius: 10px;
        font-size: .69rem;
        font-weight: 850;
    }

    .student-btn.secondary {
        border: 1px solid var(--app-slate-200);
        background: white;
        color: var(--app-slate-600);
    }

    .student-btn.primary {
        border: none;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
    }

    @media(max-width:991px) {
        .student-layout {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:767px) {
        .student-form-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .student-back {
            width: 100%;
        }

        .student-actions {
            flex-direction: column-reverse;
        }

        .student-btn {
            width: 100%;
        }
    }
</style>

<div class="student-form-page">

    <header class="student-form-header">

        <div class="student-form-heading">

            <div class="student-form-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <div>
                <h1>Ajouter un étudiant</h1>

                <p>
                    Création du profil académique et du compte utilisateur.
                </p>
            </div>

        </div>

        <a
            href="{{ route('etudiants.index') }}"
            class="student-back"
        >
            <i class="bi bi-arrow-left"></i>
            Retour
        </a>

    </header>

    <form
        method="POST"
        action="{{ route('etudiants.store') }}"
        id="student-create-form"
    >

        @csrf

        <div class="student-layout">

            <main class="student-column">

                <section class="student-card">

                    <div class="student-card-header">
                        <i class="bi bi-person-vcard-fill me-2"></i>
                        Identité
                    </div>

                    <div class="student-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="prenom">
                                        Prénom
                                        <span class="student-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="prenom"
                                        name="prenom"
                                        value="{{ old('prenom') }}"
                                        class="student-input @error('prenom') is-invalid @enderror"
                                        maxlength="255"
                                        required
                                    >

                                    @error('prenom')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="nom">
                                        Nom
                                        <span class="student-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="nom"
                                        name="nom"
                                        value="{{ old('nom') }}"
                                        class="student-input @error('nom') is-invalid @enderror"
                                        maxlength="255"
                                        required
                                    >

                                    @error('nom')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="code_permanent">
                                        Code permanent
                                        <span class="student-required">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="code_permanent"
                                        name="code_permanent"
                                        value="{{ old('code_permanent') }}"
                                        class="student-input @error('code_permanent') is-invalid @enderror"
                                        maxlength="20"
                                        autocomplete="off"
                                        required
                                    >

                                    <div class="student-help">
                                        Identifiant académique permanent. Il ne sera pas utilisé comme mot de passe.
                                    </div>

                                    @error('code_permanent')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="date_naissance">
                                        Date de naissance
                                    </label>

                                    <input
                                        type="date"
                                        id="date_naissance"
                                        name="date_naissance"
                                        value="{{ old('date_naissance') }}"
                                        max="{{ now()->format('Y-m-d') }}"
                                        class="student-input @error('date_naissance') is-invalid @enderror"
                                    >

                                    @error('date_naissance')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="lieu_naissance">
                                        Lieu de naissance
                                    </label>

                                    <input
                                        type="text"
                                        id="lieu_naissance"
                                        name="lieu_naissance"
                                        value="{{ old('lieu_naissance') }}"
                                        class="student-input @error('lieu_naissance') is-invalid @enderror"
                                        maxlength="255"
                                    >

                                    @error('lieu_naissance')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                        </div>

                    </div>

                </section>


                <section class="student-card">

                    <div class="student-card-header">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        Informations académiques
                    </div>

                    <div class="student-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="classe">
                                        Classe
                                    </label>

                                    <input
                                        type="text"
                                        id="classe"
                                        name="classe"
                                        list="classes-list"
                                        value="{{ old('classe') }}"
                                        maxlength="100"
                                        class="student-input @error('classe') is-invalid @enderror"
                                        placeholder="Ex : L1"
                                    >

                                    <datalist id="classes-list">
                                        @foreach($classes as $classe)
                                            <option value="{{ $classe }}">
                                        @endforeach
                                    </datalist>

                                    @error('classe')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="filiere">
                                        Filière
                                    </label>

                                    <input
                                        type="text"
                                        id="filiere"
                                        name="filiere"
                                        list="filieres-list"
                                        value="{{ old('filiere') }}"
                                        maxlength="100"
                                        class="student-input @error('filiere') is-invalid @enderror"
                                        placeholder="Ex : Informatique"
                                    >

                                    <datalist id="filieres-list">
                                        @foreach($filieres as $filiere)
                                            <option value="{{ $filiere }}">
                                        @endforeach
                                    </datalist>

                                    @error('filiere')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                        </div>

                    </div>

                </section>


                <section class="student-card">

                    <div class="student-card-header">
                        <i class="bi bi-telephone-fill me-2"></i>
                        Coordonnées
                    </div>

                    <div class="student-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="email">
                                        Email
                                        <span class="student-required">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        class="student-input @error('email') is-invalid @enderror"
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
                                <div class="student-field">

                                    <label class="student-label" for="telephone">
                                        Téléphone
                                    </label>

                                    <input
                                        type="tel"
                                        id="telephone"
                                        name="telephone"
                                        value="{{ old('telephone') }}"
                                        class="student-input @error('telephone') is-invalid @enderror"
                                        maxlength="20"
                                        placeholder="+221 77 123 45 67"
                                    >

                                    @error('telephone')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-field">

                                    <label class="student-label" for="contact_urgence">
                                        Contact d'urgence
                                    </label>

                                    <input
                                        type="tel"
                                        id="contact_urgence"
                                        name="contact_urgence"
                                        value="{{ old('contact_urgence') }}"
                                        class="student-input @error('contact_urgence') is-invalid @enderror"
                                        maxlength="20"
                                    >

                                    @error('contact_urgence')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-12">
                                <div class="student-field">

                                    <label class="student-label" for="adresse">
                                        Adresse
                                    </label>

                                    <textarea
                                        id="adresse"
                                        name="adresse"
                                        class="student-input @error('adresse') is-invalid @enderror"
                                        maxlength="1000"
                                    >{{ old('adresse') }}</textarea>

                                    @error('adresse')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                        </div>

                    </div>

                </section>

            </main>


            <aside class="student-column">

                <section class="student-card">

                    <div class="student-card-header">
                        <i class="bi bi-shield-lock-fill me-2"></i>
                        Compte utilisateur
                    </div>

                    <div class="student-card-body">

                        <div class="student-info mb-3">
                            <i class="bi bi-info-circle-fill"></i>

                            <div>
                                Le compte sera créé avec le rôle
                                <strong>étudiant</strong> et sera actif immédiatement.
                            </div>
                        </div>

                        <div class="student-field">

                            <label class="student-label" for="password">
                                Mot de passe
                                <span class="student-required">*</span>
                            </label>

                            <div class="student-password">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="student-input @error('password') is-invalid @enderror"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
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

                        <div class="student-field">

                            <label class="student-label" for="password_confirmation">
                                Confirmation
                                <span class="student-required">*</span>
                            </label>

                            <div class="student-password">

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="student-input"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    data-password-target="password_confirmation"
                                    tabindex="-1"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </section>

            </aside>

        </div>


        <section class="student-card mt-4">

            <div class="student-actions">

                <button
                    type="reset"
                    class="student-btn secondary"
                >
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Réinitialiser
                </button>

                <button
                    type="submit"
                    id="submit-btn"
                    class="student-btn primary"
                >
                    <i class="bi bi-check-lg"></i>
                    Créer l'étudiant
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
        document.getElementById('student-create-form');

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
