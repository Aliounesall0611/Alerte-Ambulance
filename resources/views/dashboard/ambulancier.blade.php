{{-- resources/views/dashboard/ambulancier.blade.php --}}

@extends('layouts.app')

@section('title', 'Tableau de bord | Ambulancier')

@php
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | SERVICE ACTIF
    |--------------------------------------------------------------------------
    */

    $serviceActif = (bool) $affectationActive;

    $serviceStartedAt = null;

    if ($affectationActive?->debut_service) {
        try {
            $serviceStartedAt =
                \Illuminate\Support\Carbon::parse(
                    $affectationActive->debut_service
                );
        } catch (\Throwable $e) {
            $serviceStartedAt = null;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | INTERVENTION ACTIVE
    |--------------------------------------------------------------------------
    */

    $currentIntervention =
        $interventionActive ?? null;

    $currentAlert =
        $currentIntervention?->alerte;

    $currentAmbulance =
        $currentIntervention?->ambulance
        ?: $ambulanceService;

    $currentUrgency =
        $currentAlert?->niveau_evalue
        ?: $currentAlert?->niveau_signale
        ?: 'normale';


    /*
    |--------------------------------------------------------------------------
    | MÉTADONNÉES STATUTS INTERVENTION V2
    |--------------------------------------------------------------------------
    */

    $interventionMeta = [
        'affectee' => [
            'label' => 'Affectée',
            'class' => 'status-affectee',
            'description' => 'Une nouvelle mission vous a été affectée.',
            'icon' => 'bi-bell-fill',
        ],

        'acceptee' => [
            'label' => 'Acceptée',
            'class' => 'status-acceptee',
            'description' => 'La mission est acceptée et peut être démarrée.',
            'icon' => 'bi-check-circle-fill',
        ],

        'en_route' => [
            'label' => 'En route',
            'class' => 'status-en-route',
            'description' => 'Vous êtes en déplacement vers la victime.',
            'icon' => 'bi-truck',
        ],

        'sur_place' => [
            'label' => 'Sur place',
            'class' => 'status-sur-place',
            'description' => 'Vous êtes arrivé sur le lieu de l’urgence.',
            'icon' => 'bi-geo-alt-fill',
        ],

        'prise_en_charge' => [
            'label' => 'Prise en charge',
            'class' => 'status-prise-en-charge',
            'description' => 'La victime est actuellement prise en charge.',
            'icon' => 'bi-person-check-fill',
        ],

        'en_transport' => [
            'label' => 'En transport',
            'class' => 'status-en-transport',
            'description' => 'Transport de la victime en cours.',
            'icon' => 'bi-truck',
        ],

        'terminee' => [
            'label' => 'Terminée',
            'class' => 'status-terminee',
            'description' => 'Intervention terminée.',
            'icon' => 'bi-check2-all',
        ],

        'refusee' => [
            'label' => 'Refusée',
            'class' => 'status-refusee',
            'description' => 'Intervention refusée.',
            'icon' => 'bi-x-circle-fill',
        ],

        'annulee' => [
            'label' => 'Annulée',
            'class' => 'status-annulee',
            'description' => 'Intervention annulée.',
            'icon' => 'bi-slash-circle-fill',
        ],
    ];


    $currentMeta =
        $currentIntervention
            ? (
                $interventionMeta[$currentIntervention->statut]
                ?? [
                    'label' => ucfirst(
                        str_replace(
                            '_',
                            ' ',
                            $currentIntervention->statut
                        )
                    ),
                    'class' => 'status-affectee',
                    'description' => 'Intervention en cours.',
                    'icon' => 'bi-activity',
                ]
            )
            : null;


    /*
    |--------------------------------------------------------------------------
    | TIMELINE
    |--------------------------------------------------------------------------
    */

    $workflow = [
        'affectee' => [
            'order' => 1,
            'label' => 'Affectée',
            'icon' => 'bi-bell-fill',
        ],

        'acceptee' => [
            'order' => 2,
            'label' => 'Acceptée',
            'icon' => 'bi-check-lg',
        ],

        'en_route' => [
            'order' => 3,
            'label' => 'En route',
            'icon' => 'bi-truck',
        ],

        'sur_place' => [
            'order' => 4,
            'label' => 'Sur place',
            'icon' => 'bi-geo-alt-fill',
        ],

        'prise_en_charge' => [
            'order' => 5,
            'label' => 'Prise en charge',
            'icon' => 'bi-person-check-fill',
        ],

        'en_transport' => [
            'order' => 6,
            'label' => 'Transport',
            'icon' => 'bi-arrow-right-circle-fill',
        ],

        'terminee' => [
            'order' => 7,
            'label' => 'Terminée',
            'icon' => 'bi-check2-all',
        ],
    ];

    $currentStep =
        $currentIntervention
            ? ($workflow[$currentIntervention->statut]['order'] ?? 0)
            : 0;


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    $hasAlertGps =
        $currentAlert
        && $currentAlert->latitude !== null
        && $currentAlert->longitude !== null;


    /*
    |--------------------------------------------------------------------------
    | KPI
    |--------------------------------------------------------------------------
    */

    $totalInterventions =
        (int) (
            $statsAmbulancier['interventions_totales']
            ?? 0
        );

    $activeInterventions =
        (int) (
            $statsAmbulancier['interventions_en_cours']
            ?? 0
        );

    $completedInterventions =
        (int) (
            $statsAmbulancier['interventions_terminees']
            ?? 0
        );

    $refusedInterventions =
        (int) (
            $statsAmbulancier['interventions_refusees']
            ?? 0
        );

    $averageDuration =
        $statsAmbulancier['temps_moyen_intervention']
        ?? null;
@endphp


@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>


<style>
    /*
    |--------------------------------------------------------------------------
    | VARIABLES LOCALES
    |--------------------------------------------------------------------------
    */

    .ambulancier-dashboard-v2 {
        --amb-red: #dc2626;
        --amb-red-dark: #991b1b;
        --amb-red-soft: #fef2f2;

        --amb-green: #059669;
        --amb-green-soft: #ecfdf5;

        --amb-blue: #2563eb;
        --amb-blue-soft: #eff6ff;

        --amb-purple: #7c3aed;
        --amb-purple-soft: #f5f3ff;

        --amb-orange: #d97706;
        --amb-orange-soft: #fffbeb;

        --amb-cyan: #0891b2;
        --amb-cyan-soft: #ecfeff;

        --amb-slate-950: #020617;
        --amb-slate-900: #0f172a;
        --amb-slate-800: #1e293b;
        --amb-slate-700: #334155;
        --amb-slate-600: #475569;
        --amb-slate-500: #64748b;
        --amb-slate-400: #94a3b8;
        --amb-slate-300: #cbd5e1;
        --amb-slate-200: #e2e8f0;
        --amb-slate-100: #f1f5f9;
        --amb-slate-50: #f8fafc;

        --amb-white: #ffffff;

        --amb-border: rgba(226, 232, 240, .92);

        --amb-shadow:
            0 12px 38px rgba(15, 23, 42, .07);

        --amb-shadow-lg:
            0 22px 60px rgba(15, 23, 42, .12);

        --amb-radius: 20px;
        --amb-radius-sm: 13px;

        --amb-transition:
            all .25s cubic-bezier(.4, 0, .2, 1);

        max-width: 1450px;

        margin: 0 auto;

        padding-bottom: 55px;

        animation:
            ambPageEnter
            .5s ease both;
    }


    @keyframes ambPageEnter {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    @keyframes ambPulse {
        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .35;
        }
    }


    @keyframes ambRadar {
        from {
            opacity: .9;
            transform: scale(.35);
        }

        to {
            opacity: 0;
            transform: scale(1.45);
        }
    }


    @keyframes ambSpin {
        to {
            transform: rotate(360deg);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .amb-hero {
        position: relative;

        overflow: hidden;

        padding:
            clamp(25px, 4vw, 42px);

        margin-bottom: 20px;

        border-radius: 27px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 58%,
                #052e16 100%
            );

        box-shadow:
            0 24px 65px rgba(15, 23, 42, .19);
    }


    .amb-hero::before {
        content: '';

        position: absolute;

        width: 440px;
        height: 440px;

        top: -260px;
        right: -140px;

        border-radius: 50%;

        background:
            rgba(16, 185, 129, .22);
    }


    .amb-hero::after {
        content: '';

        position: absolute;

        width: 300px;
        height: 300px;

        right: 31%;
        bottom: -245px;

        border-radius: 50%;

        background:
            rgba(37, 99, 235, .18);
    }


    .amb-hero-content {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 25px;

        flex-wrap: wrap;
    }


    .amb-online-badge {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        margin-bottom: 12px;

        padding:
            6px 11px;

        border:
            1px solid
            rgba(255,255,255,.14);

        border-radius: 999px;

        background:
            rgba(255,255,255,.08);

        color:
            rgba(255,255,255,.76);

        font-size: .66rem;

        font-weight: 850;

        text-transform: uppercase;

        letter-spacing: .05em;
    }


    .amb-online-dot {
        width: 7px;
        height: 7px;

        border-radius: 50%;

        background: #4ade80;

        animation:
            ambPulse 1.4s infinite;
    }


    .amb-hero h1 {
        margin:
            0 0 7px;

        font-size:
            clamp(1.6rem, 4vw, 2.45rem);

        font-weight: 950;

        letter-spacing: -.04em;
    }


    .amb-hero h1 span {
        color: #86efac;
    }


    .amb-hero-description {
        max-width: 620px;

        margin: 0;

        color:
            rgba(255,255,255,.64);

        font-size: .83rem;

        line-height: 1.65;
    }


    .amb-hero-meta {
        display: flex;

        flex-wrap: wrap;

        gap: 7px;

        margin-top: 15px;
    }


    .amb-chip {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding:
            6px 10px;

        border-radius: 999px;

        border:
            1px solid
            rgba(255,255,255,.11);

        background:
            rgba(255,255,255,.08);

        color:
            rgba(255,255,255,.78);

        font-size: .61rem;

        font-weight: 750;
    }


    .amb-hero-right {
        display: flex;

        flex-direction: column;

        align-items: flex-end;

        gap: 11px;
    }


    .amb-clock {
        color:
            rgba(255,255,255,.50);

        text-align: right;

        font-size: .62rem;
    }


    .amb-clock strong {
        display: block;

        color: white;

        font-size: 1.5rem;

        font-weight: 900;
    }


    .amb-hero-actions {
        display: flex;

        gap: 7px;

        flex-wrap: wrap;

        justify-content: flex-end;
    }


    .amb-hero-btn {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        min-height: 39px;

        padding:
            9px 14px;

        border:
            1px solid
            rgba(255,255,255,.14);

        border-radius: 11px;

        color: white;

        background:
            rgba(255,255,255,.09);

        text-decoration: none;

        font-size: .62rem;

        font-weight: 850;

        transition:
            var(--amb-transition);
    }


    .amb-hero-btn:hover {
        color: white;

        background:
            rgba(255,255,255,.17);

        transform:
            translateY(-2px);
    }


    /*
    |--------------------------------------------------------------------------
    | SERVICE
    |--------------------------------------------------------------------------
    */

    .service-panel {
        position: relative;

        overflow: hidden;

        display: grid;

        grid-template-columns:
            minmax(0, 1.2fr)
            minmax(280px, .8fr);

        gap: 0;

        margin-bottom: 20px;

        border:
            1px solid
            var(--amb-border);

        border-radius:
            var(--amb-radius);

        background:
            var(--amb-white);

        box-shadow:
            var(--amb-shadow);
    }


    .service-main {
        padding: 22px;
    }


    .service-side {
        padding: 22px;

        border-left:
            1px solid
            var(--amb-border);

        background:
            var(--amb-slate-50);
    }


    .section-eyebrow {
        display: flex;

        align-items: center;

        gap: 7px;

        margin-bottom: 7px;

        color:
            var(--amb-slate-400);

        font-size: .57rem;

        font-weight: 900;

        text-transform: uppercase;

        letter-spacing: .07em;
    }


    .section-title {
        display: flex;

        align-items: center;

        gap: 10px;

        color:
            var(--amb-slate-900);

        font-size: .98rem;

        font-weight: 900;
    }


    .service-state {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        margin-top: 8px;

        padding:
            6px 10px;

        border-radius: 999px;

        font-size: .58rem;

        font-weight: 900;
    }


    .service-state.active {
        color:
            var(--amb-green);

        background:
            var(--amb-green-soft);
    }


    .service-state.inactive {
        color:
            var(--amb-red);

        background:
            var(--amb-red-soft);
    }


    .service-state span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            currentColor;
    }


    .service-state.active span {
        animation:
            ambPulse
            1.4s infinite;
    }


    .service-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 10px;

        margin-top: 18px;
    }


    .service-info {
        padding: 13px;

        border:
            1px solid
            var(--amb-border);

        border-radius: 13px;

        background:
            var(--amb-white);
    }


    .service-info-label {
        display: block;

        margin-bottom: 5px;

        color:
            var(--amb-slate-400);

        font-size: .52rem;

        font-weight: 850;

        text-transform: uppercase;

        letter-spacing: .04em;
    }


    .service-info-value {
        color:
            var(--amb-slate-900);

        font-size: .7rem;

        font-weight: 900;
    }


    .service-info-description {
        display: block;

        margin-top: 3px;

        color:
            var(--amb-slate-400);

        font-size: .49rem;
    }


    .ambulance-visual {
        display: flex;

        align-items: center;

        gap: 14px;

        margin-bottom: 15px;
    }


    .ambulance-icon-large {
        width: 55px;
        height: 55px;

        display: grid;

        place-items: center;

        flex-shrink: 0;

        border-radius: 16px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #059669,
                #047857
            );

        box-shadow:
            0 10px 25px
            rgba(5,150,105,.22);

        font-size: 1.35rem;
    }


    .ambulance-visual strong {
        display: block;

        color:
            var(--amb-slate-900);

        font-size: .85rem;
    }


    .ambulance-visual span {
        display: block;

        margin-top: 3px;

        color:
            var(--amb-slate-500);

        font-size: .58rem;
    }


    .service-link {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 6px;

        width: 100%;

        padding:
            9px 12px;

        border:
            1px solid
            #bbf7d0;

        border-radius: 11px;

        color:
            var(--amb-green);

        background:
            var(--amb-green-soft);

        text-decoration: none;

        font-size: .58rem;

        font-weight: 900;

        transition:
            var(--amb-transition);
    }


    .service-link:hover {
        color: white;

        border-color:
            var(--amb-green);

        background:
            var(--amb-green);
    }


    /*
    |--------------------------------------------------------------------------
    | KPI
    |--------------------------------------------------------------------------
    */

    .amb-kpi-grid {
        display: grid;

        grid-template-columns:
            repeat(5, 1fr);

        gap: 12px;

        margin-bottom: 20px;
    }


    .amb-kpi {
        position: relative;

        overflow: hidden;

        min-height: 132px;

        padding: 17px;

        border:
            1px solid
            var(--amb-border);

        border-radius:
            18px;

        background:
            var(--amb-white);

        box-shadow:
            0 5px 18px
            rgba(15,23,42,.045);

        transition:
            var(--amb-transition);
    }


    .amb-kpi:hover {
        transform:
            translateY(-3px);

        box-shadow:
            var(--amb-shadow);
    }


    .amb-kpi-icon {
        width: 36px;
        height: 36px;

        display: grid;

        place-items: center;

        margin-bottom: 13px;

        border-radius: 10px;

        font-size: .78rem;
    }


    .amb-kpi-icon.purple {
        color:
            var(--amb-purple);

        background:
            var(--amb-purple-soft);
    }


    .amb-kpi-icon.red {
        color:
            var(--amb-red);

        background:
            var(--amb-red-soft);
    }


    .amb-kpi-icon.green {
        color:
            var(--amb-green);

        background:
            var(--amb-green-soft);
    }


    .amb-kpi-icon.orange {
        color:
            var(--amb-orange);

        background:
            var(--amb-orange-soft);
    }


    .amb-kpi-icon.blue {
        color:
            var(--amb-blue);

        background:
            var(--amb-blue-soft);
    }


    .amb-kpi-value {
        color:
            var(--amb-slate-950);

        font-size: 1.7rem;

        line-height: 1;

        font-weight: 950;

        letter-spacing: -.04em;
    }


    .amb-kpi-label {
        margin-top: 6px;

        color:
            var(--amb-slate-600);

        font-size: .6rem;

        font-weight: 850;
    }


    .amb-kpi-caption {
        margin-top: 3px;

        color:
            var(--amb-slate-400);

        font-size: .49rem;
    }


    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    .amb-card {
        overflow: hidden;

        border:
            1px solid
            var(--amb-border);

        border-radius:
            var(--amb-radius);

        background:
            var(--amb-white);

        box-shadow:
            var(--amb-shadow);
    }


    .amb-card-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        min-height: 58px;

        padding:
            14px 17px;

        border-bottom:
            1px solid
            var(--amb-border);
    }


    .amb-card-title {
        display: flex;

        align-items: center;

        gap: 9px;

        color:
            var(--amb-slate-800);

        font-size: .76rem;

        font-weight: 900;
    }


    .amb-card-icon {
        width: 31px;
        height: 31px;

        display: grid;

        place-items: center;

        border-radius: 9px;

        color:
            var(--amb-red);

        background:
            var(--amb-red-soft);

        font-size: .7rem;
    }


    .amb-card-subtitle {
        margin-top: 2px;

        color:
            var(--amb-slate-400);

        font-size: .52rem;
    }


    .amb-card-body {
        padding: 18px;
    }


    /*
    |--------------------------------------------------------------------------
    | INTERVENTION ACTIVE
    |--------------------------------------------------------------------------
    */

    .active-mission {
        margin-bottom: 20px;
    }


    .mission-header {
        position: relative;

        overflow: hidden;

        padding:
            22px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #7f1d1d,
                #dc2626
            );
    }


    .mission-header::after {
        content: '';

        position: absolute;

        width: 230px;
        height: 230px;

        right: -80px;
        top: -120px;

        border-radius: 50%;

        background:
            rgba(255,255,255,.08);
    }


    .mission-header-content {
        position: relative;

        z-index: 2;

        display: flex;

        justify-content: space-between;
        align-items: center;

        gap: 18px;

        flex-wrap: wrap;
    }


    .mission-live {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 8px;

        font-size: .56rem;

        font-weight: 900;

        text-transform: uppercase;

        letter-spacing: .06em;
    }


    .mission-live span {
        width: 7px;
        height: 7px;

        border-radius: 50%;

        background: #fde047;

        animation:
            ambPulse
            1.2s infinite;
    }


    .mission-header h3 {
        margin: 0;

        font-size: 1.18rem;

        font-weight: 950;
    }


    .mission-reference {
        margin-top: 4px;

        color:
            rgba(255,255,255,.65);

        font-size: .62rem;
    }


    .mission-status-big {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding:
            8px 12px;

        border:
            1px solid
            rgba(255,255,255,.18);

        border-radius: 999px;

        background:
            rgba(255,255,255,.10);

        font-size: .58rem;

        font-weight: 900;
    }


    .mission-layout {
        display: grid;

        grid-template-columns:
            minmax(0, 1.15fr)
            minmax(300px, .85fr);
    }


    .mission-info {
        padding: 20px;

        border-right:
            1px solid
            var(--amb-border);
    }


    .mission-map-area {
        min-height: 100%;
    }


    #ambulancier-active-map {
        width: 100%;

        height: 100%;

        min-height: 385px;
    }


    .mission-data-grid {
        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 10px;

        margin-bottom: 18px;
    }


    .mission-data {
        padding: 13px;

        border:
            1px solid
            var(--amb-border);

        border-radius: 13px;

        background:
            var(--amb-slate-50);
    }


    .mission-data-label {
        display: block;

        margin-bottom: 5px;

        color:
            var(--amb-slate-400);

        font-size: .50rem;

        font-weight: 900;

        text-transform: uppercase;

        letter-spacing: .04em;
    }


    .mission-data-value {
        color:
            var(--amb-slate-900);

        font-size: .69rem;

        font-weight: 850;
    }


    .mission-description {
        padding: 14px;

        margin-bottom: 18px;

        border-left:
            3px solid
            var(--amb-red);

        border-radius:
            0 11px 11px 0;

        background:
            var(--amb-red-soft);

        color:
            var(--amb-slate-600);

        font-size: .61rem;

        line-height: 1.65;
    }


    /*
    |--------------------------------------------------------------------------
    | TIMELINE
    |--------------------------------------------------------------------------
    */

    .mission-timeline {
        display: grid;

        grid-template-columns:
            repeat(7, 1fr);

        gap: 0;

        margin:
            20px 0;
    }


    .timeline-step {
        position: relative;

        text-align: center;
    }


    .timeline-step::before {
        content: '';

        position: absolute;

        top: 17px;
        left: -50%;

        width: 100%;

        height: 2px;

        background:
            var(--amb-slate-200);
    }


    .timeline-step:first-child::before {
        display: none;
    }


    .timeline-step.done::before,
    .timeline-step.current::before {
        background:
            var(--amb-green);
    }


    .timeline-circle {
        position: relative;

        z-index: 2;

        width: 34px;
        height: 34px;

        display: grid;

        place-items: center;

        margin: 0 auto;

        border:
            2px solid
            var(--amb-slate-200);

        border-radius: 50%;

        color:
            var(--amb-slate-400);

        background: white;

        font-size: .65rem;
    }


    .timeline-step.done .timeline-circle {
        border-color:
            var(--amb-green);

        color: white;

        background:
            var(--amb-green);
    }


    .timeline-step.current .timeline-circle {
        border-color:
            var(--amb-red);

        color: white;

        background:
            var(--amb-red);

        box-shadow:
            0 0 0 5px
            rgba(220,38,38,.10);
    }


    .timeline-label {
        display: block;

        margin-top: 7px;

        color:
            var(--amb-slate-400);

        font-size: .45rem;

        font-weight: 800;
    }


    .timeline-step.done .timeline-label,
    .timeline-step.current .timeline-label {
        color:
            var(--amb-slate-700);
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIONS INTERVENTION
    |--------------------------------------------------------------------------
    */

    .mission-actions {
        display: flex;

        flex-wrap: wrap;

        gap: 8px;

        padding-top: 17px;

        border-top:
            1px solid
            var(--amb-border);
    }


    .mission-action {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        min-height: 38px;

        padding:
            9px 14px;

        border: 0;

        border-radius: 11px;

        font-size: .57rem;

        font-weight: 900;

        cursor: pointer;

        transition:
            var(--amb-transition);
    }


    .mission-action:hover {
        transform:
            translateY(-2px);
    }


    .mission-action.success {
        color: white;

        background:
            var(--amb-green);
    }


    .mission-action.primary {
        color: white;

        background:
            var(--amb-blue);
    }


    .mission-action.info {
        color: white;

        background:
            var(--amb-cyan);
    }


    .mission-action.danger {
        color: white;

        background:
            var(--amb-red);
    }


    .mission-action.outline-danger {
        color:
            var(--amb-red);

        border:
            1px solid
            #fecaca;

        background:
            var(--amb-red-soft);
    }


    .mission-action.outline-success {
        color:
            var(--amb-green);

        border:
            1px solid
            #bbf7d0;

        background:
            var(--amb-green-soft);
    }


    .mission-action.view {
        color:
            var(--amb-slate-700);

        border:
            1px solid
            var(--amb-border);

        background:
            var(--amb-slate-50);

        text-decoration: none;
    }


    .mission-action:disabled {
        opacity: .55;

        cursor: wait;

        transform: none;
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY MISSION
    |--------------------------------------------------------------------------
    */

    .no-active-mission {
        padding:
            43px 20px;

        text-align: center;
    }


    .no-mission-icon {
        position: relative;

        width: 70px;
        height: 70px;

        display: grid;

        place-items: center;

        margin:
            0 auto 14px;

        border-radius: 50%;

        color:
            var(--amb-green);

        background:
            var(--amb-green-soft);

        font-size: 1.45rem;
    }


    .no-mission-icon::before,
    .no-mission-icon::after {
        content: '';

        position: absolute;

        inset: -8px;

        border:
            1px solid
            rgba(5,150,105,.20);

        border-radius: 50%;

        animation:
            ambRadar
            2s infinite;
    }


    .no-mission-icon::after {
        animation-delay: 1s;
    }


    .no-active-mission strong {
        display: block;

        color:
            var(--amb-slate-900);

        font-size: .82rem;
    }


    .no-active-mission span {
        display: block;

        max-width: 460px;

        margin:
            5px auto 0;

        color:
            var(--amb-slate-500);

        font-size: .59rem;

        line-height: 1.6;
    }


    /*
    |--------------------------------------------------------------------------
    | GRAPHIQUES
    |--------------------------------------------------------------------------
    */

    .amb-chart-grid {
        display: grid;

        grid-template-columns:
            1.15fr .85fr;

        gap: 16px;

        margin-bottom: 20px;
    }


    .chart-container {
        position: relative;

        height: 270px;
    }


    .period-selector {
        display: flex;

        gap: 5px;
    }


    .period-selector button {
        padding:
            5px 8px;

        border:
            1px solid
            var(--amb-slate-200);

        border-radius: 8px;

        color:
            var(--amb-slate-500);

        background: white;

        font-size: .5rem;

        font-weight: 850;

        cursor: pointer;
    }


    .period-selector button.active,
    .period-selector button:hover {
        color: white;

        border-color:
            var(--amb-red);

        background:
            var(--amb-red);
    }


    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    .amb-table-scroll {
        overflow-x: auto;
    }


    .amb-table {
        width: 100%;

        border-collapse: collapse;

        margin: 0;
    }


    .amb-table th {
        padding:
            10px 13px;

        border-bottom:
            1px solid
            var(--amb-border);

        background:
            var(--amb-slate-50);

        color:
            var(--amb-slate-400);

        font-size: .5rem;

        font-weight: 900;

        text-transform: uppercase;

        letter-spacing: .055em;

        white-space: nowrap;
    }


    .amb-table td {
        padding:
            12px 13px;

        border-bottom:
            1px solid
            var(--amb-slate-100);

        color:
            var(--amb-slate-600);

        font-size: .59rem;

        vertical-align: middle;
    }


    .amb-table tbody tr:hover {
        background:
            #fafcff;
    }


    .amb-table tbody tr:last-child td {
        border-bottom: 0;
    }


    .table-main {
        color:
            var(--amb-slate-900);

        font-weight: 850;
    }


    .table-sub {
        display: block;

        margin-top: 2px;

        color:
            var(--amb-slate-400);

        font-size: .49rem;
    }


    /*
    |--------------------------------------------------------------------------
    | BADGES STATUT
    |--------------------------------------------------------------------------
    */

    .status-pill {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding:
            5px 8px;

        border-radius: 999px;

        font-size: .49rem;

        font-weight: 900;

        white-space: nowrap;
    }


    .status-pill::before {
        content: '';

        width: 5px;
        height: 5px;

        border-radius: 50%;

        background:
            currentColor;
    }


    .status-affectee {
        color: #92400e;
        background: #fef3c7;
    }


    .status-acceptee {
        color: #1e40af;
        background: #dbeafe;
    }


    .status-en-route {
        color: #4338ca;
        background: #eef2ff;
    }


    .status-sur-place {
        color: #047857;
        background: #ecfdf5;
    }


    .status-prise-en-charge {
        color: #0f766e;
        background: #f0fdfa;
    }


    .status-en-transport {
        color: #6d28d9;
        background: #f5f3ff;
    }


    .status-terminee {
        color: #475569;
        background: #f1f5f9;
    }


    .status-refusee,
    .status-annulee {
        color: #991b1b;
        background: #fef2f2;
    }


    .urgency {
        display: inline-flex;

        padding:
            5px 8px;

        border-radius: 999px;

        font-size: .49rem;

        font-weight: 900;
    }


    .urgency.normale {
        color: #475569;
        background: #f1f5f9;
    }


    .urgency.elevee {
        color: #92400e;
        background: #fef3c7;
    }


    .urgency.critique {
        color: #991b1b;
        background: #fee2e2;
    }


    /*
    |--------------------------------------------------------------------------
    | FOOTER SYNC
    |--------------------------------------------------------------------------
    */

    .amb-sync {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 10px;

        margin-top: 12px;

        color:
            var(--amb-slate-400);

        font-size: .50rem;
    }


    .amb-sync-state {
        display: flex;

        align-items: center;

        gap: 6px;
    }


    .amb-sync-state span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            var(--amb-green);

        animation:
            ambPulse
            1.5s infinite;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1200px) {
        .amb-kpi-grid {
            grid-template-columns:
                repeat(3, 1fr);
        }
    }


    @media (max-width: 1000px) {
        .service-panel,
        .mission-layout,
        .amb-chart-grid {
            grid-template-columns: 1fr;
        }

        .service-side {
            border-left: 0;

            border-top:
                1px solid
                var(--amb-border);
        }

        .mission-info {
            border-right: 0;

            border-bottom:
                1px solid
                var(--amb-border);
        }

        #ambulancier-active-map {
            min-height: 330px;
        }
    }


    @media (max-width: 800px) {
        .amb-kpi-grid {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .service-grid {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .mission-timeline {
            grid-template-columns:
                repeat(4, 1fr);

            row-gap: 18px;
        }

        .timeline-step::before {
            display: none;
        }
    }


    @media (max-width: 650px) {
        .amb-hero-right {
            width: 100%;

            align-items: stretch;
        }

        .amb-clock {
            text-align: left;
        }

        .amb-hero-actions {
            justify-content: stretch;
        }

        .amb-hero-btn {
            flex: 1;
        }

        .mission-data-grid,
        .service-grid {
            grid-template-columns: 1fr;
        }

        .mission-actions .mission-action {
            flex: 1 1 calc(50% - 8px);
        }
    }


    @media (max-width: 500px) {
        .amb-kpi-grid {
            gap: 8px;
        }

        .amb-kpi {
            min-height: 120px;

            padding: 14px;
        }

        .amb-kpi-value {
            font-size: 1.45rem;
        }

        .mission-timeline {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .mission-actions .mission-action {
            flex-basis: 100%;
        }

        .amb-hero {
            border-radius: 20px;
        }

        .amb-card {
            border-radius: 16px;
        }
    }
</style>


<div class="ambulancier-dashboard-v2">


    {{-- =========================================================
         HERO
    ========================================================== --}}

    <section class="amb-hero">

        <div class="amb-hero-content">

            <div>

                <div class="amb-online-badge">

                    <span class="amb-online-dot"></span>

                    Espace opérationnel ambulancier

                </div>


                <h1>

                    Bonjour,
                    <span>{{ $user->name }}</span>

                </h1>


                <p class="amb-hero-description">

                    Consultez votre service, votre ambulance,
                    vos missions et suivez chaque intervention
                    en temps réel depuis votre cockpit opérationnel.

                </p>


                <div class="amb-hero-meta">

                    <span class="amb-chip">

                        <i class="bi bi-person-badge-fill"></i>

                        Ambulancier

                    </span>


                    <span class="amb-chip">

                        <i class="bi bi-circle-fill"></i>

                        Compte actif

                    </span>


                    <span
                        class="amb-chip"
                        id="hero-service-chip"
                    >

                        <i class="bi bi-truck"></i>

                        {{ $serviceActif
                            ? 'Service actif'
                            : 'Hors service'
                        }}

                    </span>

                </div>

            </div>


            <div class="amb-hero-right">

                <div class="amb-clock">

                    <strong id="ambulancier-clock">
                        {{ now()->format('H:i') }}
                    </strong>

                    {{ now()->translatedFormat('d F Y') }}

                </div>


                <div class="amb-hero-actions">

                    <a
                        href="{{ route('interventions.index') }}"
                        class="amb-hero-btn"
                    >
                        <i class="bi bi-activity"></i>

                        Mes interventions
                    </a>


                    <button
                        type="button"
                        class="amb-hero-btn"
                        id="refresh-ambulancier-dashboard"
                    >
                        <i class="bi bi-arrow-repeat"></i>

                        Actualiser
                    </button>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         SERVICE ACTIF / AMBULANCE
    ========================================================== --}}

    <section class="service-panel">

        <div class="service-main">

            <div class="section-eyebrow">

                <i class="bi bi-shield-check"></i>

                Situation de service

            </div>


            <div class="section-title">

                <i class="bi bi-person-workspace"></i>

                Mon service actuel

            </div>


            <div
                id="service-status-badge"
                class="
                    service-state
                    {{ $serviceActif ? 'active' : 'inactive' }}
                "
            >

                <span></span>

                {{ $serviceActif
                    ? 'Service actif'
                    : 'Aucun service actif'
                }}

            </div>


            @if($affectationActive)

                <div class="service-grid">

                    <div class="service-info">

                        <span class="service-info-label">
                            Début du service
                        </span>

                        <span class="service-info-value">

                            {{ $serviceStartedAt
                                ? $serviceStartedAt->format('d/m/Y H:i')
                                : '—'
                            }}

                        </span>

                    </div>


                    <div class="service-info">

                        <span class="service-info-label">
                            Ambulance
                        </span>

                        <span class="service-info-value">

                            {{ $ambulanceService?->immatriculation
                                ?: '—'
                            }}

                        </span>

                    </div>


                    <div class="service-info">

                        <span class="service-info-label">
                            Disponibilité
                        </span>

                        <span class="service-info-value">

                            {{ match(
                                $ambulanceService?->statut_disponibilite
                            ) {
                                'disponible' =>
                                    'Disponible',

                                'en_intervention' =>
                                    'En intervention',

                                'indisponible' =>
                                    'Indisponible',

                                default =>
                                    '—',
                            } }}

                        </span>

                    </div>


                    <div class="service-info">

                        <span class="service-info-label">
                            État technique
                        </span>

                        <span class="service-info-value">

                            {{ match(
                                $ambulanceService?->statut_technique
                            ) {
                                'operationnelle' =>
                                    'Opérationnelle',

                                'maintenance' =>
                                    'Maintenance',

                                'hors_service' =>
                                    'Hors service',

                                default =>
                                    '—',
                            } }}

                        </span>

                    </div>


                    <div class="service-info">

                        <span class="service-info-label">
                            Position GPS
                        </span>

                        <span class="service-info-value">

                            @if(
                                $ambulanceService?->latitude !== null
                                &&
                                $ambulanceService?->longitude !== null
                            )

                                Disponible

                            @else

                                Non disponible

                            @endif

                        </span>

                    </div>


                    <div class="service-info">

                        <span class="service-info-label">
                            Dernière position
                        </span>

                        <span class="service-info-value">

                            {{ $ambulanceService?->position_updated_at
                                ?->diffForHumans()
                                ?? 'Non renseignée'
                            }}

                        </span>

                    </div>

                </div>

            @else

                <div
                    class="alert alert-light border mt-3 mb-0"
                >

                    <i
                        class="
                            bi
                            bi-info-circle-fill
                            text-primary
                            me-2
                        "
                    ></i>

                    Vous n'avez actuellement aucune
                    affectation de service active.

                </div>

            @endif

        </div>


        <aside class="service-side">

            @if($ambulanceService)

                <div class="ambulance-visual">

                    <div class="ambulance-icon-large">

                        <i class="bi bi-truck"></i>

                    </div>

                    <div>

                        <strong id="service-ambulance-name">

                            {{ $ambulanceService->immatriculation }}

                        </strong>

                        <span>

                            {{ trim(
                                ($ambulanceService->marque ?? '')
                                .' '
                                .($ambulanceService->modele ?? '')
                            ) ?: 'Ambulance de service' }}

                        </span>

                    </div>

                </div>


                <a
                    href="{{ route(
                        'ambulances.show',
                        $ambulanceService->id
                    ) }}"
                    class="service-link"
                >
                    <i class="bi bi-eye-fill"></i>

                    Voir mon ambulance
                </a>

            @else

                <div class="ambulance-visual">

                    <div
                        class="ambulance-icon-large"
                        style="
                            background:
                                linear-gradient(
                                    135deg,
                                    #64748b,
                                    #475569
                                );
                        "
                    >

                        <i class="bi bi-truck"></i>

                    </div>

                    <div>

                        <strong>
                            Aucune ambulance
                        </strong>

                        <span>
                            Aucune ressource de service active
                        </span>

                    </div>

                </div>

            @endif

        </aside>

    </section>


    {{-- =========================================================
         KPI PERSONNELS
    ========================================================== --}}

    <section class="amb-kpi-grid">

        <article class="amb-kpi">

            <div class="amb-kpi-icon purple">

                <i class="bi bi-clipboard2-pulse-fill"></i>

            </div>

            <div
                class="amb-kpi-value"
                id="kpi-total"
            >
                {{ $totalInterventions }}
            </div>

            <div class="amb-kpi-label">
                Interventions
            </div>

            <div class="amb-kpi-caption">
                Total de vos missions
            </div>

        </article>


        <article class="amb-kpi">

            <div class="amb-kpi-icon red">

                <i class="bi bi-activity"></i>

            </div>

            <div
                class="amb-kpi-value"
                id="kpi-active"
            >
                {{ $activeInterventions }}
            </div>

            <div class="amb-kpi-label">
                Actives
            </div>

            <div class="amb-kpi-caption">
                Missions actuellement ouvertes
            </div>

        </article>


        <article class="amb-kpi">

            <div class="amb-kpi-icon green">

                <i class="bi bi-check-circle-fill"></i>

            </div>

            <div
                class="amb-kpi-value"
                id="kpi-completed"
            >
                {{ $completedInterventions }}
            </div>

            <div class="amb-kpi-label">
                Terminées
            </div>

            <div class="amb-kpi-caption">
                Interventions clôturées
            </div>

        </article>


        <article class="amb-kpi">

            <div class="amb-kpi-icon orange">

                <i class="bi bi-x-circle-fill"></i>

            </div>

            <div
                class="amb-kpi-value"
                id="kpi-refused"
            >
                {{ $refusedInterventions }}
            </div>

            <div class="amb-kpi-label">
                Refusées
            </div>

            <div class="amb-kpi-caption">
                Missions refusées
            </div>

        </article>


        <article class="amb-kpi">

            <div class="amb-kpi-icon blue">

                <i class="bi bi-clock-fill"></i>

            </div>

            <div
                class="amb-kpi-value"
                id="kpi-average"
            >

                {{ $averageDuration !== null
                    ? number_format(
                        (float) $averageDuration,
                        1,
                        ',',
                        ' '
                    )
                    : '—'
                }}

            </div>

            <div class="amb-kpi-label">
                Durée moyenne
            </div>

            <div class="amb-kpi-caption">
                Minutes par intervention terminée
            </div>

        </article>

    </section>


    {{-- =========================================================
         INTERVENTION ACTIVE
    ========================================================== --}}

    <section
        class="
            amb-card
            active-mission
        "
        id="active-mission-section"
    >

        @if($currentIntervention)

            <div class="mission-header">

                <div class="mission-header-content">

                    <div>

                        <div class="mission-live">

                            <span></span>

                            Intervention active

                        </div>


                        <h3>

                            {{ $currentAlert?->reference
                                ?: 'Intervention #'.$currentIntervention->id
                            }}

                        </h3>


                        <div class="mission-reference">

                            Intervention
                            #{{ $currentIntervention->id }}

                            @if($currentIntervention->affectee_at)

                                · Affectée
                                {{ \Illuminate\Support\Carbon::parse(
                                    $currentIntervention->affectee_at
                                )->diffForHumans() }}

                            @endif

                        </div>

                    </div>


                    <div class="mission-status-big">

                        <i
                            class="
                                bi
                                {{ $currentMeta['icon'] }}
                            "
                        ></i>

                        {{ $currentMeta['label'] }}

                    </div>

                </div>

            </div>


            <div class="mission-layout">

                <div class="mission-info">

                    <div class="mission-data-grid">

                        <div class="mission-data">

                            <span class="mission-data-label">
                                Localisation
                            </span>

                            <span class="mission-data-value">

                                {{ $currentAlert?->localisation
                                    ?: 'Non renseignée'
                                }}

                            </span>

                        </div>


                        <div class="mission-data">

                            <span class="mission-data-label">
                                Niveau d'urgence
                            </span>

                            <span class="mission-data-value">

                                <span
                                    class="
                                        urgency
                                        {{
                                            in_array(
                                                $currentUrgency,
                                                [
                                                    'normale',
                                                    'elevee',
                                                    'critique',
                                                ],
                                                true
                                            )
                                                ? $currentUrgency
                                                : 'normale'
                                        }}
                                    "
                                >

                                    {{ match($currentUrgency) {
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


                        <div class="mission-data">

                            <span class="mission-data-label">
                                Ambulance
                            </span>

                            <span class="mission-data-value">

                                {{ $currentAmbulance?->immatriculation
                                    ?: 'Non renseignée'
                                }}

                            </span>

                        </div>


                        <div class="mission-data">

                            <span class="mission-data-label">
                                État
                            </span>

                            <span class="mission-data-value">

                                {{ $currentMeta['description'] }}

                            </span>

                        </div>

                    </div>


                    @if($currentAlert?->description_etat)

                        <div class="mission-description">

                            <strong>
                                <i class="bi bi-file-medical-fill me-1"></i>
                                Situation signalée
                            </strong>

                            <br>

                            {{ $currentAlert->description_etat }}

                        </div>

                    @endif


                    {{-- TIMELINE --}}

                    <div class="mission-timeline">

                        @foreach($workflow as $status => $step)

                            @php
                                $stepState = '';

                                if ($currentStep > $step['order']) {
                                    $stepState = 'done';
                                } elseif (
                                    $currentStep === $step['order']
                                ) {
                                    $stepState = 'current';
                                }
                            @endphp

                            <div
                                class="
                                    timeline-step
                                    {{ $stepState }}
                                "
                            >

                                <div class="timeline-circle">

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


                                <span class="timeline-label">

                                    {{ $step['label'] }}

                                </span>

                            </div>

                        @endforeach

                    </div>


                    {{-- ACTIONS --}}

                    <div class="mission-actions">

                        <a
                            href="{{ route(
                                'alertes.show',
                                $currentAlert?->id
                            ) }}"
                            class="mission-action view"
                        >

                            <i class="bi bi-eye-fill"></i>

                            Voir l'alerte

                        </a>


                        @switch($currentIntervention->statut)

                            @case('affectee')

                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        success
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="accepter"
                                >

                                    <i class="bi bi-check-lg"></i>

                                    Accepter

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        danger
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="refuser"
                                >

                                    <i class="bi bi-x-lg"></i>

                                    Refuser

                                </button>

                                @break


                            @case('acceptee')

                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        primary
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="demarrer"
                                >

                                    <i class="bi bi-play-fill"></i>

                                    Démarrer

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        outline-danger
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="annuler"
                                >

                                    <i class="bi bi-slash-circle"></i>

                                    Annuler

                                </button>

                                @break


                            @case('en_route')

                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        info
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="arriver"
                                >

                                    <i class="bi bi-geo-alt-fill"></i>

                                    Arrivée sur place

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        outline-danger
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="annuler"
                                >

                                    <i class="bi bi-slash-circle"></i>

                                    Annuler

                                </button>

                                @break


                            @case('sur_place')

                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        success
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="prise-en-charge"
                                >

                                    <i class="bi bi-person-check-fill"></i>

                                    Prendre en charge

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        outline-success
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="terminer"
                                >

                                    <i class="bi bi-check2-all"></i>

                                    Terminer sur place

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        outline-danger
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="annuler"
                                >

                                    <i class="bi bi-slash-circle"></i>

                                    Annuler

                                </button>

                                @break


                            @case('prise_en_charge')

                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        primary
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="transport"
                                >

                                    <i class="bi bi-truck"></i>

                                    Commencer le transport

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        success
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="terminer"
                                >

                                    <i class="bi bi-check2-all"></i>

                                    Terminer

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        outline-danger
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="annuler"
                                >

                                    <i class="bi bi-slash-circle"></i>

                                    Annuler

                                </button>

                                @break


                            @case('en_transport')

                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        success
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="terminer"
                                >

                                    <i class="bi bi-check2-all"></i>

                                    Terminer l'intervention

                                </button>


                                <button
                                    type="button"
                                    class="
                                        mission-action
                                        outline-danger
                                        intervention-command
                                    "
                                    data-id="{{ $currentIntervention->id }}"
                                    data-action="annuler"
                                >

                                    <i class="bi bi-slash-circle"></i>

                                    Annuler

                                </button>

                                @break

                        @endswitch

                    </div>

                </div>


                {{-- CARTE --}}

                <div class="mission-map-area">

                    @if($hasAlertGps)

                        <div id="ambulancier-active-map"></div>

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
                                min-height: 320px;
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
                                    Position indisponible
                                </h6>

                                <small class="text-muted">

                                    Cette alerte ne possède pas
                                    de coordonnées GPS exploitables.

                                </small>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        @else

            <div class="no-active-mission">

                <div class="no-mission-icon">

                    <i class="bi bi-shield-check"></i>

                </div>

                <strong>
                    Aucune intervention active
                </strong>

                <span>

                    Vous serez averti automatiquement lorsqu'une
                    nouvelle intervention vous sera affectée.
                    Gardez votre session ouverte pendant votre service.

                </span>

            </div>

        @endif

    </section>


    {{-- =========================================================
         GRAPHIQUES
    ========================================================== --}}

    <section class="amb-chart-grid">

        <div class="amb-card">

            <header class="amb-card-header">

                <div>

                    <div class="amb-card-title">

                        <span class="amb-card-icon">

                            <i class="bi bi-graph-up-arrow"></i>

                        </span>

                        Évolution de mes interventions

                    </div>

                    <div class="amb-card-subtitle">

                        Missions affectées par jour

                    </div>

                </div>


                <div class="period-selector">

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


            <div class="amb-card-body">

                <div class="chart-container">

                    <canvas id="ambulancier-evolution-chart"></canvas>

                </div>

            </div>

        </div>


        <div class="amb-card">

            <header class="amb-card-header">

                <div>

                    <div class="amb-card-title">

                        <span class="amb-card-icon">

                            <i class="bi bi-pie-chart-fill"></i>

                        </span>

                        Répartition des missions

                    </div>

                    <div class="amb-card-subtitle">

                        Distribution par statut V2

                    </div>

                </div>

            </header>


            <div class="amb-card-body">

                <div class="chart-container">

                    <canvas id="ambulancier-status-chart"></canvas>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         HISTORIQUE RÉCENT
    ========================================================== --}}

    <section class="amb-card">

        <header class="amb-card-header">

            <div>

                <div class="amb-card-title">

                    <span class="amb-card-icon">

                        <i class="bi bi-clock-history"></i>

                    </span>

                    Mes interventions récentes

                </div>

                <div class="amb-card-subtitle">

                    Historique personnel des dernières missions

                </div>

            </div>


            <a
                href="{{ route('interventions.index') }}"
                class="
                    btn
                    btn-sm
                    btn-outline-secondary
                "
            >

                Tout voir

                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </header>


        <div class="amb-table-scroll">

            <table class="amb-table">

                <thead>

                    <tr>

                        <th>Intervention</th>
                        <th>Alerte</th>
                        <th>Ambulance</th>
                        <th>Localisation</th>
                        <th>Statut</th>
                        <th>Affectation</th>
                        <th>Fin</th>
                        <th></th>

                    </tr>

                </thead>


                <tbody>

                    @forelse(
                        $interventionsRecentes
                        as $intervention
                    )

                        @php
                            $recentAlert =
                                $intervention->alerte;

                            $recentMeta =
                                $interventionMeta[
                                    $intervention->statut
                                ]
                                ?? [
                                    'label' => ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $intervention->statut
                                        )
                                    ),
                                    'class' => 'status-affectee',
                                ];
                        @endphp

                        <tr>

                            <td>

                                <span class="table-main">

                                    #{{ $intervention->id }}

                                </span>

                            </td>


                            <td>

                                <span class="table-main">

                                    {{ $recentAlert?->reference
                                        ?: (
                                            $intervention->alerte_id
                                                ? '#'.$intervention->alerte_id
                                                : '—'
                                        )
                                    }}

                                </span>

                            </td>


                            <td>

                                {{ $intervention
                                    ->ambulance
                                    ?->immatriculation
                                    ?? '—'
                                }}

                            </td>


                            <td>

                                {{ \Illuminate\Support\Str::limit(
                                    $recentAlert?->localisation
                                        ?: 'Non renseignée',
                                    38
                                ) }}

                            </td>


                            <td>

                                <span
                                    class="
                                        status-pill
                                        {{ $recentMeta['class'] }}
                                    "
                                >

                                    {{ $recentMeta['label'] }}

                                </span>

                            </td>


                            <td>

                                @if($intervention->affectee_at)

                                    {{ \Illuminate\Support\Carbon::parse(
                                        $intervention->affectee_at
                                    )->format('d/m/Y H:i') }}

                                @else

                                    —

                                @endif

                            </td>


                            <td>

                                @if($intervention->terminee_at)

                                    {{ \Illuminate\Support\Carbon::parse(
                                        $intervention->terminee_at
                                    )->format('d/m/Y H:i') }}

                                @else

                                    —

                                @endif

                            </td>


                            <td>

                                @if($recentAlert)

                                    <a
                                        href="{{ route(
                                            'alertes.show',
                                            $recentAlert->id
                                        ) }}"
                                        class="
                                            btn
                                            btn-sm
                                            btn-outline-primary
                                        "
                                        title="Voir l'alerte"
                                    >

                                        <i class="bi bi-eye-fill"></i>

                                    </a>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="
                                    text-center
                                    text-muted
                                    py-5
                                "
                            >

                                <i
                                    class="
                                        bi
                                        bi-inbox-fill
                                    "
                                    style="
                                        display: block;
                                        font-size: 1.8rem;
                                        margin-bottom: 8px;
                                    "
                                ></i>

                                Aucune intervention enregistrée.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- =========================================================
         SYNCHRONISATION
    ========================================================== --}}

    <div class="amb-sync">

        <div class="amb-sync-state">

            <span></span>

            Synchronisation temps réel active

        </div>


        <div id="ambulancier-last-sync">

            Dernière synchronisation :
            {{ now()->format('H:i:s') }}

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
></script>


