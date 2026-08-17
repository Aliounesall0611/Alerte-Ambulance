{{-- resources/views/alertes/en-cours.blade.php --}}

@extends('layouts.app')

@section('title', 'Mes interventions')

@section('content')

<style>

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .interventions-page {
        animation: appFadeUp .45s ease both;
    }

    .interventions-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .interventions-header-main {
        min-width: 0;
    }

    .interventions-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 7px;
        color: var(--app-primary);
        font-size: .64rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .1em;
    }

    .interventions-title {
        margin: 0;
        color: var(--app-slate-900);
        font-size: 1.55rem;
        font-weight: 900;
        letter-spacing: -.025em;
    }

    .interventions-subtitle {
        max-width: 650px;
        margin: 6px 0 0;
        color: var(--app-slate-500);
        font-size: .79rem;
        line-height: 1.65;
    }

    .interventions-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .interventions-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 39px;
        padding: 8px 12px;
        border: 1px solid var(--app-slate-200);
        border-radius: 11px;
        color: var(--app-slate-500);
        background: white;
        font-size: .69rem;
        font-weight: 700;
        box-shadow: var(--app-shadow-sm);
    }

    .interventions-refresh {
        width: 39px;
        height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 11px;
        color: white;
        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );
        box-shadow:
            0 7px 18px rgba(239, 68, 68, .18);
        transition: var(--app-transition);
    }

    .interventions-refresh:hover {
        transform: translateY(-2px);
        box-shadow:
            0 10px 24px rgba(239, 68, 68, .24);
    }


    /*
    |--------------------------------------------------------------------------
    | STATS
    |--------------------------------------------------------------------------
    */

    .intervention-stats {
        display: grid;
        grid-template-columns:
            repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .intervention-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 112px;
        padding: 17px;
        border: 1px solid var(--app-slate-100);
        border-radius: 17px;
        background: white;
        box-shadow: var(--app-shadow-sm);
        transition: var(--app-transition);
    }

    .intervention-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--app-shadow);
    }

    .intervention-stat-card::after {
        content: '';
        position: absolute;
        width: 75px;
        height: 75px;
        top: -32px;
        right: -28px;
        border-radius: 50%;
        background: rgba(239, 68, 68, .06);
    }

    .intervention-stat-top {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }

    .intervention-stat-number {
        color: var(--app-slate-900);
        font-size: 1.65rem;
        font-weight: 900;
        line-height: 1;
    }

    .intervention-stat-label {
        margin-top: 7px;
        color: var(--app-slate-400);
        font-size: .67rem;
        font-weight: 700;
    }

    .intervention-stat-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: .95rem;
    }

    .intervention-stat-icon.red {
        color: #b91c1c;
        background: #fff1f2;
    }

    .intervention-stat-icon.blue {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .intervention-stat-icon.green {
        color: #047857;
        background: #ecfdf5;
    }

    .intervention-stat-icon.orange {
        color: #b45309;
        background: #fffbeb;
    }


    /*
    |--------------------------------------------------------------------------
    | CURRENT INTERVENTION
    |--------------------------------------------------------------------------
    */

    .current-intervention {
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        padding: 20px;
        border: 1px solid rgba(239, 68, 68, .14);
        border-radius: 20px;
        background:
            linear-gradient(
                135deg,
                #ffffff 0%,
                #fff7f7 100%
            );
        box-shadow:
            0 12px 32px rgba(239, 68, 68, .08);
    }

    .current-intervention::after {
        content: '';
        position: absolute;
        width: 170px;
        height: 170px;
        top: -95px;
        right: -70px;
        border-radius: 50%;
        background:
            rgba(239, 68, 68, .055);
    }

    .current-intervention-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns:
            minmax(0, 1fr)
            minmax(280px, 360px);
        gap: 22px;
        align-items: center;
    }

    .current-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        padding: 6px 11px;
        border-radius: 999px;
        color: #b91c1c;
        background: #fee2e2;
        font-size: .62rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .current-title {
        margin: 0;
        color: var(--app-slate-900);
        font-size: 1.1rem;
        font-weight: 900;
    }

    .current-description {
        margin: 8px 0 0;
        color: var(--app-slate-500);
        font-size: .76rem;
        line-height: 1.6;
    }

    .current-info {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 9px;
        color: var(--app-slate-500);
        font-size: .73rem;
    }

    .current-info i {
        flex-shrink: 0;
        margin-top: 1px;
        color: var(--app-primary);
    }

    .current-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    .intervention-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        width: fit-content;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: .63rem;
        font-weight: 900;
    }

    .intervention-status.affectee {
        color: #92400e;
        background: #fef3c7;
    }

    .intervention-status.acceptee {
        color: #1e40af;
        background: #dbeafe;
    }

    .intervention-status.en_route {
        color: #0369a1;
        background: #e0f2fe;
    }

    .intervention-status.sur_place {
        color: #6d28d9;
        background: #f3e8ff;
    }

    .intervention-status.prise_en_charge {
        color: #047857;
        background: #d1fae5;
    }

    .intervention-status.en_transport {
        color: #075985;
        background: #cffafe;
    }

    .intervention-status.terminee {
        color: #475569;
        background: #e2e8f0;
    }

    .intervention-status.refusee,
    .intervention-status.annulee {
        color: #991b1b;
        background: #fee2e2;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        flex-shrink: 0;
        border-radius: 50%;
        background: currentColor;
        animation: interventionPulse 1.5s ease infinite;
    }

    .intervention-status.terminee .status-dot,
