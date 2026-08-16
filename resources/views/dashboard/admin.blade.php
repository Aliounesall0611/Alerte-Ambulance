{{-- resources/views/dashboard/admin.blade.php --}}

@extends('layouts.app')

@section('title', 'Centre de commandement | Administration')

@php
    $admin = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | MÉTADONNÉES STATUTS ALERTES V2
    |--------------------------------------------------------------------------
    */

    $alerteStatusMeta = [
        'soumise' => [
            'label' => 'Soumise',
            'class' => 'status-soumise',
        ],

        'validee' => [
            'label' => 'Validée',
            'class' => 'status-validee',
        ],

        'en_dispatch' => [
            'label' => 'En dispatch',
            'class' => 'status-en-dispatch',
        ],

        'en_attente_ressource' => [
            'label' => 'Attente ressource',
            'class' => 'status-attente',
        ],

        'affectee' => [
            'label' => 'Affectée',
            'class' => 'status-affectee',
        ],

        'en_intervention' => [
            'label' => 'En intervention',
            'class' => 'status-intervention',
        ],

        'cloturee' => [
            'label' => 'Clôturée',
            'class' => 'status-cloturee',
        ],

        'annulee' => [
            'label' => 'Annulée',
            'class' => 'status-annulee',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | MÉTADONNÉES INTERVENTIONS V2
    |--------------------------------------------------------------------------
    */

    $interventionStatusMeta = [
        'affectee' => [
            'label' => 'Affectée',
            'class' => 'int-affectee',
        ],

        'acceptee' => [
            'label' => 'Acceptée',
            'class' => 'int-acceptee',
        ],

        'en_route' => [
            'label' => 'En route',
            'class' => 'int-en-route',
        ],

        'sur_place' => [
            'label' => 'Sur place',
            'class' => 'int-sur-place',
        ],

        'prise_en_charge' => [
            'label' => 'Prise en charge',
            'class' => 'int-prise-en-charge',
        ],

        'en_transport' => [
            'label' => 'En transport',
            'class' => 'int-en-transport',
        ],

        'terminee' => [
            'label' => 'Terminée',
            'class' => 'int-terminee',
        ],

        'refusee' => [
            'label' => 'Refusée',
            'class' => 'int-refusee',
        ],

        'annulee' => [
            'label' => 'Annulée',
            'class' => 'int-annulee',
        ],
    ];
@endphp


@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    .admin-dashboard-v2 {
        --admin-red: #dc2626;
        --admin-red-dark: #991b1b;
        --admin-red-deep: #7f1d1d;
        --admin-red-soft: #fef2f2;

        --admin-orange: #d97706;
        --admin-orange-soft: #fffbeb;

        --admin-green: #059669;
        --admin-green-soft: #ecfdf5;

        --admin-blue: #2563eb;
        --admin-blue-soft: #eff6ff;

        --admin-purple: #7c3aed;
        --admin-purple-soft: #f5f3ff;

        --admin-cyan: #0891b2;
        --admin-cyan-soft: #ecfeff;

        --admin-slate-950: #020617;
        --admin-slate-900: #0f172a;
        --admin-slate-800: #1e293b;
        --admin-slate-700: #334155;
        --admin-slate-600: #475569;
        --admin-slate-500: #64748b;
        --admin-slate-400: #94a3b8;
        --admin-slate-300: #cbd5e1;
        --admin-slate-200: #e2e8f0;
        --admin-slate-100: #f1f5f9;
        --admin-slate-50: #f8fafc;

        --admin-white: #ffffff;

        --admin-border: rgba(226, 232, 240, .92);

        --admin-shadow:
            0 14px 40px rgba(15, 23, 42, .07);

        --admin-shadow-lg:
            0 24px 65px rgba(15, 23, 42, .11);

        --admin-radius: 20px;
        --admin-radius-sm: 13px;

        --admin-transition:
            all .25s cubic-bezier(.4, 0, .2, 1);

        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 55px;

        animation:
            adminPageEnter
            .55s ease both;
    }


    @keyframes adminPageEnter {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    @keyframes adminPulse {
        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .35;
        }
    }


    @keyframes adminSpin {
        to {
            transform: rotate(360deg);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .admin-hero {
        position: relative;
        overflow: hidden;

        margin-bottom: 20px;

        padding:
            clamp(24px, 4vw, 38px);

        border-radius:
            26px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 55%,
                #450a0a 100%
            );

        box-shadow:
            0 24px 65px
            rgba(15, 23, 42, .18);
    }


    .admin-hero::before {
        content: '';

        position: absolute;

        width: 430px;
        height: 430px;

        top: -255px;
        right: -120px;

        border-radius: 50%;

        background:
            rgba(220, 38, 38, .27);
    }


    .admin-hero::after {
        content: '';

        position: absolute;

        width: 290px;
        height: 290px;

        right: 28%;
        bottom: -245px;

        border-radius: 50%;

        background:
            rgba(37, 99, 235, .20);
    }


    .admin-hero-content {
        position: relative;
        z-index: 2;

        display: flex;

        justify-content: space-between;
        align-items: center;

        gap: 25px;

        flex-wrap: wrap;
    }


    .admin-live-badge {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        margin-bottom: 12px;

        padding:
            6px 11px;

        border:
            1px solid
            rgba(255,255,255,.13);

        border-radius: 999px;

        background:
            rgba(255,255,255,.08);

        color:
            rgba(255,255,255,.78);

        font-size: .66rem;
        font-weight: 850;

        letter-spacing: .05em;

        text-transform: uppercase;
    }


    .admin-live-dot {
        width: 7px;
        height: 7px;

        border-radius: 50%;

        background: #4ade80;

        box-shadow:
            0 0 0 4px
            rgba(74,222,128,.11);

        animation:
            adminPulse
            1.5s infinite;
    }


    .admin-hero h1 {
        margin:
            0 0 7px;

        font-size:
            clamp(1.65rem, 4vw, 2.55rem);

        font-weight: 950;

        letter-spacing: -.045em;
    }


    .admin-hero-description {
        max-width: 680px;

        margin: 0;

        color:
            rgba(255,255,255,.63);

        font-size: .83rem;
        line-height: 1.65;
    }


    .admin-hero-user {
        display: flex;

        align-items: center;

        gap: 9px;

        margin-top: 15px;
    }


    .admin-avatar {
        width: 34px;
        height: 34px;

        display: grid;

        place-items: center;

        border:
            1px solid
            rgba(255,255,255,.17);

        border-radius: 10px;

        background:
            rgba(255,255,255,.10);

        color: white;

        font-size: .68rem;
        font-weight: 900;
    }


    .admin-hero-user strong {
        display: block;

        font-size: .7rem;
    }


    .admin-hero-user span {
        display: block;

        margin-top: 2px;

        color:
            rgba(255,255,255,.47);

        font-size: .56rem;
    }


    .admin-hero-actions {
        display: flex;

        flex-direction: column;

        align-items: flex-end;

        gap: 10px;
    }


    .admin-date {
        color:
            rgba(255,255,255,.55);

        font-size: .63rem;

        text-align: right;
    }


    .admin-date strong {
        display: block;

        color: white;

        font-size: 1.35rem;
        font-weight: 900;
    }


    .admin-action-row {
        display: flex;

        gap: 8px;

        flex-wrap: wrap;

        justify-content: flex-end;
    }


    .admin-hero-btn {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        min-height: 39px;

        padding:
            9px 14px;

        border:
            1px solid
            rgba(255,255,255,.15);

        border-radius: 11px;

        color: white;

        background:
            rgba(255,255,255,.09);

        text-decoration: none;

        font-size: .64rem;
        font-weight: 850;

        transition:
            var(--admin-transition);
    }


    .admin-hero-btn:hover {
        color: white;

        background:
            rgba(255,255,255,.16);

        transform:
            translateY(-2px);
    }


    .admin-hero-btn.primary {
        border-color: transparent;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #b91c1c
            );

        box-shadow:
            0 9px 23px
            rgba(220,38,38,.25);
    }


    /*
    |--------------------------------------------------------------------------
    | QUICK NAVIGATION
    |--------------------------------------------------------------------------
    */

    .admin-quick-actions {
        display: grid;

        grid-template-columns:
            repeat(5, 1fr);

        gap: 10px;

        margin-bottom: 20px;
    }


    .admin-quick-link {
        display: flex;

        align-items: center;

        gap: 10px;

        padding:
            12px 14px;

        border:
            1px solid
            var(--admin-border);

        border-radius:
            14px;

        color:
            var(--admin-slate-700);

        background:
            var(--admin-white);

        box-shadow:
            0 4px 14px
            rgba(15,23,42,.035);

        text-decoration: none;

        transition:
            var(--admin-transition);
    }


    .admin-quick-link:hover {
        color:
            var(--admin-red);

        border-color:
            #fecaca;

        transform:
            translateY(-2px);

        box-shadow:
            var(--admin-shadow);
    }


    .admin-quick-icon {
        width: 34px;
        height: 34px;

        display: grid;

        place-items: center;

        flex-shrink: 0;

        border-radius: 10px;

        color:
            var(--admin-red);

        background:
            var(--admin-red-soft);

        font-size: .78rem;
    }


    .admin-quick-link strong {
        display: block;

        font-size: .67rem;
        font-weight: 850;
    }


    .admin-quick-link span {
        display: block;

        margin-top: 2px;

        color:
            var(--admin-slate-400);

        font-size: .52rem;
    }


    /*
    |--------------------------------------------------------------------------
    | KPI
    |--------------------------------------------------------------------------
    */

    .admin-kpi-grid {
        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 13px;

        margin-bottom: 20px;
    }


    .admin-kpi {
        position: relative;

        overflow: hidden;

        min-height: 142px;

        padding: 18px;

        border:
            1px solid
            var(--admin-border);

        border-radius:
            var(--admin-radius);

        background:
            var(--admin-white);

        box-shadow:
            0 6px 20px
            rgba(15,23,42,.045);

        transition:
            var(--admin-transition);
    }


    .admin-kpi:hover {
        transform:
            translateY(-3px);

        box-shadow:
            var(--admin-shadow);
    }


    .admin-kpi-top {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 10px;

        margin-bottom: 15px;
    }


    .admin-kpi-icon {
        width: 38px;
        height: 38px;

        display: grid;

        place-items: center;

        border-radius: 11px;

        font-size: .83rem;
    }


    .admin-kpi-icon.red {
        color:
            var(--admin-red);

        background:
            var(--admin-red-soft);
    }


    .admin-kpi-icon.orange {
        color:
            var(--admin-orange);

        background:
            var(--admin-orange-soft);
    }


    .admin-kpi-icon.green {
        color:
            var(--admin-green);

        background:
            var(--admin-green-soft);
    }


    .admin-kpi-icon.blue {
        color:
            var(--admin-blue);

        background:
            var(--admin-blue-soft);
    }


    .admin-kpi-icon.purple {
        color:
            var(--admin-purple);

        background:
            var(--admin-purple-soft);
    }


    .admin-kpi-icon.cyan {
        color:
            var(--admin-cyan);

        background:
            var(--admin-cyan-soft);
    }


    .admin-kpi-state {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        color:
            var(--admin-slate-400);

        font-size: .52rem;
        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: .045em;
    }


    .admin-kpi-state .dot {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            var(--admin-green);
    }


    .admin-kpi-number {
        color:
            var(--admin-slate-950);

        font-size: 2rem;

        line-height: 1;

        font-weight: 950;

        letter-spacing: -.045em;
    }


    .admin-kpi-label {
        margin-top: 7px;

        color:
            var(--admin-slate-600);

        font-size: .65rem;
        font-weight: 850;
    }


    .admin-kpi-caption {
        margin-top: 4px;

        color:
            var(--admin-slate-400);

        font-size: .54rem;

        line-height: 1.4;
    }


    /*
    |--------------------------------------------------------------------------
    | OPERATIONAL SUMMARY
    |--------------------------------------------------------------------------
    */

    .admin-operational-grid {
        display: grid;

        grid-template-columns:
            1.25fr .75fr;

        gap: 16px;

        margin-bottom: 20px;
    }


    .admin-card {
        overflow: hidden;

        border:
            1px solid
            var(--admin-border);

        border-radius:
            var(--admin-radius);

        background:
            var(--admin-white);

        box-shadow:
            var(--admin-shadow);
    }


    .admin-card-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        min-height: 58px;

        padding:
            14px 17px;

        border-bottom:
            1px solid
            var(--admin-border);
    }


    .admin-card-title {
        display: flex;

        align-items: center;

        gap: 9px;

        color:
            var(--admin-slate-800);

        font-size: .76rem;
        font-weight: 900;
    }


    .admin-card-title-icon {
        width: 31px;
        height: 31px;

        display: grid;

        place-items: center;

        border-radius: 9px;

        color:
            var(--admin-red);

        background:
            var(--admin-red-soft);

        font-size: .7rem;
    }


    .admin-card-subtitle {
        margin-top: 3px;

        color:
            var(--admin-slate-400);

        font-size: .54rem;

        line-height: 1.45;
    }


    .admin-card-body {
        padding: 17px;
    }


    .ops-metrics {
        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 10px;
    }


    .ops-metric {
        padding:
            13px;

        border:
            1px solid
            var(--admin-border);

        border-radius:
            13px;

        background:
            var(--admin-slate-50);
    }


    .ops-metric-label {
        color:
            var(--admin-slate-500);

        font-size: .55rem;
        font-weight: 800;
    }


    .ops-metric-value {
        margin-top: 6px;

        color:
            var(--admin-slate-900);

        font-size: 1.3rem;
        font-weight: 950;
    }


    .ops-metric-caption {
        margin-top: 2px;

        color:
            var(--admin-slate-400);

        font-size: .49rem;
    }


    .admin-priority {
        display: flex;

        flex-direction: column;

        justify-content: center;

        min-height: 100%;
    }


    .admin-priority-top {
        display: flex;

        align-items: center;

        gap: 12px;

        margin-bottom: 15px;
    }


    .admin-priority-icon {
        position: relative;

        width: 47px;
        height: 47px;

        display: grid;

        place-items: center;

        flex-shrink: 0;

        border-radius: 14px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #b91c1c
            );

        box-shadow:
            0 10px 24px
            rgba(220,38,38,.20);
    }


    .admin-priority-icon::after {
        content: '';

        position: absolute;

        inset: -5px;

        border:
            1px solid
            rgba(239,68,68,.25);

        border-radius: 18px;

        animation:
            adminPulse
            1.5s infinite;
    }


    .admin-priority strong {
        display: block;

        color:
            var(--admin-slate-900);

        font-size: .77rem;
    }


    .admin-priority span {
        display: block;

        margin-top: 3px;

        color:
            var(--admin-slate-500);

        font-size: .58rem;

        line-height: 1.5;
    }


    .priority-number {
        color:
            var(--admin-red) !important;

        font-size: 1.85rem !important;

        font-weight: 950 !important;

        line-height: 1 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | FILE D'ATTENTE PRIORITAIRE
    |--------------------------------------------------------------------------
    */

    .admin-queue {
        margin-bottom: 20px;
    }


    .admin-queue-header-info {
        display: flex;

        align-items: center;

        gap: 8px;

        flex-wrap: wrap;

        justify-content: flex-end;
    }


    .queue-count {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        min-width: 27px;
        height: 27px;

        padding:
            0 8px;

        border-radius: 999px;

        color: #c2410c;

        background: #fff7ed;

        font-size: .55rem;
        font-weight: 950;

        white-space: nowrap;
    }


    .queue-dispatch-count {
        color: #1d4ed8;

        background: #eff6ff;
    }


    .queue-row {
        transition:
            background .2s ease,
            transform .2s ease;
    }


    .queue-row:hover {
        background: #fffafa;
    }


    .queue-position {
        width: 31px;
        height: 31px;

        display: inline-grid;

        place-items: center;

        border-radius: 9px;

        color:
            var(--admin-slate-600);

        background:
            var(--admin-slate-100);

        font-size: .60rem;
        font-weight: 950;
    }


    .queue-position.critique {
        color: #991b1b;

        background: #fee2e2;
    }


    .queue-position.elevee {
        color: #92400e;

        background: #fef3c7;
    }


    .queue-position.normale {
        color: #475569;

        background: #f1f5f9;
    }


    .queue-alert-reference {
        display: flex;

        align-items: center;

        gap: 6px;

        flex-wrap: wrap;
    }


    .queue-reevaluated {
        display: inline-flex;

        align-items: center;

        gap: 4px;

        padding:
            3px 6px;

        border-radius: 999px;

        color: #6d28d9;

        background: #f5f3ff;

        font-size: .43rem;
        font-weight: 900;

        white-space: nowrap;
    }


    .queue-location {
        display: inline-block;

        max-width: 260px;
    }


    .queue-age {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        color:
            var(--admin-slate-500);

        font-size: .53rem;

        white-space: nowrap;
    }


    .queue-age i {
        color:
            var(--admin-orange);
    }


    /*
    |--------------------------------------------------------------------------
    | CHARTS
    |--------------------------------------------------------------------------
    */

    .admin-chart-grid {
        display: grid;

        grid-template-columns:
            1.25fr .75fr;

        gap: 16px;

        margin-bottom: 20px;
    }


    .admin-chart-wide {
        min-height: 360px;
    }


    .admin-chart-stack {
        display: grid;

        gap: 16px;
    }


    .chart-container {
        position: relative;

        height: 265px;
    }


    .chart-container.small {
        height: 180px;
    }


    .period-selector {
        display: flex;

        gap: 5px;

        flex-wrap: wrap;
    }


    .period-selector button {
        min-width: 36px;

        padding:
            5px 8px;

        border:
            1px solid
            var(--admin-slate-200);

        border-radius: 8px;

        color:
            var(--admin-slate-500);

        background: white;

        font-size: .52rem;
        font-weight: 850;

        transition:
            var(--admin-transition);
    }


    .period-selector button:hover,
    .period-selector button.active {
        border-color:
            var(--admin-red);

        color: white;

        background:
            var(--admin-red);
    }


    /*
    |--------------------------------------------------------------------------
    | TABLES
    |--------------------------------------------------------------------------
    */

    .admin-table-grid {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 16px;

        margin-bottom: 20px;
    }


    .admin-table-scroll {
        overflow-x: auto;
    }


    .admin-table {
        width: 100%;

        border-collapse: collapse;

        margin: 0;
    }


    .admin-table th {
        padding:
            10px 13px;

        border-bottom:
            1px solid
            var(--admin-border);

        color:
            var(--admin-slate-400);

        background:
            var(--admin-slate-50);

        font-size: .51rem;
        font-weight: 900;

        letter-spacing: .055em;

        text-transform: uppercase;

        white-space: nowrap;
    }


    .admin-table td {
        padding:
            12px 13px;

        border-bottom:
            1px solid
            var(--admin-slate-100);

        color:
            var(--admin-slate-600);

        font-size: .59rem;

        vertical-align: middle;
    }


    .admin-table tbody tr {
        transition:
            background .2s ease;
    }


    .admin-table tbody tr:hover {
        background:
            #fffafa;
    }


    .admin-table tbody tr:last-child td {
        border-bottom: 0;
    }


    .table-primary-text {
        color:
            var(--admin-slate-900);

        font-size: .62rem;
        font-weight: 850;
    }


    .table-secondary-text {
        display: block;

        margin-top: 2px;

        color:
            var(--admin-slate-400);

        font-size: .50rem;
    }


    /*
    |--------------------------------------------------------------------------
    | BADGES
    |--------------------------------------------------------------------------
    */

    .admin-status {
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


    .admin-status::before {
        content: '';

        width: 5px;
        height: 5px;

        flex-shrink: 0;

        border-radius: 50%;

        background:
            currentColor;
    }


    .status-soumise {
        color: #1d4ed8;
        background: #eff6ff;
    }


    .status-validee {
        color: #7c3aed;
        background: #f5f3ff;
    }


    .status-en-dispatch {
        color: #b45309;
        background: #fffbeb;
    }


    .status-attente {
        color: #c2410c;
        background: #fff7ed;
    }


    .status-affectee {
        color: #0369a1;
        background: #f0f9ff;
    }


    .status-intervention {
        color: #047857;
        background: #ecfdf5;
    }


    .status-cloturee {
        color: #475569;
        background: #f1f5f9;
    }


    .status-annulee {
        color: #991b1b;
        background: #fef2f2;
    }


    .int-affectee {
        color: #92400e;
        background: #fef3c7;
    }


    .int-acceptee {
        color: #1e40af;
        background: #dbeafe;
    }


    .int-en-route {
        color: #4338ca;
        background: #eef2ff;
    }


    .int-sur-place {
        color: #047857;
        background: #ecfdf5;
    }


    .int-prise-en-charge {
        color: #0f766e;
        background: #f0fdfa;
    }


    .int-en-transport {
        color: #6d28d9;
        background: #f5f3ff;
    }


    .int-terminee {
        color: #475569;
        background: #f1f5f9;
    }


    .int-refusee,
    .int-annulee {
        color: #991b1b;
        background: #fef2f2;
    }


    .urgency-badge {
        display: inline-flex;

        padding:
            4px 8px;

        border-radius: 999px;

        font-size: .49rem;
        font-weight: 900;

        white-space: nowrap;
    }


    .urgency-normale {
        color: #475569;
        background: #f1f5f9;
    }


    .urgency-elevee {
        color: #92400e;
        background: #fef3c7;
    }


    .urgency-critique {
        color: #991b1b;
        background: #fee2e2;
    }


    /*
    |--------------------------------------------------------------------------
    | TABLE ACTION
    |--------------------------------------------------------------------------
    */

    .admin-view-button {
        width: 29px;
        height: 29px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border:
            1px solid
            #fecaca;

        border-radius: 8px;

        color:
            var(--admin-red);

        background:
            var(--admin-red-soft);

        text-decoration: none;

        transition:
            var(--admin-transition);
    }


    .admin-view-button:hover {
        color: white;

        background:
            var(--admin-red);

        border-color:
            var(--admin-red);
    }


    /*
    |--------------------------------------------------------------------------
    | FULL WIDTH INTERVENTIONS
    |--------------------------------------------------------------------------
    */

    .admin-interventions {
        margin-bottom: 20px;
    }


    .active-indicator {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        color:
            var(--admin-green);

        font-size: .52rem;
        font-weight: 850;
    }


    .active-indicator span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            var(--admin-green);

        animation:
            adminPulse
            1.4s infinite;
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY / LOADING
    |--------------------------------------------------------------------------
    */

    .admin-empty {
        padding:
            35px 20px !important;

        color:
            var(--admin-slate-400) !important;

        text-align: center;
    }


    .admin-empty i {
        display: block;

        margin-bottom: 7px;

        font-size: 1.5rem;
    }


    .admin-loading {
        width: 15px;
        height: 15px;

        display: inline-block;

        border:
            2px solid
            rgba(100,116,139,.22);

        border-top-color:
            var(--admin-red);

        border-radius: 50%;

        animation:
            adminSpin
            .7s linear infinite;
    }


    /*
    |--------------------------------------------------------------------------
    | FOOTER SYNC
    |--------------------------------------------------------------------------
    */

    .admin-sync {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        margin-top: 12px;

        color:
            var(--admin-slate-400);

        font-size: .51rem;
    }


    .admin-sync-state {
        display: inline-flex;

        align-items: center;

        gap: 6px;
    }


    .admin-sync-state span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            var(--admin-green);
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1200px) {
        .admin-quick-actions {
            grid-template-columns:
                repeat(3, 1fr);
        }

        .admin-kpi-grid {
            grid-template-columns:
                repeat(4, 1fr);
        }

        .ops-metrics {
            grid-template-columns:
                repeat(2, 1fr);
        }
    }


    @media (max-width: 1000px) {
        .admin-operational-grid,
        .admin-chart-grid {
            grid-template-columns: 1fr;
        }

        .admin-chart-stack {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .admin-table-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 850px) {
        .admin-kpi-grid {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .admin-quick-actions {
            grid-template-columns:
                repeat(2, 1fr);
        }
    }


    @media (max-width: 650px) {
        .admin-hero-actions {
            width: 100%;

            align-items: stretch;
        }

        .admin-date {
            text-align: left;
        }

        .admin-action-row {
            justify-content: stretch;
        }

        .admin-hero-btn {
            flex: 1;
        }

        .admin-chart-stack {
            grid-template-columns: 1fr;
        }

        .ops-metrics {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .admin-queue-header-info {
            width: 100%;

            justify-content: flex-start;
        }
    }


    @media (max-width: 500px) {
        .admin-kpi-grid {
            gap: 8px;
        }

        .admin-kpi {
            min-height: 128px;

            padding: 14px;
        }

        .admin-kpi-number {
            font-size: 1.65rem;
        }

        .admin-quick-actions {
            grid-template-columns: 1fr;
        }

        .admin-hero {
            border-radius: 20px;
        }

        .admin-card {
            border-radius: 16px;
        }
    }
</style>


<div class="admin-dashboard-v2">


    {{-- =========================================================
         HERO
    ========================================================== --}}

    <section class="admin-hero">

        <div class="admin-hero-content">

            <div>

                <div class="admin-live-badge">
                    <span class="admin-live-dot"></span>
                    Centre de commandement actif
                </div>


                <h1>
                    Tableau de bord administrateur
                </h1>


                <p class="admin-hero-description">
                    Supervisez les alertes, les interventions,
                    les équipes de secours et les ressources
                    opérationnelles depuis un seul espace.
                </p>


                <div class="admin-hero-user">

                    <div class="admin-avatar">
                        {{ strtoupper(mb_substr($admin->name, 0, 2)) }}
                    </div>

                    <div>
                        <strong>
                            {{ $admin->name }}
                        </strong>

                        <span>
                            Administrateur système
                        </span>
                    </div>

                </div>

            </div>


            <div class="admin-hero-actions">

                <div class="admin-date">

                    <strong id="admin-live-clock">
                        {{ now()->format('H:i') }}
                    </strong>

                    {{ now()->translatedFormat('d F Y') }}

                </div>


                <div class="admin-action-row">

                    <button
                        type="button"
                        class="admin-hero-btn"
                        id="refresh-dashboard-button"
                    >
                        <i class="bi bi-arrow-repeat"></i>
                        Actualiser
                    </button>


                    <a
                        href="{{ route('alertes.create') }}"
                        class="admin-hero-btn primary"
                    >
                        <i class="bi bi-plus-circle-fill"></i>
                        Nouvelle alerte
                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         NAVIGATION RAPIDE
    ========================================================== --}}

    <nav class="admin-quick-actions">

        <a
            href="{{ route('alertes.index') }}"
            class="admin-quick-link"
        >
            <div class="admin-quick-icon">
                <i class="bi bi-bell-fill"></i>
            </div>

            <div>
                <strong>Alertes</strong>
                <span>Supervision globale</span>
            </div>
        </a>


        <a
            href="{{ route('interventions.index') }}"
            class="admin-quick-link"
        >
            <div class="admin-quick-icon">
                <i class="bi bi-activity"></i>
            </div>

            <div>
                <strong>Interventions</strong>
                <span>Suivi opérationnel</span>
            </div>
        </a>


        <a
            href="{{ route('ambulances.index') }}"
            class="admin-quick-link"
        >
            <div class="admin-quick-icon">
                <i class="bi bi-truck"></i>
            </div>

            <div>
                <strong>Ambulances</strong>
                <span>Parc de véhicules</span>
            </div>
        </a>


        <a
            href="{{ route('ambulanciers.index') }}"
            class="admin-quick-link"
        >
            <div class="admin-quick-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <div>
                <strong>Ambulanciers</strong>
                <span>Gestion des équipes</span>
            </div>
        </a>


        <a
            href="{{ route('etudiants.index') }}"
            class="admin-quick-link"
        >
            <div class="admin-quick-icon">
                <i class="bi bi-people-fill"></i>
            </div>

            <div>
                <strong>Étudiants</strong>
                <span>Utilisateurs étudiants</span>
            </div>
        </a>

    </nav>


    {{-- =========================================================
         KPI
    ========================================================== --}}

    <section class="admin-kpi-grid">

        {{-- TOTAL ALERTES --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon red">
                    <i class="bi bi-bell-fill"></i>
                </div>

                <div class="admin-kpi-state">
                    Global
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-alertes-total"
            >
                {{ $stats['alertes_total'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Alertes enregistrées
            </div>

            <div class="admin-kpi-caption">
                Depuis le lancement du système
            </div>

        </article>


        {{-- ALERTES ACTIVES --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon orange">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>

                <div class="admin-kpi-state">
                    <span class="dot"></span>
                    Temps réel
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-alertes-actives"
            >
                {{ $stats['alertes_en_cours'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Alertes actives
            </div>

            <div class="admin-kpi-caption">
                Non clôturées et non annulées
            </div>

        </article>


        {{-- CRITIQUES --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon red">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <div class="admin-kpi-state">
                    Priorité
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-alertes-critiques"
            >
                {{ $stats['alertes_critiques'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Alertes critiques
            </div>

            <div class="admin-kpi-caption">
                Priorité clinique effective critique
            </div>

        </article>


        {{-- AUJOURD'HUI --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon blue">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>

                <div class="admin-kpi-state">
                    Aujourd'hui
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-alertes-today"
            >
                {{ $stats['alertes_aujourdhui'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Alertes aujourd'hui
            </div>

            <div class="admin-kpi-caption">
                Signalements reçus ce jour
            </div>

        </article>


        {{-- DISPATCHABLES --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon green">
                    <i class="bi bi-truck"></i>
                </div>

                <div class="admin-kpi-state">
                    <span class="dot"></span>
                    Disponibles
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-ambulances-disponibles"
            >
                {{ $stats['ambulances_disponibles'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Ambulances dispatchables
            </div>

            <div class="admin-kpi-caption">
                Véhicule + GPS + équipe de service
            </div>

        </article>


        {{-- EN INTERVENTION --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon purple">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div class="admin-kpi-state">
                    Terrain
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-ambulances-intervention"
            >
                {{ $stats['ambulances_en_intervention'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Ambulances engagées
            </div>

            <div class="admin-kpi-caption">
                Actuellement en intervention
            </div>

        </article>


        {{-- INTERVENTIONS --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon cyan">
                    <i class="bi bi-activity"></i>
                </div>

                <div class="admin-kpi-state">
                    <span class="dot"></span>
                    Actives
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-interventions-actives"
            >
                {{ $stats['interventions_actives'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Interventions actives
            </div>

            <div class="admin-kpi-caption">
                Missions opérationnelles en cours
            </div>

        </article>


        {{-- FILE D'ATTENTE --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon orange">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div class="admin-kpi-state">
                    File
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-alertes-attente"
            >
                {{ $stats['alertes_en_attente_ressource'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                En attente de ressource
            </div>

            <div class="admin-kpi-caption">
                Classées selon leur priorité effective
            </div>

        </article>


        {{-- EN DISPATCH --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon purple">
                    <i class="bi bi-radar"></i>
                </div>

                <div class="admin-kpi-state">
                    <span class="dot"></span>
                    Moteur
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-alertes-dispatch"
            >
                {{ $stats['alertes_en_dispatch'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Alertes en dispatch
            </div>

            <div class="admin-kpi-caption">
                Réservées par le moteur d'affectation
            </div>

        </article>


        {{-- COMPTES ACTIFS --}}

        <article class="admin-kpi">

            <div class="admin-kpi-top">

                <div class="admin-kpi-icon blue">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="admin-kpi-state">
                    Comptes
                </div>

            </div>

            <div
                class="admin-kpi-number"
                id="kpi-users-actifs"
            >
                {{ $stats['utilisateurs_actifs'] ?? 0 }}
            </div>

            <div class="admin-kpi-label">
                Comptes actifs
            </div>

            <div class="admin-kpi-caption">
                Comptes autorisés à utiliser la plateforme
            </div>

        </article>

    </section>


    {{-- =========================================================
         ÉTAT OPÉRATIONNEL
    ========================================================== --}}

    <section class="admin-operational-grid">

        <div class="admin-card">

            <header class="admin-card-header">

                <div>

                    <div class="admin-card-title">

                        <span class="admin-card-title-icon">
                            <i class="bi bi-speedometer2"></i>
                        </span>

                        État opérationnel

                    </div>

                    <div class="admin-card-subtitle">
                        Situation actuelle des ressources
                    </div>

                </div>

            </header>


            <div class="admin-card-body">

                <div class="ops-metrics">

                    <div class="ops-metric">

                        <div class="ops-metric-label">
                            Dispatchables
                        </div>

                        <div
                            class="ops-metric-value"
                            id="ops-disponibles"
                        >
                            {{ $stats['ambulances_disponibles'] ?? 0 }}
                        </div>

                        <div class="ops-metric-caption">
                            Ambulances immédiatement mobilisables
                        </div>

                    </div>


                    <div class="ops-metric">

                        <div class="ops-metric-label">
                            En intervention
                        </div>

                        <div
                            class="ops-metric-value"
                            id="ops-en-intervention"
                        >
                            {{ $stats['ambulances_en_intervention'] ?? 0 }}
                        </div>

                        <div class="ops-metric-caption">
                            Véhicules actuellement engagés
                        </div>

                    </div>


                    <div class="ops-metric">

                        <div class="ops-metric-label">
                            Maintenance
                        </div>

                        <div
                            class="ops-metric-value"
                            id="ops-maintenance"
                        >
                            {{ $stats['ambulances_maintenance'] ?? 0 }}
                        </div>

                        <div class="ops-metric-caption">
                            Véhicules en maintenance
                        </div>

                    </div>


                    <div class="ops-metric">

                        <div class="ops-metric-label">
                            Ambulanciers actifs
                        </div>

                        <div
                            class="ops-metric-value"
                            id="ops-ambulanciers"
                        >
                            {{ $stats['ambulanciers_actifs'] ?? 0 }}
                        </div>

                        <div class="ops-metric-caption">
                            Comptes ambulanciers actifs
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="admin-card">

            <div class="admin-card-body admin-priority">

                <div class="admin-priority-top">

                    <div class="admin-priority-icon">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>

                    <div>

                        <strong>
                            Priorité opérationnelle
                        </strong>

                        <span>
                            Alertes critiques actuellement ouvertes
                        </span>

                    </div>

                </div>


                <span
                    class="priority-number"
                    id="priority-critical-count"
                >
                    {{ $stats['alertes_critiques'] ?? 0 }}
                </span>


                <span>

                    @if(($stats['alertes_critiques'] ?? 0) > 0)
                        Vérifiez immédiatement les alertes
                        critiques et la file d'attente priorisée.
                    @else
                        Aucune alerte critique active actuellement.
                    @endif

                </span>

            </div>

        </div>

    </section>


    {{-- =========================================================
         FILE D'ATTENTE PRIORITAIRE
    ========================================================== --}}

    <section class="admin-card admin-queue">

        <header class="admin-card-header">

            <div>

                <div class="admin-card-title">

                    <span class="admin-card-title-icon">
                        <i class="bi bi-list-ol"></i>
                    </span>

                    File d'attente des secours

                </div>

                <div class="admin-card-subtitle">
                    Ordre réellement utilisé par le moteur :
                    Critique → Élevée → Normale, puis ancienneté
                </div>

            </div>


            <div class="admin-queue-header-info">

                <span
                    class="queue-count"
                    id="queue-waiting-count"
                    title="Alertes attendant une ressource"
                >
                    {{ $stats['alertes_en_attente_ressource'] ?? 0 }}
                </span>


                <span
                    class="queue-count queue-dispatch-count"
                    id="queue-dispatch-count"
                    title="Alertes actuellement réservées par le moteur"
                >
                    {{ $stats['alertes_en_dispatch'] ?? 0 }}
                    en dispatch
                </span>

            </div>

        </header>


        <div class="admin-table-scroll">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Alerte</th>
                        <th>Victime</th>
                        <th>Priorité</th>
                        <th>Localisation</th>
                        <th>Âge de l'alerte</th>
                        <th></th>
                    </tr>
                </thead>


                <tbody id="dispatch-queue-table">

                    @forelse($fileAttente as $index => $alerte)

                        @php
                            $niveau =
                                $alerte->niveau_evalue
                                ?? $alerte->niveau_signale
                                ?? $alerte->niveau_urgence
                                ?? 'normale';

                            $niveau =
                                in_array(
                                    $niveau,
                                    [
                                        'normale',
                                        'elevee',
                                        'critique',
                                    ],
                                    true
                                )
                                    ? $niveau
                                    : 'normale';

                            $niveauLabel =
                                match($niveau) {
                                    'critique' => 'Critique',
                                    'elevee' => 'Élevée',
                                    default => 'Normale',
                                };

                            $nomVictime =
                                trim(
                                    ($alerte->victime_prenom ?? '')
                                    . ' '
                                    . ($alerte->victime_nom ?? '')
                                );

                            if ($nomVictime === '' && $alerte->etudiant) {
                                $nomVictime =
                                    trim(
                                        ($alerte->etudiant->prenom ?? '')
                                        . ' '
                                        . ($alerte->etudiant->nom ?? '')
                                    );
                            }

                            if ($nomVictime === '') {
                                $nomVictime = 'Non renseigné';
                            }
                        @endphp


                        <tr class="queue-row">

                            <td>

                                <span
                                    class="queue-position {{ $niveau }}"
                                >
                                    {{ $index + 1 }}
                                </span>

                            </td>


                            <td>

                                <div class="queue-alert-reference">

                                    <span class="table-primary-text">
                                        {{ $alerte->reference ?: '#'.$alerte->id }}
                                    </span>


                                    @if($alerte->niveau_evalue !== null)

                                        <span class="queue-reevaluated">
                                            <i class="bi bi-arrow-repeat"></i>
                                            Réévaluée
                                        </span>

                                    @endif

                                </div>


                                @if($alerte->type_urgence)

                                    <span class="table-secondary-text">
                                        {{ $alerte->type_urgence }}
                                    </span>

                                @endif

                            </td>


                            <td>
                                {{ $nomVictime }}
                            </td>


                            <td>

                                <span
                                    class="
                                        urgency-badge
                                        urgency-{{ $niveau }}
                                    "
                                >
                                    {{ $niveauLabel }}
                                </span>

                            </td>


                            <td>

                                <span
                                    class="queue-location"
                                    title="{{ $alerte->localisation }}"
                                >
                                    {{ \Illuminate\Support\Str::limit(
                                        $alerte->localisation ?: 'Non renseignée',
                                        38
                                    ) }}
                                </span>

                            </td>


                            <td>

                                <span class="queue-age">

                                    <i class="bi bi-clock"></i>

                                    {{ $alerte->created_at?->diffForHumans() ?? '—' }}

                                </span>

                            </td>


                            <td>

                                <a
                                    href="{{ route('alertes.show', $alerte->id) }}"
                                    class="admin-view-button"
                                    title="Ouvrir l'alerte"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="admin-empty"
                            >
                                <i class="bi bi-check-circle-fill"></i>

                                Aucune alerte n'attend actuellement de ressource
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- =========================================================
         GRAPHIQUES
    ========================================================== --}}

    <section class="admin-chart-grid">

        <div class="admin-card admin-chart-wide">

            <header class="admin-card-header">

                <div>

                    <div class="admin-card-title">

                        <span class="admin-card-title-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </span>

                        Évolution des alertes

                    </div>

                    <div class="admin-card-subtitle">
                        Nombre de signalements par jour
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


            <div class="admin-card-body">

                <div class="chart-container">
                    <canvas id="admin-alerts-chart"></canvas>
                </div>

            </div>

        </div>


        <div class="admin-chart-stack">

            <div class="admin-card">

                <header class="admin-card-header">

                    <div class="admin-card-title">

                        <span class="admin-card-title-icon">
                            <i class="bi bi-pie-chart-fill"></i>
                        </span>

                        Statuts des alertes

                    </div>

                </header>


                <div class="admin-card-body">

                    <div class="chart-container small">
                        <canvas id="admin-status-chart"></canvas>
                    </div>

                </div>

            </div>


            <div class="admin-card">

                <header class="admin-card-header">

                    <div class="admin-card-title">

                        <span class="admin-card-title-icon">
                            <i class="bi bi-truck"></i>
                        </span>

                        État du parc

                    </div>

                </header>


                <div class="admin-card-body">

                    <div class="chart-container small">
                        <canvas id="admin-fleet-chart"></canvas>
                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         ALERTES CRITIQUES / AMBULANCES
    ========================================================== --}}

    <section class="admin-table-grid">

        {{-- ALERTES CRITIQUES --}}

        <div class="admin-card">

            <header class="admin-card-header">

                <div>

                    <div class="admin-card-title">

                        <span class="admin-card-title-icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </span>

                        Alertes critiques

                    </div>

                    <div class="admin-card-subtitle">
                        Toutes les urgences critiques encore actives
                    </div>

                </div>


                <span
                    class="urgency-badge urgency-critique"
                    id="critical-alerts-badge"
                >
                    {{ $alertesCritiques->count() }}
                </span>

            </header>


            <div class="admin-table-scroll">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Alerte</th>
                            <th>Victime</th>
                            <th>Localisation</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>


                    <tbody id="critical-alerts-table">

                        @forelse($alertesCritiques as $alerte)

                            @php
                                $student = $alerte->etudiant;

                                $studentName =
                                    trim(
                                        ($alerte->victime_prenom ?? '')
                                        . ' '
                                        . ($alerte->victime_nom ?? '')
                                    );

                                if ($studentName === '' && $student) {
                                    $studentName =
                                        trim(
                                            ($student->prenom ?? '')
                                            . ' '
                                            . ($student->nom ?? '')
                                        );
                                }

                                if ($studentName === '') {
                                    $studentName = 'Non renseigné';
                                }

                                $meta =
                                    $alerteStatusMeta[$alerte->statut_v2]
                                    ?? [
                                        'label' => ucfirst(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $alerte->statut_v2 ?? 'inconnu'
                                            )
                                        ),
                                        'class' => 'status-soumise',
                                    ];
                            @endphp


                            <tr>

                                <td>

                                    <span class="table-primary-text">
                                        {{ $alerte->reference ?: '#'.$alerte->id }}
                                    </span>

                                    <span class="table-secondary-text">
                                        {{ $alerte->date_heure?->diffForHumans() }}
                                    </span>

                                </td>


                                <td>
                                    {{ $studentName }}
                                </td>


                                <td>

                                    <span
                                        title="{{ $alerte->localisation }}"
                                    >
                                        {{ \Illuminate\Support\Str::limit(
                                            $alerte->localisation ?: 'Non renseignée',
                                            30
                                        ) }}
                                    </span>

                                </td>


                                <td>

                                    <span
                                        class="
                                            admin-status
                                            {{ $meta['class'] }}
                                        "
                                    >
                                        {{ $meta['label'] }}
                                    </span>

                                </td>


                                <td>

                                    <a
                                        href="{{ route('alertes.show', $alerte->id) }}"
                                        class="admin-view-button"
                                        title="Voir l'alerte"
                                    >
                                        <i class="bi bi-eye-fill"></i>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="admin-empty"
                                >
                                    <i class="bi bi-shield-check"></i>

                                    Aucune alerte critique active
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- AMBULANCES DISPATCHABLES --}}

        <div class="admin-card">

            <header class="admin-card-header">

                <div>

                    <div class="admin-card-title">

                        <span class="admin-card-title-icon">
                            <i class="bi bi-truck"></i>
                        </span>

                        Ambulances dispatchables

                    </div>

                    <div class="admin-card-subtitle">
                        Ressources actuellement mobilisables
                    </div>

                </div>


                <span
                    class="urgency-badge urgency-normale"
                    id="dispatchable-ambulances-badge"
                >
                    {{ $ambulancesDisponibles->count() }}
                </span>

            </header>


            <div class="admin-table-scroll">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Ambulance</th>
                            <th>Équipe</th>
                            <th>Technique</th>
                            <th>Disponibilité</th>
                            <th></th>
                        </tr>
                    </thead>


                    <tbody id="dispatchable-ambulances-table">

                        @forelse($ambulancesDisponibles as $ambulance)

                            @php
                                $serviceAssignment =
                                    $ambulance
                                        ->affectationsService
                                        ->first();

                                $driver =
                                    $serviceAssignment
                                        ?->ambulancier;
                            @endphp


                            <tr>

                                <td>

                                    <span class="table-primary-text">
                                        {{ $ambulance->immatriculation }}
                                    </span>

                                    <span class="table-secondary-text">
                                        {{ trim(
                                            ($ambulance->marque ?? '')
                                            . ' '
                                            . ($ambulance->modele ?? '')
                                        ) ?: 'Véhicule' }}
                                    </span>

                                </td>


                                <td>
                                    {{ $driver?->name ?: 'Non affectée' }}
                                </td>


                                <td>

                                    <span
                                        class="
                                            admin-status
                                            status-intervention
                                        "
                                    >
                                        Opérationnelle
                                    </span>

                                </td>


                                <td>

                                    <span
                                        class="
                                            admin-status
                                            status-intervention
                                        "
                                    >
                                        Disponible
                                    </span>

                                </td>


                                <td>

                                    <a
                                        href="{{ route('ambulances.show', $ambulance->id) }}"
                                        class="admin-view-button"
                                        title="Voir l'ambulance"
                                    >
                                        <i class="bi bi-eye-fill"></i>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="admin-empty"
                                >
                                    <i class="bi bi-truck"></i>

                                    Aucune ambulance actuellement dispatchable
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    {{-- =========================================================
         INTERVENTIONS ACTIVES
    ========================================================== --}}

    <section class="admin-card admin-interventions">

        <header class="admin-card-header">

            <div>

                <div class="admin-card-title">

                    <span class="admin-card-title-icon">
                        <i class="bi bi-activity"></i>
                    </span>

                    Interventions actives

                </div>

                <div class="admin-card-subtitle">
                    Missions actuellement engagées
                </div>

            </div>


            <div class="active-indicator">

                <span></span>

                <strong id="active-interventions-badge">
                    {{ $interventionsActives->count() }}
                </strong>

                active{{ $interventionsActives->count() > 1 ? 's' : '' }}

            </div>

        </header>


        <div class="admin-table-scroll">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Intervention</th>
                        <th>Alerte</th>
                        <th>Ambulance</th>
                        <th>Ambulancier</th>
                        <th>Statut</th>
                        <th>Affectée</th>
                        <th></th>
                    </tr>
                </thead>


                <tbody id="active-interventions-table">

                    @forelse($interventionsActives as $intervention)

                        @php
                            $meta =
                                $interventionStatusMeta[$intervention->statut]
                                ?? [
                                    'label' => ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $intervention->statut ?? 'inconnu'
                                        )
                                    ),
                                    'class' => 'int-affectee',
                                ];
                        @endphp


                        <tr>

                            <td>

                                <span class="table-primary-text">
                                    #{{ $intervention->id }}
                                </span>

                            </td>


                            <td>

                                <span class="table-primary-text">
                                    {{ $intervention->alerte?->reference
                                        ?: (
                                            $intervention->alerte_id
                                                ? '#'.$intervention->alerte_id
                                                : '—'
                                        )
                                    }}
                                </span>

                            </td>


                            <td>
                                {{ $intervention->ambulance?->immatriculation ?: '—' }}
                            </td>


                            <td>
                                {{ $intervention->ambulancier?->name ?: '—' }}
                            </td>


                            <td>

                                <span
                                    class="
                                        admin-status
                                        {{ $meta['class'] }}
                                    "
                                >
                                    {{ $meta['label'] }}
                                </span>

                            </td>


                            <td>
                                {{ $intervention->affectee_at?->diffForHumans() ?? '—' }}
                            </td>


                            <td>

                                @if($intervention->alerte_id)

                                    <a
                                        href="{{ route('alertes.show', $intervention->alerte_id) }}"
                                        class="admin-view-button"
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
                                colspan="7"
                                class="admin-empty"
                            >
                                <i class="bi bi-check-circle-fill"></i>

                                Aucune intervention active
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- =========================================================
         ACTIVITÉ RÉCENTE
    ========================================================== --}}

    <section class="admin-card">

        <header class="admin-card-header">

            <div>

                <div class="admin-card-title">

                    <span class="admin-card-title-icon">
                        <i class="bi bi-clock-history"></i>
                    </span>

                    Activité récente

                </div>

                <div class="admin-card-subtitle">
                    Derniers signalements enregistrés
                </div>

            </div>


            <a
                href="{{ route('alertes.index') }}"
                class="admin-view-button"
                title="Voir toutes les alertes"
            >
                <i class="bi bi-arrow-right"></i>
            </a>

        </header>


        <div class="admin-table-scroll">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Alerte</th>
                        <th>Victime</th>
                        <th>Description</th>
                        <th>Niveau</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>


                <tbody id="recent-activity-table">

                    @forelse($alertesRecentes as $alerte)

                        @php
                            $student = $alerte->etudiant;

                            $patient =
                                trim(
                                    ($alerte->victime_prenom ?? '')
                                    . ' '
                                    . ($alerte->victime_nom ?? '')
                                );

                            if ($patient === '' && $student) {
                                $patient =
                                    trim(
                                        ($student->prenom ?? '')
                                        . ' '
                                        . ($student->nom ?? '')
                                    );
                            }

                            if ($patient === '') {
                                $patient = 'Non renseigné';
                            }

                            $statusMeta =
                                $alerteStatusMeta[$alerte->statut_v2]
                                ?? [
                                    'label' =>
                                        ucfirst(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $alerte->statut_v2 ?? 'inconnu'
                                            )
                                        ),

                                    'class' =>
                                        'status-soumise',
                                ];

                            $level =
                                $alerte->niveau_evalue
                                ?? $alerte->niveau_signale
                                ?? $alerte->niveau_urgence
                                ?? 'normale';

                            $level =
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
                                    : 'normale';
                        @endphp


                        <tr>

                            <td>

                                <span class="table-primary-text">
                                    {{ $alerte->reference ?: '#'.$alerte->id }}
                                </span>

                            </td>


                            <td>
                                {{ $patient }}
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
                                        urgency-badge
                                        urgency-{{ $level }}
                                    "
                                >
                                    {{ match($level) {
                                        'critique' => 'Critique',
                                        'elevee' => 'Élevée',
                                        default => 'Normale',
                                    } }}
                                </span>

                            </td>


                            <td>

                                <span
                                    class="
                                        admin-status
                                        {{ $statusMeta['class'] }}
                                    "
                                >
                                    {{ $statusMeta['label'] }}
                                </span>

                            </td>


                            <td>
                                {{ $alerte->date_heure?->diffForHumans() ?? '—' }}
                            </td>


                            <td>

                                <a
                                    href="{{ route('alertes.show', $alerte->id) }}"
                                    class="admin-view-button"
                                    title="Voir"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="admin-empty"
                            >
                                <i class="bi bi-inbox-fill"></i>

                                Aucune activité récente
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- SYNCHRONISATION --}}

    <div class="admin-sync">

        <div class="admin-sync-state">
            <span></span>
            Actualisation temps réel activée
        </div>


        <div id="admin-last-sync">
            Dernière synchronisation :
            {{ now()->format('H:i:s') }}
        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>
'use strict';

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | URLS
        |--------------------------------------------------------------------------
        */

        const dashboardUrls = {
            stats:
                @json(route('dashboard.stats')),

            data:
                @json(route('dashboard.data')),

            activity:
                @json(route('dashboard.activite-recente')),

            charts:
                @json(route('dashboard.graphiques')),

            interventions:
                @json(route('interventions.index')),

            alertsBase:
                @json(url('/alertes')),

            ambulancesBase:
                @json(url('/ambulances')),
        };


        /*
        |--------------------------------------------------------------------------
        | STATUTS
        |--------------------------------------------------------------------------
        */

        const alertStatusMeta = {
            soumise: {
                label: 'Soumise',
                className: 'status-soumise'
            },

            validee: {
                label: 'Validée',
                className: 'status-validee'
            },

            en_dispatch: {
                label: 'En dispatch',
                className: 'status-en-dispatch'
            },

            en_attente_ressource: {
                label: 'Attente ressource',
                className: 'status-attente'
            },

            affectee: {
                label: 'Affectée',
                className: 'status-affectee'
            },

            en_intervention: {
                label: 'En intervention',
                className: 'status-intervention'
            },

            cloturee: {
                label: 'Clôturée',
                className: 'status-cloturee'
            },

            annulee: {
                label: 'Annulée',
                className: 'status-annulee'
            }
        };


        const interventionStatusMeta = {
            affectee: {
                label: 'Affectée',
                className: 'int-affectee'
            },

            acceptee: {
                label: 'Acceptée',
                className: 'int-acceptee'
            },

            en_route: {
                label: 'En route',
                className: 'int-en-route'
            },

            sur_place: {
                label: 'Sur place',
                className: 'int-sur-place'
            },

            prise_en_charge: {
                label: 'Prise en charge',
                className: 'int-prise-en-charge'
            },

            en_transport: {
                label: 'En transport',
                className: 'int-en-transport'
            },

            terminee: {
                label: 'Terminée',
                className: 'int-terminee'
            },

            refusee: {
                label: 'Refusée',
                className: 'int-refusee'
            },

            annulee: {
                label: 'Annulée',
                className: 'int-annulee'
            }
        };


        const activeInterventionStatuses = [
            'affectee',
            'acceptee',
            'en_route',
            'sur_place',
            'prise_en_charge',
            'en_transport'
        ];


        /*
        |--------------------------------------------------------------------------
        | CHARTS
        |--------------------------------------------------------------------------
        */

        let alertEvolutionChart =
            null;

        let alertStatusChart =
            null;

        let fleetChart =
            null;

        let selectedPeriod =
            30;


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
                        method: 'GET',

                        credentials:
                            'same-origin',

                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        cache:
                            'no-store'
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
        | ESCAPE HTML
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | SAFE NUMBER
        |--------------------------------------------------------------------------
        */

        function integerValue(
            value
        ) {
            const parsed =
                Number.parseInt(
                    value,
                    10
                );

            return Number.isFinite(parsed)
                ? parsed
                : 0;
        }


        /*
        |--------------------------------------------------------------------------
        | HORLOGE
        |--------------------------------------------------------------------------
        */

        function updateClock()
        {
            const clock =
                document.getElementById(
                    'admin-live-clock'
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
        | STATS
        |--------------------------------------------------------------------------
        */

        async function loadStats()
        {
            const response =
                await fetchJson(
                    dashboardUrls.stats
                );


            if (
                !response.success
                ||
                !response.data
            ) {
                return;
            }


            const data =
                response.data;

            const alertes =
                data.alertes || {};

            const ambulances =
                data.ambulances || {};

            const interventions =
                data.interventions || {};

            const utilisateurs =
                data.utilisateurs || {};


            setText(
                'kpi-alertes-total',
                alertes.total
            );

            setText(
                'kpi-alertes-actives',
                alertes.en_cours
            );

            setText(
                'kpi-alertes-critiques',
                alertes.critiques
            );

            setText(
                'kpi-alertes-today',
                alertes.aujourdhui
            );

            setText(
                'kpi-alertes-attente',
                alertes.en_attente_ressource
            );

            setText(
                'kpi-alertes-dispatch',
                alertes.en_dispatch
            );

            setText(
                'kpi-ambulances-disponibles',
                ambulances.disponibles
            );

            setText(
                'kpi-ambulances-intervention',
                ambulances.en_intervention
            );

            setText(
                'kpi-interventions-actives',
                interventions.actives
            );

            setText(
                'kpi-users-actifs',
                utilisateurs.actifs
            );


            /*
             * Bloc opérationnel.
             */

            setText(
                'ops-disponibles',
                ambulances.disponibles
            );

            setText(
                'ops-en-intervention',
                ambulances.en_intervention
            );

            setText(
                'ops-maintenance',
                ambulances.maintenance
            );

            setText(
                'ops-ambulanciers',
                utilisateurs.ambulanciers_actifs
            );

            setText(
                'priority-critical-count',
                alertes.critiques
            );

            setText(
                'queue-waiting-count',
                alertes.en_attente_ressource
            );


            const dispatchCountElement =
                document.getElementById(
                    'queue-dispatch-count'
                );

            if (dispatchCountElement) {
                dispatchCountElement.textContent =
                    integerValue(
                        alertes.en_dispatch
                    )
                    + ' en dispatch';
            }


            updateFleetChart(
                {
                    disponibles:
                        integerValue(
                            ambulances.disponibles
                        ),

                    enIntervention:
                        integerValue(
                            ambulances.en_intervention
                        ),

                    maintenance:
                        integerValue(
                            ambulances.maintenance
                        ),

                    horsService:
                        integerValue(
                            ambulances.hors_service
                        )
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | DATA ADMIN
        |--------------------------------------------------------------------------
        */

        async function loadDashboardData()
        {
            const response =
                await fetchJson(
                    dashboardUrls.data
                );


            if (
                !response.success
                ||
                !response.data
            ) {
                return;
            }


            renderAmbulances(
                response.data
                    .ambulances_disponibles
                || []
            );


            renderQueue(
                response.data
                    .file_attente
                || []
            );


            renderCriticalAlerts(
                response.data
                    .alertes_critiques
                || []
            );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBULANCES
        |--------------------------------------------------------------------------
        */

        function renderAmbulances(
            ambulances
        ) {
            const tbody =
                document.getElementById(
                    'dispatchable-ambulances-table'
                );


            const badge =
                document.getElementById(
                    'dispatchable-ambulances-badge'
                );


            if (badge) {
                badge.textContent =
                    Array.isArray(ambulances)
                        ? ambulances.length
                        : 0;
            }


            if (!tbody) {
                return;
            }


            if (
                !Array.isArray(ambulances)
                ||
                ambulances.length === 0
            ) {
                tbody.innerHTML =
                    `
                        <tr>

                            <td
                                colspan="5"
                                class="admin-empty"
                            >

                                <i class="bi bi-truck"></i>

                                Aucune ambulance actuellement dispatchable

                            </td>

                        </tr>
                    `;

                return;
            }


            tbody.innerHTML =
                ambulances
                    .map(
                        ambulance => {

                            const vehicle =
                                [
                                    ambulance.marque,
                                    ambulance.modele
                                ]
                                .filter(Boolean)
                                .join(' ');


                            const safeId =
                                Number.parseInt(
                                    ambulance.id,
                                    10
                                );


                            return `
                                <tr>

                                    <td>

                                        <span
                                            class="table-primary-text"
                                        >
                                            ${escapeHtml(
                                                ambulance.immatriculation
                                                || '—'
                                            )}
                                        </span>

                                        <span
                                            class="table-secondary-text"
                                        >
                                            ${escapeHtml(
                                                vehicle
                                                || 'Véhicule'
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            ambulance.ambulancier
                                            || 'Non affectée'
                                        )}

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                admin-status
                                                status-intervention
                                            "
                                        >
                                            Opérationnelle
                                        </span>

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                admin-status
                                                status-intervention
                                            "
                                        >
                                            Disponible
                                        </span>

                                    </td>


                                    <td>

                                        <a
                                            href="${
                                                dashboardUrls
                                                    .ambulancesBase
                                            }/${
                                                safeId
                                            }"
                                            class="admin-view-button"
                                            title="Voir"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                    </td>

                                </tr>
                            `;
                        }
                    )
                    .join('');
        }


        /*
        |--------------------------------------------------------------------------
        | FILE D'ATTENTE PRIORITAIRE
        |--------------------------------------------------------------------------
        */

        function renderQueue(
            alertes
        ) {
            const tbody =
                document.getElementById(
                    'dispatch-queue-table'
                );

            const badge =
                document.getElementById(
                    'queue-waiting-count'
                );


            if (badge) {
                badge.textContent =
                    Array.isArray(alertes)
                        ? alertes.length
                        : 0;
            }


            if (!tbody) {
                return;
            }


            if (
                !Array.isArray(alertes)
                ||
                alertes.length === 0
            ) {
                tbody.innerHTML =
                    `
                        <tr>

                            <td
                                colspan="7"
                                class="admin-empty"
                            >

                                <i class="bi bi-check-circle-fill"></i>

                                Aucune alerte n'attend actuellement de ressource

                            </td>

                        </tr>
                    `;

                return;
            }


            tbody.innerHTML =
                alertes
                    .map(
                        alerte => {

                            const urgency =
                                getUrgencyMeta(
                                    alerte.niveau
                                );


                            const position =
                                integerValue(
                                    alerte.position
                                );


                            const safeId =
                                Number.parseInt(
                                    alerte.id,
                                    10
                                );


                            const queueClass =
                                [
                                    'critique',
                                    'elevee',
                                    'normale'
                                ]
                                .includes(
                                    alerte.niveau
                                )
                                    ? alerte.niveau
                                    : 'normale';


                            const reevaluation =
                                alerte.reevaluee
                                    ? `
                                        <span class="queue-reevaluated">
                                            <i class="bi bi-arrow-repeat"></i>
                                            Réévaluée
                                        </span>
                                    `
                                    : '';


                            const alertUrl =
                                alerte.url
                                    ? escapeHtml(
                                        alerte.url
                                    )
                                    : (
                                        dashboardUrls
                                            .alertsBase
                                        + '/'
                                        + safeId
                                    );


                            return `
                                <tr class="queue-row">

                                    <td>

                                        <span
                                            class="
                                                queue-position
                                                ${queueClass}
                                            "
                                        >
                                            ${position}
                                        </span>

                                    </td>


                                    <td>

                                        <div class="queue-alert-reference">

                                            <span
                                                class="table-primary-text"
                                            >
                                                ${escapeHtml(
                                                    alerte.reference
                                                    || '#'
                                                    + safeId
                                                )}
                                            </span>

                                            ${reevaluation}

                                        </div>


                                        ${
                                            alerte.type_urgence
                                                ? `
                                                    <span
                                                        class="table-secondary-text"
                                                    >
                                                        ${escapeHtml(
                                                            alerte.type_urgence
                                                        )}
                                                    </span>
                                                `
                                                : ''
                                        }

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            alerte.patient
                                            || 'Non renseigné'
                                        )}

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                urgency-badge
                                                ${urgency.className}
                                            "
                                        >
                                            ${escapeHtml(
                                                urgency.label
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        <span
                                            class="queue-location"
                                            title="${
                                                escapeHtml(
                                                    alerte.localisation
                                                    || ''
                                                )
                                            }"
                                        >
                                            ${escapeHtml(
                                                truncate(
                                                    alerte.localisation
                                                    || 'Non renseignée',
                                                    38
                                                )
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        <span class="queue-age">

                                            <i class="bi bi-clock"></i>

                                            ${escapeHtml(
                                                alerte.cree_il_y_a
                                                || '—'
                                            )}

                                        </span>

                                    </td>


                                    <td>

                                        <a
                                            href="${alertUrl}"
                                            class="admin-view-button"
                                            title="Ouvrir l'alerte"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                    </td>

                                </tr>
                            `;
                        }
                    )
                    .join('');
        }


        /*
        |--------------------------------------------------------------------------
        | ALERTES CRITIQUES
        |--------------------------------------------------------------------------
        */

        function renderCriticalAlerts(
            alertes
        ) {
            const tbody =
                document.getElementById(
                    'critical-alerts-table'
                );


            const badge =
                document.getElementById(
                    'critical-alerts-badge'
                );


            if (badge) {
                badge.textContent =
                    Array.isArray(alertes)
                        ? alertes.length
                        : 0;
            }


            if (!tbody) {
                return;
            }


            if (
                !Array.isArray(alertes)
                ||
                alertes.length === 0
            ) {
                tbody.innerHTML =
                    `
                        <tr>

                            <td
                                colspan="5"
                                class="admin-empty"
                            >

                                <i class="bi bi-shield-check"></i>

                                Aucune alerte critique active

                            </td>

                        </tr>
                    `;

                return;
            }


            tbody.innerHTML =
                alertes
                    .map(
                        alerte => {

                            const status =
                                getAlertStatusMeta(
                                    alerte.statut
                                );


                            const safeId =
                                Number.parseInt(
                                    alerte.id,
                                    10
                                );


                            return `
                                <tr>

                                    <td>

                                        <span
                                            class="table-primary-text"
                                        >
                                            ${escapeHtml(
                                                alerte.reference
                                                || '#'
                                                + safeId
                                            )}
                                        </span>

                                        <span
                                            class="table-secondary-text"
                                        >
                                            ${escapeHtml(
                                                alerte.date
                                                || ''
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            alerte.patient
                                            || 'Non renseigné'
                                        )}

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            truncate(
                                                alerte.localisation
                                                || 'Non renseignée',
                                                30
                                            )
                                        )}

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                admin-status
                                                ${status.className}
                                            "
                                        >
                                            ${escapeHtml(
                                                status.label
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        <a
                                            href="${
                                                dashboardUrls
                                                    .alertsBase
                                            }/${
                                                safeId
                                            }"
                                            class="admin-view-button"
                                            title="Voir"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                    </td>

                                </tr>
                            `;
                        }
                    )
                    .join('');
        }


        /*
        |--------------------------------------------------------------------------
        | ACTIVITÉ RÉCENTE
        |--------------------------------------------------------------------------
        */

        async function loadRecentActivity()
        {
            const response =
                await fetchJson(
                    dashboardUrls.activity
                    + '?limit=6'
                );


            if (
                !response.success
                ||
                !Array.isArray(
                    response.data
                )
            ) {
                return;
            }


            renderRecentActivity(
                response.data
            );
        }


        function renderRecentActivity(
            alertes
        ) {
            const tbody =
                document.getElementById(
                    'recent-activity-table'
                );


            if (!tbody) {
                return;
            }


            if (alertes.length === 0) {
                tbody.innerHTML =
                    `
                        <tr>

                            <td
                                colspan="7"
                                class="admin-empty"
                            >

                                <i class="bi bi-inbox-fill"></i>

                                Aucune activité récente

                            </td>

                        </tr>
                    `;

                return;
            }


            tbody.innerHTML =
                alertes
                    .map(
                        alerte => {

                            const status =
                                getAlertStatusMeta(
                                    alerte.statut
                                );


                            const urgency =
                                getUrgencyMeta(
                                    alerte.niveau
                                );


                            const safeId =
                                Number.parseInt(
                                    alerte.id,
                                    10
                                );


                            return `
                                <tr>

                                    <td>

                                        <span
                                            class="table-primary-text"
                                        >
                                            ${escapeHtml(
                                                alerte.reference
                                                || '#'
                                                + safeId
                                            )}
                                        </span>

                                    </td>


                                    <td>
                                        ${escapeHtml(
                                            alerte.patient
                                            || 'Non renseigné'
                                        )}
                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            truncate(
                                                alerte.description
                                                || 'Aucune description',
                                                45
                                            )
                                        )}

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                urgency-badge
                                                ${urgency.className}
                                            "
                                        >
                                            ${escapeHtml(
                                                urgency.label
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                admin-status
                                                ${status.className}
                                            "
                                        >
                                            ${escapeHtml(
                                                status.label
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            alerte.date
                                            || '—'
                                        )}

                                    </td>


                                    <td>

                                        <a
                                            href="${
                                                dashboardUrls
                                                    .alertsBase
                                            }/${
                                                safeId
                                            }"
                                            class="admin-view-button"
                                            title="Voir"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                    </td>

                                </tr>
                            `;
                        }
                    )
                    .join('');
        }


        /*
        |--------------------------------------------------------------------------
        | INTERVENTIONS ACTIVES
        |--------------------------------------------------------------------------
        */

        async function loadActiveInterventions()
        {
            const response =
                await fetchJson(
                    dashboardUrls.interventions
                );


            if (!response.success) {
                return;
            }


            const raw =
                response.data ?? [];


            const collection =
                Array.isArray(raw)
                    ? raw
                    : (
                        Array.isArray(raw.data)
                            ? raw.data
                            : []
                    );


            const interventions =
                collection.filter(
                    intervention =>
                        activeInterventionStatuses
                            .includes(
                                intervention.statut
                            )
                );


            renderInterventions(
                interventions
            );
        }


        function renderInterventions(
            interventions
        ) {
            const tbody =
                document.getElementById(
                    'active-interventions-table'
                );


            const badge =
                document.getElementById(
                    'active-interventions-badge'
                );


            if (badge) {
                badge.textContent =
                    interventions.length;
            }


            if (!tbody) {
                return;
            }


            if (interventions.length === 0) {
                tbody.innerHTML =
                    `
                        <tr>

                            <td
                                colspan="7"
                                class="admin-empty"
                            >

                                <i class="bi bi-check-circle-fill"></i>

                                Aucune intervention active

                            </td>

                        </tr>
                    `;

                return;
            }


            tbody.innerHTML =
                interventions
                    .map(
                        intervention => {

                            const alerte =
                                intervention.alerte
                                || {};


                            const ambulance =
                                intervention.ambulance
                                || {};


                            const ambulancier =
                                intervention.ambulancier
                                || {};


                            const status =
                                getInterventionStatusMeta(
                                    intervention.statut
                                );


                            const safeAlertId =
                                Number.parseInt(
                                    alerte.id,
                                    10
                                );


                            return `
                                <tr>

                                    <td>

                                        <span
                                            class="table-primary-text"
                                        >
                                            #${escapeHtml(
                                                intervention.id
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        <span
                                            class="table-primary-text"
                                        >
                                            ${escapeHtml(
                                                alerte.reference
                                                || (
                                                    alerte.id
                                                        ? '#'
                                                        + alerte.id
                                                        : '—'
                                                )
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            ambulance.immatriculation
                                            || '—'
                                        )}

                                    </td>


                                    <td>

                                        ${escapeHtml(
                                            ambulancier.name
                                            || '—'
                                        )}

                                    </td>


                                    <td>

                                        <span
                                            class="
                                                admin-status
                                                ${status.className}
                                            "
                                        >
                                            ${escapeHtml(
                                                status.label
                                            )}
                                        </span>

                                    </td>


                                    <td>

                                        ${formatDateTime(
                                            intervention.affectee_at
                                        )}

                                    </td>


                                    <td>

                                        ${
                                            alerte.id
                                                ? `
                                                    <a
                                                        href="${
                                                            dashboardUrls
                                                                .alertsBase
                                                        }/${
                                                            safeAlertId
                                                        }"
                                                        class="admin-view-button"
                                                        title="Voir"
                                                    >
                                                        <i
                                                            class="
                                                                bi
                                                                bi-eye-fill
                                                            "
                                                        ></i>
                                                    </a>
                                                `
                                                : ''
                                        }

                                    </td>

                                </tr>
                            `;
                        }
                    )
                    .join('');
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
                    dashboardUrls.charts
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
                    .alertes_par_jour
                || []
            );


            updateStatusChart(
                response.data
                    .alertes_par_statut
                || []
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHART EVOLUTION
        |--------------------------------------------------------------------------
        */

        function updateEvolutionChart(
            data
        ) {
            if (
                typeof Chart ===
                'undefined'
            ) {
                return;
            }


            const canvas =
                document.getElementById(
                    'admin-alerts-chart'
                );


            if (!canvas) {
                return;
            }


            const labels =
                data.map(
                    item =>
                        formatShortDate(
                            item.date
                        )
                );


            const values =
                data.map(
                    item =>
                        integerValue(
                            item.total
                        )
                );


            if (alertEvolutionChart) {
                alertEvolutionChart.destroy();
            }


            alertEvolutionChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'line',

                        data: {
                            labels:
                                labels,

                            datasets: [
                                {
                                    label:
                                        'Alertes',

                                    data:
                                        values,

                                    borderColor:
                                        '#dc2626',

                                    backgroundColor:
                                        'rgba(220, 38, 38, .08)',

                                    borderWidth:
                                        2,

                                    fill:
                                        true,

                                    tension:
                                        .35,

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
        | CHART STATUTS
        |--------------------------------------------------------------------------
        */

        function updateStatusChart(
            data
        ) {
            if (
                typeof Chart ===
                'undefined'
            ) {
                return;
            }


            const canvas =
                document.getElementById(
                    'admin-status-chart'
                );


            if (!canvas) {
                return;
            }


            const colors = {
                soumise:
                    '#3b82f6',

                validee:
                    '#8b5cf6',

                en_dispatch:
                    '#f59e0b',

                en_attente_ressource:
                    '#f97316',

                affectee:
                    '#0ea5e9',

                en_intervention:
                    '#10b981',

                cloturee:
                    '#64748b',

                annulee:
                    '#ef4444'
            };


            if (alertStatusChart) {
                alertStatusChart.destroy();
            }


            alertStatusChart =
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
                                        || getAlertStatusMeta(
                                            item.statut
                                        ).label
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
                                    display:
                                        false
                                }
                            }
                        }
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CHART PARC
        |--------------------------------------------------------------------------
        */

        function updateFleetChart(
            stats
        ) {
            if (
                typeof Chart ===
                'undefined'
            ) {
                return;
            }


            const canvas =
                document.getElementById(
                    'admin-fleet-chart'
                );


            if (!canvas) {
                return;
            }


            if (fleetChart) {
                fleetChart.destroy();
            }


            fleetChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'bar',

                        data: {
                            labels: [
                                'Dispatchables',
                                'Intervention',
                                'Maintenance',
                                'Hors service'
                            ],

                            datasets: [
                                {
                                    data: [
                                        stats.disponibles,
                                        stats.enIntervention,
                                        stats.maintenance,
                                        stats.horsService
                                    ],

                                    backgroundColor: [
                                        '#10b981',
                                        '#8b5cf6',
                                        '#f59e0b',
                                        '#ef4444'
                                    ],

                                    borderRadius:
                                        6,

                                    borderSkipped:
                                        false
                                }
                            ]
                        },

                        options: {
                            responsive:
                                true,

                            maintainAspectRatio:
                                false,

                            plugins: {
                                legend: {
                                    display:
                                        false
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
                                                8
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
                                                9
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
        | HELPERS STATUTS
        |--------------------------------------------------------------------------
        */

        function getAlertStatusMeta(
            status
        ) {
            if (
                status
                &&
                alertStatusMeta[status]
            ) {
                return alertStatusMeta[
                    status
                ];
            }


            return {
                label:
                    humanize(
                        status
                        || 'Inconnu'
                    ),

                className:
                    'status-soumise'
            };
        }


        function getInterventionStatusMeta(
            status
        ) {
            if (
                status
                &&
                interventionStatusMeta[
                    status
                ]
            ) {
                return interventionStatusMeta[
                    status
                ];
            }


            return {
                label:
                    humanize(
                        status
                        || 'Inconnu'
                    ),

                className:
                    'int-affectee'
            };
        }


        function getUrgencyMeta(
            urgency
        ) {
            switch (urgency) {

                case 'critique':

                    return {
                        label:
                            'Critique',

                        className:
                            'urgency-critique'
                    };


                case 'elevee':

                    return {
                        label:
                            'Élevée',

                        className:
                            'urgency-elevee'
                    };


                default:

                    return {
                        label:
                            'Normale',

                        className:
                            'urgency-normale'
                    };
            }
        }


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


            if (element) {
                element.textContent =
                    integerValue(
                        value
                    );
            }
        }


        function truncate(
            value,
            maxLength
        ) {
            const string =
                String(value || '');


            if (
                string.length
                <= maxLength
            ) {
                return string;
            }


            return string
                .slice(
                    0,
                    maxLength
                )
                + '…';
        }


        function humanize(
            value
        ) {
            const string =
                String(value || '')
                    .replaceAll(
                        '_',
                        ' '
                    );


            if (!string) {
                return '';
            }


            return string
                .charAt(0)
                .toUpperCase()
                + string.slice(1);
        }


        function formatShortDate(
            date
        ) {
            if (!date) {
                return '';
            }


            const parsed =
                new Date(
                    date + 'T00:00:00'
                );


            if (
                Number.isNaN(
                    parsed.getTime()
                )
            ) {
                return date;
            }


            return parsed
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


        function formatDateTime(
            value
        ) {
            if (!value) {
                return '—';
            }


            const date =
                new Date(
                    value
                );


            if (
                Number.isNaN(
                    date.getTime()
                )
            ) {
                return '—';
            }


            return date
                .toLocaleString(
                    'fr-FR',
                    {
                        day:
                            '2-digit',

                        month:
                            '2-digit',

                        hour:
                            '2-digit',

                        minute:
                            '2-digit'
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | SYNCHRONISATION
        |--------------------------------------------------------------------------
        */

        function updateLastSync()
        {
            const element =
                document.getElementById(
                    'admin-last-sync'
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


        async function refreshDashboard(
            withCharts = true
        ) {
            const button =
                document.getElementById(
                    'refresh-dashboard-button'
                );


            button?.setAttribute(
                'disabled',
                'disabled'
            );


            try {
                const operations = [
                    loadStats(),
                    loadDashboardData(),
                    loadRecentActivity(),
                    loadActiveInterventions()
                ];


                if (withCharts) {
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


        /*
        |--------------------------------------------------------------------------
        | REFRESH MANUEL
        |--------------------------------------------------------------------------
        */

        document
            .getElementById(
                'refresh-dashboard-button'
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
        | PÉRIODES GRAPHIQUES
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
                                        item.classList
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
                                ) || 30;


                            loadCharts(
                                selectedPeriod
                            );
                        }
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | REALTIME
        |--------------------------------------------------------------------------
        */

        let realtimeTimer =
            null;


        window.addEventListener(
            'ambulance:realtime',
            function () {

                clearTimeout(
                    realtimeTimer
                );


                realtimeTimer =
                    setTimeout(
                        function () {

                            if (
                                document.visibilityState
                                === 'visible'
                            ) {
                                refreshDashboard(
                                    true
                                );
                            }

                        },
                        700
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


        updateFleetChart({
            disponibles:
                {{ (int) ($stats['ambulances_disponibles'] ?? 0) }},

            enIntervention:
                {{ (int) ($stats['ambulances_en_intervention'] ?? 0) }},

            maintenance:
                {{ (int) ($stats['ambulances_maintenance'] ?? 0) }},

            horsService:
                {{ (int) ($stats['ambulances_hors_service'] ?? 0) }}
        });

    }
);
</script>

@endpush