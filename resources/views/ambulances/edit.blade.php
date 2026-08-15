{{-- resources/views/ambulances/edit.blade.php --}}

@extends('layouts.app')

@section(
    'title',
    'Modifier ' . $ambulance->immatriculation
)

@section('content')

@php

    $equipementsActuels =
        old(
            'equipements',
            is_array($ambulance->equipements)
                ? $ambulance->equipements
                : []
        );


    $hasActiveIntervention =
        $ambulance
            ->interventions()
            ->actives()
            ->exists();


    $technicalStatus =
        old(
            'statut_technique',
            $ambulance->statut_technique
        );


    $availabilityStatus =
        old(
            'statut_disponibilite',
            $ambulance->statut_disponibilite
        );

@endphp


<style>

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .ambulance-edit-page {
        animation:
            ambulanceEditFade .45s ease both;
    }

    @keyframes ambulanceEditFade {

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

    .ambulance-edit-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 16px;

        margin-bottom: 23px;
    }

    .ambulance-edit-heading {
        display: flex;

        align-items: center;

        gap: 13px;
    }

    .ambulance-edit-heading-icon {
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

        font-size: 1.2rem;
    }

    .ambulance-edit-heading h1 {
        margin: 0;

        color: var(--app-slate-900);

        font-size: 1.32rem;

        font-weight: 900;
    }

    .ambulance-edit-heading p {
        margin: 5px 0 0;

        color: var(--app-slate-500);

        font-size: .75rem;
    }

    .ambulance-edit-navigation {
        display: flex;

        gap: 8px;
    }

    .ambulance-navigation-btn {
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

        font-size: .7rem;

        font-weight: 800;

        transition: var(--app-transition);
    }

    .ambulance-navigation-btn:hover {
        color: var(--app-slate-900);

        background: var(--app-slate-50);

        transform: translateY(-1px);
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .ambulance-edit-hero {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 15px;

        margin-bottom: 21px;

        padding: 17px 19px;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-lg);

        background:
            linear-gradient(
                135deg,
                white,
                #fffafa
            );

        box-shadow:
            var(--app-shadow-sm);
    }

    .ambulance-edit-vehicle {
        display: flex;

        align-items: center;

        gap: 12px;
    }

    .ambulance-edit-vehicle-icon {
        width: 43px;
        height: 43px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 12px;

        color: var(--app-primary);

        background: var(--app-primary-soft);

        font-size: 1.1rem;
    }

    .ambulance-edit-registration {
        color: var(--app-slate-900);

        font-size: .88rem;

        font-weight: 900;
    }

    .ambulance-edit-model {
        margin-top: 2px;

        color: var(--app-slate-400);

        font-size: .64rem;
    }

    .ambulance-edit-statuses {
        display: flex;

        flex-wrap: wrap;

        gap: 7px;
    }

    .edit-status-badge {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding: 6px 9px;

        border-radius: 999px;

        font-size: .61rem;

        font-weight: 850;
    }

    .edit-status-badge.technical {
        color: #1d4ed8;

        background: #eff6ff;
    }

    .edit-status-badge.available {
        color: #047857;

        background: #ecfdf5;
    }

    .edit-status-badge.busy {
        color: #b91c1c;

        background: #fff1f2;
    }


    /*
    |--------------------------------------------------------------------------
    | GRID
    |--------------------------------------------------------------------------
    */

    .ambulance-edit-layout {
        display: grid;

        grid-template-columns:
            minmax(0, 1fr)
            300px;

        gap: 22px;

        align-items: start;
    }

    .ambulance-edit-column {
        display: flex;

        flex-direction: column;

        gap: 20px;
    }


    /*
    |--------------------------------------------------------------------------
    | PANEL
    |--------------------------------------------------------------------------
    */

    .ambulance-edit-panel {
        overflow: hidden;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-lg);

        background: white;

        box-shadow:
            var(--app-shadow-sm);
    }

    .ambulance-edit-panel-header {
        min-height: 57px;

        display: flex;

        align-items: center;

        gap: 9px;

        padding: 14px 19px;

        border-bottom:
            1px solid var(--app-slate-100);

        color: var(--app-slate-800);

        background: var(--app-slate-50);

        font-size: .76rem;

        font-weight: 900;
    }

    .ambulance-edit-panel-header i {
        color: var(--app-primary);
    }

    .ambulance-edit-panel-body {
        padding: 20px;
    }


    /*
    |--------------------------------------------------------------------------
    | INPUTS
    |--------------------------------------------------------------------------
    */

    .ambulance-edit-field {
        margin-bottom: 18px;
    }

    .ambulance-edit-field:last-child {
        margin-bottom: 0;
    }

    .ambulance-edit-label {
        display: flex;

        align-items: center;

        gap: 5px;

        margin-bottom: 7px;

        color: var(--app-slate-700);

        font-size: .72rem;

        font-weight: 800;
    }

    .ambulance-edit-required {
        color: var(--app-primary);
    }

    .ambulance-edit-input {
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

    .ambulance-edit-input:hover {
        border-color: var(--app-slate-300);
    }

    .ambulance-edit-input:focus {
        border-color: var(--app-primary);

        box-shadow:
            0 0 0 3px
            rgba(239, 68, 68, .08);
    }

    .ambulance-edit-input.is-invalid {
        border-color: #ef4444;
    }

    .ambulance-edit-help {
        margin-top: 6px;

        color: var(--app-slate-400);

        font-size: .61rem;

        line-height: 1.45;
    }

    .invalid-feedback {
        font-size: .64rem;

        font-weight: 650;
    }


    /*
    |--------------------------------------------------------------------------
    | EQUIPMENT
    |--------------------------------------------------------------------------
    */

    .edit-equipment-grid {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 9px;
    }

    .edit-equipment-option {
        display: flex;

        align-items: center;

        gap: 9px;

        min-height: 48px;

        padding: 10px 12px;

        border:
            1px solid var(--app-slate-200);

        border-radius: 11px;

        cursor: pointer;

        transition: var(--app-transition);
    }

    .edit-equipment-option:hover {
        border-color:
            rgba(239, 68, 68, .28);

        background:
            var(--app-primary-soft);
    }

    .edit-equipment-option input {
        width: 17px;
        height: 17px;

        accent-color: var(--app-primary);
    }

    .edit-equipment-option span {
        color: var(--app-slate-700);

        font-size: .68rem;

        font-weight: 750;
    }

    .edit-equipment-option i {
        margin-left: auto;

        color: var(--app-slate-300);
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTS
    |--------------------------------------------------------------------------
    */

    .edit-info-box {
        display: flex;

        gap: 9px;

        padding: 12px;

        border-radius: 11px;

        font-size: .64rem;

        line-height: 1.5;
    }

    .edit-info-box + .edit-info-box {
        margin-top: 9px;
    }

    .edit-info-box.info {
        color: #1e40af;

        border: 1px solid #dbeafe;

        background: #eff6ff;
    }

    .edit-info-box.warning {
        color: #92400e;

        border: 1px solid #fde68a;

        background: #fffbeb;
    }

    .edit-info-box.danger {
        color: #991b1b;

        border: 1px solid #fecaca;

        background: #fff1f2;
    }

    .edit-info-box i {
        flex-shrink: 0;

        margin-top: 1px;
    }


    /*
    |--------------------------------------------------------------------------
    | SIDE METRICS
    |--------------------------------------------------------------------------
    */

    .edit-side-item {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

        padding: 11px 0;

        border-bottom:
            1px solid var(--app-slate-100);
    }

    .edit-side-item:last-child {
        border-bottom: none;
    }

    .edit-side-label {
        color: var(--app-slate-400);

        font-size: .62rem;

        font-weight: 700;
    }

    .edit-side-value {
        color: var(--app-slate-700);

        font-size: .66rem;

        font-weight: 850;

        text-align: right;
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIONS
    |--------------------------------------------------------------------------
    */

    .ambulance-edit-actions {
        display: flex;

        align-items: center;
        justify-content: space-between;

        flex-wrap: wrap;

        gap: 10px;

        padding: 17px 20px;

        border-top:
            1px solid var(--app-slate-100);

        background: var(--app-slate-50);
    }

    .ambulance-edit-actions-right {
        display: flex;

        flex-wrap: wrap;

        gap: 8px;
    }

    .ambulance-edit-btn {
        min-height: 42px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding: 9px 17px;

        border-radius: 11px;

        border: none;

        font-size: .71rem;

        font-weight: 850;

        transition: var(--app-transition);
    }

    .ambulance-edit-btn.secondary {
        color: var(--app-slate-600);

        background: white;

        border:
            1px solid var(--app-slate-200);
    }

    .ambulance-edit-btn.primary {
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

    .ambulance-edit-btn.danger {
        color: #b91c1c;

        border: 1px solid #fecaca;

        background: #fff1f2;
    }

    .ambulance-edit-btn:hover {
        transform: translateY(-1px);
    }

    .ambulance-edit-btn.primary:hover {
        color: white;

        box-shadow:
            0 9px 22px
            rgba(239, 68, 68, .25);
    }

    .ambulance-edit-btn.danger:hover {
        color: white;

        background: #dc2626;

        border-color: #dc2626;
    }

    .ambulance-edit-btn:disabled {
        opacity: .6;

        cursor: wait;

        transform: none !important;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 991.98px) {

        .ambulance-edit-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767.98px) {

        .ambulance-edit-header {
            flex-direction: column;

            align-items: flex-start;
        }

        .ambulance-edit-navigation {
            width: 100%;
        }

        .ambulance-navigation-btn {
            flex: 1;
        }

        .ambulance-edit-hero {
            align-items: flex-start;

            flex-direction: column;
        }

        .edit-equipment-grid {
            grid-template-columns: 1fr;
        }

        .ambulance-edit-actions {
            flex-direction: column;

            align-items: stretch;
        }

        .ambulance-edit-actions-right {
            flex-direction: column;
        }

        .ambulance-edit-btn {
            width: 100%;
        }
    }

</style>


<div class="ambulance-edit-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="ambulance-edit-header">

        <div class="ambulance-edit-heading">

            <div class="ambulance-edit-heading-icon">
                <i class="bi bi-pencil-fill"></i>
            </div>

            <div>

                <h1>
                    Modifier l'ambulance
                </h1>

                <p>
                    Gérez les informations techniques et opérationnelles du véhicule.
                </p>

            </div>

        </div>


        <div class="ambulance-edit-navigation">

            <a
                href="{{ route('ambulances.show', $ambulance->id) }}"
                class="ambulance-navigation-btn"
            >
                <i class="bi bi-eye-fill"></i>

                Fiche
            </a>

            <a
                href="{{ route('ambulances.index') }}"
                class="ambulance-navigation-btn"
            >
                <i class="bi bi-arrow-left"></i>

                Retour
            </a>

        </div>

    </div>


    {{-- =====================================================
         VEHICLE SUMMARY
    ====================================================== --}}

    <div class="ambulance-edit-hero">

        <div class="ambulance-edit-vehicle">

            <div class="ambulance-edit-vehicle-icon">
                <i class="bi bi-truck-front-fill"></i>
            </div>

            <div>

                <div class="ambulance-edit-registration">
                    {{ $ambulance->immatriculation }}
                </div>

                <div class="ambulance-edit-model">

                    {{ $ambulance->marque }}

                    {{ $ambulance->modele }}

                </div>

            </div>

        </div>


        <div class="ambulance-edit-statuses">

            <span class="edit-status-badge technical">

                <i class="bi bi-tools"></i>

                {{
                    $ambulance
                        ->statut_technique_label
                }}

            </span>


            <span
                class="
                    edit-status-badge
                    {{
                        $ambulance->statut_disponibilite
                        === 'en_intervention'
                            ? 'busy'
                            : 'available'
                    }}
                "
            >

                <i class="bi bi-activity"></i>

                {{
                    $ambulance
                        ->statut_disponibilite_label
                }}

            </span>

        </div>

    </div>


    <form
        method="POST"
        action="{{
            route(
                'ambulances.update',
                $ambulance->id
            )
        }}"
        id="ambulance-edit-form"
    >

        @csrf
        @method('PUT')


        <div class="ambulance-edit-layout">


            {{-- =================================================
                 MAIN
            ================================================== --}}

            <div class="ambulance-edit-column">


                {{-- =============================================
                     IDENTIFICATION
                ============================================== --}}

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-card-heading"></i>

                        Identification du véhicule

                    </div>


                    <div class="ambulance-edit-panel-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-edit-field">

                                    <label
                                        for="immatriculation"
                                        class="ambulance-edit-label"
                                    >

                                        Immatriculation

                                        <span class="ambulance-edit-required">
                                            *
                                        </span>

                                    </label>

                                    <input
                                        type="text"
                                        id="immatriculation"
                                        name="immatriculation"
                                        value="{{
                                            old(
                                                'immatriculation',
                                                $ambulance->immatriculation
                                            )
                                        }}"
                                        maxlength="20"
                                        class="
                                            ambulance-edit-input
                                            @error('immatriculation')
                                                is-invalid
                                            @enderror
                                        "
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

                                <div class="ambulance-edit-field">

                                    <label
                                        for="marque"
                                        class="ambulance-edit-label"
                                    >

                                        Marque

                                        <span class="ambulance-edit-required">
                                            *
                                        </span>

                                    </label>

                                    <input
                                        type="text"
                                        id="marque"
                                        name="marque"
                                        value="{{
                                            old(
                                                'marque',
                                                $ambulance->marque
                                            )
                                        }}"
                                        maxlength="100"
                                        class="
                                            ambulance-edit-input
                                            @error('marque')
                                                is-invalid
                                            @enderror
                                        "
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

                                <div class="ambulance-edit-field">

                                    <label
                                        for="modele"
                                        class="ambulance-edit-label"
                                    >

                                        Modèle

                                        <span class="ambulance-edit-required">
                                            *
                                        </span>

                                    </label>

                                    <input
                                        type="text"
                                        id="modele"
                                        name="modele"
                                        value="{{
                                            old(
                                                'modele',
                                                $ambulance->modele
                                            )
                                        }}"
                                        maxlength="100"
                                        class="
                                            ambulance-edit-input
                                            @error('modele')
                                                is-invalid
                                            @enderror
                                        "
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

                                <div class="ambulance-edit-field">

                                    <label
                                        for="annee_fabrication"
                                        class="ambulance-edit-label"
                                    >
                                        Année
                                    </label>

                                    <input
                                        type="number"
                                        id="annee_fabrication"
                                        name="annee_fabrication"
                                        value="{{
                                            old(
                                                'annee_fabrication',
                                                $ambulance
                                                    ->annee_fabrication
                                            )
                                        }}"
                                        min="1900"
                                        max="{{ date('Y') }}"
                                        class="
                                            ambulance-edit-input
                                            @error('annee_fabrication')
                                                is-invalid
                                            @enderror
                                        "
                                    >

                                    @error('annee_fabrication')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-edit-field">

                                    <label
                                        for="kilometrage"
                                        class="ambulance-edit-label"
                                    >
                                        Kilométrage
                                    </label>

                                    <input
                                        type="number"
                                        id="kilometrage"
                                        name="kilometrage"
                                        value="{{
                                            old(
                                                'kilometrage',
                                                $ambulance->kilometrage
                                            )
                                        }}"
                                        min="0"
                                        class="
                                            ambulance-edit-input
                                            @error('kilometrage')
                                                is-invalid
                                            @enderror
                                        "
                                    >

                                    @error('kilometrage')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="ambulance-edit-field">

                                    <label
                                        for="capacite"
                                        class="ambulance-edit-label"
                                    >
                                        Capacité
                                    </label>

                                    <input
                                        type="number"
                                        id="capacite"
                                        name="capacite"
                                        value="{{
                                            old(
                                                'capacite',
                                                $ambulance->capacite
                                            )
                                        }}"
                                        min="1"
                                        class="
                                            ambulance-edit-input
                                            @error('capacite')
                                                is-invalid
                                            @enderror
                                        "
                                    >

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
                     STATUS V2
                ============================================== --}}

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-activity"></i>

                        État opérationnel V2

                    </div>


                    <div class="ambulance-edit-panel-body">

                        @if($hasActiveIntervention)

                            <div class="edit-info-box warning mb-3">

                                <i class="bi bi-exclamation-triangle-fill"></i>

                                <div>
                                    Cette ambulance possède actuellement une intervention active.
                                    Sa disponibilité opérationnelle est donc contrôlée automatiquement par le workflow et ne doit pas être forcée manuellement.
                                </div>

                            </div>

                        @else

                            <div class="edit-info-box info mb-3">

                                <i class="bi bi-info-circle-fill"></i>

                                <div>
                                    Le statut technique et la disponibilité sont désormais indépendants.
                                    Une ambulance non opérationnelle ne peut pas être disponible pour le dispatch.
                                </div>

                            </div>

                        @endif


                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-edit-field">

                                    <label
                                        for="statut_technique"
                                        class="ambulance-edit-label"
                                    >
                                        État technique
                                    </label>


                                    <select
                                        id="statut_technique"
                                        name="statut_technique"
                                        class="
                                            ambulance-edit-input
                                            @error('statut_technique')
                                                is-invalid
                                            @enderror
                                        "
                                    >

                                        <option
                                            value="operationnelle"
                                            @selected(
                                                $technicalStatus
                                                === 'operationnelle'
                                            )
                                        >
                                            Opérationnelle
                                        </option>

                                        <option
                                            value="maintenance"
                                            @selected(
                                                $technicalStatus
                                                === 'maintenance'
                                            )
                                        >
                                            En maintenance
                                        </option>

                                        <option
                                            value="hors_service"
                                            @selected(
                                                $technicalStatus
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

                                <div class="ambulance-edit-field">

                                    <label
                                        for="statut_disponibilite"
                                        class="ambulance-edit-label"
                                    >
                                        Disponibilité
                                    </label>


                                    @if($hasActiveIntervention)

                                        <input
                                            type="hidden"
                                            name="statut_disponibilite"
                                            value="en_intervention"
                                        >

                                        <select
                                            class="ambulance-edit-input"
                                            disabled
                                        >
                                            <option>
                                                En intervention
                                            </option>
                                        </select>


                                        <div class="ambulance-edit-help">
                                            Ce statut sera libéré automatiquement lorsque l'intervention sera terminée, annulée ou refusée.
                                        </div>

                                    @else

                                        <select
                                            id="statut_disponibilite"
                                            name="statut_disponibilite"
                                            class="
                                                ambulance-edit-input
                                                @error('statut_disponibilite')
                                                    is-invalid
                                                @enderror
                                            "
                                        >

                                            <option
                                                value="disponible"
                                                @selected(
                                                    $availabilityStatus
                                                    === 'disponible'
                                                )
                                            >
                                                Disponible
                                            </option>

                                            <option
                                                value="indisponible"
                                                @selected(
                                                    $availabilityStatus
                                                    === 'indisponible'
                                                )
                                            >
                                                Indisponible
                                            </option>

                                        </select>

                                    @endif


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

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-tools"></i>

                        Maintenance

                    </div>


                    <div class="ambulance-edit-panel-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="ambulance-edit-field">

                                    <label
                                        for="derniere_maintenance"
                                        class="ambulance-edit-label"
                                    >
                                        Dernière maintenance
                                    </label>

                                    <input
                                        type="date"
                                        id="derniere_maintenance"
                                        name="derniere_maintenance"
                                        value="{{
                                            old(
                                                'derniere_maintenance',
                                                $ambulance
                                                    ->derniere_maintenance
                                                    ?->format('Y-m-d')
                                            )
                                        }}"
                                        class="
                                            ambulance-edit-input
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

                                <div class="ambulance-edit-field">

                                    <label
                                        for="prochaine_maintenance"
                                        class="ambulance-edit-label"
                                    >
                                        Prochaine maintenance
                                    </label>

                                    <input
                                        type="date"
                                        id="prochaine_maintenance"
                                        name="prochaine_maintenance"
                                        value="{{
                                            old(
                                                'prochaine_maintenance',
                                                $ambulance
                                                    ->prochaine_maintenance
                                                    ?->format('Y-m-d')
                                            )
                                        }}"
                                        class="
                                            ambulance-edit-input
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
                     EQUIPMENT
                ============================================== --}}

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-heart-pulse-fill"></i>

                        Équipements embarqués

                    </div>


                    <div class="ambulance-edit-panel-body">

                        <div class="edit-equipment-grid">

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

                                <label class="edit-equipment-option">

                                    <input
                                        type="checkbox"
                                        name="equipements[]"
                                        value="{{ $value }}"
                                        @checked(
                                            in_array(
                                                $value,
                                                $equipementsActuels,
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

                    </div>

                </section>

            </div>


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside class="ambulance-edit-column">


                {{-- =============================================
                     GPS
                ============================================== --}}

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-geo-alt-fill"></i>

                        Position GPS

                    </div>


                    <div class="ambulance-edit-panel-body">

                        <div class="ambulance-edit-field">

                            <label
                                for="latitude"
                                class="ambulance-edit-label"
                            >
                                Latitude
                            </label>

                            <input
                                type="number"
                                id="latitude"
                                name="latitude"
                                value="{{
                                    old(
                                        'latitude',
                                        $ambulance->latitude
                                    )
                                }}"
                                min="-90"
                                max="90"
                                step="0.00000001"
                                class="
                                    ambulance-edit-input
                                    @error('latitude')
                                        is-invalid
                                    @enderror
                                "
                            >

                            @error('latitude')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="ambulance-edit-field">

                            <label
                                for="longitude"
                                class="ambulance-edit-label"
                            >
                                Longitude
                            </label>

                            <input
                                type="number"
                                id="longitude"
                                name="longitude"
                                value="{{
                                    old(
                                        'longitude',
                                        $ambulance->longitude
                                    )
                                }}"
                                min="-180"
                                max="180"
                                step="0.00000001"
                                class="
                                    ambulance-edit-input
                                    @error('longitude')
                                        is-invalid
                                    @enderror
                                "
                            >

                            @error('longitude')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        @if($ambulance->position_updated_at)

                            <div class="edit-info-box info">

                                <i class="bi bi-broadcast-pin"></i>

                                <div>

                                    Dernière position enregistrée

                                    <strong>
                                        {{
                                            $ambulance
                                                ->position_updated_at
                                                ->diffForHumans()
                                        }}
                                    </strong>.

                                </div>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- =============================================
                     INFO SYSTEM
                ============================================== --}}

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-database-fill"></i>

                        Informations système

                    </div>


                    <div class="ambulance-edit-panel-body">

                        <div class="edit-side-item">

                            <span class="edit-side-label">
                                Identifiant
                            </span>

                            <span class="edit-side-value">
                                #{{ $ambulance->id }}
                            </span>

                        </div>


                        <div class="edit-side-item">

                            <span class="edit-side-label">
                                Créée
                            </span>

                            <span class="edit-side-value">

                                {{
                                    $ambulance
                                        ->created_at
                                        ?->format('d/m/Y H:i')
                                    ?? '—'
                                }}

                            </span>

                        </div>


                        <div class="edit-side-item">

                            <span class="edit-side-label">
                                Dernière modification
                            </span>

                            <span class="edit-side-value">

                                {{
                                    $ambulance
                                        ->updated_at
                                        ?->diffForHumans()
                                    ?? '—'
                                }}

                            </span>

                        </div>


                        <div class="edit-side-item">

                            <span class="edit-side-label">
                                Intervention active
                            </span>

                            <span class="edit-side-value">

                                {{ $hasActiveIntervention
                                    ? 'Oui'
                                    : 'Non'
                                }}

                            </span>

                        </div>

                    </div>

                </section>


                {{-- =============================================
                     IMPORTANT
                ============================================== --}}

                <section class="ambulance-edit-panel">

                    <div class="ambulance-edit-panel-header">

                        <i class="bi bi-shield-check"></i>

                        Architecture V2

                    </div>


                    <div class="ambulance-edit-panel-body">

                        <div class="edit-info-box info">

                            <i class="bi bi-person-badge"></i>

                            <div>
                                L'ambulancier n'est plus modifié avec <code>chauffeur_id</code>.
                                Utilisez désormais les affectations de service.
                            </div>

                        </div>


                        <div class="edit-info-box info">

                            <i class="bi bi-lightning-charge-fill"></i>

                            <div>
                                Le statut <strong>en intervention</strong> appartient au workflow de dispatch et ne doit pas être forcé depuis cette page.
                            </div>

                        </div>

                    </div>

                </section>

            </aside>

        </div>


        {{-- =====================================================
             ACTIONS
        ====================================================== --}}

        <div class="ambulance-edit-panel mt-4">

            <div class="ambulance-edit-actions">

                <button
                    type="button"
                    id="delete-ambulance-btn"
                    class="
                        ambulance-edit-btn
                        danger
                    "
                >
                    <i class="bi bi-trash3-fill"></i>

                    Supprimer
                </button>


                <div class="ambulance-edit-actions-right">

                    <a
                        href="{{
                            route(
                                'ambulances.show',
                                $ambulance->id
                            )
                        }}"
                        class="
                            ambulance-edit-btn
                            secondary
                            text-decoration-none
                        "
                    >
                        <i class="bi bi-x-lg"></i>

                        Annuler
                    </a>


                    <button
                        type="submit"
                        id="submit-btn"
                        class="
                            ambulance-edit-btn
                            primary
                        "
                    >
                        <i class="bi bi-check-lg"></i>

                        Enregistrer les modifications
                    </button>

                </div>

            </div>

        </div>

    </form>


    {{-- =====================================================
         DELETE FORM
    ====================================================== --}}

    <form
        method="POST"
        action="{{
            route(
                'ambulances.destroy',
                $ambulance->id
            )
        }}"
        id="delete-ambulance-form"
        class="d-none"
    >
        @csrf
        @method('DELETE')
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
                'ambulance-edit-form'
            );

        const submitButton =
            document.getElementById(
                'submit-btn'
            );

        const deleteButton =
            document.getElementById(
                'delete-ambulance-btn'
            );

        const deleteForm =
            document.getElementById(
                'delete-ambulance-form'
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
        | COHÉRENCE V2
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
        | UPDATE
        |--------------------------------------------------------------------------
        */

        form?.addEventListener(
            'submit',
            function () {

                /*
                 * Les contrôles disabled ne sont
                 * normalement pas soumis.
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
                    '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Mise à jour...';
            }
        );


        /*
        |--------------------------------------------------------------------------
        | DELETE
        |--------------------------------------------------------------------------
        */

        deleteButton
            ?.addEventListener(
                'click',
                function () {

                    const confirmed =
                        window.confirm(
                            'Supprimer définitivement cette ambulance ? Cette opération est irréversible.'
                        );


                    if (
                        confirmed
                        && deleteForm
                    ) {
                        deleteButton.disabled =
                            true;

                        deleteForm.submit();
                    }
                }
            );

    }
);

</script>

@endpush