.intervention-status.refusee .status-dot,
.intervention-status.annulee .status-dot {
    animation: none;
}

    @keyframes interventionPulse {

        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: .35;
            transform: scale(.75);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    .interventions-grid {
        display: grid;
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .intervention-card {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-width: 0;
        border: 1px solid var(--app-slate-100);
        border-radius: 19px;
        background: white;
        box-shadow: var(--app-shadow-sm);
        transition: var(--app-transition);
    }

    .intervention-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--app-shadow);
    }

    .intervention-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 18px 13px;
        border-bottom: 1px solid var(--app-slate-100);
    }

    .intervention-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .intervention-avatar {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: white;
        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );
        font-size: .7rem;
        font-weight: 900;
    }

    .intervention-reference {
        overflow: hidden;
        color: var(--app-slate-800);
        font-size: .75rem;
        font-weight: 900;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .intervention-victim {
        margin-top: 3px;
        overflow: hidden;
        color: var(--app-slate-400);
        font-size: .64rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .intervention-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 16px 18px 18px;
    }

    .urgency-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        margin-bottom: 12px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: .61rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .urgency-pill.critique {
        color: #991b1b;
        background: #fee2e2;
    }

    .urgency-pill.elevee {
        color: #92400e;
        background: #fef3c7;
    }

    .urgency-pill.normale {
        color: #1e40af;
        background: #dbeafe;
    }

    .intervention-card-description {
        min-height: 38px;
        margin: 0 0 12px;
        color: var(--app-slate-500);
        font-size: .73rem;
        line-height: 1.55;
    }

    .intervention-info-list {
        display: grid;
        gap: 7px;
        margin-bottom: 15px;
    }

    .intervention-info-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        color: var(--app-slate-500);
        font-size: .68rem;
        line-height: 1.45;
    }

    .intervention-info-row i {
        width: 17px;
        flex-shrink: 0;
        margin-top: 1px;
        color: var(--app-primary);
    }

    .intervention-card-actions {
        display: grid;
        gap: 8px;
        margin-top: auto;
    }


    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    .intervention-primary-action,
    .intervention-secondary-action,
    .intervention-detail-action {
        width: 100%;
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: .69rem;
        font-weight: 900;
        text-decoration: none;
        transition: var(--app-transition);
    }

    .intervention-primary-action {
        border: none;
        color: white;
        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );
    }

    .intervention-primary-action:hover {
        color: white;
        transform: translateY(-1px);
        box-shadow:
            0 7px 17px rgba(239, 68, 68, .20);
    }

    .intervention-primary-action.green {
        background:
            linear-gradient(
                135deg,
                #10b981,
                #047857
            );
    }

    .intervention-primary-action.blue {
        background:
            linear-gradient(
                135deg,
                #3b82f6,
                #1d4ed8
            );
    }

    .intervention-primary-action.purple {
        background:
            linear-gradient(
                135deg,
                #8b5cf6,
                #6d28d9
            );
    }

    .intervention-secondary-action {
        border: 1px solid var(--app-slate-200);
        color: var(--app-slate-600);
        background: white;
    }

    .intervention-secondary-action:hover {
        color: var(--app-primary-dark);
        border-color: rgba(239, 68, 68, .25);
        background: var(--app-primary-soft);
    }

    .intervention-detail-action {
        border: 1px solid var(--app-slate-200);
        color: var(--app-slate-600);
        background: var(--app-slate-50);
    }

    .intervention-detail-action:hover {
        color: var(--app-slate-900);
        background: var(--app-slate-100);
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY STATE
    |--------------------------------------------------------------------------
    */

    .intervention-empty {
        padding: 75px 20px;
        border: 1px solid var(--app-slate-100);
        border-radius: 20px;
        text-align: center;
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .intervention-empty-icon {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        border-radius: 22px;
        color: var(--app-slate-400);
        background: var(--app-slate-100);
        font-size: 1.9rem;
    }

    .intervention-empty h5 {
        margin-bottom: 6px;
        color: var(--app-slate-700);
        font-size: .9rem;
        font-weight: 900;
    }

    .intervention-empty p {
        margin: 0;
        color: var(--app-slate-400);
        font-size: .73rem;
    }


    /*
    |--------------------------------------------------------------------------
    | MODALS
    |--------------------------------------------------------------------------
    */

    .intervention-modal .modal-content {
        overflow: hidden;
        border: none;
        border-radius: 20px;
        box-shadow: var(--app-shadow-lg);
    }

    .intervention-modal .modal-header {
        padding: 18px 20px 10px;
        border: none;
    }

    .intervention-modal .modal-body {
        padding: 10px 20px 18px;
    }

    .intervention-modal .modal-footer {
        padding: 0 20px 18px;
        border: none;
    }

    .intervention-modal-kicker {
        margin-bottom: 4px;
        color: var(--app-primary);
        font-size: .61rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .intervention-modal-title {
        color: var(--app-slate-900);
        font-size: .95rem;
        font-weight: 900;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1199px) {

        .intervention-stats {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 991.98px) {

        .current-intervention-grid {
            grid-template-columns:
                1fr;
        }

        .interventions-grid {
            grid-template-columns:
                1fr;
        }
    }

    @media (max-width: 575.98px) {

        .interventions-header-actions {
            width: 100%;
        }

        .interventions-date {
            flex: 1;
        }

        .intervention-stats {
            grid-template-columns:
                1fr;
        }

        .intervention-card-header {
            flex-direction: column;
        }

        .intervention-status {
            align-self: flex-start;
        }

        .current-intervention {
            padding: 16px;
        }
    }

</style>


@php

    /*
    |--------------------------------------------------------------------------
    | CONTEXTE
    |--------------------------------------------------------------------------
    */

    $currentUser =
        auth()->user();


    /*
    |--------------------------------------------------------------------------
    | DONNÉES
    |--------------------------------------------------------------------------
    |
    | InterventionController@index fournit maintenant :
    |
    | - $interventions : missions actives ;
    | - $historique    : missions terminées/refusées/annulées ;
    | - $stats         : indicateurs de l'ambulancier.
    |
    */

    $interventions =
        $interventions
        ?? collect();

    $historique =
        $historique
        ?? collect();

    $stats =
        $stats
        ?? [
            'actives' => 0,
            'a_accepter' => 0,
            'deplacement' => 0,
            'terminees' => 0,
        ];


    /*
    |--------------------------------------------------------------------------
    | INTERVENTION PRINCIPALE
    |--------------------------------------------------------------------------
    */

    $activeIntervention =
        $interventions
            ->first(
                fn ($intervention) =>
                    $intervention->estActive()
            );

@endphp


<div class="interventions-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="interventions-header">

        <div class="interventions-header-main">

            <div class="interventions-eyebrow">

                <i class="bi bi-truck-front-fill"></i>

                Centre opérationnel

            </div>

            <h1 class="interventions-title">
                Mes interventions
            </h1>

            <p class="interventions-subtitle">
                Consultez vos missions en cours, suivez leur progression
                et effectuez les différentes étapes de prise en charge.
            </p>

        </div>


        <div class="interventions-header-actions">

            <div class="interventions-date">

                <i class="bi bi-calendar3"></i>

                {{ now()->format('d/m/Y · H:i') }}

            </div>


            <button
                type="button"
                class="interventions-refresh"
                onclick="window.location.reload()"
                title="Actualiser"
                aria-label="Actualiser"
            >
                <i class="bi bi-arrow-repeat"></i>
            </button>

        </div>

    </div>


   {{-- =====================================================
     STATS
====================================================== --}}

<div class="intervention-stats">

    {{-- ACTIVES --}}

    <div class="intervention-stat-card">

        <div class="intervention-stat-top">

            <div>

                <div class="intervention-stat-number">
                    {{ $stats['actives'] }}
                </div>

                <div class="intervention-stat-label">
                    Interventions actives
                </div>

            </div>

            <div class="intervention-stat-icon red">
                <i class="bi bi-activity"></i>
            </div>

        </div>

    </div>


    {{-- À ACCEPTER --}}

    <div class="intervention-stat-card">

        <div class="intervention-stat-top">

            <div>

                <div class="intervention-stat-number">
                    {{ $stats['a_accepter'] }}
                </div>

                <div class="intervention-stat-label">
                    À accepter
                </div>

            </div>

            <div class="intervention-stat-icon orange">
                <i class="bi bi-hourglass-split"></i>
            </div>

        </div>

    </div>


    {{-- DÉPLACEMENT --}}

    <div class="intervention-stat-card">

        <div class="intervention-stat-top">

            <div>

                <div class="intervention-stat-number">
                    {{ $stats['deplacement'] }}
                </div>

                <div class="intervention-stat-label">
                    En déplacement
                </div>

            </div>

            <div class="intervention-stat-icon blue">
                <i class="bi bi-truck-front-fill"></i>
            </div>

        </div>

    </div>


    {{-- TERMINÉES --}}

    <div class="intervention-stat-card">

        <div class="intervention-stat-top">

            <div>

                <div class="intervention-stat-number">
                    {{ $stats['terminees'] }}
                </div>

                <div class="intervention-stat-label">
                    Missions terminées
                </div>

            </div>

            <div class="intervention-stat-icon green">
                <i class="bi bi-check-circle-fill"></i>
            </div>

        </div>

    </div>

</div>


    {{-- =====================================================
         INTERVENTION PRIORITAIRE
    ====================================================== --}}

    @if($activeIntervention)

        @php

            $activeAlerte =
                $activeIntervention
                    ->alerte;

            $activeVictime =
                trim(
                    (
                        $activeAlerte
                            ?->victime_prenom
                        ?? $activeAlerte
                            ?->victimeEtudiant
                            ?->prenom
                        ?? $activeAlerte
                            ?->etudiant
                            ?->prenom
                        ?? ''
                    )
                    . ' '
                    .
                    (
                        $activeAlerte
                            ?->victime_nom
                        ?? $activeAlerte
                            ?->victimeEtudiant
                            ?->nom
                        ?? $activeAlerte
                            ?->etudiant
                            ?->nom
                        ?? ''
                    )
                );

            $activeStatus =
                $activeIntervention
                    ->statut;

        @endphp


        <section class="current-intervention">

            <div class="current-intervention-grid">

                <div>

                    <div class="current-badge">

                        <i class="bi bi-broadcast-pin"></i>

                        Intervention en cours

                    </div>


                    <h2 class="current-title">

                        {{ $activeIntervention->reference }}

                        @if($activeVictime !== '')

                            · {{ $activeVictime }}

                        @endif

                    </h2>


                    @if($activeAlerte)

                        <div class="current-info">

                            <i class="bi bi-geo-alt-fill"></i>

                            <span>
                                {{ $activeAlerte->localisation }}
                            </span>

                        </div>


                        <p class="current-description">

                            {{
                                \Illuminate\Support\Str::limit(
                                    $activeAlerte->description_etat,
                                    180
                                )
                            }}

                        </p>

                    @endif


                    @if($activeIntervention->ambulance)

                        <div class="current-info">

                            <i class="bi bi-truck-front-fill"></i>

                            <span>

                                Ambulance
                                <strong>
                                    {{ $activeIntervention->ambulance->immatriculation }}
                                </strong>

                                @if($activeIntervention->eta_at)

                                    · ETA
                                    {{ $activeIntervention->eta_at->format('H:i') }}

                                @endif

                            </span>

                        </div>

                    @endif


                    <div class="mt-3">

                        <span
                            class="
                                intervention-status
                                {{ $activeStatus }}
                            "
                        >

                            <span class="status-dot"></span>

                            {{ $activeIntervention->statut_label }}

                        </span>

                    </div>

                </div>


                <div class="current-actions">

                    @if($activeStatus === 'affectee')

                        <form
                            method="POST"
                            action="{{ route('interventions.accepter', $activeIntervention) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="intervention-primary-action green"
                            >
                                <i class="bi bi-check-circle-fill"></i>

                                Accepter l’intervention
                            </button>

                        </form>


                        <button
                            type="button"
                            class="intervention-secondary-action"
                            data-bs-toggle="modal"
                            data-bs-target="#refusInterventionModal"
                            data-intervention-id="{{ $activeIntervention->id }}"
                            data-intervention-reference="{{ $activeIntervention->reference }}"
                        >
                            <i class="bi bi-x-circle"></i>

                            Refuser l’intervention
                        </button>


                    @elseif($activeStatus === 'acceptee')

                        <form
                            method="POST"
                            action="{{ route('interventions.demarrer', $activeIntervention) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="intervention-primary-action blue"
                            >
                                <i class="bi bi-truck-front-fill"></i>

                                Prendre la route
                            </button>

                        </form>


                    @elseif($activeStatus === 'en_route')

                        <form
                            method="POST"
                            action="{{ route('interventions.arriver', $activeIntervention) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="intervention-primary-action purple"
                            >
                                <i class="bi bi-geo-alt-fill"></i>

                                Signaler mon arrivée
                            </button>

                        </form>


                    @elseif($activeStatus === 'sur_place')

                        <form
                            method="POST"
                            action="{{ route('interventions.prise-en-charge', $activeIntervention) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="intervention-primary-action green"
                            >
                                <i class="bi bi-heart-pulse-fill"></i>

                                Prendre en charge la victime
                            </button>

                        </form>


                    @elseif($activeStatus === 'prise_en_charge')

                        <button
                            type="button"
                            class="intervention-primary-action blue"
                            data-bs-toggle="modal"
                            data-bs-target="#transportInterventionModal"
                            data-intervention-id="{{ $activeIntervention->id }}"
                            data-intervention-reference="{{ $activeIntervention->reference }}"
                        >
                            <i class="bi bi-hospital-fill"></i>

                            Commencer le transport
                        </button>


                        <form
                            method="POST"
                            action="{{ route('interventions.terminer', $activeIntervention) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="intervention-secondary-action"
                            >
                                <i class="bi bi-check-circle"></i>

                                Terminer sans transport
                            </button>

                        </form>


                    @elseif($activeStatus === 'en_transport')

                        <form
                            method="POST"
                            action="{{ route('interventions.terminer', $activeIntervention) }}"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="intervention-primary-action green"
                            >
                                <i class="bi bi-check-circle-fill"></i>

                                Terminer l’intervention
                            </button>

                        </form>

                    @endif


                    @if($activeAlerte)

                        <a
                            href="{{ route('alertes.show', $activeAlerte->id) }}"
                            class="intervention-detail-action"
                        >
                            <i class="bi bi-eye-fill"></i>

                            Voir tous les détails
                        </a>

                    @endif

                </div>

            </div>

        </section>

    @endif


    {{-- =====================================================
         LISTE
    ====================================================== --}}

    @if($interventions->isNotEmpty())

        <div class="interventions-grid">

            @foreach($interventions as $intervention)

                @php

                    $alerte =
                        $intervention
                            ->alerte;

                    $status =
                        $intervention
                            ->statut;

                    $victimePrenom =
                        $alerte
                            ?->victime_prenom
                        ?? $alerte
                            ?->victimeEtudiant
                            ?->prenom
                        ?? $alerte
                            ?->etudiant
                            ?->prenom
                        ?? '';

                    $victimeNom =
                        $alerte
                            ?->victime_nom
                        ?? $alerte
                            ?->victimeEtudiant
                            ?->nom
                        ?? $alerte
                            ?->etudiant
                            ?->nom
                        ?? '';

                    $victime =
                        trim(
                            $victimePrenom
                            . ' '
                            . $victimeNom
                        );

                    $initials =
                        mb_strtoupper(
                            mb_substr(
                                $victimePrenom,
                                0,
                                1
                            )
                            .
                            mb_substr(
                                $victimeNom,
                                0,
                                1
                            )
                        );

                    $niveau =
                        $alerte
                            ?->niveau_evalue
                        ?? $alerte
                            ?->niveau_signale
                        ?? $alerte
                            ?->niveau_urgence
                        ?? 'normale';

                    $niveauLabel =
                        match($niveau) {

                            'critique' =>
                                'Critique',

                            'elevee' =>
                                'Élevée',

                            default =>
                                'Normale',
                        };

                @endphp


                <article
                    class="intervention-card"
                    data-intervention-id="{{ $intervention->id }}"
                    data-alerte-id="{{ $alerte?->id }}"
                >

                    <div class="intervention-card-header">

                        <div class="intervention-person">

                            <div class="intervention-avatar">

                                {{ $initials ?: 'UR' }}

                            </div>


                            <div class="min-w-0">

                                <div class="intervention-reference">

                                    {{ $intervention->reference }}

                                </div>

                                <div class="intervention-victim">

                                    {{
                                        $victime !== ''
                                            ? $victime
                                            : 'Victime'
                                    }}

                                </div>

                            </div>

                        </div>


                        <span
                            class="
                                intervention-status
                                {{ $status }}
                            "
                        >

                            <span class="status-dot"></span>

                            {{ $intervention->statut_label }}

                        </span>

                    </div>


                    <div class="intervention-card-body">

                        <span
                            class="
                                urgency-pill
                                {{ $niveau }}
                            "
                        >

                            <i class="bi bi-exclamation-triangle-fill"></i>

                            {{ $niveauLabel }}

                        </span>


                        <p class="intervention-card-description">

                            {{
                                \Illuminate\Support\Str::limit(
                                    $alerte?->description_etat
                                        ?? 'Aucune description disponible.',
                                    105
                                )
                            }}

                        </p>


                        <div class="intervention-info-list">

                            @if($alerte?->localisation)

                                <div class="intervention-info-row">

                                    <i class="bi bi-geo-alt-fill"></i>

                                    <span>

                                        {{
                                            \Illuminate\Support\Str::limit(
                                                $alerte->localisation,
                                                60
                                            )
                                        }}

                                    </span>

                                </div>

                            @endif


                            @if($intervention->ambulance)

                                <div class="intervention-info-row">

                                    <i class="bi bi-truck-front-fill"></i>

                                    <span>

                                        {{ $intervention->ambulance->immatriculation }}

                                        @if($intervention->distance_estimee_km !== null)

                                            ·
                                            {{ number_format(
                                                (float) $intervention->distance_estimee_km,
                                                1,
                                                ',',
                                                ' '
                                            ) }}
                                            km

                                        @endif

                                    </span>

                                </div>

                            @endif


                            @if($intervention->eta_at)

                                <div class="intervention-info-row">

                                    <i class="bi bi-stopwatch-fill"></i>

                                    <span>

                                        Arrivée estimée :
                                        {{ $intervention->eta_at->format('H:i') }}

                                    </span>

                                </div>

                            @endif


                            <div class="intervention-info-row">

                                <i class="bi bi-clock-history"></i>

                                <span>

                                    {{
                                        $intervention
                                            ->affectee_at
                                            ?->diffForHumans()
                                        ?? $intervention
                                            ->created_at
                                            ?->diffForHumans()
                                    }}

                                </span>

                            </div>


                            @if($intervention->destination)

                                <div class="intervention-info-row">

                                    <i class="bi bi-hospital-fill"></i>

                                    <span>
                                        {{ $intervention->destination }}
                                    </span>

                                </div>

                            @endif

                        </div>


                        <div class="intervention-card-actions">

                            @if($status === 'affectee')

                                <form
                                    method="POST"
                                    action="{{ route('interventions.accepter', $intervention) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="intervention-primary-action green"
                                    >
                                        <i class="bi bi-check-circle-fill"></i>

                                        Accepter
                                    </button>

                                </form>


                                <button
                                    type="button"
                                    class="intervention-secondary-action"
                                    data-bs-toggle="modal"
                                    data-bs-target="#refusInterventionModal"
                                    data-intervention-id="{{ $intervention->id }}"
                                    data-intervention-reference="{{ $intervention->reference }}"
                                >
                                    <i class="bi bi-x-circle"></i>

                                    Refuser
                                </button>


                            @elseif($status === 'acceptee')

                                <form
                                    method="POST"
                                    action="{{ route('interventions.demarrer', $intervention) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="intervention-primary-action blue"
                                    >
                                        <i class="bi bi-truck-front-fill"></i>

                                        Prendre la route
                                    </button>

                                </form>


                            @elseif($status === 'en_route')

                                <form
                                    method="POST"
                                    action="{{ route('interventions.arriver', $intervention) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="intervention-primary-action purple"
                                    >
                                        <i class="bi bi-geo-alt-fill"></i>

                                        Arrivé sur place
                                    </button>

                                </form>


                            @elseif($status === 'sur_place')

                                <form
                                    method="POST"
                                    action="{{ route('interventions.prise-en-charge', $intervention) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="intervention-primary-action green"
                                    >
                                        <i class="bi bi-heart-pulse-fill"></i>

                                        Prendre en charge
                                    </button>

                                </form>


                            @elseif($status === 'prise_en_charge')

                                <button
                                    type="button"
                                    class="intervention-primary-action blue"
                                    data-bs-toggle="modal"
                                    data-bs-target="#transportInterventionModal"
                                    data-intervention-id="{{ $intervention->id }}"
                                    data-intervention-reference="{{ $intervention->reference }}"
                                >
                                    <i class="bi bi-hospital-fill"></i>

                                    Commencer le transport
                                </button>


                                <form
                                    method="POST"
                                    action="{{ route('interventions.terminer', $intervention) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="intervention-secondary-action"
                                    >
                                        <i class="bi bi-check-circle"></i>

                                        Terminer sans transport
                                    </button>

                                </form>


                            @elseif($status === 'en_transport')

                                <form
                                    method="POST"
                                    action="{{ route('interventions.terminer', $intervention) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="intervention-primary-action green"
                                    >
                                        <i class="bi bi-check-circle-fill"></i>

                                        Terminer
                                    </button>

                                </form>

                            @endif


                            @if($alerte)

                                <a
                                    href="{{ route('alertes.show', $alerte->id) }}"
                                    class="intervention-detail-action"
                                >
                                    <i class="bi bi-eye-fill"></i>

                                    Voir les détails
                                </a>

                            @endif

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div class="intervention-empty">

            <div class="intervention-empty-icon">
                <i class="bi bi-truck-front"></i>
            </div>

            <h5>
                Aucune intervention active
            </h5>

            <p>
                Les nouvelles interventions qui vous seront affectées apparaîtront ici automatiquement.
            </p>

        </div>

    @endif

    {{-- =========================================================
     HISTORIQUE RÉCENT
========================================================= --}}

@if($historique->isNotEmpty())

    <section
        class="mt-4"
        aria-labelledby="historiqueInterventionsTitle"
    >

        <div
            class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3"
        >

            <div>

                <div class="interventions-eyebrow">

                    <i class="bi bi-clock-history"></i>

                    Activité récente

                </div>

                <h2
                    id="historiqueInterventionsTitle"
                    class="interventions-title"
                    style="font-size:1.1rem;"
                >
                    Historique des missions
                </h2>

                <p
                    class="interventions-subtitle"
                    style="margin-top:4px;"
                >
                    Vos dernières interventions terminées,
                    refusées ou annulées.
                </p>

            </div>

        </div>


        <div class="interventions-grid">

            @foreach($historique as $intervention)

                @php

                    $alerte =
                        $intervention->alerte;

                    $status =
                        $intervention->statut;


                    $victimePrenom =
                        $alerte?->victime_prenom
                        ?? $alerte
                            ?->victimeEtudiant
                            ?->prenom
                        ?? $alerte
                            ?->etudiant
                            ?->prenom
                        ?? '';


                    $victimeNom =
                        $alerte?->victime_nom
                        ?? $alerte
                            ?->victimeEtudiant
                            ?->nom
                        ?? $alerte
                            ?->etudiant
                            ?->nom
                        ?? '';


                    $victime =
                        trim(
                            $victimePrenom
                            . ' '
                            . $victimeNom
                        );


                    $initials =
                        mb_strtoupper(
                            mb_substr(
                                $victimePrenom,
                                0,
                                1
                            )
                            .
                            mb_substr(
                                $victimeNom,
                                0,
                                1
                            )
                        );


                    $niveau =
                        $alerte?->niveau_evalue
                        ?? $alerte?->niveau_signale
                        ?? $alerte?->niveau_urgence
                        ?? 'normale';


                    $niveauLabel =
                        match ($niveau) {
                            'critique' =>
                                'Critique',

                            'elevee' =>
                                'Élevée',

                            default =>
                                'Normale',
                        };

                @endphp


                <article class="intervention-card">

                    <div class="intervention-card-header">

                        <div class="intervention-person">

                            <div class="intervention-avatar">

                                {{ $initials ?: 'UR' }}

                            </div>


                            <div class="min-w-0">

                                <div class="intervention-reference">

                                    {{ $intervention->reference }}

                                </div>

                                <div class="intervention-victim">

                                    {{
                                        $victime !== ''
                                            ? $victime
                                            : 'Victime'
                                    }}

                                </div>

                            </div>

                        </div>


                        <span
                            class="
                                intervention-status
                                {{ $status }}
                            "
                        >

                            <span class="status-dot"></span>

                            {{ $intervention->statut_label }}

                        </span>

                    </div>


                    <div class="intervention-card-body">

                        <span
                            class="
                                urgency-pill
                                {{ $niveau }}
                            "
                        >

                            <i class="bi bi-exclamation-triangle-fill"></i>

                            {{ $niveauLabel }}

                        </span>


                        <div class="intervention-info-list">

                            @if($intervention->ambulance)

                                <div class="intervention-info-row">

                                    <i class="bi bi-truck-front-fill"></i>

                                    <span>

                                        Ambulance
                                        {{ $intervention->ambulance->immatriculation }}

                                    </span>

                                </div>

                            @endif


                            @if($alerte?->localisation)

                                <div class="intervention-info-row">

                                    <i class="bi bi-geo-alt-fill"></i>

                                    <span>

                                        {{
                                            \Illuminate\Support\Str::limit(
                                                $alerte->localisation,
                                                65
                                            )
                                        }}

                                    </span>

                                </div>

                            @endif


                            @if(
                                $status === 'terminee'
                                &&
                                $intervention->terminee_at
                            )

                                <div class="intervention-info-row">

                                    <i class="bi bi-check-circle-fill"></i>

                                    <span>

                                        Terminée le
                                        {{
                                            $intervention
                                                ->terminee_at
                                                ->format(
                                                    'd/m/Y à H:i'
                                                )
                                        }}

                                    </span>

                                </div>

                            @elseif(
                                $status === 'refusee'
                                &&
                                $intervention->refusee_at
                            )

                                <div class="intervention-info-row">

                                    <i class="bi bi-x-circle-fill"></i>

                                    <span>

                                        Refusée le
                                        {{
                                            $intervention
                                                ->refusee_at
                                                ->format(
                                                    'd/m/Y à H:i'
                                                )
                                        }}

                                    </span>

                                </div>

                            @else

                                <div class="intervention-info-row">

                                    <i class="bi bi-clock-history"></i>

                                    <span>

                                        {{
                                            $intervention
                                                ->updated_at
                                                ?->diffForHumans()
                                        }}

                                    </span>

                                </div>

                            @endif


                            @if($intervention->destination)

                                <div class="intervention-info-row">

                                    <i class="bi bi-hospital-fill"></i>

                                    <span>

                                        Destination :
                                        {{ $intervention->destination }}

                                    </span>

                                </div>

                            @endif

                        </div>


                        @if($alerte)

                            <div class="intervention-card-actions">

                                <a
                                    href="{{ route('alertes.show', $alerte->id) }}"
                                    class="intervention-detail-action"
                                >

                                    <i class="bi bi-eye-fill"></i>

                                    Consulter la mission

                                </a>

                            </div>

                        @endif

                    </div>

                </article>

            @endforeach

        </div>

    </section>

@endif

</div>


{{-- =========================================================
     MODALE REFUS
========================================================= --}}

<div
    class="modal fade intervention-modal"
    id="refusInterventionModal"
    tabindex="-1"
    aria-labelledby="refusInterventionModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>

                    <div class="intervention-modal-kicker">
                        Affectation
                    </div>

                    <h5
                        class="modal-title intervention-modal-title"
                        id="refusInterventionModalLabel"
                    >
                        Refuser l’intervention
                    </h5>

                </div>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Fermer"
                ></button>

            </div>


            <form
                id="refusInterventionForm"
                method="POST"
                action=""
            >

                @csrf

                <div class="modal-body">

                    <p class="text-muted small mb-3">

                        Le motif est obligatoire.
                        Après votre refus, le système tentera automatiquement
                        d’affecter une autre ambulance.

                    </p>


                    <label
                        for="motifRefus"
                        class="form-label-modern"
                    >
                        Motif du refus
                    </label>


                    <textarea
                        id="motifRefus"
                        name="motif"
                        class="form-control form-control-modern"
                        rows="4"
                        maxlength="500"
                        required
                        placeholder="Expliquez brièvement pourquoi vous ne pouvez pas prendre cette intervention."
                    ></textarea>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        Annuler
                    </button>


                    <button
                        type="submit"
                        class="btn btn-danger"
                    >
                        <i class="bi bi-x-circle-fill me-1"></i>

                        Confirmer le refus
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =========================================================
     MODALE TRANSPORT
========================================================= --}}

<div
    class="modal fade intervention-modal"
    id="transportInterventionModal"
    tabindex="-1"
    aria-labelledby="transportInterventionModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>

                    <div class="intervention-modal-kicker">
                        Transport médical
                    </div>

                    <h5
                        class="modal-title intervention-modal-title"
                        id="transportInterventionModalLabel"
                    >
                        Commencer le transport
                    </h5>

                </div>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Fermer"
                ></button>

            </div>


            <form
                id="transportInterventionForm"
                method="POST"
                action=""
            >

                @csrf

                <div class="modal-body">

                    <label
                        for="destinationTransport"
                        class="form-label-modern"
                    >
                        Destination
                    </label>


                    <input
                        type="text"
                        id="destinationTransport"
                        name="destination"
                        class="form-control form-control-modern"
                        maxlength="255"
                        placeholder="Ex. Centre hospitalier de Bambey"
                    >


                    <div class="form-text mt-2">

                        La destination peut être précisée maintenant ou complétée selon votre procédure.

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        Annuler
                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="bi bi-truck-front-fill me-1"></i>

                        Démarrer le transport
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

(function () {

    'use strict';


    /*
    |--------------------------------------------------------------------------
    | URL BASE DES INTERVENTIONS
    |--------------------------------------------------------------------------
    */

    const interventionsBaseUrl =
        @json(url('/interventions'));


    /*
    |--------------------------------------------------------------------------
    | MODALE REFUS
    |--------------------------------------------------------------------------
    */

    const refusModal =
        document.getElementById(
            'refusInterventionModal'
        );


    if (refusModal) {

        refusModal.addEventListener(
            'show.bs.modal',
            function (event) {

                const button =
                    event.relatedTarget;


                if (!button) {
                    return;
                }


                const interventionId =
                    button.getAttribute(
                        'data-intervention-id'
                    );


                const reference =
                    button.getAttribute(
                        'data-intervention-reference'
                    );


                const form =
                    document.getElementById(
                        'refusInterventionForm'
                    );


                const title =
                    document.getElementById(
                        'refusInterventionModalLabel'
                    );


                const motif =
                    document.getElementById(
                        'motifRefus'
                    );


                if (
                    !interventionId
                    || !form
                ) {
                    return;
                }


                form.action =
                    `${interventionsBaseUrl}/${interventionId}/refuser`;


                if (title) {

                    title.textContent =
                        reference
                            ? `Refuser ${reference}`
                            : 'Refuser l’intervention';
                }


                if (motif) {

                    motif.value =
                        '';
                }

            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MODALE TRANSPORT
    |--------------------------------------------------------------------------
    */

    const transportModal =
        document.getElementById(
            'transportInterventionModal'
        );


    if (transportModal) {

        transportModal.addEventListener(
            'show.bs.modal',
            function (event) {

                const button =
                    event.relatedTarget;


                if (!button) {
                    return;
                }


                const interventionId =
                    button.getAttribute(
                        'data-intervention-id'
                    );


                const reference =
                    button.getAttribute(
                        'data-intervention-reference'
                    );


                const form =
                    document.getElementById(
                        'transportInterventionForm'
                    );


                const title =
                    document.getElementById(
                        'transportInterventionModalLabel'
                    );


                const destination =
                    document.getElementById(
                        'destinationTransport'
                    );


                if (
                    !interventionId
                    || !form
                ) {
                    return;
                }


                form.action =
                    `${interventionsBaseUrl}/${interventionId}/transport`;


                if (title) {

                    title.textContent =
                        reference
                            ? `Transport — ${reference}`
                            : 'Commencer le transport';
                }


                if (destination) {

                    destination.value =
                        '';
                }

            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TEMPS RÉEL
    |--------------------------------------------------------------------------
    |
    | partials.notification diffuse :
    |
    | window.dispatchEvent(
    |     new CustomEvent('ambulance:realtime', ...)
    | );
    |
    | On réutilise donc la connexion Pusher globale existante.
    |
    */

    let realtimeRefreshTimer =
        null;


    window.addEventListener(
        'ambulance:realtime',
        function (event) {

            const detail =
                event?.detail;


            if (!detail) {
                return;
            }


            if (
                detail.type
                !== 'statut.change'
            ) {
                return;
            }


            const data =
                detail.data
                || {};


            /*
             * Si l'événement concerne une intervention
             * affectée à un autre ambulancier,
             * inutile de recharger cette page.
             */

            if (
                data?.ambulancier?.id
                &&
                window.Laravel?.user?.id
                &&
                Number(
                    data.ambulancier.id
                )
                !==
                Number(
                    window.Laravel.user.id
                )
            ) {

                return;
            }


            if (realtimeRefreshTimer) {

                window.clearTimeout(
                    realtimeRefreshTimer
                );
            }


            realtimeRefreshTimer =
                window.setTimeout(
                    function () {

                        if (
                            document.visibilityState
                            === 'visible'
                        ) {

                            window.location.reload();
                        }

                    },
                    900
                );

        }
    );

})();

</script>

@endpush
