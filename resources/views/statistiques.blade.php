{{-- resources/views/statistiques.blade.php --}}

@extends('layouts.app')

@section('title', 'Statistiques | Administration')

@php
    $variation =
        (float) (
            $stats['alertes']['variation_mois']
            ?? 0
        );

    $variationPositive =
        $variation >= 0;

    $temps =
        $stats['temps_moyen']
        ?? null;

    $ambulancesTotal =
        (int) (
            $stats['ambulances']['total']
            ?? 0
        );

    $ambulancesDispatch =
        (int) (
            $stats['ambulances']['disponibles_dispatch']
            ?? 0
        );

    $dispatchPercent =
        $ambulancesTotal > 0
            ? round(
                (
                    $ambulancesDispatch
                    / $ambulancesTotal
                )
                * 100
            )
            : 0;
@endphp


@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES ADMIN V2
    |--------------------------------------------------------------------------
    */

    .statistics-v2 {
        --stats-red: #dc2626;
        --stats-red-dark: #991b1b;
        --stats-red-soft: #fef2f2;

        --stats-green: #059669;
        --stats-green-soft: #ecfdf5;

        --stats-blue: #2563eb;
        --stats-blue-soft: #eff6ff;

        --stats-purple: #7c3aed;
        --stats-purple-soft: #f5f3ff;

        --stats-orange: #d97706;
        --stats-orange-soft: #fffbeb;

        --stats-cyan: #0891b2;
        --stats-cyan-soft: #ecfeff;

        --stats-slate-950: #020617;
        --stats-slate-900: #0f172a;
        --stats-slate-800: #1e293b;
        --stats-slate-700: #334155;
        --stats-slate-600: #475569;
        --stats-slate-500: #64748b;
        --stats-slate-400: #94a3b8;
        --stats-slate-300: #cbd5e1;
        --stats-slate-200: #e2e8f0;
        --stats-slate-100: #f1f5f9;
        --stats-slate-50: #f8fafc;

        --stats-border:
            rgba(226, 232, 240, .92);

        --stats-shadow:
            0 12px 38px
            rgba(15, 23, 42, .07);

        --stats-shadow-lg:
            0 22px 60px
            rgba(15, 23, 42, .12);

        --stats-radius: 20px;

        --stats-transition:
            all .25s
            cubic-bezier(.4, 0, .2, 1);

        max-width: 1500px;

        margin: 0 auto;

        padding-bottom: 55px;

        animation:
            statsPageEnter
            .5s ease both;
    }


    @keyframes statsPageEnter {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    @keyframes statsPulse {
        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .38;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .stats-hero {
        position: relative;

        overflow: hidden;

        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 20px;

        flex-wrap: wrap;

        margin-bottom: 20px;

        padding:
            clamp(25px, 4vw, 42px);

        border-radius: 27px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 58%,
                #450a0a 100%
            );

        box-shadow:
            0 24px 65px
            rgba(15, 23, 42, .19);
    }


    .stats-hero::before {
        content: '';

        position: absolute;

        width: 420px;
        height: 420px;

        right: -150px;
        top: -245px;

        border-radius: 50%;

        background:
            rgba(220, 38, 38, .25);
    }


    .stats-hero::after {
        content: '';

        position: absolute;

        width: 270px;
        height: 270px;

        right: 27%;
        bottom: -215px;

        border-radius: 50%;

        background:
            rgba(37, 99, 235, .18);
    }


    .stats-hero-content,
    .stats-hero-actions {
        position: relative;

        z-index: 2;
    }


    .stats-eyebrow {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        margin-bottom: 12px;

        padding: 6px 11px;

        border:
            1px solid
            rgba(255, 255, 255, .14);

        border-radius: 999px;

        background:
            rgba(255, 255, 255, .08);

        color:
            rgba(255, 255, 255, .75);

        font-size: .62rem;

        font-weight: 850;

        text-transform: uppercase;

        letter-spacing: .05em;
    }


    .stats-eyebrow span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background: #4ade80;

        animation:
            statsPulse 1.4s infinite;
    }


    .stats-hero h1 {
        margin: 0 0 7px;

        font-size:
            clamp(1.7rem, 4vw, 2.55rem);

        font-weight: 950;

        letter-spacing: -.04em;
    }


    .stats-hero h1 strong {
        color: #fca5a5;
    }


    .stats-hero p {
        max-width: 650px;

        margin: 0;

        color:
            rgba(255, 255, 255, .62);

        font-size: .8rem;

        line-height: 1.65;
    }


    .stats-hero-actions {
        display: flex;

        align-items: center;

        justify-content: flex-end;

        gap: 8px;

        flex-wrap: wrap;
    }


    .stats-action {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        min-height: 40px;

        padding: 9px 14px;

        border:
            1px solid
            rgba(255, 255, 255, .14);

        border-radius: 11px;

        color: white;

        background:
            rgba(255, 255, 255, .09);

        text-decoration: none;

        font-size: .58rem;

        font-weight: 850;

        transition:
            var(--stats-transition);
    }


    .stats-action:hover {
        color: white;

        background:
            rgba(255, 255, 255, .16);

        transform:
            translateY(-2px);
    }


    .stats-action.primary {
        border-color: transparent;

        background:
            linear-gradient(
                135deg,
                #dc2626,
                #991b1b
            );
    }


    /*
    |--------------------------------------------------------------------------
    | MESSAGE
    |--------------------------------------------------------------------------
    */

    .stats-message {
        margin-bottom: 16px;

        padding: 12px 15px;

        border-radius: 13px;

        font-size: .65rem;
    }


    /*
    |--------------------------------------------------------------------------
    | KPI
    |--------------------------------------------------------------------------
    */

    .stats-kpi-grid {
        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 12px;

        margin-bottom: 20px;
    }


    .stats-kpi {
        position: relative;

        overflow: hidden;

        min-height: 142px;

        padding: 18px;

        border:
            1px solid
            var(--stats-border);

        border-radius: 18px;

        background: white;

        box-shadow:
            0 5px 18px
            rgba(15, 23, 42, .045);

        transition:
            var(--stats-transition);
    }


    .stats-kpi:hover {
        transform:
            translateY(-3px);

        box-shadow:
            var(--stats-shadow);
    }


    .stats-kpi-icon {
        width: 36px;
        height: 36px;

        display: grid;

        place-items: center;

        margin-bottom: 13px;

        border-radius: 10px;
    }


    .stats-kpi-icon.red {
        color:
            var(--stats-red);

        background:
            var(--stats-red-soft);
    }


    .stats-kpi-icon.orange {
        color:
            var(--stats-orange);

        background:
            var(--stats-orange-soft);
    }


    .stats-kpi-icon.green {
        color:
            var(--stats-green);

        background:
            var(--stats-green-soft);
    }


    .stats-kpi-icon.blue {
        color:
            var(--stats-blue);

        background:
            var(--stats-blue-soft);
    }


    .stats-kpi-icon.purple {
        color:
            var(--stats-purple);

        background:
            var(--stats-purple-soft);
    }


    .stats-kpi-icon.cyan {
        color:
            var(--stats-cyan);

        background:
            var(--stats-cyan-soft);
    }


    .stats-kpi-number {
        color:
            var(--stats-slate-950);

        font-size: 1.75rem;

        line-height: 1;

        font-weight: 950;

        letter-spacing: -.04em;
    }


    .stats-kpi-label {
        margin-top: 7px;

        color:
            var(--stats-slate-600);

        font-size: .61rem;

        font-weight: 850;
    }


    .stats-kpi-caption {
        margin-top: 4px;

        color:
            var(--stats-slate-400);

        font-size: .49rem;
    }


    .stats-kpi-trend {
        display: inline-flex;

        align-items: center;

        gap: 4px;

        margin-top: 7px;

        padding: 3px 6px;

        border-radius: 999px;

        font-size: .45rem;

        font-weight: 850;
    }


    .stats-kpi-trend.up {
        color: #047857;
        background: #ecfdf5;
    }


    .stats-kpi-trend.down {
        color: #b91c1c;
        background: #fef2f2;
    }


    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    .stats-card {
        overflow: hidden;

        border:
            1px solid
            var(--stats-border);

        border-radius:
            var(--stats-radius);

        background: white;

        box-shadow:
            var(--stats-shadow);
    }


    .stats-card-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        min-height: 58px;

        padding: 14px 17px;

        border-bottom:
            1px solid
            var(--stats-border);
    }


    .stats-card-title {
        display: flex;

        align-items: center;

        gap: 9px;

        color:
            var(--stats-slate-800);

        font-size: .74rem;

        font-weight: 900;
    }


    .stats-card-icon {
        width: 31px;
        height: 31px;

        display: grid;

        place-items: center;

        border-radius: 9px;

        color:
            var(--stats-red);

        background:
            var(--stats-red-soft);
    }


    .stats-card-subtitle {
        margin-top: 2px;

        color:
            var(--stats-slate-400);

        font-size: .5rem;
    }


    .stats-card-body {
        padding: 18px;
    }


    /*
    |--------------------------------------------------------------------------
    | DÉTAILS OPÉRATIONNELS
    |--------------------------------------------------------------------------
    */

    .operations-grid {
        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 14px;

        margin-bottom: 20px;
    }


    .operation-list {
        display: flex;

        flex-direction: column;
    }


    .operation-row {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 10px;

        padding: 9px 0;

        border-bottom:
            1px solid
            var(--stats-slate-100);
    }


    .operation-row:last-child {
        border-bottom: 0;
    }


    .operation-label {
        display: flex;

        align-items: center;

        gap: 7px;

        color:
            var(--stats-slate-500);

        font-size: .55rem;
    }


    .operation-dot {
        width: 6px;
        height: 6px;

        flex-shrink: 0;

        border-radius: 50%;
    }


    .operation-dot.green {
        background: #10b981;
    }

    .operation-dot.orange {
        background: #f59e0b;
    }

    .operation-dot.red {
        background: #ef4444;
    }

    .operation-dot.blue {
        background: #3b82f6;
    }

    .operation-dot.purple {
        background: #8b5cf6;
    }

    .operation-dot.slate {
        background: #64748b;
    }


    .operation-value {
        color:
            var(--stats-slate-900);

        font-size: .61rem;

        font-weight: 900;
    }


    /*
    |--------------------------------------------------------------------------
    | TEMPS
    |--------------------------------------------------------------------------
    */

    .time-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 9px;
    }


    .time-item {
        padding: 15px 10px;

        border-radius: 13px;

        text-align: center;

        background:
            var(--stats-slate-50);
    }


    .time-number {
        color:
            var(--stats-slate-900);

        font-size: 1.25rem;

        font-weight: 950;
    }


    .time-number.blue {
        color:
            var(--stats-blue);
    }


    .time-number.green {
        color:
            var(--stats-green);
    }


    .time-number.red {
        color:
            var(--stats-red);
    }


    .time-label {
        display: block;

        margin-top: 4px;

        color:
            var(--stats-slate-400);

        font-size: .47rem;
    }


    /*
    |--------------------------------------------------------------------------
    | GRAPHIQUES
    |--------------------------------------------------------------------------
    */

    .charts-grid-main {
        display: grid;

        grid-template-columns:
            1.25fr .75fr;

        gap: 15px;

        margin-bottom: 15px;
    }


    .charts-grid-secondary {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 15px;

        margin-bottom: 15px;
    }


    .charts-grid-tertiary {
        display: grid;

        grid-template-columns:
            1fr 1fr;

        gap: 15px;

        margin-bottom: 20px;
    }


    .chart-box {
        position: relative;

        height: 290px;
    }


    .chart-box.small {
        height: 250px;
    }


    .period-buttons {
        display: flex;

        gap: 5px;
    }


    .period-button {
        padding: 5px 8px;

        border:
            1px solid
            var(--stats-slate-200);

        border-radius: 8px;

        color:
            var(--stats-slate-500);

        background: white;

        font-size: .48rem;

        font-weight: 850;
    }


    .period-button.active,
    .period-button:hover {
        color: white;

        border-color:
            var(--stats-red);

        background:
            var(--stats-red);
    }


    /*
    |--------------------------------------------------------------------------
    | TABLEAUX
    |--------------------------------------------------------------------------
    */

    .ranking-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 15px;
    }


    .stats-table-wrap {
        overflow-x: auto;
    }


    .stats-table {
        width: 100%;

        margin: 0;

        border-collapse: collapse;
    }


    .stats-table th {
        padding: 10px 12px;

        color:
            var(--stats-slate-400);

        background:
            var(--stats-slate-50);

        border-bottom:
            1px solid
            var(--stats-border);

        font-size: .47rem;

        font-weight: 900;

        text-transform: uppercase;

        letter-spacing: .05em;

        white-space: nowrap;
    }


    .stats-table td {
        padding: 11px 12px;

        border-bottom:
            1px solid
            var(--stats-slate-100);

        color:
            var(--stats-slate-600);

        font-size: .54rem;

        vertical-align: middle;
    }


    .stats-table tr:last-child td {
        border-bottom: 0;
    }


    .stats-table tbody tr:hover {
        background:
            #fafcff;
    }


    .ranking-number {
        width: 25px;
        height: 25px;

        display: grid;

        place-items: center;

        border-radius: 8px;

        color:
            var(--stats-slate-600);

        background:
            var(--stats-slate-100);

        font-size: .48rem;

        font-weight: 900;
    }


    .ranking-number.top {
        color: #92400e;

        background: #fef3c7;
    }


    .ranking-main {
        color:
            var(--stats-slate-900);

        font-weight: 850;
    }


    .ranking-sub {
        display: block;

        margin-top: 2px;

        color:
            var(--stats-slate-400);

        font-size: .44rem;
    }


    .ranking-count {
        display: inline-flex;

        padding: 4px 7px;

        border-radius: 999px;

        color:
            var(--stats-red);

        background:
            var(--stats-red-soft);

        font-size: .46rem;

        font-weight: 900;
    }


    /*
    |--------------------------------------------------------------------------
    | PROGRESS DISPONIBILITÉ
    |--------------------------------------------------------------------------
    */

    .dispatch-progress {
        margin-top: 14px;
    }


    .dispatch-progress-head {
        display: flex;

        justify-content: space-between;

        margin-bottom: 6px;

        color:
            var(--stats-slate-500);

        font-size: .5rem;
    }


    .dispatch-bar {
        height: 7px;

        overflow: hidden;

        border-radius: 999px;

        background:
            var(--stats-slate-100);
    }


    .dispatch-bar-value {
        height: 100%;

        border-radius: inherit;

        background:
            linear-gradient(
                90deg,
                #10b981,
                #059669
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1200px) {
        .stats-kpi-grid,
        .operations-grid {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .charts-grid-secondary {
            grid-template-columns:
                1fr 1fr;
        }

        .ranking-grid {
            grid-template-columns:
                1fr 1fr;
        }
    }


    @media (max-width: 900px) {
        .charts-grid-main,
        .charts-grid-tertiary {
            grid-template-columns: 1fr;
        }

        .ranking-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 700px) {
        .stats-hero-actions {
            width: 100%;

            justify-content: flex-start;
        }

        .charts-grid-secondary {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 550px) {
        .stats-kpi-grid,
        .operations-grid {
            grid-template-columns: 1fr;
        }

        .stats-hero {
            border-radius: 20px;
        }

        .time-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="statistics-v2">


    {{-- =========================================================
         HERO
    ========================================================== --}}

    <section class="stats-hero">

        <div class="stats-hero-content">

            <div class="stats-eyebrow">

                <span></span>

                Centre analytique administrateur

            </div>


            <h1>

                Statistiques
                <strong>Administratives</strong>

            </h1>


            <p>

                Analysez l'activité des alertes,
                des interventions, des ambulances,
                des étudiants et des équipes opérationnelles.

            </p>

        </div>


        <div class="stats-hero-actions">

            <a
                href="{{ route('statistiques.export-pdf') }}"
                class="stats-action"
            >

                <i class="bi bi-file-earmark-pdf-fill"></i>

                Export PDF

            </a>


            <a
                href="{{ route('statistiques.export-excel') }}"
                class="stats-action"
            >

                <i class="bi bi-file-earmark-spreadsheet-fill"></i>

                Export Excel

            </a>


            <button
                type="button"
                class="stats-action primary"
                onclick="window.location.reload()"
            >

                <i class="bi bi-arrow-repeat"></i>

                Actualiser

            </button>

        </div>

    </section>


    @if(session('info'))

        <div
            class="
                stats-message
                alert
                alert-info
            "
        >

            <i class="bi bi-info-circle-fill me-2"></i>

            {{ session('info') }}

        </div>

    @endif


    {{-- =========================================================
         KPI
    ========================================================== --}}

    <section class="stats-kpi-grid">


        <article class="stats-kpi">

            <div class="stats-kpi-icon red">

                <i class="bi bi-bell-fill"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['alertes']['total'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Alertes totales
            </div>

            <div class="stats-kpi-caption">

                {{ $stats['alertes']['mois'] ?? 0 }}
                ce mois

            </div>


            <div
                class="
                    stats-kpi-trend
                    {{
                        $variationPositive
                            ? 'up'
                            : 'down'
                    }}
                "
            >

                <i
                    class="
                        bi
                        {{
                            $variationPositive
                                ? 'bi-arrow-up'
                                : 'bi-arrow-down'
                        }}
                    "
                ></i>

                {{ number_format(
                    abs($variation),
                    1,
                    ',',
                    ' '
                ) }} %

                vs mois précédent

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon orange">

                <i class="bi bi-heart-pulse-fill"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['alertes']['en_cours'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Alertes actives
            </div>

            <div class="stats-kpi-caption">

                {{ $stats['alertes']['critiques_actives'] ?? 0 }}
                critique(s)

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon purple">

                <i class="bi bi-activity"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['interventions']['actives'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Interventions actives
            </div>

            <div class="stats-kpi-caption">

                {{ $stats['interventions']['total'] ?? 0 }}
                intervention(s) enregistrée(s)

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon green">

                <i class="bi bi-truck-front-fill"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['ambulances']['disponibles_dispatch'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Ambulances dispatchables
            </div>

            <div class="stats-kpi-caption">

                Ressources réellement mobilisables

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon blue">

                <i class="bi bi-people-fill"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['etudiants']['total'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Étudiants
            </div>

            <div class="stats-kpi-caption">

                {{ $stats['etudiants']['actifs'] ?? 0 }}
                compte(s) actif(s)

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon cyan">

                <i class="bi bi-person-heart"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['ambulanciers']['total'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Ambulanciers
            </div>

            <div class="stats-kpi-caption">

                {{ $stats['ambulanciers']['en_service'] ?? 0 }}
                actuellement en service

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon green">

                <i class="bi bi-check2-all"></i>

            </div>

            <div class="stats-kpi-number">

                {{ $stats['interventions']['terminees'] ?? 0 }}

            </div>

            <div class="stats-kpi-label">
                Missions terminées
            </div>

            <div class="stats-kpi-caption">

                Interventions arrivées à leur terme

            </div>

        </article>


        <article class="stats-kpi">

            <div class="stats-kpi-icon blue">

                <i class="bi bi-clock-fill"></i>

            </div>

            <div class="stats-kpi-number">

                @if($temps && $temps['mission'] !== null)

                    {{ number_format(
                        $temps['mission'],
                        1,
                        ',',
                        ' '
                    ) }}

                @else

                    —

                @endif

            </div>

            <div class="stats-kpi-label">
                Durée moyenne
            </div>

            <div class="stats-kpi-caption">

                Minutes par mission terminée

            </div>

        </article>

    </section>


    {{-- =========================================================
         ÉTAT OPÉRATIONNEL
    ========================================================== --}}

    <section class="operations-grid">


        {{-- ALERTES --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-bell-fill"></i>

                        </span>

                        Alertes

                    </div>

                    <div class="stats-card-subtitle">
                        Activité des signalements
                    </div>

                </div>

            </header>


            <div class="stats-card-body operation-list">

                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot red"></span>

                        Aujourd'hui

                    </span>

                    <strong class="operation-value">

                        {{ $stats['alertes']['aujourdhui'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot orange"></span>

                        Cette semaine

                    </span>

                    <strong class="operation-value">

                        {{ $stats['alertes']['semaine'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot blue"></span>

                        Ce mois

                    </span>

                    <strong class="operation-value">

                        {{ $stats['alertes']['mois'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot green"></span>

                        Clôturées

                    </span>

                    <strong class="operation-value">

                        {{ $stats['alertes']['terminees'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot slate"></span>

                        Annulées

                    </span>

                    <strong class="operation-value">

                        {{ $stats['alertes']['annulees'] ?? 0 }}

                    </strong>

                </div>

            </div>

        </div>


        {{-- INTERVENTIONS --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-activity"></i>

                        </span>

                        Interventions

                    </div>

                    <div class="stats-card-subtitle">
                        Activité opérationnelle
                    </div>

                </div>

            </header>


            <div class="stats-card-body operation-list">

                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot blue"></span>

                        Total

                    </span>

                    <strong class="operation-value">

                        {{ $stats['interventions']['total'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot orange"></span>

                        Actives

                    </span>

                    <strong class="operation-value">

                        {{ $stats['interventions']['actives'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot green"></span>

                        Terminées

                    </span>

                    <strong class="operation-value">

                        {{ $stats['interventions']['terminees'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot red"></span>

                        Refusées

                    </span>

                    <strong class="operation-value">

                        {{ $stats['interventions']['refusees'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot slate"></span>

                        Annulées

                    </span>

                    <strong class="operation-value">

                        {{ $stats['interventions']['annulees'] ?? 0 }}

                    </strong>

                </div>

            </div>

        </div>


        {{-- AMBULANCES --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-truck-front-fill"></i>

                        </span>

                        Ambulances

                    </div>

                    <div class="stats-card-subtitle">
                        Ressources opérationnelles
                    </div>

                </div>

            </header>


            <div class="stats-card-body operation-list">

                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot green"></span>

                        Disponibles

                    </span>

                    <strong class="operation-value">

                        {{ $stats['ambulances']['disponibles'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot orange"></span>

                        En intervention

                    </span>

                    <strong class="operation-value">

                        {{ $stats['ambulances']['en_intervention'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot red"></span>

                        Indisponibles

                    </span>

                    <strong class="operation-value">

                        {{ $stats['ambulances']['indisponibles'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot blue"></span>

                        Service actif

                    </span>

                    <strong class="operation-value">

                        {{ $stats['ambulances']['avec_service_actif'] ?? 0 }}

                    </strong>

                </div>


                <div class="operation-row">

                    <span class="operation-label">

                        <span class="operation-dot purple"></span>

                        Avec GPS

                    </span>

                    <strong class="operation-value">

                        {{ $stats['ambulances']['avec_gps'] ?? 0 }}

                    </strong>

                </div>


                <div class="dispatch-progress">

                    <div class="dispatch-progress-head">

                        <span>
                            Capacité de dispatch
                        </span>

                        <strong>
                            {{ $dispatchPercent }} %
                        </strong>

                    </div>

                    <div class="dispatch-bar">

                        <div
                            class="dispatch-bar-value"
                            style="
                                width:
                                {{ $dispatchPercent }}%;
                            "
                        ></div>

                    </div>

                </div>

            </div>

        </div>


        {{-- TEMPS --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-stopwatch-fill"></i>

                        </span>

                        Temps moyens

                    </div>

                    <div class="stats-card-subtitle">

                        Basé sur les interventions terminées

                    </div>

                </div>

            </header>


            <div class="stats-card-body">

                @if($temps)

                    <div class="time-grid">

                        <div class="time-item">

                            <div class="time-number blue">

                                {{ $temps['dispatch'] !== null
                                    ? number_format(
                                        $temps['dispatch'],
                                        1,
                                        ',',
                                        ' '
                                    )
                                    : '—'
                                }}

                            </div>

                            <span class="time-label">
                                Dispatch (min)
                            </span>

                        </div>


                        <div class="time-item">

                            <div class="time-number green">

                                {{ $temps['mission'] !== null
                                    ? number_format(
                                        $temps['mission'],
                                        1,
                                        ',',
                                        ' '
                                    )
                                    : '—'
                                }}

                            </div>

                            <span class="time-label">
                                Mission (min)
                            </span>

                        </div>


                        <div class="time-item">

                            <div class="time-number red">

                                {{ $temps['total'] !== null
                                    ? number_format(
                                        $temps['total'],
                                        1,
                                        ',',
                                        ' '
                                    )
                                    : '—'
                                }}

                            </div>

                            <span class="time-label">
                                Total (min)
                            </span>

                        </div>

                    </div>


                    <div
                        class="
                            text-center
                            text-muted
                            mt-3
                        "
                        style="font-size:.5rem;"
                    >

                        <i class="bi bi-database-fill me-1"></i>

                        {{ $temps['nombre'] }}
                        intervention(s) analysée(s)

                    </div>

                @else

                    <div
                        class="
                            text-center
                            text-muted
                            py-4
                        "
                    >

                        <i
                            class="bi bi-clock-history"
                            style="
                                font-size:2rem;
                            "
                        ></i>

                        <div class="mt-2 small">
                            Aucune donnée disponible
                        </div>

                    </div>

                @endif

            </div>

        </div>

    </section>


    {{-- =========================================================
         GRAPHIQUES PRINCIPAUX
    ========================================================== --}}

    <section class="charts-grid-main">

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-graph-up-arrow"></i>

                        </span>

                        Évolution des alertes

                    </div>

                    <div class="stats-card-subtitle">

                        Volume quotidien de signalements

                    </div>

                </div>


                <div class="period-buttons">

                    <button
                        type="button"
                        class="period-button"
                        data-period="7"
                    >
                        7 j
                    </button>

                    <button
                        type="button"
                        class="period-button active"
                        data-period="30"
                    >
                        30 j
                    </button>

                    <button
                        type="button"
                        class="period-button"
                        data-period="90"
                    >
                        90 j
                    </button>

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box">

                    <canvas id="alertsEvolutionChart"></canvas>

                </div>

            </div>

        </div>


        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-pie-chart-fill"></i>

                        </span>

                        Statuts des alertes

                    </div>

                    <div class="stats-card-subtitle">

                        Répartition du workflow V2

                    </div>

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box">

                    <canvas id="alertsStatusChart"></canvas>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         GRAPHIQUES SECONDAIRES
    ========================================================== --}}

    <section class="charts-grid-secondary">


        {{-- NIVEAUX --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div class="stats-card-title">

                    <span class="stats-card-icon">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                    </span>

                    Niveaux d'urgence

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box small">

                    <canvas id="urgencyChart"></canvas>

                </div>

            </div>

        </div>


        {{-- INTERVENTIONS --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div class="stats-card-title">

                    <span class="stats-card-icon">

                        <i class="bi bi-activity"></i>

                    </span>

                    Statuts interventions

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box small">

                    <canvas id="interventionStatusChart"></canvas>

                </div>

            </div>

        </div>


        {{-- DISPONIBILITÉ --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div class="stats-card-title">

                    <span class="stats-card-icon">

                        <i class="bi bi-truck-front-fill"></i>

                    </span>

                    Disponibilité ambulances

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box small">

                    <canvas id="ambulanceAvailabilityChart"></canvas>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         AUTRES GRAPHIQUES
    ========================================================== --}}

    <section class="charts-grid-tertiary">

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-calendar3"></i>

                        </span>

                        Alertes par mois

                    </div>

                    <div class="stats-card-subtitle">

                        Historique des 12 derniers mois enregistrés

                    </div>

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box">

                    <canvas id="monthlyChart"></canvas>

                </div>

            </div>

        </div>


        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-mortarboard-fill"></i>

                        </span>

                        Étudiants par classe

                    </div>

                    <div class="stats-card-subtitle">

                        Répartition des profils étudiants

                    </div>

                </div>

            </header>


            <div class="stats-card-body">

                <div class="chart-box">

                    <canvas id="studentsClassChart"></canvas>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         CLASSEMENTS
    ========================================================== --}}

    <section class="ranking-grid">


        {{-- ÉTUDIANTS --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-person-fill-exclamation"></i>

                        </span>

                        Étudiants les plus concernés

                    </div>

                    <div class="stats-card-subtitle">

                        Nombre d'alertes comme victime

                    </div>

                </div>

            </header>


            <div class="stats-table-wrap">

                <table class="stats-table">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Étudiant</th>
                            <th>Alertes</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse(
                            $stats['top_etudiants']
                            as $key => $etudiant
                        )

                            <tr>

                                <td>

                                    <span
                                        class="
                                            ranking-number
                                            {{ $key < 3 ? 'top' : '' }}
                                        "
                                    >

                                        {{ $key + 1 }}

                                    </span>

                                </td>


                                <td>

                                    <span class="ranking-main">

                                        {{ $etudiant['nom'] }}

                                    </span>

                                    <span class="ranking-sub">

                                        {{ $etudiant['code'] }}

                                        @if($etudiant['classe'])

                                            ·
                                            {{ $etudiant['classe'] }}

                                        @endif

                                    </span>

                                </td>


                                <td>

                                    <span class="ranking-count">

                                        {{ $etudiant['total'] }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="3"
                                    class="text-center text-muted py-4"
                                >
                                    Aucune donnée
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- AMBULANCES --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-truck-front-fill"></i>

                        </span>

                        Ambulances les plus sollicitées

                    </div>

                    <div class="stats-card-subtitle">

                        Nombre réel d'interventions

                    </div>

                </div>

            </header>


            <div class="stats-table-wrap">

                <table class="stats-table">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Ambulance</th>
                            <th>Missions</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse(
                            $stats['top_ambulances']
                            as $key => $ambulance
                        )

                            <tr>

                                <td>

                                    <span
                                        class="
                                            ranking-number
                                            {{ $key < 3 ? 'top' : '' }}
                                        "
                                    >

                                        {{ $key + 1 }}

                                    </span>

                                </td>


                                <td>

                                    <span class="ranking-main">

                                        {{ $ambulance['immatriculation'] }}

                                    </span>

                                    <span class="ranking-sub">

                                        {{ trim(
                                            ($ambulance['marque'] ?? '')
                                            .' '
                                            .($ambulance['modele'] ?? '')
                                        ) ?: 'Véhicule' }}

                                    </span>

                                </td>


                                <td>

                                    <span class="ranking-count">

                                        {{ $ambulance['total'] }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="3"
                                    class="text-center text-muted py-4"
                                >
                                    Aucune donnée
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- AMBULANCIERS --}}

        <div class="stats-card">

            <header class="stats-card-header">

                <div>

                    <div class="stats-card-title">

                        <span class="stats-card-icon">

                            <i class="bi bi-person-heart"></i>

                        </span>

                        Ambulanciers les plus sollicités

                    </div>

                    <div class="stats-card-subtitle">

                        Activité des équipes opérationnelles

                    </div>

                </div>

            </header>


            <div class="stats-table-wrap">

                <table class="stats-table">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Ambulancier</th>
                            <th>Missions</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse(
                            $stats['top_ambulanciers']
                            as $key => $ambulancier
                        )

                            <tr>

                                <td>

                                    <span
                                        class="
                                            ranking-number
                                            {{ $key < 3 ? 'top' : '' }}
                                        "
                                    >

                                        {{ $key + 1 }}

                                    </span>

                                </td>


                                <td>

                                    <span class="ranking-main">

                                        {{ $ambulancier['nom'] }}

                                    </span>

                                    <span class="ranking-sub">

                                        {{ $ambulancier['terminees'] }}
                                        terminée(s)

                                    </span>

                                </td>


                                <td>

                                    <span class="ranking-count">

                                        {{ $ambulancier['total'] }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="3"
                                    class="text-center text-muted py-4"
                                >
                                    Aucune donnée
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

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
        | DONNÉES INITIALES
        |--------------------------------------------------------------------------
        */

        const initialData = {

            alertsPerDay:
                @json(
                    $stats['alertes']['par_jour']
                ),

            alertsByStatus:
                @json(
                    $stats['alertes']['par_statut']
                ),

            alertsByUrgency:
                @json(
                    $stats['alertes']['par_niveau']
                ),

            interventionsByStatus:
                @json(
                    $stats['interventions']['par_statut']
                ),

            ambulanceAvailability:
                @json(
                    $stats['ambulances']['par_disponibilite']
                ),

            studentsByClass:
                @json(
                    $stats['etudiants']['par_classe']
                ),

            monthly:
                @json(
                    $stats['periodes']['par_mois']
                )
        };


        const chartDataUrl =
            @json(
                route(
                    'statistiques.chart-data'
                )
            );


        /*
        |--------------------------------------------------------------------------
        | CHART INSTANCES
        |--------------------------------------------------------------------------
        */

        let alertsEvolutionChart =
            null;

        let alertsStatusChart =
            null;

        let urgencyChart =
            null;

        let interventionStatusChart =
            null;

        let ambulanceAvailabilityChart =
            null;

        let monthlyChart =
            null;

        let studentsClassChart =
            null;


        /*
        |--------------------------------------------------------------------------
        | CHART.JS
        |--------------------------------------------------------------------------
        */

        if (
            typeof Chart === 'undefined'
        ) {

            console.warn(
                'Chart.js n’est pas chargé dans le layout.'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | COULEURS
        |--------------------------------------------------------------------------
        */

        const alertStatusColors = {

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


        const interventionStatusColors = {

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


        const availabilityColors = {

            disponible:
                '#10b981',

            en_intervention:
                '#f59e0b',

            indisponible:
                '#ef4444',

            non_renseigne:
                '#94a3b8'
        };


        const urgencyColors = {

            normale:
                '#64748b',

            elevee:
                '#f59e0b',

            critique:
                '#ef4444',

            non_renseigne:
                '#cbd5e1'
        };


        /*
        |--------------------------------------------------------------------------
        | OPTIONS COMMUNES
        |--------------------------------------------------------------------------
        */

        const baseScaleOptions = {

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
        };


        /*
        |--------------------------------------------------------------------------
        | ALERTES / JOUR
        |--------------------------------------------------------------------------
        */

        function renderAlertsEvolution(
            data
        ) {

            const canvas =
                document.getElementById(
                    'alertsEvolutionChart'
                );


            if (!canvas) {
                return;
            }


            alertsEvolutionChart
                ?.destroy();


            alertsEvolutionChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'line',

                        data: {

                            labels:
                                data.map(
                                    item =>
                                        shortDate(
                                            item.date
                                        )
                                ),

                            datasets: [
                                {
                                    label:
                                        'Alertes',

                                    data:
                                        data.map(
                                            item =>
                                                numberValue(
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

                            ...baseScaleOptions,

                            interaction: {

                                intersect:
                                    false,

                                mode:
                                    'index'
                            }
                        }
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | STATUTS ALERTES
        |--------------------------------------------------------------------------
        */

        function renderAlertsStatus(
            data
        ) {

            const canvas =
                document.getElementById(
                    'alertsStatusChart'
                );


            if (!canvas) {
                return;
            }


            alertsStatusChart
                ?.destroy();


            alertsStatusChart =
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
                                                numberValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        data.map(
                                            item =>
                                                alertStatusColors[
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

                        options:
                            doughnutOptions()
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | NIVEAUX
        |--------------------------------------------------------------------------
        */

        function renderUrgency(
            data
        ) {

            const canvas =
                document.getElementById(
                    'urgencyChart'
                );


            if (!canvas) {
                return;
            }


            urgencyChart
                ?.destroy();


            urgencyChart =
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
                                            item.niveau
                                        )
                                ),

                            datasets: [
                                {
                                    data:
                                        data.map(
                                            item =>
                                                numberValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        data.map(
                                            item =>
                                                urgencyColors[
                                                    item.niveau
                                                ]
                                                || '#94a3b8'
                                        ),

                                    borderWidth:
                                        0
                                }
                            ]
                        },

                        options:
                            doughnutOptions()
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | INTERVENTIONS
        |--------------------------------------------------------------------------
        */

        function renderInterventionStatus(
            data
        ) {

            const canvas =
                document.getElementById(
                    'interventionStatusChart'
                );


            if (!canvas) {
                return;
            }


            interventionStatusChart
                ?.destroy();


            interventionStatusChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'bar',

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
                                    label:
                                        'Interventions',

                                    data:
                                        data.map(
                                            item =>
                                                numberValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        data.map(
                                            item =>
                                                interventionStatusColors[
                                                    item.statut
                                                ]
                                                || '#94a3b8'
                                        ),

                                    borderRadius:
                                        6
                                }
                            ]
                        },

                        options:
                            baseScaleOptions
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBULANCES
        |--------------------------------------------------------------------------
        */

        function renderAmbulanceAvailability(
            data
        ) {

            const canvas =
                document.getElementById(
                    'ambulanceAvailabilityChart'
                );


            if (!canvas) {
                return;
            }


            const labels = {

                disponible:
                    'Disponible',

                en_intervention:
                    'En intervention',

                indisponible:
                    'Indisponible',

                non_renseigne:
                    'Non renseigné'
            };


            ambulanceAvailabilityChart
                ?.destroy();


            ambulanceAvailabilityChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'doughnut',

                        data: {

                            labels:
                                data.map(
                                    item =>
                                        labels[
                                            item.statut
                                        ]
                                        || humanize(
                                            item.statut
                                        )
                                ),

                            datasets: [
                                {
                                    data:
                                        data.map(
                                            item =>
                                                numberValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        data.map(
                                            item =>
                                                availabilityColors[
                                                    item.statut
                                                ]
                                                || '#94a3b8'
                                        ),

                                    borderWidth:
                                        0
                                }
                            ]
                        },

                        options:
                            doughnutOptions()
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | MOIS
        |--------------------------------------------------------------------------
        */

        function renderMonthly(
            data
        ) {

            const canvas =
                document.getElementById(
                    'monthlyChart'
                );


            if (!canvas) {
                return;
            }


            monthlyChart
                ?.destroy();


            monthlyChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'bar',

                        data: {

                            labels:
                                data.map(
                                    item =>
                                        monthLabel(
                                            item.mois
                                        )
                                ),

                            datasets: [
                                {
                                    label:
                                        'Alertes',

                                    data:
                                        data.map(
                                            item =>
                                                numberValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        '#dc2626',

                                    borderRadius:
                                        7
                                }
                            ]
                        },

                        options:
                            baseScaleOptions
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CLASSES
        |--------------------------------------------------------------------------
        */

        function renderStudentsClass(
            data
        ) {

            const canvas =
                document.getElementById(
                    'studentsClassChart'
                );


            if (!canvas) {
                return;
            }


            studentsClassChart
                ?.destroy();


            studentsClassChart =
                new Chart(
                    canvas,
                    {
                        type:
                            'bar',

                        data: {

                            labels:
                                data.map(
                                    item =>
                                        item.classe
                                ),

                            datasets: [
                                {
                                    label:
                                        'Étudiants',

                                    data:
                                        data.map(
                                            item =>
                                                numberValue(
                                                    item.total
                                                )
                                        ),

                                    backgroundColor:
                                        '#2563eb',

                                    borderRadius:
                                        7
                                }
                            ]
                        },

                        options:
                            baseScaleOptions
                    }
                );
        }


        /*
        |--------------------------------------------------------------------------
        | PREMIER RENDU
        |--------------------------------------------------------------------------
        */

        renderAlertsEvolution(
            initialData.alertsPerDay
        );

        renderAlertsStatus(
            initialData.alertsByStatus
        );

        renderUrgency(
            initialData.alertsByUrgency
        );

        renderInterventionStatus(
            initialData.interventionsByStatus
        );

        renderAmbulanceAvailability(
            initialData.ambulanceAvailability
        );

        renderMonthly(
            initialData.monthly
        );

        renderStudentsClass(
            initialData.studentsByClass
        );


        /*
        |--------------------------------------------------------------------------
        | CHANGEMENT DE PÉRIODE
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.period-button'
            )
            .forEach(
                button => {

                    button.addEventListener(
                        'click',
                        async function () {

                            document
                                .querySelectorAll(
                                    '.period-button'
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


                            const periode =
                                Number.parseInt(
                                    button.dataset.period,
                                    10
                                )
                                || 30;


                            try {

                                const response =
                                    await fetch(
                                        chartDataUrl
                                        + '?periode='
                                        + encodeURIComponent(
                                            periode
                                        ),
                                        {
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


                                const payload =
                                    await response.json();


                                if (
                                    !payload.success
                                    ||
                                    !payload.data
                                ) {
                                    return;
                                }


                                renderAlertsEvolution(
                                    payload
                                        .data
                                        .alertes_par_jour
                                    || []
                                );


                                /*
                                 * Les autres graphiques peuvent
                                 * aussi être actualisés avec
                                 * le snapshot serveur.
                                 */

                                renderAlertsStatus(
                                    payload
                                        .data
                                        .alertes_par_statut
                                    || []
                                );


                                renderUrgency(
                                    payload
                                        .data
                                        .alertes_par_niveau
                                    || []
                                );


                                renderInterventionStatus(
                                    payload
                                        .data
                                        .interventions_par_statut
                                    || []
                                );


                                renderAmbulanceAvailability(
                                    payload
                                        .data
                                        .ambulances_par_disponibilite
                                    || []
                                );


                                renderStudentsClass(
                                    payload
                                        .data
                                        .etudiants_par_classe
                                    || []
                                );

                            } catch (error) {

                                console.error(
                                    'Erreur statistiques:',
                                    error
                                );
                            }
                        }
                    );
                }
            );


        /*
        |--------------------------------------------------------------------------
        | HELPERS
        |--------------------------------------------------------------------------
        */

        function doughnutOptions()
        {
            return {

                responsive:
                    true,

                maintainAspectRatio:
                    false,

                cutout:
                    '66%',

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
                                12,

                            color:
                                '#64748b',

                            font: {
                                size:
                                    9
                            }
                        }
                    }
                }
            };
        }


        function numberValue(
            value
        ) {

            const number =
                Number.parseInt(
                    value,
                    10
                );


            return Number.isFinite(
                number
            )
                ? number
                : 0;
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
                +
                text.slice(1)
            );
        }


        function shortDate(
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


        function monthLabel(
            value
        ) {

            if (
                !value
                ||
                !/^\d{4}-\d{2}$/
                    .test(value)
            ) {
                return value || '';
            }


            const [
                year,
                month
            ] =
                value
                    .split('-')
                    .map(Number);


            const date =
                new Date(
                    year,
                    month - 1,
                    1
                );


            return date
                .toLocaleDateString(
                    'fr-FR',
                    {
                        month:
                            'short',

                        year:
                            '2-digit'
                    }
                );
        }

    }
);
</script>

@endpush
