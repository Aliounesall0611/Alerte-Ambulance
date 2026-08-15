{{-- resources/views/ambulances/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Ajouter une ambulance')

@section('content')

@php

    $selectedEquipements =
        old(
            'equipements',
            []
        );

@endphp


<style>

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .ambulance-form-page {
        animation:
            ambulanceFormFade .45s ease both;
    }

    @keyframes ambulanceFormFade {

        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HEADER
    |--------------------------------------------------------------------------
    */

    .ambulance-form-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 16px;

        margin-bottom: 23px;
    }

    .ambulance-form-heading {
        display: flex;

        align-items: center;

        gap: 13px;
    }

    .ambulance-form-heading-icon {
        width: 49px;
        height: 49px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 15px;

        color: white;

        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );

        box-shadow:
            0 8px 22px
            rgba(239, 68, 68, .22);

        font-size: 1.25rem;
    }

    .ambulance-form-heading h1 {
        margin: 0;

        color: var(--app-slate-900);

        font-size: 1.32rem;

        font-weight: 900;

        letter-spacing: -.025em;
    }

    .ambulance-form-heading p {
        margin: 5px 0 0;

        color: var(--app-slate-500);

        font-size: .75rem;
    }


    /*
    |--------------------------------------------------------------------------
    | BACK BUTTON
    |--------------------------------------------------------------------------
    */

    .ambulance-back-btn {
        min-height: 40px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding: 8px 14px;

        border:
            1px solid var(--app-slate-200);

        border-radius: 11px;

        color: var(--app-slate-600);

        background: white;

        text-decoration: none;

        font-size: .72rem;

        font-weight: 800;

        transition: var(--app-transition);
    }

    .ambulance-back-btn:hover {
        color: var(--app-slate-900);

        background: var(--app-slate-50);

        transform: translateY(-1px);
    }


    /*
    |--------------------------------------------------------------------------
    | LAYOUT
    |--------------------------------------------------------------------------
    */

    .ambulance-form-layout {
        display: grid;

        grid-template-columns:
            minmax(0, 1fr)
            300px;

        gap: 22px;

        align-items: start;
    }

    .ambulance-form-column {
        display: flex;

        flex-direction: column;

        gap: 20px;
    }


    /*
    |--------------------------------------------------------------------------
    | PANEL
    |--------------------------------------------------------------------------
    */

    .ambulance-form-panel {
        overflow: hidden;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-lg);

        background: white;

        box-shadow:
            var(--app-shadow-sm);
    }

    .ambulance-form-panel-header {
        display: flex;

        align-items: center;

        gap: 9px;

        min-height: 57px;

        padding: 14px 19px;

        border-bottom:
            1px solid var(--app-slate-100);

        background: var(--app-slate-50);

        color: var(--app-slate-800);

        font-size: .76rem;

        font-weight: 900;
    }

    .ambulance-form-panel-header i {
        color: var(--app-primary);
    }

    .ambulance-form-panel-body {
        padding: 20px;
    }


    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    .ambulance-field {
        margin-bottom: 18px;
    }

    .ambulance-field:last-child {
        margin-bottom: 0;
    }

    .ambulance-label {
        display: flex;

        align-items: center;

        gap: 5px;

        margin-bottom: 7px;

        color: var(--app-slate-700);

        font-size: .72rem;

        font-weight: 800;
    }

    .ambulance-label-required {
        color: var(--app-primary);
    }

    .ambulance-input {
        width: 100%;

        min-height: 45px;

        padding: 10px 13px;

        border:
            1.5px solid var(--app-slate-200);

        border-radius: 11px;

        outline: none;

        color: var(--app-slate-800);

        background: white;

        font-size: .78rem;

        transition: var(--app-transition);
    }

    .ambulance-input:hover {
        border-color: var(--app-slate-300);
    }

    .ambulance-input:focus {
        border-color: var(--app-primary);

        box-shadow:
            0 0 0 3px
            rgba(239, 68, 68, .08);
    }

    .ambulance-input.is-invalid {
        border-color: #ef4444;
    }

    .ambulance-help {
        margin-top: 6px;

        color: var(--app-slate-400);

        font-size: .62rem;

        line-height: 1.45;
    }

    .invalid-feedback {
        font-size: .64rem;

        font-weight: 650;
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS SELECTOR
    |--------------------------------------------------------------------------
    */

    .status-information {
        display: flex;

        gap: 10px;

        margin-bottom: 17px;

        padding: 12px;

        border:
            1px solid #dbeafe;

        border-radius: 12px;

        color: #1e40af;

        background: #eff6ff;

        font-size: .65rem;

        line-height: 1.5;
    }

    .status-information i {
        flex-shrink: 0;

        margin-top: 1px;
    }


    /*
    |--------------------------------------------------------------------------
    | EQUIPMENT
    |--------------------------------------------------------------------------
    */

    .equipment-grid {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 9px;
    }

    .equipment-option {
        position: relative;

        display: flex;

        align-items: center;

        gap: 10px;

        min-height: 49px;

        padding: 10px 12px;

        border:
            1px solid var(--app-slate-200);

        border-radius: 11px;

        background: white;

        cursor: pointer;

        transition: var(--app-transition);
    }

    .equipment-option:hover {
        border-color:
            rgba(239, 68, 68, .25);

        background:
            var(--app-primary-soft);
    }

    .equipment-option input {
        width: 17px;
        height: 17px;

        flex-shrink: 0;

        accent-color:
            var(--app-primary);
    }

    .equipment-option span {
        color: var(--app-slate-700);

        font-size: .69rem;

        font-weight: 750;
    }

    .equipment-option i {
        margin-left: auto;

        color: var(--app-slate-300);
    }


    /*
    |--------------------------------------------------------------------------
    | SIDE INFORMATION
    |--------------------------------------------------------------------------
    */

    .side-state {
        display: flex;

        align-items: center;

        gap: 11px;

        padding: 13px;

        border-radius: 12px;

        background: var(--app-slate-50);
    }

    .side-state + .side-state {
        margin-top: 9px;
    }

    .side-state-icon {
        width: 37px;
        height: 37px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 10px;

        color: var(--app-primary);

        background: var(--app-primary-soft);
    }

    .side-state-title {
        color: var(--app-slate-700);

        font-size: .68rem;

        font-weight: 850;
    }

    .side-state-text {
        margin-top: 2px;

        color: var(--app-slate-400);

        font-size: .6rem;

        line-height: 1.4;
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIONS
    |--------------------------------------------------------------------------
    */

    .ambulance-form-actions {
        display: flex;

        align-items: center;
        justify-content: flex-end;

        flex-wrap: wrap;

        gap: 9px;

        padding: 17px 20px;

        border-top:
            1px solid var(--app-slate-100);

        background: var(--app-slate-50);
    }

    .ambulance-form-btn {
        min-height: 42px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding: 9px 17px;

        border-radius: 11px;

        border: none;

        font-size: .72rem;

        font-weight: 850;

        transition: var(--app-transition);
    }

    .ambulance-form-btn.secondary {
        color: var(--app-slate-600);

        background: white;

        border:
            1px solid var(--app-slate-200);
    }

    .ambulance-form-btn.secondary:hover {
        color: var(--app-slate-900);

        background: var(--app-slate-100);
    }

    .ambulance-form-btn.primary {
        color: white;

        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );

        box-shadow:
            0 7px 18px
            rgba(239, 68, 68, .18);
    }

    .ambulance-form-btn.primary:hover {
        color: white;

        transform: translateY(-1px);

        box-shadow:
            0 10px 22px
            rgba(239, 68, 68, .25);
    }

    .ambulance-form-btn:disabled {
        opacity: .65;

        cursor: wait;

        transform: none !important;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 991.98px) {

        .ambulance-form-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767.98px) {

        .ambulance-form-header {
            align-items: flex-start;

            flex-direction: column;
        }

        .ambulance-back-btn {
            width: 100%;
        }

        .equipment-grid {
            grid-template-columns: 1fr;
        }

        .ambulance-form-panel-body {
            padding: 16px;
        }

        .ambulance-form-actions {
            align-items: stretch;

            flex-direction: column-reverse;
        }

        .ambulance-form-btn {
            width: 100%;
        }
    }

</style>


<div class="ambulance-form-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="ambulance-form-header">

        <div class="ambulance-form-heading">

            <div class="ambulance-form-heading-icon">
                <i class="bi bi-truck-front-fill"></i>
            </div>

            <div>

                <h1>
                    Ajouter une ambulance
                </h1>

                <p>
                    Enregistrez un nouveau véhicule dans le parc opérationnel.
                </p>

            </div>

        </div>


        <a
            href="{{ route('ambulances.index') }}"
            class="ambulance-back-btn"
        >
            <i class="bi bi-arrow-left"></i>

            Retour au parc
        </a>

    </div>


    <form
        method="POST"
        action="{{ route('ambulances.store') }}"
        id="ambulance-create-form"
    >

        @csrf


        <div class="ambulance-form-layout">

            {{-- =================================================
                 MAIN
            ================================================== --}}

            <div class="ambulance-form-column">


                {{-- =============================================
                     IDENTIFICATION
                ============================================== --}}

                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-card-heading"></i>

                        Identification du véhicule

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="immatriculation"
                                        class="ambulance-label"
                                    >

                                        Immatriculation

                                        <span class="ambulance-label-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        id="immatriculation"
                                        name="immatriculation"
                                        value="{{ old('immatriculation') }}"
                                        class="
                                            ambulance-input
                                            @error('immatriculation')
                                                is-invalid
                                            @enderror
                                        "
                                        maxlength="20"
                                        placeholder="Ex : DK-1234-AS"
                                        autocomplete="off"
                                        required
                                    >

                                    @error('immatriculation')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="marque"
                                        class="ambulance-label"
                                    >

                                        Marque

                                        <span class="ambulance-label-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        id="marque"
                                        name="marque"
                                        value="{{ old('marque') }}"
                                        class="
                                            ambulance-input
                                            @error('marque')
                                                is-invalid
                                            @enderror
                                        "
                                        maxlength="100"
                                        placeholder="Ex : Mercedes-Benz"
                                        required
                                    >

                                    @error('marque')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="modele"
                                        class="ambulance-label"
                                    >

                                        Modèle

                                        <span class="ambulance-label-required">
                                            *
                                        </span>

                                    </label>


                                    <input
                                        type="text"
                                        id="modele"
                                        name="modele"
                                        value="{{ old('modele') }}"
                                        class="
                                            ambulance-input
                                            @error('modele')
                                                is-invalid
                                            @enderror
                                        "
                                        maxlength="100"
                                        placeholder="Ex : Sprinter"
                                        required
                                    >

                                    @error('modele')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="annee_fabrication"
                                        class="ambulance-label"
                                    >
                                        Année de fabrication
                                    </label>


                                    <input
                                        type="number"
                                        id="annee_fabrication"
                                        name="annee_fabrication"
                                        value="{{ old('annee_fabrication') }}"
                                        class="
                                            ambulance-input
                                            @error('annee_fabrication')
                                                is-invalid
                                            @enderror
                                        "
                                        min="1900"
                                        max="{{ date('Y') }}"
                                        placeholder="{{ date('Y') }}"
                                    >

                                    @error('annee_fabrication')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =============================================
                     CARACTÉRISTIQUES
                ============================================== --}}

                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-speedometer2"></i>

                        Caractéristiques

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="kilometrage"
                                        class="ambulance-label"
                                    >
                                        Kilométrage
                                    </label>


                                    <div class="input-group">

                                        <input
                                            type="number"
                                            id="kilometrage"
                                            name="kilometrage"
                                            value="{{ old('kilometrage', 0) }}"
                                            class="
                                                ambulance-input
                                                @error('kilometrage')
                                                    is-invalid
                                                @enderror
                                            "
                                            min="0"
                                            step="1"
                                            placeholder="0"
                                        >

                                    </div>

                                    <div class="ambulance-help">
                                        Kilométrage actuel du véhicule en kilomètres.
                                    </div>

                                    @error('kilometrage')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="capacite"
                                        class="ambulance-label"
                                    >
                                        Capacité
                                    </label>


                                    <input
                                        type="number"
                                        id="capacite"
                                        name="capacite"
                                        value="{{ old('capacite', 6) }}"
                                        class="
                                            ambulance-input
                                            @error('capacite')
                                                is-invalid
                                            @enderror
                                        "
                                        min="1"
                                        step="1"
                                    >

                                    <div class="ambulance-help">
                                        Nombre maximal de places.
                                    </div>

                                    @error('capacite')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =============================================
                     ÉTAT V2
                ============================================== --}}

                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-activity"></i>

                        État opérationnel V2

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="status-information">

                            <i class="bi bi-info-circle-fill"></i>

                            <div>
                                L'état technique indique si le véhicule peut être exploité.
                                La disponibilité indique s'il peut recevoir une nouvelle intervention.
                                L'état <strong>« en intervention »</strong> est géré automatiquement par le moteur de dispatch.
                            </div>

                        </div>


                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="statut_technique"
                                        class="ambulance-label"
                                    >

                                        État technique

                                        <span class="ambulance-label-required">
                                            *
                                        </span>

                                    </label>


                                    <select
                                        id="statut_technique"
                                        name="statut_technique"
                                        class="
                                            ambulance-input
                                            @error('statut_technique')
                                                is-invalid
                                            @enderror
                                        "
                                        required
                                    >

                                        <option
                                            value="operationnelle"
                                            @selected(
                                                old(
                                                    'statut_technique',
                                                    'operationnelle'
                                                )
                                                === 'operationnelle'
                                            )
                                        >
                                            Opérationnelle
                                        </option>

                                        <option
                                            value="maintenance"
                                            @selected(
                                                old('statut_technique')
                                                === 'maintenance'
                                            )
                                        >
                                            En maintenance
                                        </option>

                                        <option
                                            value="hors_service"
                                            @selected(
                                                old('statut_technique')
                                                === 'hors_service'
                                            )
                                        >
                                            Hors service
                                        </option>

                                    </select>

                                    @error('statut_technique')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="statut_disponibilite"
                                        class="ambulance-label"
                                    >

                                        Disponibilité

                                        <span class="ambulance-label-required">
                                            *
                                        </span>

                                    </label>


                                    <select
                                        id="statut_disponibilite"
                                        name="statut_disponibilite"
                                        class="
                                            ambulance-input
                                            @error('statut_disponibilite')
                                                is-invalid
                                            @enderror
                                        "
                                        required
                                    >

                                        <option
                                            value="disponible"
                                            @selected(
                                                old(
                                                    'statut_disponibilite',
                                                    'disponible'
                                                )
                                                === 'disponible'
                                            )
                                        >
                                            Disponible
                                        </option>

                                        <option
                                            value="indisponible"
                                            @selected(
                                                old('statut_disponibilite')
                                                === 'indisponible'
                                            )
                                        >
                                            Indisponible
                                        </option>

                                    </select>

                                    <div class="ambulance-help">
                                        Une ambulance en maintenance ou hors service sera automatiquement considérée indisponible.
                                    </div>

                                    @error('statut_disponibilite')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =============================================
                     MAINTENANCE
                ============================================== --}}

                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-tools"></i>

                        Maintenance

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="derniere_maintenance"
                                        class="ambulance-label"
                                    >
                                        Dernière maintenance
                                    </label>


                                    <input
                                        type="date"
                                        id="derniere_maintenance"
                                        name="derniere_maintenance"
                                        value="{{ old('derniere_maintenance') }}"
                                        class="
                                            ambulance-input
                                            @error('derniere_maintenance')
                                                is-invalid
                                            @enderror
                                        "
                                    >

                                    @error('derniere_maintenance')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-field">

                                    <label
                                        for="prochaine_maintenance"
                                        class="ambulance-label"
                                    >
                                        Prochaine maintenance
                                    </label>


                                    <input
                                        type="date"
                                        id="prochaine_maintenance"
                                        name="prochaine_maintenance"
                                        value="{{ old('prochaine_maintenance') }}"
                                        class="
                                            ambulance-input
                                            @error('prochaine_maintenance')
                                                is-invalid
                                            @enderror
                                        "
                                    >

                                    @error('prochaine_maintenance')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                {{-- =============================================
                     ÉQUIPEMENTS LEGACY
                ============================================== --}}

                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-heart-pulse-fill"></i>

                        Équipements embarqués

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="equipment-grid">

                            @foreach([
                                'brancard' => [
                                    'Brancard',
                                    'bi-person-wheelchair',
                                ],

                                'oxygene' => [
                                    'Oxygène',
                                    'bi-lungs-fill',
                                ],

                                'defibrillateur' => [
                                    'Défibrillateur',
                                    'bi-heart-pulse-fill',
                                ],

                                'trousse_medicale' => [
                                    'Trousse médicale',
                                    'bi-bag-plus-fill',
                                ],

                                'moniteur_cardiaque' => [
                                    'Moniteur cardiaque',
                                    'bi-activity',
                                ],
                            ] as $value => [$label, $icon])

                                <label class="equipment-option">

                                    <input
                                        type="checkbox"
                                        name="equipements[]"
                                        value="{{ $value }}"
                                        @checked(
                                            in_array(
                                                $value,
                                                $selectedEquipements,
                                                true
                                            )
                                        )
                                    >

                                    <span>
                                        {{ $label }}
                                    </span>

                                    <i class="bi {{ $icon }}"></i>

                                </label>

                            @endforeach

                        </div>


                        @error('equipements')
                            <div class="invalid-feedback d-block mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                        @error('equipements.*')
                            <div class="invalid-feedback d-block mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </section>

            </div>


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside class="ambulance-form-column">


                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-diagram-3-fill"></i>

                        Fonctionnement V2

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="side-state">

                            <div class="side-state-icon">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>

                            <div>

                                <div class="side-state-title">
                                    Ambulancier
                                </div>

                                <div class="side-state-text">
                                    L'ambulancier n'est plus attaché directement au véhicule par ce formulaire.
                                </div>

                            </div>

                        </div>


                        <div class="side-state">

                            <div class="side-state-icon">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>

                            <div>

                                <div class="side-state-title">
                                    Affectation de service
                                </div>

                                <div class="side-state-text">
                                    La relation ambulance–ambulancier est gérée par les affectations de service.
                                </div>

                            </div>

                        </div>


                        <div class="side-state">

                            <div class="side-state-icon">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>

                            <div>

                                <div class="side-state-title">
                                    Dispatch
                                </div>

                                <div class="side-state-text">
                                    Le moteur sélectionne uniquement une ambulance opérationnelle et disponible.
                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                <section class="ambulance-form-panel">

                    <div class="ambulance-form-panel-header">

                        <i class="bi bi-geo-alt-fill"></i>

                        Position initiale

                    </div>


                    <div class="ambulance-form-panel-body">

                        <div class="ambulance-field">

                            <label
                                for="latitude"
                                class="ambulance-label"
                            >
                                Latitude
                            </label>

                            <input
                                type="number"
                                id="latitude"
                                name="latitude"
                                value="{{ old('latitude') }}"
                                class="
                                    ambulance-input
                                    @error('latitude')
                                        is-invalid
                                    @enderror
                                "
                                min="-90"
                                max="90"
                                step="0.00000001"
                                placeholder="14.716677"
                            >

                            @error('latitude')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="ambulance-field">

                            <label
                                for="longitude"
                                class="ambulance-label"
                            >
                                Longitude
                            </label>

                            <input
                                type="number"
                                id="longitude"
                                name="longitude"
                                value="{{ old('longitude') }}"
                                class="
                                    ambulance-input
                                    @error('longitude')
                                        is-invalid
                                    @enderror
                                "
                                min="-180"
                                max="180"
                                step="0.00000001"
                                placeholder="-17.467686"
                            >

                            @error('longitude')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="ambulance-help">
                            La position pourra ensuite être mise à jour automatiquement par le système de géolocalisation.
                        </div>

                    </div>

                </section>

            </aside>

        </div>


        {{-- =====================================================
             ACTIONS
        ====================================================== --}}

        <div class="ambulance-form-panel mt-4">

            <div class="ambulance-form-actions">

                <button
                    type="reset"
                    class="
                        ambulance-form-btn
                        secondary
                    "
                >
                    <i class="bi bi-arrow-counterclockwise"></i>

                    Réinitialiser
                </button>


                <button
                    type="submit"
                    id="submit-btn"
                    class="
                        ambulance-form-btn
                        primary
                    "
                >
                    <i class="bi bi-check-lg"></i>

                    Enregistrer l'ambulance
                </button>

            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const form =
            document.getElementById(
                'ambulance-create-form'
            );

        const submitButton =
            document.getElementById(
                'submit-btn'
            );

        const technicalStatus =
            document.getElementById(
                'statut_technique'
            );

        const availabilityStatus =
            document.getElementById(
                'statut_disponibilite'
            );


        /*
        |--------------------------------------------------------------------------
        | COHÉRENCE DES STATUTS V2
        |--------------------------------------------------------------------------
        */

        function synchronizeStatuses() {

            if (
                !technicalStatus
                || !availabilityStatus
            ) {
                return;
            }


            const operational =
                technicalStatus.value
                === 'operationnelle';


            if (!operational) {

                availabilityStatus.value =
                    'indisponible';

                availabilityStatus.disabled =
                    true;

            } else {

                availabilityStatus.disabled =
                    false;
            }
        }


        technicalStatus
            ?.addEventListener(
                'change',
                synchronizeStatuses
            );


        synchronizeStatuses();


        /*
        |--------------------------------------------------------------------------
        | SOUMISSION
        |--------------------------------------------------------------------------
        */

        form?.addEventListener(
            'submit',
            function () {

                /*
                 * Un select disabled n'est pas envoyé.
                 *
                 * On le réactive juste avant soumission.
                 */
                if (availabilityStatus) {
                    availabilityStatus.disabled =
                        false;
                }


                if (!submitButton) {
                    return;
                }


                submitButton.disabled =
                    true;


                submitButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Enregistrement...';
            }
        );

    }
);

</script>

@endpush
