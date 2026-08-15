{{-- resources/views/ambulanciers/edit.blade.php --}}

@extends('layouts.app')

@section('title', 'Modifier ' . $ambulancier->name)

@section('content')

@php
    $initials =
        collect(
            preg_split(
                '/\s+/',
                trim($ambulancier->name)
            )
        )
        ->filter()
        ->take(2)
        ->map(
            fn ($part) =>
                mb_strtoupper(
                    mb_substr($part, 0, 1)
                )
        )
        ->implode('');
@endphp

<style>
    .amb-edit-page {
        animation: ambEditFade .45s ease both;
    }

    @keyframes ambEditFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .amb-edit-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 21px;
    }

    .amb-edit-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .amb-edit-avatar {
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
        font-weight: 900;
    }

    .amb-edit-heading h1 {
        margin: 0;
        color: var(--app-slate-900);
        font-size: 1.25rem;
        font-weight: 900;
    }

    .amb-edit-heading p {
        margin: 4px 0 0;
        color: var(--app-slate-500);
        font-size: .7rem;
    }

    .amb-edit-nav {
        display: flex;
        gap: 7px;
    }

    .amb-edit-nav a {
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
        font-weight: 800;
    }

    .amb-edit-grid {
        display: grid;
        grid-template-columns: minmax(0,1fr) 300px;
        gap: 20px;
        align-items: start;
    }

    .amb-edit-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .amb-edit-card + .amb-edit-card {
        margin-top: 20px;
    }

    .amb-edit-card-header {
        padding: 15px 18px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-800);
        font-size: .73rem;
        font-weight: 900;
    }

    .amb-edit-card-body {
        padding: 19px;
    }

    .amb-edit-field {
        margin-bottom: 17px;
    }

    .amb-edit-field label {
        display: block;
        margin-bottom: 6px;
        color: var(--app-slate-700);
        font-size: .68rem;
        font-weight: 850;
    }

    .amb-edit-input {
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

    .amb-edit-input:focus {
        border-color: var(--app-primary);
        box-shadow: 0 0 0 3px rgba(239,68,68,.08);
    }

    .amb-edit-password {
        position: relative;
    }

    .amb-edit-password .amb-edit-input {
        padding-right: 44px;
    }

    .amb-edit-password button {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: var(--app-slate-400);
    }

    .amb-edit-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: .61rem;
        font-weight: 850;
    }

    .amb-edit-status.active {
        color: #047857;
        background: #ecfdf5;
    }

    .amb-edit-status.inactive {
        color: #b91c1c;
        background: #fff1f2;
    }

    .amb-edit-info {
        display: flex;
        gap: 9px;
        padding: 11px;
        border-radius: 11px;
        color: #1e40af;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        font-size: .62rem;
        line-height: 1.5;
    }

    .amb-edit-side-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid var(--app-slate-100);
        font-size: .63rem;
    }

    .amb-edit-side-row:last-child {
        border-bottom: none;
    }

    .amb-edit-side-row span:first-child {
        color: var(--app-slate-400);
    }

    .amb-edit-side-row strong {
        color: var(--app-slate-700);
        text-align: right;
    }

    .amb-edit-actions {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        padding: 16px 19px;
        border-top: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
    }

    .amb-edit-actions-right {
        display: flex;
        gap: 7px;
    }

    .amb-edit-btn {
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

    .amb-edit-btn.primary {
        border: none;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
    }

    .amb-edit-btn.secondary {
        border: 1px solid var(--app-slate-200);
        color: var(--app-slate-600);
        background: white;
    }

    .amb-edit-btn.danger {
        border: 1px solid #fecaca;
        color: #b91c1c;
        background: #fff1f2;
    }

    @media(max-width:991px) {
        .amb-edit-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:767px) {
        .amb-edit-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .amb-edit-nav {
            width: 100%;
        }

        .amb-edit-nav a {
            flex: 1;
        }

        .amb-edit-actions,
        .amb-edit-actions-right {
            flex-direction: column;
        }

        .amb-edit-btn {
            width: 100%;
        }
    }
</style>

<div class="amb-edit-page">

    <header class="amb-edit-header">

        <div class="amb-edit-heading">

            <div class="amb-edit-avatar">
                {{ $initials ?: 'A' }}
            </div>

            <div>
                <h1>{{ $ambulancier->name }}</h1>

                <p>
                    Modification du compte ambulancier.
                </p>
            </div>

        </div>

        <div class="amb-edit-nav">

            <a href="{{ route('ambulanciers.show', $ambulancier->id) }}">
                <i class="bi bi-eye-fill"></i>
                Fiche
            </a>

            <a href="{{ route('ambulanciers.index') }}">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>

        </div>

    </header>


    <form
        method="POST"
        action="{{ route('ambulanciers.update', $ambulancier->id) }}"
        id="ambulancier-edit-form"
    >
        @csrf
        @method('PUT')

        <div class="amb-edit-grid">

            <div>

                <section class="amb-edit-card">

                    <div class="amb-edit-card-header">
                        <i class="bi bi-person-vcard-fill me-2 text-danger"></i>
                        Informations personnelles
                    </div>

                    <div class="amb-edit-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="amb-edit-field">
                                    <label for="name">
                                        Nom complet *
                                    </label>

                                    <input
                                        id="name"
                                        name="name"
                                        type="text"
                                        value="{{ old('name', $ambulancier->name) }}"
                                        class="amb-edit-input @error('name') is-invalid @enderror"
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
                                <div class="amb-edit-field">
                                    <label for="email">
                                        Email *
                                    </label>

                                    <input
                                        id="email"
                                        name="email"
                                        type="email"
                                        value="{{ old('email', $ambulancier->email) }}"
                                        class="amb-edit-input @error('email') is-invalid @enderror"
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
                                <div class="amb-edit-field">
                                    <label for="telephone">
                                        Téléphone *
                                    </label>

                                    <input
                                        id="telephone"
                                        name="telephone"
                                        type="tel"
                                        value="{{ old('telephone', $ambulancier->telephone) }}"
                                        class="amb-edit-input @error('telephone') is-invalid @enderror"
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
                                <div class="amb-edit-field">
                                    <label for="adresse">
                                        Adresse
                                    </label>

                                    <input
                                        id="adresse"
                                        name="adresse"
                                        type="text"
                                        value="{{ old('adresse', $ambulancier->adresse) }}"
                                        class="amb-edit-input @error('adresse') is-invalid @enderror"
                                    >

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


                <section class="amb-edit-card">

                    <div class="amb-edit-card-header">
                        <i class="bi bi-key-fill me-2 text-danger"></i>
                        Mot de passe
                    </div>

                    <div class="amb-edit-card-body">

                        <div class="amb-edit-info mb-3">
                            <i class="bi bi-info-circle-fill"></i>

                            Laissez les deux champs vides pour conserver
                            le mot de passe actuel.
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="amb-edit-field">
                                    <label for="password">
                                        Nouveau mot de passe
                                    </label>

                                    <div class="amb-edit-password">

                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="amb-edit-input @error('password') is-invalid @enderror"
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
                                <div class="amb-edit-field">
                                    <label for="password_confirmation">
                                        Confirmation
                                    </label>

                                    <div class="amb-edit-password">

                                        <input
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            type="password"
                                            class="amb-edit-input"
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


                    <div class="amb-edit-actions">

                        <button
                            type="button"
                            id="delete-button"
                            class="amb-edit-btn danger"
                        >
                            <i class="bi bi-trash3-fill"></i>
                            Supprimer
                        </button>

                        <div class="amb-edit-actions-right">

                            <a
                                href="{{ route('ambulanciers.show', $ambulancier->id) }}"
                                class="amb-edit-btn secondary"
                            >
                                Annuler
                            </a>

                            <button
                                type="submit"
                                id="submit-btn"
                                class="amb-edit-btn primary"
                            >
                                <i class="bi bi-check-lg"></i>
                                Enregistrer
                            </button>

                        </div>

                    </div>

                </section>

            </div>


            <aside>

                <section class="amb-edit-card">

                    <div class="amb-edit-card-header">
                        <i class="bi bi-activity me-2 text-danger"></i>
                        État actuel
                    </div>

                    <div class="amb-edit-card-body">

                        <div class="mb-3">
                            <span class="amb-edit-status {{
                                $ambulancier->is_active
                                    ? 'active'
                                    : 'inactive'
                            }}">
                                <i class="bi bi-{{
                                    $ambulancier->is_active
                                        ? 'check-circle-fill'
                                        : 'x-circle-fill'
                                }}"></i>

                                {{
                                    $ambulancier->is_active
                                        ? 'Compte actif'
                                        : 'Compte inactif'
                                }}
                            </span>
                        </div>

                        <div class="amb-edit-side-row">
                            <span>Affectation</span>

                            <strong>
                                {{
                                    $affectationActive
                                        ? 'Service actif'
                                        : 'Aucune'
                                }}
                            </strong>
                        </div>

                        <div class="amb-edit-side-row">
                            <span>Ambulance</span>

                            <strong>
                                {{
                                    $affectationActive
                                        ?->ambulance
                                        ?->immatriculation
                                    ?? '—'
                                }}
                            </strong>
                        </div>

                        <div class="amb-edit-side-row">
                            <span>Intervention</span>

                            <strong>
                                {{
                                    $interventionActive
                                        ? 'En cours'
                                        : 'Aucune'
                                }}
                            </strong>
                        </div>

                    </div>

                </section>


                <section class="amb-edit-card">

                    <div class="amb-edit-card-header">
                        <i class="bi bi-shield-lock-fill me-2 text-danger"></i>
                        Gestion V2
                    </div>

                    <div class="amb-edit-card-body">

                        <div class="amb-edit-info">
                            <i class="bi bi-info-circle-fill"></i>

                            <div>
                                Le statut actif du compte est géré séparément
                                via l'action Activer/Désactiver. Une
                                désactivation est bloquée pendant une
                                affectation ou une intervention active.
                            </div>
                        </div>

                    </div>

                </section>

            </aside>

        </div>

    </form>


    <form
        method="POST"
        action="{{ route('ambulanciers.destroy', $ambulancier->id) }}"
        id="delete-form"
        class="d-none"
    >
        @csrf
        @method('DELETE')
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

                button
                    .querySelector('i')
                    ?.classList
                    .toggle('bi-eye-fill');

                button
                    .querySelector('i')
                    ?.classList
                    .toggle('bi-eye-slash-fill');
            });
        });

    const form =
        document.getElementById('ambulancier-edit-form');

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

            if (
                !window.confirm(
                    'Supprimer cet ambulancier ? La suppression sera refusée s’il possède un historique opérationnel.'
                )
            ) {
                return;
            }

            document
                .getElementById('delete-form')
                ?.submit();
        });
});
</script>
@endpush
