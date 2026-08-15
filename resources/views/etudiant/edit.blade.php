@extends('layouts.app')

@section('title', 'Modifier ' . $etudiant->prenom . ' ' . $etudiant->nom)

@section('content')

@php
    $user =
        auth()->user();

    $isAdmin =
        $user?->isAdmin()
        ?? false;

    $initials =
        mb_strtoupper(
            mb_substr($etudiant->prenom ?? '', 0, 1)
            .
            mb_substr($etudiant->nom ?? '', 0, 1)
        );

    $dateNaissance =
        $etudiant->date_naissance
            ? \Illuminate\Support\Carbon::parse(
                $etudiant->date_naissance
            )->format('Y-m-d')
            : null;
@endphp

<style>
    .student-edit-page {
        animation: studentEditFade .45s ease both;
    }

    @keyframes studentEditFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .student-edit-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .student-edit-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .student-edit-avatar {
        width: 51px;
        height: 51px;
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
        font-weight: 900;
    }

    .student-edit-heading h1 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 900;
        color: var(--app-slate-900);
    }

    .student-edit-heading p {
        margin: 4px 0 0;
        color: var(--app-slate-500);
        font-size: .7rem;
    }

    .student-edit-nav {
        display: flex;
        gap: 7px;
    }

    .student-edit-nav a {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 13px;
        border: 1px solid var(--app-slate-200);
        border-radius: 10px;
        color: var(--app-slate-600);
        background: white;
        text-decoration: none;
        font-size: .68rem;
        font-weight: 850;
    }

    .student-edit-grid {
        display: grid;
        grid-template-columns: minmax(0,1fr) 300px;
        gap: 20px;
        align-items: start;
    }

    .student-edit-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .student-edit-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .student-edit-card-header {
        padding: 15px 18px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-800);
        font-size: .72rem;
        font-weight: 900;
    }

    .student-edit-card-header i {
        color: var(--app-primary);
    }

    .student-edit-card-body {
        padding: 19px;
    }

    .student-edit-field {
        margin-bottom: 17px;
    }

    .student-edit-label {
        display: block;
        margin-bottom: 6px;
        color: var(--app-slate-700);
        font-size: .68rem;
        font-weight: 850;
    }

    .student-edit-input {
        width: 100%;
        min-height: 44px;
        padding: 9px 12px;
        border: 1.5px solid var(--app-slate-200);
        border-radius: 11px;
        color: var(--app-slate-800);
        background: white;
        font-size: .73rem;
        outline: none;
    }

    textarea.student-edit-input {
        min-height: 90px;
        resize: vertical;
    }

    .student-edit-input:focus {
        border-color: var(--app-primary);
        box-shadow: 0 0 0 3px rgba(239,68,68,.08);
    }

    .student-edit-input:disabled,
    .student-edit-input[readonly] {
        color: var(--app-slate-500);
        background: var(--app-slate-100);
        cursor: not-allowed;
    }

    .student-edit-password {
        position: relative;
    }

    .student-edit-password .student-edit-input {
        padding-right: 44px;
    }

    .student-edit-password button {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: var(--app-slate-400);
    }

    .student-edit-info {
        display: flex;
        gap: 8px;
        padding: 11px;
        border-radius: 11px;
        border: 1px solid #dbeafe;
        background: #eff6ff;
        color: #1e40af;
        font-size: .61rem;
        line-height: 1.5;
    }

    .student-side-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid var(--app-slate-100);
        font-size: .62rem;
    }

    .student-side-row:last-child {
        border-bottom: none;
    }

    .student-side-row span {
        color: var(--app-slate-400);
    }

    .student-side-row strong {
        color: var(--app-slate-700);
        text-align: right;
    }

    .student-edit-actions {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 9px;
        padding: 16px 19px;
        border-top: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
    }

    .student-actions-right {
        display: flex;
        gap: 7px;
    }

    .student-edit-btn {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 10px;
        font-size: .68rem;
        font-weight: 850;
        text-decoration: none;
    }

    .student-edit-btn.primary {
        border: none;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
    }

    .student-edit-btn.secondary {
        border: 1px solid var(--app-slate-200);
        background: white;
        color: var(--app-slate-600);
    }

    .student-edit-btn.danger {
        border: 1px solid #fecaca;
        background: #fff1f2;
        color: #b91c1c;
    }

    @media(max-width:991px) {
        .student-edit-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:767px) {
        .student-edit-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .student-edit-nav {
            width: 100%;
        }

        .student-edit-nav a {
            flex: 1;
        }

        .student-edit-actions,
        .student-actions-right {
            flex-direction: column;
        }

        .student-edit-btn {
            width: 100%;
        }
    }
