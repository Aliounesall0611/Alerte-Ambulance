{{-- resources/views/dashboard/etudiant.blade.php --}}

@extends('layouts.app')

@section('title', 'Mon espace | Urgences UADB')

@php
    $user = auth()->user();

    $etudiant =
        $etudiant
        ?? $user->etudiant;

    /*
    |--------------------------------------------------------------------------
    | NOM AFFICHÉ
    |--------------------------------------------------------------------------
    */

    $prenom =
        $etudiant?->prenom
        ?: (
            explode(
                ' ',
                trim($user->name)
            )[0]
            ?? $user->name
        );


    /*
    |--------------------------------------------------------------------------
    | ALERTE ACTIVE
    |--------------------------------------------------------------------------
    */

    $activeAlert =
        $alerteActive
        ?? null;

    $activeIntervention =
        $interventionActive
        ?? null;

    $activeAmbulance =
        $activeIntervention?->ambulance;

    $activeAmbulancier =
        $activeIntervention?->ambulancier;


    /*
    |--------------------------------------------------------------------------
    | STATUT ALERTE V2
    |--------------------------------------------------------------------------
    */

    $alertStatusMeta = [

        'soumise' => [
            'label' =>
                'Soumise',

            'class' =>
                'alert-status-soumise',

            'icon' =>
                'bi-send-fill',

            'description' =>
                'Votre alerte a bien été enregistrée.',
        ],

        'validee' => [
            'label' =>
                'Validée',

            'class' =>
                'alert-status-validee',

            'icon' =>
                'bi-check-circle-fill',

            'description' =>
                'Votre alerte a été validée par le système.',
        ],

        'en_dispatch' => [
            'label' =>
                'Recherche des secours',

            'class' =>
                'alert-status-dispatch',

            'icon' =>
                'bi-radar',

            'description' =>
                'Le système recherche automatiquement une équipe disponible.',
        ],

        'en_attente_ressource' => [
            'label' =>
                'En attente de ressource',

            'class' =>
                'alert-status-waiting',

            'icon' =>
                'bi-hourglass-split',

            'description' =>
                'Aucune ressource immédiatement disponible. Votre alerte reste prioritaire.',
        ],

        'affectee' => [
            'label' =>
                'Équipe affectée',

            'class' =>
                'alert-status-assigned',

            'icon' =>
                'bi-truck',

            'description' =>
                'Une équipe de secours a été affectée à votre urgence.',
        ],

        'en_intervention' => [
            'label' =>
                'Intervention en cours',

            'class' =>
                'alert-status-active',

            'icon' =>
                'bi-heart-pulse-fill',

            'description' =>
                'L’équipe de secours traite actuellement votre urgence.',
        ],

        'cloturee' => [
            'label' =>
                'Clôturée',

            'class' =>
                'alert-status-closed',

            'icon' =>
                'bi-check2-all',

            'description' =>
                'Votre urgence a été clôturée.',
        ],

        'annulee' => [
            'label' =>
                'Annulée',

            'class' =>
                'alert-status-cancelled',

            'icon' =>
                'bi-x-circle-fill',

            'description' =>
                'Cette alerte a été annulée.',
        ],
    ];


    $activeAlertMeta =
        $activeAlert
            ? (
                $alertStatusMeta[
                    $activeAlert->statut_v2
                ]
                ?? [
                    'label' =>
                        ucfirst(
                            str_replace(
                                '_',
                                ' ',
                                $activeAlert->statut_v2
                                ?? 'Alerte'
                            )
                        ),

                    'class' =>
                        'alert-status-soumise',

                    'icon' =>
                        'bi-bell-fill',

                    'description' =>
                        'Votre urgence est en cours de traitement.',
                ]
            )
            : null;


    /*
    |--------------------------------------------------------------------------
    | STATUT INTERVENTION
    |--------------------------------------------------------------------------
    */

    $interventionStatusMeta = [

        'affectee' => [
            'label' =>
                'Mission affectée',

            'description' =>
                'L’ambulancier doit encore confirmer la mission.',

            'icon' =>
                'bi-bell-fill',

            'step' =>
                1,
        ],

        'acceptee' => [
            'label' =>
                'Mission acceptée',

            'description' =>
                'L’ambulancier a accepté votre intervention.',

            'icon' =>
                'bi-check-circle-fill',

            'step' =>
                2,
        ],

        'en_route' => [
            'label' =>
                'Ambulance en route',

            'description' =>
                'L’équipe de secours se dirige vers votre position.',

            'icon' =>
                'bi-truck',

            'step' =>
                3,
        ],

        'sur_place' => [
            'label' =>
                'Secours sur place',

            'description' =>
                'L’ambulance est arrivée sur le lieu de l’urgence.',

            'icon' =>
                'bi-geo-alt-fill',

            'step' =>
                4,
        ],

        'prise_en_charge' => [
            'label' =>
                'Prise en charge',

            'description' =>
                'La victime est actuellement prise en charge.',

            'icon' =>
                'bi-person-heart',

            'step' =>
                5,
        ],

        'en_transport' => [
            'label' =>
                'Transport en cours',

            'description' =>
                'La victime est en cours de transport.',

            'icon' =>
                'bi-truck-front-fill',

            'step' =>
                6,
        ],

        'terminee' => [
            'label' =>
                'Intervention terminée',

            'description' =>
                'La mission de secours est terminée.',

            'icon' =>
                'bi-check2-all',

            'step' =>
                7,
        ],
    ];


    $activeInterventionMeta =
        $activeIntervention
            ? (
                $interventionStatusMeta[
                    $activeIntervention->statut
                ]
                ?? [
                    'label' =>
                        ucfirst(
                            str_replace(
                                '_',
                                ' ',
                                $activeIntervention->statut
                            )
                        ),

                    'description' =>
                        'Intervention en cours.',

                    'icon' =>
                        'bi-activity',

                    'step' =>
                        0,
                ]
            )
            : null;


    /*
    |--------------------------------------------------------------------------
    | WORKFLOW INTERVENTION
    |--------------------------------------------------------------------------
    */

    $workflow = [

        [
            'step' => 1,
            'label' => 'Affectée',
            'icon' => 'bi-bell-fill',
        ],

        [
            'step' => 2,
            'label' => 'Acceptée',
            'icon' => 'bi-check-lg',
        ],

        [
            'step' => 3,
            'label' => 'En route',
            'icon' => 'bi-truck',
        ],

        [
            'step' => 4,
            'label' => 'Sur place',
            'icon' => 'bi-geo-alt-fill',
        ],

        [
            'step' => 5,
            'label' => 'Prise en charge',
            'icon' => 'bi-person-heart',
        ],

        [
            'step' => 6,
            'label' => 'Transport',
            'icon' => 'bi-truck-front-fill',
        ],

        [
            'step' => 7,
            'label' => 'Terminée',
            'icon' => 'bi-check2-all',
        ],
    ];


    $currentWorkflowStep =
        $activeInterventionMeta['step']
        ?? 0;


    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    $myAlertsTotal =
        (int) (
            $statsEtudiant['total']
            ?? 0
        );

    $myAlertsActive =
        (int) (
            $statsEtudiant['en_cours']
            ?? 0
        );

    $myAlertsClosed =
        (int) (
            $statsEtudiant['terminees']
            ?? 0
        );

    $myAlertsCancelled =
        (int) (
            $statsEtudiant['annulees']
            ?? 0
        );

    $ambulancesAvailable =
        (int) (
            $stats['ambulances_disponibles']
            ?? 0
        );

    $ambulancesTotal =
        (int) (
            $stats['ambulances_total']
            ?? 0
        );

    $ambulanceAvailabilityPercent =
        $ambulancesTotal > 0
            ? min(
                100,
                round(
                    (
                        $ambulancesAvailable
                        / $ambulancesTotal
                    )
                    * 100
                )
            )
            : 0;


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    $hasAlertGps =
        $activeAlert
        &&
        $activeAlert->latitude !== null
        &&
        $activeAlert->longitude !== null;

    $hasAmbulanceGps =
        $activeAmbulance
        &&
        $activeAmbulance->latitude !== null
        &&
        $activeAmbulance->longitude !== null;
@endphp


@section('content')

@if($activeAlert && ($hasAlertGps || $hasAmbulanceGps))
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >
@endif