<script>
'use strict';


document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | CONFIGURATION
        |--------------------------------------------------------------------------
        */

        const dashboardConfig = {

            statsUrl:
                @json(route('dashboard.stats')),

            chartsUrl:
                @json(route('dashboard.graphiques')),

            interventionsBase:
                @json(url('/interventions')),

            initialServiceActive:
                @json($serviceActif),

            currentInterventionId:
                @json($currentIntervention?->id),

            csrfToken:
                document
                    .querySelector(
                        'meta[name="csrf-token"]'
                    )
                    ?.getAttribute(
                        'content'
                    )
                    || ''
        };


        /*
        |--------------------------------------------------------------------------
        | CHARTS
        |--------------------------------------------------------------------------
        */

        let evolutionChart =
            null;

        let statusChart =
            null;

        let selectedPeriod =
            30;


        /*
        |--------------------------------------------------------------------------
        | HORLOGE
        |--------------------------------------------------------------------------
        */

        function updateClock()
        {
            const clock =
                document.getElementById(
                    'ambulancier-clock'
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


        updateClock();


        setInterval(
            updateClock,
            1000
        );


        /*
        |--------------------------------------------------------------------------
        | HTTP GET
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

        async function loadStats()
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


            const ambulancier =
                response.data.ambulancier
                || {};


            setText(
                'kpi-total',
                ambulancier.interventions_totales
            );


            setText(
                'kpi-active',
                ambulancier.interventions_en_cours
            );


            setText(
                'kpi-completed',
                ambulancier.interventions_terminees
            );


            setText(
                'kpi-refused',
                ambulancier.interventions_refusees
            );


            const averageElement =
                document.getElementById(
                    'kpi-average'
                );


            if (averageElement) {

                const average =
                    ambulancier
                        .temps_moyen_intervention;


                averageElement.textContent =
                    average === null
                    || average === undefined
                        ? '—'
                        : Number(average)
                            .toLocaleString(
                                'fr-FR',
                                {
                                    maximumFractionDigits:
                                        1
                                }
                            );
            }


            /*
             * Si l'affectation de service a changé depuis le
             * rendu serveur, on recharge afin de récupérer
             * toute la nouvelle relation/ambulance.
             */

            const service =
                response.data.service
                || {};


            if (
                Boolean(service.actif)
                !== Boolean(
                    dashboardConfig
                        .initialServiceActive
                )
            ) {

                window.location.reload();

                return;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | GRAPHIQUES
        |--------------------------------------------------------------------------
        */

        async function loadCharts(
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


            updateEvolutionChart(
                response.data
                    .interventions_par_jour
                || []
            );


            updateStatusChart(
                response.data
                    .interventions_par_statut
                || []
            );
        }


        /*
        |--------------------------------------------------------------------------
        | ÉVOLUTION
        |--------------------------------------------------------------------------
        */

        function updateEvolutionChart(
            data
        ) {
            if (
                typeof Chart
                === 'undefined'
            ) {
                console.warn(
                    'Chart.js non chargé.'
                );

                return;
            }


            const canvas =
                document.getElementById(
                    'ambulancier-evolution-chart'
                );


            if (!canvas) {
                return;
            }


            if (evolutionChart) {
                evolutionChart.destroy();
            }


            evolutionChart =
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
                                        'Interventions',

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
                                                `${context.parsed.y} intervention(s)`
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
        | RÉPARTITION
        |--------------------------------------------------------------------------
        */

        function updateStatusChart(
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
                    'ambulancier-status-chart'
                );


            if (!canvas) {
                return;
            }


            const colors = {

                affectee:
                    '#f59e0b',

                acceptee:
                    '#3b82f6',

                en_route:
                    '#6366f1',

                sur_place:
                    '#10b981',

                prise_en_charge:
                    '#14b8a6',

                en_transport:
                    '#8b5cf6',

                terminee:
                    '#64748b',

                refusee:
                    '#ef4444',

                annulee:
                    '#991b1b'
            };


            if (statusChart) {
                statusChart.destroy();
            }


            statusChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'doughnut',

                        data: {
                            labels:
                                data.map(
                                    item =>
                                        item.label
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
                                                colors[
                                                    item.statut
                                                ]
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

                                        font: {
                                            size:
                                                9
                                        },

                                        color:
                                            '#64748b'
                                    }
                                }
                            }
                        }
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | PÉRIODE GRAPHIQUE
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.period-selector button'
            )
            .forEach(
                button => {

                    button.addEventListener(
                        'click',
                        function () {

                            document
                                .querySelectorAll(
                                    '.period-selector button'
                                )
                                .forEach(
                                    item =>
                                        item
                                            .classList
                                            .remove(
                                                'active'
                                            )
                                );


                            button.classList.add(
                                'active'
                            );


                            selectedPeriod =
                                Number.parseInt(
                                    button.dataset.period,
                                    10
                                )
                                || 30;


                            loadCharts(
                                selectedPeriod
                            );
                        }
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | CARTE DE L'INTERVENTION
        |--------------------------------------------------------------------------
        */

        @if($hasAlertGps)

            const activeLatitude =
                Number(
                    @json(
                        (float) $currentAlert->latitude
                    )
                );


            const activeLongitude =
                Number(
                    @json(
                        (float) $currentAlert->longitude
                    )
                );


            const alertReference =
                @json(
                    $currentAlert->reference
                    ?: '#'.$currentAlert->id
                );


            const alertLocation =
                @json(
                    $currentAlert->localisation
                    ?: 'Localisation non renseignée'
                );


            if (
                typeof L !== 'undefined'
                &&
                Number.isFinite(
                    activeLatitude
                )
                &&
                Number.isFinite(
                    activeLongitude
                )
            ) {

                const map =
                    L.map(
                        'ambulancier-active-map'
                    )
                    .setView(
                        [
                            activeLatitude,
                            activeLongitude
                        ],
                        16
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


                const marker =
                    L.marker(
                        [
                            activeLatitude,
                            activeLongitude
                        ]
                    )
                    .addTo(
                        map
                    );


                marker.bindPopup(
                    `
                        <strong>${escapeHtml(
                            alertReference
                        )}</strong>

                        <br>

                        ${escapeHtml(
                            alertLocation
                        )}
                    `
                );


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
        | ACTIONS INTERVENTION
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.intervention-command'
            )
            .forEach(
                button => {

                    button.addEventListener(
                        'click',
                        async function () {

                            const id =
                                Number.parseInt(
                                    button.dataset.id,
                                    10
                                );


                            const action =
                                button.dataset.action;


                            if (
                                !id
                                ||
                                !action
                            ) {
                                return;
                            }


                            let data = {};


                            /*
                             * Refus.
                             */

                            if (
                                action ===
                                'refuser'
                            ) {

                                const motif =
                                    window.prompt(
                                        'Indiquez le motif du refus :'
                                    );


                                if (
                                    motif === null
                                    ||
                                    !motif.trim()
                                ) {
                                    return;
                                }


                                data.motif =
                                    motif.trim();
                            }


                            /*
                             * Annulation.
                             */

                            if (
                                action ===
                                'annuler'
                            ) {

                                const motif =
                                    window.prompt(
                                        'Indiquez le motif de l’annulation :'
                                    );


                                if (
                                    motif === null
                                    ||
                                    !motif.trim()
                                ) {
                                    return;
                                }


                                if (
                                    !window.confirm(
                                        'Confirmer l’annulation de cette intervention ?'
                                    )
                                ) {
                                    return;
                                }


                                data.motif =
                                    motif.trim();
                            }


                            /*
                             * Transport.
                             */

                            if (
                                action ===
                                'transport'
                            ) {

                                const destination =
                                    window.prompt(
                                        'Destination du transport :'
                                    );


                                if (
                                    destination === null
                                ) {
                                    return;
                                }


                                data.destination =
                                    destination.trim()
                                    || null;
                            }


                            /*
                             * Terminer.
                             */

                            if (
                                action ===
                                'terminer'
                                &&
                                !window.confirm(
                                    'Confirmer la fin de cette intervention ?'
                                )
                            ) {
                                return;
                            }


                            await executeInterventionAction(
                                id,
                                action,
                                data,
                                button
                            );
                        }
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | EXÉCUTION ACTION
        |--------------------------------------------------------------------------
        */

        async function executeInterventionAction(
            id,
            action,
            data,
            button
        ) {
            const url =
                buildInterventionUrl(
                    id,
                    action
                );


            if (!url) {
                return;
            }


            const allButtons =
                document.querySelectorAll(
                    '.intervention-command'
                );


            allButtons.forEach(
                item => {
                    item.disabled = true;
                }
            );


            try {

                const response =
                    await fetch(
                        url,
                        {
                            method:
                                'POST',

                            credentials:
                                'same-origin',

                            headers: {
                                'Accept':
                                    'application/json',

                                'Content-Type':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest',

                                'X-CSRF-TOKEN':
                                    dashboardConfig
                                        .csrfToken
                            },

                            body:
                                JSON.stringify(
                                    data || {}
                                )
                        }
                    );


                const payload =
                    await response.json()
                        .catch(
                            () => ({})
                        );


                if (!response.ok) {

                    throw new Error(
                        payload.message
                        || 'Impossible d’effectuer cette action.'
                    );
                }


                notifySuccess(
                    payload.message
                    || 'Intervention mise à jour.'
                );


                /*
                 * Le service métier a maintenant effectué
                 * la transition complète.
                 *
                 * On recharge pour récupérer :
                 * - intervention ;
                 * - alerte ;
                 * - ambulance ;
                 * - historique ;
                 * - timeline.
                 */

                setTimeout(
                    function () {

                        window.location.reload();

                    },
                    450
                );

            } catch (error) {

                console.error(
                    error
                );


                notifyError(
                    error.message
                    || 'Impossible d’effectuer cette action.'
                );


                allButtons.forEach(
                    item => {
                        item.disabled = false;
                    }
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | URL ACTION
        |--------------------------------------------------------------------------
        */

        function buildInterventionUrl(
            id,
            action
        ) {
            const routes = {

                accepter:
                    'accepter',

                refuser:
                    'refuser',

                demarrer:
                    'demarrer',

                arriver:
                    'arriver',

                'prise-en-charge':
                    'prise-en-charge',

                transport:
                    'transport',

                terminer:
                    'terminer',

                annuler:
                    'annuler'
            };


            const segment =
                routes[action];


            if (!segment) {
                return null;
            }


            return (
                dashboardConfig
                    .interventionsBase
                + '/'
                + Number(id)
                + '/'
                + segment
            );
        }


        /*
        |--------------------------------------------------------------------------
        | RAFRAÎCHISSEMENT
        |--------------------------------------------------------------------------
        */

        async function refreshDashboard(
            includeCharts = false
        ) {
            const button =
                document.getElementById(
                    'refresh-ambulancier-dashboard'
                );


            button?.setAttribute(
                'disabled',
                'disabled'
            );


            try {

                const operations = [
                    loadStats()
                ];


                if (includeCharts) {

                    operations.push(
                        loadCharts(
                            selectedPeriod
                        )
                    );
                }


                await Promise.allSettled(
                    operations
                );


                updateLastSync();

            } finally {

                button?.removeAttribute(
                    'disabled'
                );
            }
        }


        document
            .getElementById(
                'refresh-ambulancier-dashboard'
            )
            ?.addEventListener(
                'click',
                function () {

                    refreshDashboard(
                        true
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | TEMPS RÉEL
        |--------------------------------------------------------------------------
        |
        | IMPORTANT :
        |
        | On ne crée PAS de nouvelle connexion Pusher.
        |
        | La connexion globale de l'application déclenche déjà
        | ambulance:realtime.
        |--------------------------------------------------------------------------
        */

        let realtimeReloadTimer =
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
                    realtimeReloadTimer
                );


                /*
                 * Le changement peut concerner :
                 * - une nouvelle affectation ;
                 * - un refus et redispatch ;
                 * - une transition intervention ;
                 * - la fin de mission.
                 *
                 * Un reload léger garantit une interface
                 * parfaitement synchronisée avec le backend.
                 */

                realtimeReloadTimer =
                    setTimeout(
                        function () {

                            window.location.reload();

                        },
                        1200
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

                    refreshDashboard(
                        false
                    );
                }

            },
            30000
        );


        /*
        |--------------------------------------------------------------------------
        | PREMIER CHARGEMENT
        |--------------------------------------------------------------------------
        */

        loadCharts(
            selectedPeriod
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
                    value + 'T00:00:00'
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
                    value || ''
                )
                .replaceAll(
                    '_',
                    ' '
                );


            if (!text) {
                return '';
            }


            return (
                text.charAt(0)
                    .toUpperCase()
                + text.slice(1)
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
                    'ambulancier-last-sync'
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


        /*
        |--------------------------------------------------------------------------
        | NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        function notifySuccess(
            message
        ) {
            if (
                window.NotificationSystem
                &&
                typeof window
                    .NotificationSystem
                    .success
                    === 'function'
            ) {

                window
                    .NotificationSystem
                    .success(
                        message
                    );

                return;
            }


            showFallbackToast(
                message,
                'success'
            );
        }


        function notifyError(
            message
        ) {
            if (
                window.NotificationSystem
                &&
                typeof window
                    .NotificationSystem
                    .error
                    === 'function'
            ) {

                window
                    .NotificationSystem
                    .error(
                        message
                    );

                return;
            }


            showFallbackToast(
                message,
                'danger'
            );
        }


        function showFallbackToast(
            message,
            type
        ) {
            const containerId =
                'ambulancier-toast-container';


            let container =
                document.getElementById(
                    containerId
                );


            if (!container) {

                container =
                    document.createElement(
                        'div'
                    );


                container.id =
                    containerId;


                container.className =
                    'position-fixed bottom-0 end-0 p-3';


                container.style.zIndex =
                    '9999';


                document.body.appendChild(
                    container
                );
            }


            const toastElement =
                document.createElement(
                    'div'
                );


            toastElement.className =
                `
                    toast
                    align-items-center
                    text-white
                    border-0
                    mb-2
                    ${
                        type === 'success'
                            ? 'bg-success'
                            : 'bg-danger'
                    }
                `;


            toastElement.innerHTML =
                `
                    <div class="d-flex">

                        <div class="toast-body">

                            ${escapeHtml(
                                message
                            )}

                        </div>

                        <button
                            type="button"
                            class="
                                btn-close
                                btn-close-white
                                me-2
                                m-auto
                            "
                            data-bs-dismiss="toast"
                        ></button>

                    </div>
                `;


            container.prepend(
                toastElement
            );


            if (
                typeof bootstrap
                !== 'undefined'
                &&
                bootstrap.Toast
            ) {

                const toast =
                    new bootstrap.Toast(
                        toastElement,
                        {
                            delay:
                                4000
                        }
                    );


                toast.show();


                toastElement
                    .addEventListener(
                        'hidden.bs.toast',
                        function () {

                            toastElement.remove();

                        }
                    );

            } else {

                setTimeout(
                    function () {

                        toastElement.remove();

                    },
                    4000
                );
            }
        }

    }
);
</script>

@endpush