</style>

<div class="student-edit-page">

    <header class="student-edit-header">

        <div class="student-edit-heading">

            <div class="student-edit-avatar">
                {{ $initials ?: 'E' }}
            </div>

            <div>
                <h1>
                    {{ $etudiant->prenom }} {{ $etudiant->nom }}
                </h1>

                <p>
                    {{ $etudiant->code_permanent }}
                </p>
            </div>

        </div>

        <div class="student-edit-nav">

            <a href="{{ route('etudiants.show', $etudiant->id) }}">
                <i class="bi bi-eye-fill"></i>
                Fiche
            </a>

            @if($isAdmin)
                <a href="{{ route('etudiants.index') }}">
                    <i class="bi bi-arrow-left"></i>
                    Retour
                </a>
            @endif

        </div>

    </header>


    <form
        method="POST"
        action="{{ route('etudiants.update', $etudiant->id) }}"
        id="student-edit-form"
    >
        @csrf
        @method('PUT')

        <div class="student-edit-grid">

            <main class="student-edit-column">

                <section class="student-edit-card">

                    <div class="student-edit-card-header">
                        <i class="bi bi-person-vcard-fill me-2"></i>
                        Identité
                    </div>

                    <div class="student-edit-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Prénom
                                    </label>

                                    <input
                                        type="text"
                                        name="prenom"
                                        value="{{ old('prenom', $etudiant->prenom) }}"
                                        class="student-edit-input @error('prenom') is-invalid @enderror"
                                        @disabled(!$isAdmin)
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
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Nom
                                    </label>

                                    <input
                                        type="text"
                                        name="nom"
                                        value="{{ old('nom', $etudiant->nom) }}"
                                        class="student-edit-input @error('nom') is-invalid @enderror"
                                        @disabled(!$isAdmin)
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
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Code permanent
                                    </label>

                                    <input
                                        type="text"
                                        value="{{ $etudiant->code_permanent }}"
                                        class="student-edit-input"
                                        readonly
                                    >

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Date de naissance
                                    </label>

                                    <input
                                        type="date"
                                        name="date_naissance"
                                        value="{{ old('date_naissance', $dateNaissance) }}"
                                        class="student-edit-input @error('date_naissance') is-invalid @enderror"
                                        @disabled(!$isAdmin)
                                    >

                                    @error('date_naissance')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Lieu de naissance
                                    </label>

                                    <input
                                        type="text"
                                        name="lieu_naissance"
                                        value="{{ old('lieu_naissance', $etudiant->lieu_naissance) }}"
                                        class="student-edit-input @error('lieu_naissance') is-invalid @enderror"
                                        @disabled(!$isAdmin)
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


                <section class="student-edit-card">

                    <div class="student-edit-card-header">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        Informations académiques
                    </div>

                    <div class="student-edit-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Classe
                                    </label>

                                    <input
                                        type="text"
                                        name="classe"
                                        list="classes-list"
                                        value="{{ old('classe', $etudiant->classe) }}"
                                        class="student-edit-input @error('classe') is-invalid @enderror"
                                        @disabled(!$isAdmin)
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
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Filière
                                    </label>

                                    <input
                                        type="text"
                                        name="filiere"
                                        list="filieres-list"
                                        value="{{ old('filiere', $etudiant->filiere) }}"
                                        class="student-edit-input @error('filiere') is-invalid @enderror"
                                        @disabled(!$isAdmin)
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


                <section class="student-edit-card">

                    <div class="student-edit-card-header">
                        <i class="bi bi-telephone-fill me-2"></i>
                        Coordonnées personnelles
                    </div>

                    <div class="student-edit-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $etudiant->user?->email ?? $etudiant->email) }}"
                                        class="student-edit-input @error('email') is-invalid @enderror"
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
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Téléphone
                                    </label>

                                    <input
                                        type="tel"
                                        name="telephone"
                                        value="{{ old('telephone', $etudiant->telephone) }}"
                                        class="student-edit-input @error('telephone') is-invalid @enderror"
                                    >

                                    @error('telephone')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Contact d'urgence
                                    </label>

                                    <input
                                        type="tel"
                                        name="contact_urgence"
                                        value="{{ old('contact_urgence', $etudiant->contact_urgence) }}"
                                        class="student-edit-input @error('contact_urgence') is-invalid @enderror"
                                    >

                                    @error('contact_urgence')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>
                            </div>

                            <div class="col-12">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Adresse
                                    </label>

                                    <textarea
                                        name="adresse"
                                        class="student-edit-input @error('adresse') is-invalid @enderror"
                                    >{{ old('adresse', $etudiant->adresse) }}</textarea>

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


                <section class="student-edit-card">

                    <div class="student-edit-card-header">
                        <i class="bi bi-key-fill me-2"></i>
                        Mot de passe
                    </div>

                    <div class="student-edit-card-body">

                        <div class="student-edit-info mb-3">
                            <i class="bi bi-info-circle-fill"></i>
                            Laissez les champs vides pour conserver le mot de passe actuel.
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Nouveau mot de passe
                                    </label>

                                    <div class="student-edit-password">

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="student-edit-input @error('password') is-invalid @enderror"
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
                            </div>

                            <div class="col-md-6">
                                <div class="student-edit-field">

                                    <label class="student-edit-label">
                                        Confirmation
                                    </label>

                                    <div class="student-edit-password">

                                        <input
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            class="student-edit-input"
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

                        </div>

                    </div>

                </section>

            </main>


            <aside class="student-edit-column">

                <section class="student-edit-card">

                    <div class="student-edit-card-header">
                        <i class="bi bi-person-check-fill me-2"></i>
                        Compte
                    </div>

                    <div class="student-edit-card-body">

                        <div class="student-side-row">
                            <span>Rôle</span>
                            <strong>Étudiant</strong>
                        </div>

                        <div class="student-side-row">
                            <span>Code</span>
                            <strong>{{ $etudiant->code_permanent }}</strong>
                        </div>

                        <div class="student-side-row">
                            <span>État</span>
                            <strong>
                                {{
                                    $etudiant->user?->is_active
                                        ? 'Actif'
                                        : 'Inactif'
                                }}
                            </strong>
                        </div>

                        @if($isAdmin)

                            <div class="student-edit-field mt-3">

                                <label class="student-edit-label">
                                    État du compte
                                </label>

                                <select
                                    name="is_active"
                                    class="student-edit-input @error('is_active') is-invalid @enderror"
                                >
                                    <option
                                        value="1"
                                        @selected(
                                            old(
                                                'is_active',
                                                $etudiant->user?->is_active ? '1' : '0'
                                            ) === '1'
                                        )
                                    >
                                        Actif
                                    </option>

                                    <option
                                        value="0"
                                        @selected(
                                            old(
                                                'is_active',
                                                $etudiant->user?->is_active ? '1' : '0'
                                            ) === '0'
                                        )
                                    >
                                        Inactif
                                    </option>
                                </select>

                                @error('is_active')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        @endif

                    </div>

                </section>


                @unless($isAdmin)

                    <section class="student-edit-card">

                        <div class="student-edit-card-header">
                            <i class="bi bi-shield-lock-fill me-2"></i>
                            Données protégées
                        </div>

                        <div class="student-edit-card-body">

                            <div class="student-edit-info">
                                <i class="bi bi-info-circle-fill"></i>

                                Les informations d'identité, le code permanent,
                                la classe et la filière sont gérés par
                                l'administration.
                            </div>

                        </div>

                    </section>

                @endunless

            </aside>

        </div>


        <section class="student-edit-card mt-4">

            <div class="student-edit-actions">

                @if($isAdmin)

                    <button
                        type="button"
                        id="delete-button"
                        class="student-edit-btn danger"
                    >
                        <i class="bi bi-trash3-fill"></i>
                        Supprimer
                    </button>

                @else

                    <span></span>

                @endif


                <div class="student-actions-right">

                    <a
                        href="{{ route('etudiants.show', $etudiant->id) }}"
                        class="student-edit-btn secondary"
                    >
                        Annuler
                    </a>

                    <button
                        type="submit"
                        id="submit-btn"
                        class="student-edit-btn primary"
                    >
                        <i class="bi bi-check-lg"></i>
                        Enregistrer
                    </button>

                </div>

            </div>

        </section>

    </form>


    @if($isAdmin)

        <form
            method="POST"
            action="{{ route('etudiants.destroy', $etudiant->id) }}"
            id="delete-form"
            class="d-none"
        >
            @csrf
            @method('DELETE')
        </form>

    @endif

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
        document.getElementById('student-edit-form');

    const submit =
        document.getElementById('submit-btn');

    form?.addEventListener('submit', () => {

        submit.disabled = true;

        submit.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span> Mise à jour...';
    });

    document
        .getElementById('delete-button')
        ?.addEventListener('click', () => {

            const confirmed =
                window.confirm(
                    'Supprimer cet étudiant ? La suppression sera refusée s’il possède un historique d’alertes.'
                );

            if (!confirmed) {
                return;
            }

            document
                .getElementById('delete-form')
                ?.submit();
        });
});
</script>

@endpush