<style>
    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    .student-dashboard-v2 {
        --student-red: #dc2626;
        --student-red-dark: #991b1b;
        --student-red-soft: #fef2f2;

        --student-green: #059669;
        --student-green-dark: #047857;
        --student-green-soft: #ecfdf5;

        --student-blue: #2563eb;
        --student-blue-dark: #1d4ed8;
        --student-blue-soft: #eff6ff;

        --student-orange: #d97706;
        --student-orange-soft: #fffbeb;

        --student-purple: #7c3aed;
        --student-purple-soft: #f5f3ff;

        --student-cyan: #0891b2;
        --student-cyan-soft: #ecfeff;

        --student-yellow: #f59e0b;

        --student-slate-950: #020617;
        --student-slate-900: #0f172a;
        --student-slate-800: #1e293b;
        --student-slate-700: #334155;
        --student-slate-600: #475569;
        --student-slate-500: #64748b;
        --student-slate-400: #94a3b8;
        --student-slate-300: #cbd5e1;
        --student-slate-200: #e2e8f0;
        --student-slate-100: #f1f5f9;
        --student-slate-50: #f8fafc;

        --student-white: #ffffff;

        --student-border:
            rgba(
                226,
                232,
                240,
                .92
            );

        --student-shadow:
            0 12px 38px
            rgba(
                15,
                23,
                42,
                .07
            );

        --student-shadow-lg:
            0 22px 65px
            rgba(
                15,
                23,
                42,
                .13
            );

        --student-radius:
            20px;

        --student-radius-sm:
            13px;

        --student-transition:
            all .25s
            cubic-bezier(
                .4,
                0,
                .2,
                1
            );

        max-width:
            1450px;

        margin:
            0 auto;

        padding-bottom:
            55px;

        animation:
            studentPageEnter
            .5s ease both;
    }


    @keyframes studentPageEnter {
        from {
            opacity: 0;
            transform:
                translateY(14px);
        }

        to {
            opacity: 1;
            transform:
                translateY(0);
        }
    }


    @keyframes studentPulse {
        0%,
        100% {
            opacity: 1;
            transform:
                scale(1);
        }

        50% {
            opacity: .4;
            transform:
                scale(.82);
        }
    }


    @keyframes studentRadar {
        from {
            opacity: .9;
            transform:
                scale(.35);
        }

        to {
            opacity: 0;
            transform:
                scale(1.5);
        }
    }


    @keyframes studentFloat {
        0%,
        100% {
            transform:
                translateY(0);
        }

        50% {
            transform:
                translateY(-6px);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .student-hero {
        position:
            relative;

        overflow:
            hidden;

        margin-bottom:
            20px;

        padding:
            clamp(
                25px,
                4vw,
                43px
            );

        border-radius:
            27px;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 55%,
                #450a0a 100%
            );

        box-shadow:
            0 24px 65px
            rgba(
                15,
                23,
                42,
                .19
            );
    }


    .student-hero::before {
        content: '';

        position:
            absolute;

        width:
            430px;

        height:
            430px;

        right:
            -150px;

        top:
            -255px;

        border-radius:
            50%;

        background:
            rgba(
                220,
                38,
                38,
                .25
            );
    }


    .student-hero::after {
        content: '';

        position:
            absolute;

        width:
            300px;

        height:
            300px;

        right:
            28%;

        bottom:
            -245px;

        border-radius:
            50%;

        background:
            rgba(
                37,
                99,
                235,
                .18
            );
    }


    .student-hero-content {
        position:
            relative;

        z-index:
            2;

        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            25px;

        flex-wrap:
            wrap;
    }


    .student-online-badge {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            7px;

        margin-bottom:
            12px;

        padding:
            6px 11px;

        border:
            1px solid
            rgba(
                255,
                255,
                255,
                .14
            );

        border-radius:
            999px;

        background:
            rgba(
                255,
                255,
                255,
                .08
            );

        color:
            rgba(
                255,
                255,
                255,
                .77
            );

        font-size:
            .65rem;

        font-weight:
            850;

        text-transform:
            uppercase;

        letter-spacing:
            .05em;
    }


    .student-online-dot {
        width:
            7px;

        height:
            7px;

        border-radius:
            50%;

        background:
            #4ade80;

        animation:
            studentPulse
            1.4s infinite;
    }


    .student-hero h1 {
        margin:
            0 0 7px;

        font-size:
            clamp(
                1.65rem,
                4vw,
                2.5rem
            );

        font-weight:
            950;

        letter-spacing:
            -.04em;
    }


    .student-hero h1 span {
        color:
            #fcd34d;
    }


    .student-hero-description {
        max-width:
            650px;

        margin:
            0;

        color:
            rgba(
                255,
                255,
                255,
                .64
            );

        font-size:
            .82rem;

        line-height:
            1.65;
    }


    .student-meta {
        display:
            flex;

        gap:
            7px;

        flex-wrap:
            wrap;

        margin-top:
            15px;
    }


    .student-chip {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            6px;

        padding:
            6px 10px;

        border:
            1px solid
            rgba(
                255,
                255,
                255,
                .11
            );

        border-radius:
            999px;

        background:
            rgba(
                255,
                255,
                255,
                .08
            );

        color:
            rgba(
                255,
                255,
                255,
                .77
            );

        font-size:
            .60rem;

        font-weight:
            750;
    }


    .student-hero-right {
        display:
            flex;

        flex-direction:
            column;

        align-items:
            flex-end;

        gap:
            11px;
    }


    .student-clock {
        color:
            rgba(
                255,
                255,
                255,
                .49
            );

        text-align:
            right;

        font-size:
            .61rem;
    }


    .student-clock strong {
        display:
            block;

        color:
            white;

        font-size:
            1.5rem;

        font-weight:
            900;
    }


    /*
    |--------------------------------------------------------------------------
    | BOUTON URGENCE
    |--------------------------------------------------------------------------
    */

    .emergency-button {
        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            8px;

        min-height:
            43px;

        padding:
            11px 17px;

        border:
            0;

        border-radius:
            13px;

        color:
            #1e293b;

        background:
            linear-gradient(
                135deg,
                #fde047,
                #f59e0b
            );

        text-decoration:
            none;

        font-size:
            .68rem;

        font-weight:
            950;

        box-shadow:
            0 12px 30px
            rgba(
                245,
                158,
                11,
                .27
            );

        transition:
            var(
                --student-transition
            );
    }


    .emergency-button:hover {
        color:
            #1e293b;

        transform:
            translateY(-2px);

        box-shadow:
            0 17px 38px
            rgba(
                245,
                158,
                11,
                .37
            );
    }


    .student-profile-button {
        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            7px;

        min-height:
            42px;

        padding:
            10px 15px;

        border:
            1px solid
            rgba(
                255,
                255,
                255,
                .16
            );

        border-radius:
            12px;

        color:
            white;

        background:
            rgba(
                255,
                255,
                255,
                .09
            );

        text-decoration:
            none;

        font-size:
            .63rem;

        font-weight:
            850;
    }


    /*
    |--------------------------------------------------------------------------
    | PROFIL MANQUANT
    |--------------------------------------------------------------------------
    */

    .profile-warning {
        display:
            flex;

        align-items:
            center;

        gap:
            13px;

        margin-bottom:
            20px;

        padding:
            16px 18px;

        border:
            1px solid
            #fed7aa;

        border-radius:
            16px;

        background:
            #fff7ed;

        color:
            #9a3412;
    }


    .profile-warning-icon {
        width:
            40px;

        height:
            40px;

        display:
            grid;

        place-items:
            center;

        flex-shrink:
            0;

        border-radius:
            12px;

        background:
            #ffedd5;

        font-size:
            .9rem;
    }


    .profile-warning strong {
        display:
            block;

        font-size:
            .72rem;
    }


    .profile-warning span {
        display:
            block;

        margin-top:
            2px;

        font-size:
            .57rem;
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTE ACTIVE
    |--------------------------------------------------------------------------
    */

    .active-emergency {
        overflow:
            hidden;

        margin-bottom:
            20px;

        border:
            1px solid
            #fecaca;

        border-radius:
            var(
                --student-radius
            );

        background:
            var(
                --student-white
            );

        box-shadow:
            var(
                --student-shadow-lg
            );
    }


    .active-emergency-header {
        position:
            relative;

        overflow:
            hidden;

        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            15px;

        flex-wrap:
            wrap;

        padding:
            20px 22px;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                #7f1d1d,
                #dc2626
            );
    }


    .active-emergency-header::after {
        content: '';

        position:
            absolute;

        width:
            220px;

        height:
            220px;

        right:
            -80px;

        top:
            -120px;

        border-radius:
            50%;

        background:
            rgba(
                255,
                255,
                255,
                .08
            );
    }


    .active-emergency-heading {
        position:
            relative;

        z-index:
            2;

        display:
            flex;

        align-items:
            center;

        gap:
            12px;
    }


    .active-emergency-icon {
        width:
            45px;

        height:
            45px;

        display:
            grid;

        place-items:
            center;

        flex-shrink:
            0;

        border:
            1px solid
            rgba(
                255,
                255,
                255,
                .18
            );

        border-radius:
            13px;

        background:
            rgba(
                255,
                255,
                255,
                .10
            );

        font-size:
            1rem;
    }


    .active-emergency-heading strong {
        display:
            block;

        font-size:
            .83rem;
    }


    .active-emergency-heading span {
        display:
            block;

        margin-top:
            3px;

        color:
            rgba(
                255,
                255,
                255,
                .62
            );

        font-size:
            .56rem;
    }


    .active-alert-status {
        position:
            relative;

        z-index:
            2;

        display:
            inline-flex;

        align-items:
            center;

        gap:
            7px;

        padding:
            7px 11px;

        border:
            1px solid
            rgba(
                255,
                255,
                255,
                .18
            );

        border-radius:
            999px;

        background:
            rgba(
                255,
                255,
                255,
                .10
            );

        font-size:
            .57rem;

        font-weight:
            900;
    }


    .active-alert-status::before {
        content: '';

        width:
            6px;

        height:
            6px;

        border-radius:
            50%;

        background:
            #fde047;

        animation:
            studentPulse
            1.3s infinite;
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTE BODY
    |--------------------------------------------------------------------------
    */

    .active-emergency-layout {
        display:
            grid;

        grid-template-columns:
            minmax(
                0,
                1.08fr
            )
            minmax(
                330px,
                .92fr
            );
    }


    .active-emergency-info {
        padding:
            20px;

        border-right:
            1px solid
            var(
                --student-border
            );
    }


    .active-map-column {
        min-height:
            100%;
    }


    #student-emergency-map {
        width:
            100%;

        height:
            100%;

        min-height:
            415px;
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS PRINCIPAL
    |--------------------------------------------------------------------------
    */

    .current-state {
        display:
            flex;

        align-items:
            center;

        gap:
            14px;

        margin-bottom:
            17px;

        padding:
            15px;

        border:
            1px solid
            #dbeafe;

        border-radius:
            14px;

        background:
            var(
                --student-blue-soft
            );
    }


    .current-state-icon {
        width:
            43px;

        height:
            43px;

        display:
            grid;

        place-items:
            center;

        flex-shrink:
            0;

        border-radius:
            12px;

        color:
            white;

        background:
            var(
                --student-blue
            );

        font-size:
            .9rem;
    }


    .current-state strong {
        display:
            block;

        color:
            var(
                --student-slate-900
            );

        font-size:
            .72rem;
    }


    .current-state span {
        display:
            block;

        margin-top:
            3px;

        color:
            var(
                --student-slate-500
            );

        font-size:
            .56rem;

        line-height:
            1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | DONNÉES ACTIVE
    |--------------------------------------------------------------------------
    */

    .active-data-grid {
        display:
            grid;

        grid-template-columns:
            repeat(
                2,
                1fr
            );

        gap:
            10px;

        margin-bottom:
            17px;
    }


    .active-data {
        padding:
            13px;

        border:
            1px solid
            var(
                --student-border
            );

        border-radius:
            13px;

        background:
            var(
                --student-slate-50
            );
    }


    .active-data-label {
        display:
            block;

        margin-bottom:
            5px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .50rem;

        font-weight:
            900;

        text-transform:
            uppercase;

        letter-spacing:
            .045em;
    }


    .active-data-value {
        color:
            var(
                --student-slate-900
            );

        font-size:
            .67rem;

        font-weight:
            900;
    }


    .active-data-description {
        display:
            block;

        margin-top:
            3px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .48rem;
    }


    /*
    |--------------------------------------------------------------------------
    | DESCRIPTION
    |--------------------------------------------------------------------------
    */

    .active-description {
        margin-bottom:
            18px;

        padding:
            13px 14px;

        border-left:
            3px solid
            var(
                --student-red
            );

        border-radius:
            0 11px 11px 0;

        color:
            var(
                --student-slate-600
            );

        background:
            var(
                --student-red-soft
            );

        font-size:
            .58rem;

        line-height:
            1.65;
    }


    /*
    |--------------------------------------------------------------------------
    | TIMELINE
    |--------------------------------------------------------------------------
    */

    .student-timeline {
        display:
            grid;

        grid-template-columns:
            repeat(
                7,
                1fr
            );

        gap:
            0;

        margin:
            21px 0;
    }


    .student-timeline-step {
        position:
            relative;

        text-align:
            center;
    }


    .student-timeline-step::before {
        content: '';

        position:
            absolute;

        top:
            16px;

        left:
            -50%;

        width:
            100%;

        height:
            2px;

        background:
            var(
                --student-slate-200
            );
    }


    .student-timeline-step:first-child::before {
        display:
            none;
    }


    .student-timeline-step.done::before,
    .student-timeline-step.current::before {
        background:
            var(
                --student-green
            );
    }


    .student-timeline-circle {
        position:
            relative;

        z-index:
            2;

        width:
            33px;

        height:
            33px;

        display:
            grid;

        place-items:
            center;

        margin:
            0 auto;

        border:
            2px solid
            var(
                --student-slate-200
            );

        border-radius:
            50%;

        color:
            var(
                --student-slate-400
            );

        background:
            white;

        font-size:
            .61rem;
    }


    .student-timeline-step.done
    .student-timeline-circle {
        border-color:
            var(
                --student-green
            );

        color:
            white;

        background:
            var(
                --student-green
            );
    }


    .student-timeline-step.current
    .student-timeline-circle {
        border-color:
            var(
                --student-red
            );

        color:
            white;

        background:
            var(
                --student-red
            );

        box-shadow:
            0 0 0 5px
            rgba(
                220,
                38,
                38,
                .10
            );
    }


    .student-timeline-label {
        display:
            block;

        margin-top:
            7px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .43rem;

        font-weight:
            850;
    }


    .student-timeline-step.done
    .student-timeline-label,
    .student-timeline-step.current
    .student-timeline-label {
        color:
            var(
                --student-slate-700
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DISPATCH
    |--------------------------------------------------------------------------
    */

    .dispatch-search {
        display:
            flex;

        align-items:
            center;

        gap:
            16px;

        margin-bottom:
            16px;

        padding:
            16px;

        border:
            1px solid
            #dbeafe;

        border-radius:
            15px;

        background:
            var(
                --student-blue-soft
            );
    }


    .dispatch-radar {
        position:
            relative;

        width:
            52px;

        height:
            52px;

        flex:
            0 0 52px;
    }


    .dispatch-radar::before,
    .dispatch-radar::after {
        content: '';

        position:
            absolute;

        inset:
            0;

        border:
            2px solid
            rgba(
                37,
                99,
                235,
                .24
            );

        border-radius:
            50%;

        animation:
            studentRadar
            1.8s infinite;
    }


    .dispatch-radar::after {
        animation-delay:
            .9s;
    }


    .dispatch-radar-core {
        position:
            absolute;

        inset:
            9px;

        display:
            grid;

        place-items:
            center;

        border-radius:
            50%;

        color:
            white;

        background:
            var(
                --student-blue
            );
    }


    .dispatch-search strong {
        display:
            block;

        color:
            var(
                --student-slate-900
            );

        font-size:
            .70rem;
    }


    .dispatch-search span {
        display:
            block;

        margin-top:
            3px;

        color:
            var(
                --student-slate-500
            );

        font-size:
            .55rem;

        line-height:
            1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | ACTION
    |--------------------------------------------------------------------------
    */

    .active-actions {
        display:
            flex;

        flex-wrap:
            wrap;

        gap:
            8px;

        padding-top:
            16px;

        border-top:
            1px solid
            var(
                --student-border
            );
    }


    .active-action {
        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            7px;

        min-height:
            38px;

        padding:
            9px 14px;

        border-radius:
            11px;

        color:
            white;

        background:
            var(
                --student-red
            );

        text-decoration:
            none;

        font-size:
            .58rem;

        font-weight:
            900;

        transition:
            var(
                --student-transition
            );
    }


    .active-action:hover {
        color:
            white;

        background:
            var(
                --student-red-dark
            );

        transform:
            translateY(-2px);
    }


    /*
    |--------------------------------------------------------------------------
    | KPI
    |--------------------------------------------------------------------------
    */

    .student-kpi-grid {
        display:
            grid;

        grid-template-columns:
            repeat(
                5,
                1fr
            );

        gap:
            12px;

        margin-bottom:
            20px;
    }


    .student-kpi {
        position:
            relative;

        overflow:
            hidden;

        min-height:
            130px;

        padding:
            17px;

        border:
            1px solid
            var(
                --student-border
            );

        border-radius:
            18px;

        background:
            var(
                --student-white
            );

        box-shadow:
            0 5px 18px
            rgba(
                15,
                23,
                42,
                .045
            );

        transition:
            var(
                --student-transition
            );
    }


    .student-kpi:hover {
        transform:
            translateY(-3px);

        box-shadow:
            var(
                --student-shadow
            );
    }


    .student-kpi-icon {
        width:
            36px;

        height:
            36px;

        display:
            grid;

        place-items:
            center;

        margin-bottom:
            13px;

        border-radius:
            10px;

        font-size:
            .77rem;
    }


    .student-kpi-icon.purple {
        color:
            var(
                --student-purple
            );

        background:
            var(
                --student-purple-soft
            );
    }


    .student-kpi-icon.red {
        color:
            var(
                --student-red
            );

        background:
            var(
                --student-red-soft
            );
    }


    .student-kpi-icon.green {
        color:
            var(
                --student-green
            );

        background:
            var(
                --student-green-soft
            );
    }


    .student-kpi-icon.orange {
        color:
            var(
                --student-orange
            );

        background:
            var(
                --student-orange-soft
            );
    }


    .student-kpi-icon.blue {
        color:
            var(
                --student-blue
            );

        background:
            var(
                --student-blue-soft
            );
    }


    .student-kpi-number {
        color:
            var(
                --student-slate-950
            );

        font-size:
            1.7rem;

        line-height:
            1;

        font-weight:
            950;

        letter-spacing:
            -.04em;
    }


    .student-kpi-label {
        margin-top:
            6px;

        color:
            var(
                --student-slate-600
            );

        font-size:
            .60rem;

        font-weight:
            850;
    }


    .student-kpi-caption {
        margin-top:
            3px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .49rem;
    }


    /*
    |--------------------------------------------------------------------------
    | CARD GÉNÉRIQUE
    |--------------------------------------------------------------------------
    */

    .student-card {
        overflow:
            hidden;

        border:
            1px solid
            var(
                --student-border
            );

        border-radius:
            var(
                --student-radius
            );

        background:
            var(
                --student-white
            );

        box-shadow:
            var(
                --student-shadow
            );
    }


    .student-card-header {
        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            12px;

        min-height:
            58px;

        padding:
            14px 17px;

        border-bottom:
            1px solid
            var(
                --student-border
            );
    }


    .student-card-title {
        display:
            flex;

        align-items:
            center;

        gap:
            9px;

        color:
            var(
                --student-slate-800
            );

        font-size:
            .76rem;

        font-weight:
            900;
    }


    .student-card-title-icon {
        width:
            31px;

        height:
            31px;

        display:
            grid;

        place-items:
            center;

        border-radius:
            9px;

        color:
            var(
                --student-red
            );

        background:
            var(
                --student-red-soft
            );

        font-size:
            .7rem;
    }


    .student-card-subtitle {
        margin-top:
            2px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .52rem;
    }


    .student-card-body {
        padding:
            18px;
    }


    /*
    |--------------------------------------------------------------------------
    | GRAPHIQUES
    |--------------------------------------------------------------------------
    */

    .student-chart-grid {
        display:
            grid;

        grid-template-columns:
            1.15fr .85fr;

        gap:
            16px;

        margin-bottom:
            20px;
    }


    .student-chart-container {
        position:
            relative;

        height:
            270px;
    }


    .student-period-selector {
        display:
            flex;

        gap:
            5px;
    }


    .student-period-selector button {
        padding:
            5px 8px;

        border:
            1px solid
            var(
                --student-slate-200
            );

        border-radius:
            8px;

        color:
            var(
                --student-slate-500
            );

        background:
            white;

        font-size:
            .50rem;

        font-weight:
            850;

        cursor:
            pointer;
    }


    .student-period-selector button:hover,
    .student-period-selector button.active {
        color:
            white;

        border-color:
            var(
                --student-red
            );

        background:
            var(
                --student-red
            );
    }


    /*
    |--------------------------------------------------------------------------
    | MAIN GRID
    |--------------------------------------------------------------------------
    */

    .student-main-grid {
        display:
            grid;

        grid-template-columns:
            minmax(
                0,
                1fr
            )
            310px;

        gap:
            16px;

        align-items:
            start;
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORIQUE
    |--------------------------------------------------------------------------
    */

    .student-table-scroll {
        overflow-x:
            auto;
    }


    .student-table {
        width:
            100%;

        margin:
            0;

        border-collapse:
            collapse;
    }


    .student-table th {
        padding:
            10px 13px;

        border-bottom:
            1px solid
            var(
                --student-border
            );

        color:
            var(
                --student-slate-400
            );

        background:
            var(
                --student-slate-50
            );

        font-size:
            .50rem;

        font-weight:
            900;

        text-transform:
            uppercase;

        letter-spacing:
            .055em;

        white-space:
            nowrap;
    }


    .student-table td {
        padding:
            12px 13px;

        border-bottom:
            1px solid
            var(
                --student-slate-100
            );

        color:
            var(
                --student-slate-600
            );

        font-size:
            .58rem;

        vertical-align:
            middle;
    }


    .student-table tbody tr:hover {
        background:
            #fafcff;
    }


    .student-table tbody tr:last-child td {
        border-bottom:
            0;
    }


    .table-main {
        color:
            var(
                --student-slate-900
            );

        font-weight:
            850;
    }


    .table-sub {
        display:
            block;

        margin-top:
            2px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .48rem;
    }


    /*
    |--------------------------------------------------------------------------
    | BADGES ALERTES
    |--------------------------------------------------------------------------
    */

    .alert-status {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            5px;

        padding:
            5px 8px;

        border-radius:
            999px;

        font-size:
            .48rem;

        font-weight:
            900;

        white-space:
            nowrap;
    }


    .alert-status::before {
        content: '';

        width:
            5px;

        height:
            5px;

        flex-shrink:
            0;

        border-radius:
            50%;

        background:
            currentColor;
    }


    .alert-status-soumise {
        color:
            #1d4ed8;

        background:
            #eff6ff;
    }


    .alert-status-validee {
        color:
            #6d28d9;

        background:
            #f5f3ff;
    }


    .alert-status-dispatch {
        color:
            #b45309;

        background:
            #fffbeb;
    }


    .alert-status-waiting {
        color:
            #c2410c;

        background:
            #fff7ed;
    }


    .alert-status-assigned {
        color:
            #0369a1;

        background:
            #f0f9ff;
    }


    .alert-status-active {
        color:
            #047857;

        background:
            #ecfdf5;
    }


    .alert-status-closed {
        color:
            #475569;

        background:
            #f1f5f9;
    }


    .alert-status-cancelled {
        color:
            #991b1b;

        background:
            #fef2f2;
    }


    /*
    |--------------------------------------------------------------------------
    | URGENCE
    |--------------------------------------------------------------------------
    */

    .urgency-pill {
        display:
            inline-flex;

        padding:
            5px 8px;

        border-radius:
            999px;

        font-size:
            .48rem;

        font-weight:
            900;
    }


    .urgency-pill.normale {
        color:
            #475569;

        background:
            #f1f5f9;
    }


    .urgency-pill.elevee {
        color:
            #92400e;

        background:
            #fef3c7;
    }


    .urgency-pill.critique {
        color:
            #991b1b;

        background:
            #fee2e2;
    }


    /*
    |--------------------------------------------------------------------------
    | BOUTON VOIR
    |--------------------------------------------------------------------------
    */

    .student-view-button {
        width:
            29px;

        height:
            29px;

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        border:
            1px solid
            #fecaca;

        border-radius:
            8px;

        color:
            var(
                --student-red
            );

        background:
            var(
                --student-red-soft
            );

        text-decoration:
            none;

        transition:
            var(
                --student-transition
            );
    }


    .student-view-button:hover {
        color:
            white;

        border-color:
            var(
                --student-red
            );

        background:
            var(
                --student-red
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SIDEBAR
    |--------------------------------------------------------------------------
    */

    .student-sidebar {
        display:
            flex;

        flex-direction:
            column;

        gap:
            16px;
    }


    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */

    .student-profile-card {
        padding:
            20px;

        text-align:
            center;
    }


    .student-avatar {
        width:
            65px;

        height:
            65px;

        display:
            grid;

        place-items:
            center;

        margin:
            0 auto 11px;

        border-radius:
            50%;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                var(
                    --student-red
                ),
                var(
                    --student-red-dark
                )
            );

        box-shadow:
            0 9px 25px
            rgba(
                220,
                38,
                38,
                .22
            );

        font-size:
            1.25rem;

        font-weight:
            950;
    }


    .student-profile-name {
        color:
            var(
                --student-slate-900
            );

        font-size:
            .78rem;

        font-weight:
            900;
    }


    .student-role {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            5px;

        margin:
            6px auto 14px;

        padding:
            4px 9px;

        border-radius:
            999px;

        color:
            var(
                --student-red
            );

        background:
            var(
                --student-red-soft
            );

        font-size:
            .53rem;

        font-weight:
            900;

        text-transform:
            uppercase;
    }


    .student-profile-data {
        padding-top:
            12px;

        border-top:
            1px solid
            var(
                --student-border
            );
    }


    .student-profile-line {
        display:
            flex;

        align-items:
            center;

        gap:
            9px;

        padding:
            7px 0;

        color:
            var(
                --student-slate-600
            );

        text-align:
            left;

        font-size:
            .57rem;
    }


    .student-profile-line i {
        width:
            27px;

        height:
            27px;

        display:
            grid;

        place-items:
            center;

        flex:
            0 0 27px;

        border-radius:
            8px;

        color:
            var(
                --student-red
            );

        background:
            var(
                --student-slate-50
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DISPONIBILITÉ
    |--------------------------------------------------------------------------
    */

    .availability-card {
        padding:
            19px;
    }


    .sidebar-title {
        display:
            flex;

        align-items:
            center;

        gap:
            8px;

        margin-bottom:
            14px;

        color:
            var(
                --student-slate-900
            );

        font-size:
            .67rem;

        font-weight:
            900;
    }


    .availability-circle {
        position:
            relative;

        width:
            92px;

        height:
            92px;

        margin:
            0 auto 13px;
    }


    .availability-circle svg {
        transform:
            rotate(-90deg);
    }


    .availability-background,
    .availability-value {
        fill:
            none;

        stroke-width:
            8;
    }


    .availability-background {
        stroke:
            var(
                --student-slate-200
            );
    }


    .availability-value {
        stroke:
            var(
                --student-green
            );

        stroke-linecap:
            round;
    }


    .availability-text {
        position:
            absolute;

        inset:
            0;

        display:
            grid;

        place-content:
            center;

        text-align:
            center;
    }


    .availability-text strong {
        color:
            var(
                --student-slate-900
            );

        font-size:
            1.25rem;

        font-weight:
            950;
    }


    .availability-text span {
        color:
            var(
                --student-slate-400
            );

        font-size:
            .47rem;

        text-transform:
            uppercase;
    }


    .availability-description {
        color:
            var(
                --student-slate-500
            );

        text-align:
            center;

        font-size:
            .55rem;

        line-height:
            1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | GUIDE
    |--------------------------------------------------------------------------
    */

    .guide-card {
        padding:
            19px;
    }


    .guide-item {
        display:
            flex;

        gap:
            9px;

        padding:
            9px 0;

        border-bottom:
            1px solid
            var(
                --student-slate-100
            );
    }


    .guide-item:last-child {
        border-bottom:
            0;
    }


    .guide-number {
        width:
            26px;

        height:
            26px;

        display:
            grid;

        place-items:
            center;

        flex:
            0 0 26px;

        border-radius:
            8px;

        color:
            white;

        background:
            var(
                --student-red
            );

        font-size:
            .52rem;

        font-weight:
            900;
    }


    .guide-item strong {
        display:
            block;

        color:
            var(
                --student-slate-800
            );

        font-size:
            .57rem;
    }


    .guide-item span {
        display:
            block;

        margin-top:
            2px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .48rem;

        line-height:
            1.5;
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY
    |--------------------------------------------------------------------------
    */

    .student-empty {
        padding:
            45px 20px;

        color:
            var(
                --student-slate-400
            );

        text-align:
            center;
    }


    .student-empty-icon {
        width:
            65px;

        height:
            65px;

        display:
            grid;

        place-items:
            center;

        margin:
            0 auto 12px;

        border-radius:
            50%;

        background:
            var(
                --student-slate-50
            );

        font-size:
            1.4rem;

        animation:
            studentFloat
            3s infinite;
    }


    .student-empty strong {
        display:
            block;

        color:
            var(
                --student-slate-800
            );

        font-size:
            .68rem;
    }


    .student-empty span {
        display:
            block;

        margin-top:
            4px;

        font-size:
            .53rem;
    }


    /*
    |--------------------------------------------------------------------------
    | SYNC
    |--------------------------------------------------------------------------
    */

    .student-sync {
        display:
            flex;

        align-items:
            center;

        justify-content:
            space-between;

        gap:
            10px;

        margin-top:
            12px;

        color:
            var(
                --student-slate-400
            );

        font-size:
            .49rem;
    }


    .student-sync-state {
        display:
            flex;

        align-items:
            center;

        gap:
            6px;
    }


    .student-sync-state span {
        width:
            6px;

        height:
            6px;

        border-radius:
            50%;

        background:
            var(
                --student-green
            );

        animation:
            studentPulse
            1.5s infinite;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1200px) {

        .student-kpi-grid {
            grid-template-columns:
                repeat(
                    3,
                    1fr
                );
        }

    }


    @media (max-width: 1050px) {

        .active-emergency-layout,
        .student-chart-grid,
        .student-main-grid {
            grid-template-columns:
                1fr;
        }


        .active-emergency-info {
            border-right:
                0;

            border-bottom:
                1px solid
                var(
                    --student-border
                );
        }


        #student-emergency-map {
            min-height:
                330px;
        }


        .student-sidebar {
            display:
                grid;

            grid-template-columns:
                repeat(
                    3,
                    1fr
                );
        }

    }


    @media (max-width: 800px) {

        .student-kpi-grid {
            grid-template-columns:
                repeat(
                    2,
                    1fr
                );
        }


        .student-timeline {
            grid-template-columns:
                repeat(
                    4,
                    1fr
                );

            row-gap:
                18px;
        }


        .student-timeline-step::before {
            display:
                none;
        }


        .student-sidebar {
            grid-template-columns:
                1fr 1fr;
        }


        .student-profile-card {
            grid-column:
                1 / -1;
        }

    }


    @media (max-width: 650px) {

        .student-hero-right {
            width:
                100%;

            align-items:
                stretch;
        }


        .student-clock {
            text-align:
                left;
        }


        .emergency-button,
        .student-profile-button {
            width:
                100%;
        }


        .active-data-grid {
            grid-template-columns:
                1fr;
        }

    }


    @media (max-width: 500px) {

        .student-hero {
            border-radius:
                20px;
        }


        .student-kpi-grid {
            gap:
                8px;
        }


        .student-kpi {
            min-height:
                120px;

            padding:
                14px;
        }


        .student-kpi-number {
            font-size:
                1.45rem;
        }


        .student-timeline {
            grid-template-columns:
                repeat(
                    2,
                    1fr
                );
        }


        .student-sidebar {
            grid-template-columns:
                1fr;
        }


        .student-profile-card {
            grid-column:
                auto;
        }


        .student-card,
        .active-emergency {
            border-radius:
                16px;
        }

    }
</style>


<div class="student-dashboard-v2">


    {{-- =========================================================
         HERO
    ========================================================== --}}

    <section class="student-hero">

        <div class="student-hero-content">

            <div>

                <div class="student-online-badge">

                    <span class="student-online-dot"></span>

                    Service d'urgence disponible

                </div>


                <h1>

                    Bonjour,
                    <span>{{ $prenom }}</span>

                </h1>


                <p class="student-hero-description">

                    Signalez rapidement une situation d'urgence
                    et suivez en temps réel l'affectation
                    et l'arrivée des secours.

                </p>


                @if($etudiant)

                    <div class="student-meta">

                        <span class="student-chip">

                            <i class="bi bi-fingerprint"></i>

                            {{ $etudiant->code_permanent
                                ?: 'Code non renseigné'
                            }}

                        </span>


                        <span class="student-chip">

                            <i class="bi bi-mortarboard-fill"></i>

                            {{ $etudiant->classe
                                ?: 'Classe non renseignée'
                            }}

                        </span>


                        <span class="student-chip">

                            <i class="bi bi-book-fill"></i>

                            {{ $etudiant->filiere
                                ?: 'Filière non renseignée'
                            }}

                        </span>

                    </div>

                @endif

            </div>


            <div class="student-hero-right">

                <div class="student-clock">

                    <strong id="student-live-clock">
                        {{ now()->format('H:i') }}
                    </strong>

                    {{ now()->translatedFormat('d F Y') }}

                </div>


                @if($etudiant)

                    <a
                        href="{{ route('alertes.create') }}"
                        class="emergency-button"
                    >

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Signaler une urgence

                    </a>

                @else

                    <a
                        href="{{ route('profile') }}"
                        class="student-profile-button"
                    >

                        <i class="bi bi-person-fill-gear"></i>

                        Consulter mon profil

                    </a>

                @endif

            </div>

        </div>

    </section>


    {{-- =========================================================
         PROFIL ÉTUDIANT MANQUANT
    ========================================================== --}}

    @if(!$etudiant)

        <div class="profile-warning">

            <div class="profile-warning-icon">

                <i class="bi bi-exclamation-triangle-fill"></i>

            </div>


            <div>

                <strong>
                    Profil étudiant incomplet
                </strong>

                <span>

                    Votre compte utilisateur existe,
                    mais aucun profil étudiant n'est actuellement associé.

                </span>

            </div>

        </div>

    @endif


    {{-- =========================================================
         ALERTE ACTIVE
    ========================================================== --}}

    @if($activeAlert)

        <section class="active-emergency">

            <header class="active-emergency-header">

                <div class="active-emergency-heading">

                    <div class="active-emergency-icon">

                        <i
                            class="
                                bi
                                {{ $activeAlertMeta['icon'] }}
                            "
                        ></i>

                    </div>


                    <div>

                        <strong>
                            Urgence actuellement active
                        </strong>

                        <span>

                            {{ $activeAlert->reference
                                ?: '#'.$activeAlert->id
                            }}

                            @if($activeAlert->date_heure)

                                ·

                                {{ \Illuminate\Support\Carbon::parse(
                                    $activeAlert->date_heure
                                )->format('d/m/Y H:i') }}

                            @endif

                        </span>

                    </div>

                </div>


                <div class="active-alert-status">

                    {{ $activeAlertMeta['label'] }}

                </div>

            </header>


            <div class="active-emergency-layout">

                <div class="active-emergency-info">


                    {{-- =========================================
                         INTERVENTION EXISTANTE
                    ========================================== --}}

                    @if($activeIntervention)

                        <div class="current-state">

                            <div class="current-state-icon">

                                <i
                                    class="
                                        bi
                                        {{ $activeInterventionMeta['icon'] }}
                                    "
                                ></i>

                            </div>


                            <div>

                                <strong>

                                    {{ $activeInterventionMeta['label'] }}

                                </strong>

                                <span>

                                    {{ $activeInterventionMeta['description'] }}

                                </span>

                            </div>

                        </div>


                        <div class="active-data-grid">


                            {{-- AMBULANCE --}}

                            <div class="active-data">

                                <span class="active-data-label">
                                    Ambulance
                                </span>

                                <span class="active-data-value">

                                    {{ $activeAmbulance?->immatriculation
                                        ?: 'En cours d’affectation'
                                    }}

                                </span>


                                @if($activeAmbulance)

                                    <span class="active-data-description">

                                        {{ trim(
                                            ($activeAmbulance->marque ?? '')
                                            .' '
                                            .($activeAmbulance->modele ?? '')
                                        ) ?: 'Ambulance de secours' }}

                                    </span>

                                @endif

                            </div>


                            {{-- AMBULANCIER --}}

                            <div class="active-data">

                                <span class="active-data-label">
                                    Ambulancier
                                </span>

                                <span class="active-data-value">

                                    {{ $activeAmbulancier?->name
                                        ?: 'En cours d’affectation'
                                    }}

                                </span>

                            </div>


                            {{-- DISTANCE --}}

                            <div class="active-data">

                                <span class="active-data-label">
                                    Distance estimée
                                </span>

                                <span class="active-data-value">

                                    @if(
                                        $activeIntervention
                                            ->distance_estimee_km
                                        !== null
                                    )

                                        {{ number_format(
                                            (float)
                                            $activeIntervention
                                                ->distance_estimee_km,
                                            2,
                                            ',',
                                            ' '
                                        ) }}
                                        km

                                    @else

                                        —

                                    @endif

                                </span>

                            </div>


                            {{-- ETA --}}

                            <div class="active-data">

                                <span class="active-data-label">
                                    Arrivée estimée
                                </span>

                                <span class="active-data-value">

                                    @if($activeIntervention->eta_at)

                                        {{ \Illuminate\Support\Carbon::parse(
                                            $activeIntervention->eta_at
                                        )->format('H:i') }}

                                    @else

                                        —

                                    @endif

                                </span>

                            </div>


                            {{-- LOCALISATION --}}

                            <div class="active-data">

                                <span class="active-data-label">
                                    Localisation
                                </span>

                                <span class="active-data-value">

                                    {{ $activeAlert->localisation
                                        ?: 'Non renseignée'
                                    }}

                                </span>

                            </div>


                            {{-- NIVEAU --}}

                            @php
                                $activeLevel =
                                    $activeAlert->niveau_evalue
                                    ?: $activeAlert->niveau_signale
                                    ?: 'normale';
                            @endphp

                            <div class="active-data">

                                <span class="active-data-label">
                                    Niveau d'urgence
                                </span>

                                <span class="active-data-value">

                                    <span
                                        class="
                                            urgency-pill
                                            {{
                                                in_array(
                                                    $activeLevel,
                                                    [
                                                        'normale',
                                                        'elevee',
                                                        'critique',
                                                    ],
                                                    true
                                                )
                                                    ? $activeLevel
                                                    : 'normale'
                                            }}
                                        "
                                    >

                                        {{ match($activeLevel) {
                                            'critique' =>
                                                'Critique',

                                            'elevee' =>
                                                'Élevée',

                                            default =>
                                                'Normale',
                                        } }}

                                    </span>

                                </span>

                            </div>

                        </div>


                        @if($activeAlert->description_etat)

                            <div class="active-description">

                                <strong>

                                    <i
                                        class="
                                            bi
                                            bi-file-medical-fill
                                            me-1
                                        "
                                    ></i>

                                    Situation signalée

                                </strong>

                                <br>

                                {{ $activeAlert->description_etat }}

                            </div>

                        @endif


                        {{-- =====================================
                             TIMELINE
                        ====================================== --}}

                        <div class="student-timeline">

                            @foreach($workflow as $step)

                                @php
                                    $stepState = '';

                                    if (
                                        $currentWorkflowStep
                                        > $step['step']
                                    ) {
                                        $stepState =
                                            'done';
                                    } elseif (
                                        $currentWorkflowStep
                                        === $step['step']
                                    ) {
                                        $stepState =
                                            'current';
                                    }
                                @endphp


                                <div
                                    class="
                                        student-timeline-step
                                        {{ $stepState }}
                                    "
                                >

                                    <div class="student-timeline-circle">

                                        @if($stepState === 'done')

                                            <i class="bi bi-check-lg"></i>

                                        @else

                                            <i
                                                class="
                                                    bi
                                                    {{ $step['icon'] }}
                                                "
                                            ></i>

                                        @endif

                                    </div>


                                    <span class="student-timeline-label">

                                        {{ $step['label'] }}

                                    </span>

                                </div>

                            @endforeach

                        </div>


                    {{-- =========================================
                         PAS ENCORE D'INTERVENTION
                    ========================================== --}}

                    @else

                        <div class="dispatch-search">

                            <div class="dispatch-radar">

                                <div class="dispatch-radar-core">

                                    @if(
                                        $activeAlert->statut_v2
                                        === 'en_attente_ressource'
                                    )

                                        <i class="bi bi-hourglass-split"></i>

                                    @else

                                        <i class="bi bi-radar"></i>

                                    @endif

                                </div>

                            </div>


                            <div>

                                <strong>

                                    {{ $activeAlertMeta['label'] }}

                                </strong>

                                <span>

                                    {{ $activeAlertMeta['description'] }}

                                </span>

                            </div>

                        </div>


                        <div class="active-data-grid">

                            <div class="active-data">

                                <span class="active-data-label">
                                    Référence
                                </span>

                                <span class="active-data-value">

                                    {{ $activeAlert->reference
                                        ?: '#'.$activeAlert->id
                                    }}

                                </span>

                            </div>


                            <div class="active-data">

                                <span class="active-data-label">
                                    Localisation
                                </span>

                                <span class="active-data-value">

                                    {{ $activeAlert->localisation
                                        ?: 'Non renseignée'
                                    }}

                                </span>

                            </div>

                        </div>


                        @if($activeAlert->description_etat)

                            <div class="active-description">

                                {{ $activeAlert->description_etat }}

                            </div>

                        @endif

                    @endif


                    {{-- =========================================
                         ACTION
                    ========================================== --}}

                    <div class="active-actions">

                        <a
                            href="{{ route(
                                'alertes.show',
                                $activeAlert->id
                            ) }}"
                            class="active-action"
                        >

                            <i class="bi bi-eye-fill"></i>

                            Voir le suivi détaillé

                        </a>

                    </div>

                </div>


                {{-- =============================================
                     CARTE
                ============================================== --}}

                <aside class="active-map-column">

                    @if($hasAlertGps || $hasAmbulanceGps)

                        <div id="student-emergency-map"></div>

                    @else

                        <div
                            class="
                                h-100
                                d-flex
                                align-items-center
                                justify-content-center
                                text-center
                                p-4
                            "
                            style="
                                min-height: 350px;
                                background: #f8fafc;
                            "
                        >

                            <div>

                                <i
                                    class="
                                        bi
                                        bi-geo-alt-fill
                                        text-muted
                                    "
                                    style="
                                        font-size: 2rem;
                                    "
                                ></i>

                                <h6 class="mt-2 mb-1">

                                    Position GPS indisponible

                                </h6>

                                <small class="text-muted">

                                    Les coordonnées de suivi
                                    ne sont pas encore disponibles.

                                </small>

                            </div>

                        </div>

                    @endif

                </aside>

            </div>

        </section>

    @endif


    {{-- =========================================================
         KPI PERSONNELS
    ========================================================== --}}

    <section class="student-kpi-grid">


        {{-- TOTAL --}}

        <article class="student-kpi">

            <div class="student-kpi-icon purple">

                <i class="bi bi-bell-fill"></i>

            </div>

            <div
                class="student-kpi-number"
                id="student-kpi-total"
            >
                {{ $myAlertsTotal }}
            </div>

            <div class="student-kpi-label">
                Mes alertes
            </div>

            <div class="student-kpi-caption">
                Total de mes signalements
            </div>

        </article>


        {{-- ACTIVES --}}

        <article class="student-kpi">

            <div class="student-kpi-icon red">

                <i class="bi bi-heart-pulse-fill"></i>

            </div>

            <div
                class="student-kpi-number"
                id="student-kpi-active"
            >
                {{ $myAlertsActive }}
            </div>

            <div class="student-kpi-label">
                En cours
            </div>

            <div class="student-kpi-caption">
                Urgences actuellement actives
            </div>

        </article>


        {{-- TERMINEES --}}

        <article class="student-kpi">

            <div class="student-kpi-icon green">

                <i class="bi bi-check-circle-fill"></i>

            </div>

            <div
                class="student-kpi-number"
                id="student-kpi-closed"
            >
                {{ $myAlertsClosed }}
            </div>

            <div class="student-kpi-label">
                Clôturées
            </div>

            <div class="student-kpi-caption">
                Urgences terminées
            </div>

        </article>


        {{-- ANNULEES --}}

        <article class="student-kpi">

            <div class="student-kpi-icon orange">

                <i class="bi bi-x-circle-fill"></i>

            </div>

            <div
                class="student-kpi-number"
                id="student-kpi-cancelled"
            >
                {{ $myAlertsCancelled }}
            </div>

            <div class="student-kpi-label">
                Annulées
            </div>

            <div class="student-kpi-caption">
                Alertes annulées
            </div>

        </article>


        {{-- AMBULANCES --}}

        <article class="student-kpi">

            <div class="student-kpi-icon blue">

                <i class="bi bi-truck"></i>

            </div>

            <div
                class="student-kpi-number"
                id="student-kpi-ambulances"
            >
                {{ $ambulancesAvailable }}
            </div>

            <div class="student-kpi-label">
                Secours disponibles
            </div>

            <div class="student-kpi-caption">
                Ambulances actuellement mobilisables
            </div>

        </article>

    </section>


    {{-- =========================================================
         GRAPHIQUES PERSONNELS
    ========================================================== --}}

    <section class="student-chart-grid">

        <div class="student-card">

            <header class="student-card-header">

                <div>

                    <div class="student-card-title">

                        <span class="student-card-title-icon">

                            <i class="bi bi-graph-up-arrow"></i>

                        </span>

                        Évolution de mes alertes

                    </div>

                    <div class="student-card-subtitle">

                        Mes signalements sur la période sélectionnée

                    </div>

                </div>


                <div class="student-period-selector">

                    <button
                        type="button"
                        data-period="7"
                    >
                        7 j
                    </button>

                    <button
                        type="button"
                        class="active"
                        data-period="30"
                    >
                        30 j
                    </button>

                    <button
                        type="button"
                        data-period="90"
                    >
                        90 j
                    </button>

                </div>

            </header>


            <div class="student-card-body">

                <div class="student-chart-container">

                    <canvas id="student-alerts-chart"></canvas>

                </div>

            </div>

        </div>


        <div class="student-card">

            <header class="student-card-header">

                <div>

                    <div class="student-card-title">

                        <span class="student-card-title-icon">

                            <i class="bi bi-pie-chart-fill"></i>

                        </span>

                        Répartition de mes alertes

                    </div>

                    <div class="student-card-subtitle">

                        Distribution selon le statut V2

                    </div>

                </div>

            </header>


            <div class="student-card-body">

                <div class="student-chart-container">

                    <canvas id="student-status-chart"></canvas>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         HISTORIQUE + SIDEBAR
    ========================================================== --}}

    <section class="student-main-grid">


        {{-- =====================================================
             ALERTES RÉCENTES
        ====================================================== --}}

        <div class="student-card">

            <header class="student-card-header">

                <div>

                    <div class="student-card-title">

                        <span class="student-card-title-icon">

                            <i class="bi bi-clock-history"></i>

                        </span>

                        Mes alertes récentes

                    </div>

                    <div class="student-card-subtitle">

                        Derniers signalements liés à mon compte

                    </div>

                </div>


                <a
                    href="{{ route('alertes.historique') }}"
                    class="
                        btn
                        btn-sm
                        btn-outline-secondary
                    "
                >

                    Historique

                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </header>


            @if($alertesRecentes->isNotEmpty())

                <div class="student-table-scroll">

                    <table class="student-table">

                        <thead>

                            <tr>

                                <th>Alerte</th>
                                <th>Description</th>
                                <th>Niveau</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th></th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($alertesRecentes as $alerte)

                                @php
                                    $statusMeta =
                                        $alertStatusMeta[
                                            $alerte->statut_v2
                                        ]
                                        ?? [
                                            'label' =>
                                                ucfirst(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $alerte->statut_v2
                                                        ?? 'Alerte'
                                                    )
                                                ),

                                            'class' =>
                                                'alert-status-soumise',
                                        ];

                                    $level =
                                        $alerte->niveau_evalue
                                        ?: $alerte->niveau_signale
                                        ?: 'normale';
                                @endphp


                                <tr>

                                    <td>

                                        <span class="table-main">

                                            {{ $alerte->reference
                                                ?: '#'.$alerte->id
                                            }}

                                        </span>


                                        <span class="table-sub">

                                            {{ \Illuminate\Support\Str::limit(
                                                $alerte->localisation
                                                    ?: 'Localisation non renseignée',
                                                35
                                            ) }}

                                        </span>

                                    </td>


                                    <td>

                                        {{ \Illuminate\Support\Str::limit(
                                            $alerte->description_etat
                                                ?: 'Aucune description',
                                            45
                                        ) }}

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                urgency-pill
                                                {{
                                                    in_array(
                                                        $level,
                                                        [
                                                            'normale',
                                                            'elevee',
                                                            'critique',
                                                        ],
                                                        true
                                                    )
                                                        ? $level
                                                        : 'normale'
                                                }}
                                            "
                                        >

                                            {{ match($level) {
                                                'critique' =>
                                                    'Critique',

                                                'elevee' =>
                                                    'Élevée',

                                                default =>
                                                    'Normale',
                                            } }}

                                        </span>

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                alert-status
                                                {{ $statusMeta['class'] }}
                                            "
                                        >

                                            {{ $statusMeta['label'] }}

                                        </span>

                                    </td>


                                    <td>

                                        @if($alerte->date_heure)

                                            {{ \Illuminate\Support\Carbon::parse(
                                                $alerte->date_heure
                                            )->format('d/m/Y') }}

                                            <span class="table-sub">

                                                {{ \Illuminate\Support\Carbon::parse(
                                                    $alerte->date_heure
                                                )->format('H:i') }}

                                            </span>

                                        @else

                                            —

                                        @endif

                                    </td>


                                    <td>

                                        <a
                                            href="{{ route(
                                                'alertes.show',
                                                $alerte->id
                                            ) }}"
                                            class="student-view-button"
                                            title="Voir l'alerte"
                                        >

                                            <i class="bi bi-eye-fill"></i>

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="student-empty">

                    <div class="student-empty-icon">

                        <i class="bi bi-shield-check"></i>

                    </div>

                    <strong>
                        Aucune alerte enregistrée
                    </strong>

                    <span>

                        Vos signalements apparaîtront ici.

                    </span>

                </div>

            @endif

        </div>


        {{-- =====================================================
             SIDEBAR
        ====================================================== --}}

        <aside class="student-sidebar">


            {{-- PROFIL --}}

            <div class="student-card student-profile-card">

                <div class="student-avatar">

                    {{ strtoupper(
                        mb_substr(
                            $etudiant?->prenom
                            ?: $user->name,
                            0,
                            1
                        )
                    ) }}

                    {{ strtoupper(
                        mb_substr(
                            $etudiant?->nom
                            ?: '',
                            0,
                            1
                        )
                    ) }}

                </div>


                <div class="student-profile-name">

                    @if($etudiant)

                        {{ $etudiant->prenom }}
                        {{ $etudiant->nom }}

                    @else

                        {{ $user->name }}

                    @endif

                </div>


                <div class="student-role">

                    <i class="bi bi-mortarboard-fill"></i>

                    Étudiant

                </div>


                @if($etudiant)

                    <div class="student-profile-data">

                        <div class="student-profile-line">

                            <i class="bi bi-fingerprint"></i>

                            <span>

                                {{ $etudiant->code_permanent
                                    ?: '—'
                                }}

                            </span>

                        </div>


                        <div class="student-profile-line">

                            <i class="bi bi-book-fill"></i>

                            <span>

                                {{ $etudiant->filiere
                                    ?: '—'
                                }}

                            </span>

                        </div>


                        <div class="student-profile-line">

                            <i class="bi bi-mortarboard-fill"></i>

                            <span>

                                {{ $etudiant->classe
                                    ?: '—'
                                }}

                            </span>

                        </div>


                        <div class="student-profile-line">

                            <i class="bi bi-telephone-fill"></i>

                            <span>

                                {{ $etudiant->telephone
                                    ?: $user->telephone
                                    ?: '—'
                                }}

                            </span>

                        </div>

                    </div>

                @endif

            </div>


            {{-- DISPONIBILITÉ --}}

            <div class="student-card availability-card">

                <div class="sidebar-title">

                    <i
                        class="
                            bi
                            bi-truck
                            text-success
                        "
                    ></i>

                    Disponibilité des secours

                </div>


                @php
                    $circleCircumference =
                        226;

                    $circleOffset =
                        $circleCircumference
                        - (
                            $circleCircumference
                            * $ambulanceAvailabilityPercent
                            / 100
                        );
                @endphp


                <div class="availability-circle">

                    <svg
                        width="92"
                        height="92"
                        viewBox="0 0 92 92"
                    >

                        <circle
                            class="availability-background"
                            cx="46"
                            cy="46"
                            r="36"
                        ></circle>

                        <circle
                            class="availability-value"
                            cx="46"
                            cy="46"
                            r="36"
                            stroke-dasharray="{{ $circleCircumference }}"
                            stroke-dashoffset="{{ $circleOffset }}"
                        ></circle>

                    </svg>


                    <div class="availability-text">

                        <strong
                            id="student-available-count"
                        >
                            {{ $ambulancesAvailable }}
                        </strong>

                        <span>
                            disponibles
                        </span>

                    </div>

                </div>


                <div class="availability-description">

                    {{ $ambulancesAvailable }}

                    ambulance{{ $ambulancesAvailable > 1 ? 's' : '' }}

                    actuellement mobilisable{{ $ambulancesAvailable > 1 ? 's' : '' }}

                    sur

                    {{ $ambulancesTotal }}

                    ressource{{ $ambulancesTotal > 1 ? 's' : '' }}.

                </div>

            </div>


            {{-- GUIDE --}}

            <div class="student-card guide-card">

                <div class="sidebar-title">

                    <i
                        class="
                            bi
                            bi-shield-plus
                            text-danger
                        "
                    ></i>

                    En cas d'urgence

                </div>


                <div class="guide-item">

                    <div class="guide-number">
                        1
                    </div>

                    <div>

                        <strong>
                            Décrivez la situation
                        </strong>

                        <span>

                            Donnez les informations essentielles
                            sur l'état de la victime.

                        </span>

                    </div>

                </div>


                <div class="guide-item">

                    <div class="guide-number">
                        2
                    </div>

                    <div>

                        <strong>
                            Autorisez la position GPS
                        </strong>

                        <span>

                            La localisation permet au système
                            de sélectionner les secours appropriés.

                        </span>

                    </div>

                </div>


                <div class="guide-item">

                    <div class="guide-number">
                        3
                    </div>

                    <div>

                        <strong>
                            Attendez le dispatch
                        </strong>

                        <span>

                            L'application recherche automatiquement
                            une ambulance et une équipe disponibles.

                        </span>

                    </div>

                </div>


                <div class="guide-item">

                    <div class="guide-number">
                        4
                    </div>

                    <div>

                        <strong>
                            Suivez les secours
                        </strong>

                        <span>

                            Consultez l'état de l'intervention
                            jusqu'à sa clôture.

                        </span>

                    </div>

                </div>

            </div>

        </aside>

    </section>


    {{-- =========================================================
         SYNCHRONISATION
    ========================================================== --}}

    <div class="student-sync">

        <div class="student-sync-state">

            <span></span>

            Suivi temps réel activé

        </div>


        <div id="student-last-sync">

            Dernière synchronisation :
            {{ now()->format('H:i:s') }}

        </div>

    </div>

</div>

@endsection


@push('scripts')

@if($activeAlert && ($hasAlertGps || $hasAmbulanceGps))

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    ></script>

@endif


<script>
'use strict';


document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | CONFIG
        |--------------------------------------------------------------------------
        */

        const dashboardConfig = {

            statsUrl:
                @json(
                    route(
                        'dashboard.stats'
                    )
                ),

            chartsUrl:
                @json(
                    route(
                        'dashboard.graphiques'
                    )
                ),

            hasActiveAlert:
                @json(
                    (bool) $activeAlert
                ),

            activeAlertId:
                @json(
                    $activeAlert?->id
                )
        };


        /*
        |--------------------------------------------------------------------------
        | CHARTS
        |--------------------------------------------------------------------------
        */

        let studentAlertsChart =
            null;

        let studentStatusChart =
            null;

        let selectedPeriod =
            30;


        /*
        |--------------------------------------------------------------------------
        | HORLOGE
        |--------------------------------------------------------------------------
        */

        function updateStudentClock()
        {
            const clock =
                document.getElementById(
                    'student-live-clock'
                );


            if (!clock) {
                return;
            }


            clock.textContent =
                new Date()
                    .toLocaleTimeString(
                        'fr-FR',
                        {
                            hour:
                                '2-digit',

                            minute:
                                '2-digit'
                        }
                    );
        }


        updateStudentClock();


        setInterval(
            updateStudentClock,
            1000
        );


        /*
        |--------------------------------------------------------------------------
        | HTTP
        |--------------------------------------------------------------------------
        */

        async function fetchJson(
            url
        ) {
            const response =
                await fetch(
                    url,
                    {
                        method:
                            'GET',

                        credentials:
                            'same-origin',

                        cache:
                            'no-store',

                        headers: {

                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );


            if (!response.ok) {

                throw new Error(
                    `HTTP ${response.status}`
                );
            }


            return response.json();
        }


        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES
        |--------------------------------------------------------------------------
        */

        async function loadStudentStats()
        {
            const response =
                await fetchJson(
                    dashboardConfig.statsUrl
                );


            if (
                !response.success
                ||
                !response.data
            ) {
                return;
            }


            const student =
                response.data.etudiant
                || {};


            const ambulances =
                response.data.ambulances
                || {};


            setText(
                'student-kpi-total',
                student.alertes
            );


            setText(
                'student-kpi-active',
                student.alertes_en_cours
            );


            setText(
                'student-kpi-closed',
                student.alertes_terminees
            );


            setText(
                'student-kpi-cancelled',
                student.alertes_annulees
            );


            setText(
                'student-kpi-ambulances',
                ambulances.disponibles
            );


            setText(
                'student-available-count',
                ambulances.disponibles
            );


            /*
             * Une alerte peut apparaître ou disparaître
             * pendant que l'utilisateur reste sur le dashboard.
             *
             * Dans ce cas un reload garantit que tout le bloc
             * de suivi serveur reste cohérent.
             */

            const hasActiveAlertNow =
                Number(
                    student.alertes_en_cours
                    || 0
                )
                > 0;


            if (
                hasActiveAlertNow
                !== dashboardConfig.hasActiveAlert
            ) {

                window.location.reload();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | GRAPHIQUES
        |--------------------------------------------------------------------------
        */

        async function loadStudentCharts(
            period = selectedPeriod
        ) {
            selectedPeriod =
                period;


            const response =
                await fetchJson(
                    dashboardConfig.chartsUrl
                    + '?periode='
                    + encodeURIComponent(
                        period
                    )
                );


            if (
                !response.success
                ||
                !response.data
            ) {
                return;
            }


            updateStudentAlertsChart(
                response.data.alertes_par_jour
                || []
            );


            updateStudentStatusChart(
                response.data.alertes_par_statut
                || []
            );
        }


        /*
        |--------------------------------------------------------------------------
        | GRAPHIQUE ÉVOLUTION
        |--------------------------------------------------------------------------
        */

        function updateStudentAlertsChart(
            data
        ) {
            if (
                typeof Chart
                === 'undefined'
            ) {

                console.warn(
                    'Chart.js n’est pas chargé.'
                );

                return;
            }


            const canvas =
                document.getElementById(
                    'student-alerts-chart'
                );


            if (!canvas) {
                return;
            }


            if (studentAlertsChart) {

                studentAlertsChart
                    .destroy();
            }


            studentAlertsChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'line',

                        data: {

                            labels:
                                data.map(
                                    item =>
                                        formatShortDate(
                                            item.date
                                        )
                                ),

                            datasets: [
                                {
                                    label:
                                        'Mes alertes',

                                    data:
                                        data.map(
                                            item =>
                                                integerValue(
                                                    item.total
                                                )
                                        ),

                                    borderColor:
                                        '#dc2626',

                                    backgroundColor:
                                        'rgba(220,38,38,.08)',

                                    borderWidth:
                                        2,

                                    tension:
                                        .35,

                                    fill:
                                        true,

                                    pointRadius:
                                        2.5,

                                    pointHoverRadius:
                                        5,

                                    pointBackgroundColor:
                                        '#dc2626',

                                    pointBorderColor:
                                        '#ffffff',

                                    pointBorderWidth:
                                        1.5
                                }
                            ]
                        },

                        options: {

                            responsive:
                                true,

                            maintainAspectRatio:
                                false,

                            interaction: {

                                intersect:
                                    false,

                                mode:
                                    'index'
                            },

                            plugins: {

                                legend: {
                                    display:
                                        false
                                },

                                tooltip: {

                                    callbacks: {

                                        label:
                                            context =>
                                                `${context.parsed.y} alerte(s)`
                                    }
                                }
                            },

                            scales: {

                                x: {

                                    grid: {
                                        display:
                                            false
                                    },

                                    ticks: {

                                        color:
                                            '#94a3b8',

                                        font: {
                                            size:
                                                10
                                        }
                                    }
                                },

                                y: {

                                    beginAtZero:
                                        true,

                                    ticks: {

                                        precision:
                                            0,

                                        color:
                                            '#94a3b8',

                                        font: {
                                            size:
                                                10
                                        }
                                    },

                                    grid: {

                                        color:
                                            'rgba(148,163,184,.13)'
                                    }
                                }
                            }
                        }
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | GRAPHIQUE STATUTS
        |--------------------------------------------------------------------------
        */

        function updateStudentStatusChart(
            data
        ) {
            if (
                typeof Chart
                === 'undefined'
            ) {
                return;
            }


            const canvas =
                document.getElementById(
                    'student-status-chart'
                );


            if (!canvas) {
                return;
            }


            const statusMeta = {

                soumise: {
                    label:
                        'Soumise',

                    color:
                        '#3b82f6'
                },

                validee: {
                    label:
                        'Validée',

                    color:
                        '#8b5cf6'
                },

                en_dispatch: {
                    label:
                        'En dispatch',

                    color:
                        '#f59e0b'
                },

                en_attente_ressource: {
                    label:
                        'Attente ressource',

                    color:
                        '#f97316'
                },

                affectee: {
                    label:
                        'Affectée',

                    color:
                        '#0ea5e9'
                },

                en_intervention: {
                    label:
                        'En intervention',

                    color:
                        '#10b981'
                },

                cloturee: {
                    label:
                        'Clôturée',

                    color:
                        '#64748b'
                },

                annulee: {
                    label:
                        'Annulée',

                    color:
                        '#ef4444'
                }
            };


            if (studentStatusChart) {

                studentStatusChart
                    .destroy();
            }


            studentStatusChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'doughnut',

                        data: {

                            labels:
                                data.map(
                                    item =>
                                        statusMeta[
                                            item.statut
                                        ]?.label
                                        || humanize(
                                            item.statut
                                        )
                                ),

                            datasets: [
                                {
                                    data:
                                        data.map(
                                            item =>
                                                integerValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        data.map(
                                            item =>
                                                statusMeta[
                                                    item.statut
                                                ]?.color
                                                || '#94a3b8'
                                        ),

                                    borderWidth:
                                        0,

                                    hoverOffset:
                                        5
                                }
                            ]
                        },

                        options: {

                            responsive:
                                true,

                            maintainAspectRatio:
                                false,

                            cutout:
                                '67%',

                            plugins: {

                                legend: {

                                    position:
                                        'bottom',

                                    labels: {

                                        usePointStyle:
                                            true,

                                        pointStyle:
                                            'circle',

                                        padding:
                                            13,

                                        color:
                                            '#64748b',

                                        font: {
                                            size:
                                                9
                                        }
                                    }
                                }
                            }
                        }
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CHANGEMENT PÉRIODE
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.student-period-selector button'
            )
            .forEach(
                button => {

                    button.addEventListener(
                        'click',
                        function () {

                            document
                                .querySelectorAll(
                                    '.student-period-selector button'
                                )
                                .forEach(
                                    item =>
                                        item
                                            .classList
                                            .remove(
                                                'active'
                                            )
                                );


                            button
                                .classList
                                .add(
                                    'active'
                                );


                            selectedPeriod =
                                Number.parseInt(
                                    button.dataset.period,
                                    10
                                )
                                || 30;


                            loadStudentCharts(
                                selectedPeriod
                            );
                        }
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | CARTE
        |--------------------------------------------------------------------------
        */

        @if(
            $activeAlert
            &&
            ($hasAlertGps || $hasAmbulanceGps)
        )

            if (
                typeof L
                !== 'undefined'
            ) {

                const map =
                    L.map(
                        'student-emergency-map'
                    );


                L.tileLayer(

                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

                    {
                        maxZoom:
                            19,

                        attribution:
                            '&copy; OpenStreetMap contributors'
                    }

                ).addTo(
                    map
                );


                const markers = [];


                /*
                 * Position de l'urgence.
                 */

                @if($hasAlertGps)

                    const alertLatitude =
                        Number(
                            @json(
                                (float)
                                $activeAlert->latitude
                            )
                        );


                    const alertLongitude =
                        Number(
                            @json(
                                (float)
                                $activeAlert->longitude
                            )
                        );


                    if (
                        Number.isFinite(
                            alertLatitude
                        )
                        &&
                        Number.isFinite(
                            alertLongitude
                        )
                    ) {

                        const alertMarker =
                            L.marker(
                                [
                                    alertLatitude,
                                    alertLongitude
                                ]
                            )
                            .addTo(
                                map
                            );


                        alertMarker.bindPopup(
                            `
                                <strong>
                                    Votre urgence
                                </strong>

                                <br>

                                ${escapeHtml(
                                    @json(
                                        $activeAlert->localisation
                                        ?: 'Position de l’urgence'
                                    )
                                )}
                            `
                        );


                        markers.push(
                            alertMarker
                        );
                    }

                @endif


                /*
                 * Position ambulance.
                 */

                @if($hasAmbulanceGps)

                    const ambulanceLatitude =
                        Number(
                            @json(
                                (float)
                                $activeAmbulance->latitude
                            )
                        );


                    const ambulanceLongitude =
                        Number(
                            @json(
                                (float)
                                $activeAmbulance->longitude
                            )
                        );


                    if (
                        Number.isFinite(
                            ambulanceLatitude
                        )
                        &&
                        Number.isFinite(
                            ambulanceLongitude
                        )
                    ) {

                        const ambulanceIcon =
                            L.divIcon(
                                {
                                    className:
                                        '',

                                    html:
                                        `
                                            <div
                                                style="
                                                    width:36px;
                                                    height:36px;
                                                    display:grid;
                                                    place-items:center;
                                                    border-radius:50%;
                                                    color:white;
                                                    background:#059669;
                                                    border:3px solid white;
                                                    box-shadow:0 4px 12px rgba(0,0,0,.25);
                                                "
                                            >
                                                <i
                                                    class="
                                                        bi
                                                        bi-truck
                                                    "
                                                ></i>
                                            </div>
                                        `,

                                    iconSize:
                                        [36, 36],

                                    iconAnchor:
                                        [18, 18]
                                }
                            );


                        const ambulanceMarker =
                            L.marker(
                                [
                                    ambulanceLatitude,
                                    ambulanceLongitude
                                ],
                                {
                                    icon:
                                        ambulanceIcon
                                }
                            )
                            .addTo(
                                map
                            );


                        ambulanceMarker.bindPopup(
                            `
                                <strong>
                                    Ambulance
                                    ${escapeHtml(
                                        @json(
                                            $activeAmbulance->immatriculation
                                        )
                                    )}
                                </strong>

                                <br>

                                Équipe de secours
                            `
                        );


                        markers.push(
                            ambulanceMarker
                        );
                    }

                @endif


                /*
                 * Cadrage automatique.
                 */

                if (
                    markers.length
                    === 1
                ) {

                    map.setView(
                        markers[0]
                            .getLatLng(),
                        15
                    );

                } elseif (
                    markers.length
                    > 1
                ) {

                    const group =
                        L.featureGroup(
                            markers
                        );


                    map.fitBounds(
                        group
                            .getBounds()
                            .pad(.25)
                    );

                } else {

                    map.setView(
                        [
                            14.7167,
                            -17.4677
                        ],
                        12
                    );
                }


                setTimeout(
                    function () {

                        map.invalidateSize();

                    },
                    250
                );
            }

        @endif


        /*
        |--------------------------------------------------------------------------
        | TEMPS RÉEL
        |--------------------------------------------------------------------------
        |
        | La connexion Pusher globale existe déjà dans l'application.
        | On ne crée donc aucune nouvelle connexion.
        |--------------------------------------------------------------------------
        */

        let studentRealtimeTimer =
            null;


        window.addEventListener(
            'ambulance:realtime',
            function () {

                if (
                    document.visibilityState
                    !== 'visible'
                ) {
                    return;
                }


                clearTimeout(
                    studentRealtimeTimer
                );


                /*
                 * Lorsqu'une alerte passe :
                 *
                 * en_dispatch
                 * -> affectee
                 * -> en_intervention
                 *
                 * ou lorsqu'une intervention évolue,
                 * le rendu serveur contient plusieurs blocs
                 * à mettre à jour.
                 *
                 * Le reload est ici volontaire pour garantir
                 * la cohérence complète de l'interface.
                 */

                studentRealtimeTimer =
                    setTimeout(
                        function () {

                            window
                                .location
                                .reload();

                        },
                        1100
                    );
            }
        );


        /*
        |--------------------------------------------------------------------------
        | POLLING DE SÉCURITÉ
        |--------------------------------------------------------------------------
        */

        setInterval(
            function () {

                if (
                    document.visibilityState
                    === 'visible'
                ) {

                    loadStudentStats()
                        .then(
                            updateLastSync
                        )
                        .catch(
                            function (error) {

                                console.error(
                                    'Erreur stats étudiant:',
                                    error
                                );
                            }
                        );
                }

            },
            30000
        );


        /*
        |--------------------------------------------------------------------------
        | PREMIER CHARGEMENT GRAPHIQUES
        |--------------------------------------------------------------------------
        */

        loadStudentCharts(
            selectedPeriod
        )
        .catch(
            function (error) {

                console.error(
                    'Erreur graphiques étudiant:',
                    error
                );
            }
        );


        /*
        |--------------------------------------------------------------------------
        | HELPERS
        |--------------------------------------------------------------------------
        */

        function setText(
            id,
            value
        ) {
            const element =
                document.getElementById(
                    id
                );


            if (!element) {
                return;
            }


            element.textContent =
                integerValue(
                    value
                );
        }


        function integerValue(
            value
        ) {
            const parsed =
                Number.parseInt(
                    value,
                    10
                );


            return Number.isFinite(
                parsed
            )
                ? parsed
                : 0;
        }


        function formatShortDate(
            value
        ) {
            if (!value) {
                return '';
            }


            const date =
                new Date(
                    value
                    + 'T00:00:00'
                );


            if (
                Number.isNaN(
                    date.getTime()
                )
            ) {
                return value;
            }


            return date
                .toLocaleDateString(
                    'fr-FR',
                    {
                        day:
                            '2-digit',

                        month:
                            'short'
                    }
                );
        }


        function humanize(
            value
        ) {
            const text =
                String(
                    value
                    || ''
                )
                .replaceAll(
                    '_',
                    ' '
                );


            if (!text) {
                return '';
            }


            return (
                text
                    .charAt(0)
                    .toUpperCase()
                +
                text.slice(1)
            );
        }


        function escapeHtml(
            value
        ) {
            if (
                value === null
                ||
                value === undefined
            ) {
                return '';
            }


            return String(value)
                .replaceAll(
                    '&',
                    '&amp;'
                )
                .replaceAll(
                    '<',
                    '&lt;'
                )
                .replaceAll(
                    '>',
                    '&gt;'
                )
                .replaceAll(
                    '"',
                    '&quot;'
                )
                .replaceAll(
                    "'",
                    '&#039;'
                );
        }


        function updateLastSync()
        {
            const element =
                document.getElementById(
                    'student-last-sync'
                );


            if (!element) {
                return;
            }


            element.textContent =
                'Dernière synchronisation : '
                + new Date()
                    .toLocaleTimeString(
                        'fr-FR'
                    );
        }

    }
);
</script>

@endpush
