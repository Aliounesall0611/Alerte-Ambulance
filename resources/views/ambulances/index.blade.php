{{-- resources/views/ambulances/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Parc ambulancier')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | CONTEXTE
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $isAdmin =
        $user?->isAdmin() ?? false;

    $isAmbulancier =
        $user?->isAmbulancier() ?? false;


    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    |
    | Quelques fallbacks sont volontairement conservés afin que la vue
    | reste compatible si le contrôleur utilise encore temporairement
    | certains anciens noms de clés.
    |
    */

    $total =
        $stats['total']
        ?? 0;

    $disponibles =
        $stats['disponibles']
        ?? 0;

    $enIntervention =
        $stats['en_intervention']
        ?? $stats['en_service']
        ?? 0;

    $maintenance =
        $stats['maintenance']
        ?? 0;

    $horsService =
        $stats['hors_service']
        ?? 0;

    $indisponibles =
        $stats['indisponibles']
        ?? 0;

@endphp


<style>

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .fleet-page {
        animation:
            fleetFadeUp .45s ease both;
    }

    @keyframes fleetFadeUp {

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


    /*
    |--------------------------------------------------------------------------
    | HEADER
    |--------------------------------------------------------------------------
    */

    .fleet-header {
        position: relative;

        overflow: hidden;

        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 20px;

        margin-bottom: 22px;

        padding: 25px 27px;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-xl);

        background:
            linear-gradient(
                135deg,
                #ffffff 0%,
                #fff8f8 62%,
                #ffffff 100%
            );

        box-shadow:
            var(--app-shadow);
    }

    .fleet-header::after {
        content: '';

        position: absolute;

        width: 190px;
        height: 190px;

        top: -105px;
        right: -65px;

        border-radius: 50%;

        background:
            rgba(239, 68, 68, .055);

        pointer-events: none;
    }

    .fleet-header-content {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        gap: 15px;
    }

    .fleet-header-icon {
        width: 52px;
        height: 52px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 16px;

        color: white;

        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );

        box-shadow:
            0 10px 24px
            rgba(239, 68, 68, .22);

        font-size: 1.35rem;
    }

    .fleet-header h1 {
        margin: 0;

        color:
            var(--app-slate-900);

        font-size: 1.35rem;

        font-weight: 900;

        letter-spacing: -.025em;
    }

    .fleet-header p {
        margin:
            5px 0 0;

        color:
            var(--app-slate-500);

        font-size: .76rem;

        line-height: 1.5;
    }

    .fleet-header-actions {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        gap: 9px;

        flex-wrap: wrap;
    }

    .fleet-refresh {
        width: 40px;
        height: 40px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border:
            1px solid var(--app-slate-200);

        border-radius: 11px;

        color:
            var(--app-slate-600);

        background: white;

        transition:
            var(--app-transition);
    }

    .fleet-refresh:hover {
        color:
            var(--app-primary);

        border-color:
            rgba(239, 68, 68, .25);

        background:
            var(--app-primary-soft);

        transform:
            translateY(-1px);
    }

    .fleet-create-btn {
        min-height: 40px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding:
            9px 16px;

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
            0 8px 20px
            rgba(239, 68, 68, .17);

        font-size: .75rem;

        font-weight: 800;

        text-decoration: none;

        transition:
            var(--app-transition);
    }

    .fleet-create-btn:hover {
        color: white;

        transform:
            translateY(-2px);

        box-shadow:
            0 11px 25px
            rgba(239, 68, 68, .24);
    }


    /*
    |--------------------------------------------------------------------------
    | STATISTIQUES
    |--------------------------------------------------------------------------
    */

    .fleet-stats {
        display: grid;

        grid-template-columns:
            repeat(
                5,
                minmax(0, 1fr)
            );

        gap: 13px;

        margin-bottom: 22px;
    }

    .fleet-stat {
        position: relative;

        overflow: hidden;

        min-height: 116px;

        padding: 17px 18px;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-lg);

        background: white;

        box-shadow:
            var(--app-shadow-sm);

        transition:
            var(--app-transition);
    }

    .fleet-stat:hover {
        transform:
            translateY(-3px);

        box-shadow:
            var(--app-shadow);
    }

    .fleet-stat::after {
        content: '';

        position: absolute;

        width: 72px;
        height: 72px;

        right: -25px;
        bottom: -30px;

        border-radius: 50%;

        background:
            currentColor;

        opacity: .055;
    }

    .fleet-stat-top {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 10px;

        margin-bottom: 11px;
    }

    .fleet-stat-icon {
        width: 35px;
        height: 35px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border-radius: 11px;

        font-size: .95rem;
    }

    .fleet-stat-value {
        color:
            var(--app-slate-900);

        font-size: 1.55rem;

        font-weight: 900;

        line-height: 1;
    }

    .fleet-stat-label {
        margin-top: 6px;

        color:
            var(--app-slate-400);

        font-size: .65rem;

        font-weight: 800;

        letter-spacing: .02em;
    }

    .fleet-stat.total {
        color:
            #64748b;
    }

    .fleet-stat.total
    .fleet-stat-icon {
        color:
            #475569;

        background:
            #f1f5f9;
    }

    .fleet-stat.available {
        color:
            #10b981;
    }

    .fleet-stat.available
    .fleet-stat-icon {
        color:
            #047857;

        background:
            #ecfdf5;
    }

    .fleet-stat.mission {
        color:
            #3b82f6;
    }

    .fleet-stat.mission
    .fleet-stat-icon {
        color:
            #1d4ed8;

        background:
            #eff6ff;
    }

    .fleet-stat.maintenance {
        color:
            #f59e0b;
    }

    .fleet-stat.maintenance
    .fleet-stat-icon {
        color:
            #b45309;

        background:
            #fffbeb;
    }

    .fleet-stat.unavailable {
        color:
            #ef4444;
    }

    .fleet-stat.unavailable
    .fleet-stat-icon {
        color:
            #b91c1c;

        background:
            #fff1f2;
    }


    /*
    |--------------------------------------------------------------------------
    | FILTRES
    |--------------------------------------------------------------------------
    */

    .fleet-filter-card {
        margin-bottom: 20px;

        padding: 17px;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-lg);

        background: white;

        box-shadow:
            var(--app-shadow-sm);
    }

    .fleet-filter-form {
        display: grid;

        grid-template-columns:
            minmax(240px, 1.6fr)
            minmax(175px, .8fr)
            minmax(175px, .8fr)
            auto;

        align-items: end;

        gap: 11px;
    }

    .fleet-filter-label {
        display: block;

        margin-bottom: 6px;

        color:
            var(--app-slate-500);

        font-size: .66rem;

        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: .04em;
    }

    .fleet-input-wrap {
        position: relative;
    }

    .fleet-input-wrap > i {
        position: absolute;

        left: 12px;
        top: 50%;

        transform:
            translateY(-50%);

        color:
            var(--app-slate-400);

        font-size: .82rem;

        pointer-events: none;
    }

    .fleet-search-input {
        width: 100%;

        min-height: 41px;

        padding:
            9px 13px
            9px 37px;

        border:
            1px solid var(--app-slate-200);

        border-radius: 10px;

        color:
            var(--app-slate-700);

        background:
            var(--app-slate-50);

        font-size: .74rem;

        outline: none;

        transition:
            var(--app-transition);
    }

    .fleet-search-input:focus,
    .fleet-select:focus {
        border-color:
            rgba(239, 68, 68, .45);

        background: white;

        box-shadow:
            0 0 0 3px
            rgba(239, 68, 68, .07);
    }

    .fleet-select {
        width: 100%;

        min-height: 41px;

        padding:
            8px 32px
            8px 11px;

        border:
            1px solid var(--app-slate-200);

        border-radius: 10px;

        color:
            var(--app-slate-600);

        background-color:
            var(--app-slate-50);

        font-size: .72rem;

        font-weight: 700;

        outline: none;
    }

    .fleet-filter-actions {
        display: flex;

        align-items: center;

        gap: 7px;
    }

    .fleet-filter-btn {
        min-height: 41px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 6px;

        padding:
            9px 14px;

        border: none;

        border-radius: 10px;

        color: white;

        background:
            var(--app-slate-800);

        font-size: .7rem;

        font-weight: 800;

        transition:
            var(--app-transition);
    }

    .fleet-filter-btn:hover {
        background:
            var(--app-slate-900);

        transform:
            translateY(-1px);
    }

    .fleet-reset-btn {
        width: 41px;
        height: 41px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border:
            1px solid var(--app-slate-200);

        border-radius: 10px;

        color:
            var(--app-slate-500);

        background: white;

        text-decoration: none;

        transition:
            var(--app-transition);
    }

    .fleet-reset-btn:hover {
        color:
            var(--app-primary);

        border-color:
            rgba(239, 68, 68, .25);

        background:
            var(--app-primary-soft);
    }


    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */

    .fleet-card {
        overflow: hidden;

        border:
            1px solid var(--app-slate-100);

        border-radius:
            var(--app-radius-xl);

        background: white;

        box-shadow:
            var(--app-shadow);
    }

    .fleet-card-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 15px;

        padding:
            17px 20px;

        border-bottom:
            1px solid var(--app-slate-100);

        background:
            linear-gradient(
                180deg,
                #fff,
                #fcfcfd
            );
    }

    .fleet-card-title {
        display: flex;

        align-items: center;

        gap: 9px;

        color:
            var(--app-slate-800);

        font-size: .79rem;

        font-weight: 900;
    }

    .fleet-card-title-icon {
        width: 30px;
        height: 30px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border-radius: 9px;

        color:
            var(--app-primary);

        background:
            var(--app-primary-soft);
    }

    .fleet-total-badge {
        display: inline-flex;

        align-items: center;

        min-width: 27px;
        height: 24px;

        justify-content: center;

        padding:
            0 8px;

        border-radius: 999px;

        color:
            var(--app-slate-600);

        background:
            var(--app-slate-100);

        font-size: .63rem;

        font-weight: 900;
    }


    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    .fleet-table {
        width: 100%;

        margin: 0;

        min-width: 1060px;
    }

    .fleet-table thead th {
        padding:
            11px 14px;

        border: none;

        border-bottom:
            1px solid var(--app-slate-100);

        color:
            var(--app-slate-400);

        background:
            var(--app-slate-50);

        font-size: .60rem;

        font-weight: 900;

        letter-spacing: .055em;

        text-transform: uppercase;

        white-space: nowrap;
    }

    .fleet-table tbody td {
        padding:
            14px;

        border-color:
            var(--app-slate-100);

        vertical-align: middle;

        color:
            var(--app-slate-600);

        font-size: .72rem;
    }

    .fleet-table tbody tr {
        transition:
            background .18s ease;
    }

    .fleet-table tbody tr:hover {
        background:
            #fffafa;
    }


    /*
    |--------------------------------------------------------------------------
    | AMBULANCE
    |--------------------------------------------------------------------------
    */

    .fleet-vehicle {
        display: flex;

        align-items: center;

        gap: 10px;
    }

    .fleet-vehicle-icon {
        width: 39px;
        height: 39px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 12px;

        color:
            var(--app-primary);

        background:
            var(--app-primary-soft);

        font-size: .95rem;
    }

    .fleet-registration {
        display: block;

        color:
            var(--app-slate-800);

        font-size: .76rem;

        font-weight: 900;

        letter-spacing: .02em;
    }

    .fleet-model {
        display: block;

        margin-top: 3px;

        color:
            var(--app-slate-400);

        font-size: .62rem;

        font-weight: 600;
    }


    /*
    |--------------------------------------------------------------------------
    | BADGES V2
    |--------------------------------------------------------------------------
    */

    .fleet-status {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding:
            5px 9px;

        border-radius: 999px;

        font-size: .62rem;

        font-weight: 800;

        white-space: nowrap;
    }

    .fleet-status-dot {
        width: 6px;
        height: 6px;

        flex-shrink: 0;

        border-radius: 50%;

        background:
            currentColor;
    }


    /*
     * Technique
     */

    .fleet-status.tech-operationnelle {
        color:
            #047857;

        background:
            #ecfdf5;
    }

    .fleet-status.tech-maintenance {
        color:
            #b45309;

        background:
            #fffbeb;
    }

    .fleet-status.tech-hors-service {
        color:
            #b91c1c;

        background:
            #fff1f2;
    }


    /*
     * Disponibilité
     */

    .fleet-status.avail-disponible {
        color:
            #047857;

        background:
            #ecfdf5;
    }

    .fleet-status.avail-intervention {
        color:
            #1d4ed8;

        background:
            #eff6ff;
    }

    .fleet-status.avail-indisponible {
        color:
            #6b7280;

        background:
            #f3f4f6;
    }


    /*
    |--------------------------------------------------------------------------
    | AMBULANCIER
    |--------------------------------------------------------------------------
    */

    .fleet-driver {
        display: flex;

        align-items: center;

        gap: 8px;
    }

    .fleet-driver-avatar {
        width: 31px;
        height: 31px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 9px;

        color:
            #1d4ed8;

        background:
            #eff6ff;

        font-size: .64rem;

        font-weight: 900;

        text-transform: uppercase;
    }

    .fleet-driver-name {
        display: block;

        color:
            var(--app-slate-700);

        font-size: .68rem;

        font-weight: 800;
    }

    .fleet-driver-meta {
        display: block;

        margin-top: 2px;

        color:
            var(--app-slate-400);

        font-size: .57rem;

        font-weight: 600;
    }

    .fleet-no-driver {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        color:
            var(--app-slate-400);

        font-size: .65rem;

        font-weight: 700;
    }


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    .fleet-gps {
        display: flex;

        align-items: center;

        gap: 7px;
    }

    .fleet-gps-dot {
        width: 8px;
        height: 8px;

        border-radius: 50%;

        flex-shrink: 0;
    }

    .fleet-gps-dot.fresh {
        background:
            #10b981;

        box-shadow:
            0 0 0 4px
            rgba(16, 185, 129, .10);
    }

    .fleet-gps-dot.old {
        background:
            #f59e0b;

        box-shadow:
            0 0 0 4px
            rgba(245, 158, 11, .10);
    }

    .fleet-gps-dot.none {
        background:
            #cbd5e1;
    }

    .fleet-gps-text {
        line-height: 1.25;
    }

    .fleet-gps-label {
        display: block;

        color:
            var(--app-slate-600);

        font-size: .64rem;

        font-weight: 800;
    }

    .fleet-gps-time {
        display: block;

        margin-top: 2px;

        color:
            var(--app-slate-400);

        font-size: .57rem;
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIONS
    |--------------------------------------------------------------------------
    */

    .fleet-actions {
        display: flex;

        align-items: center;
        justify-content: flex-end;

        gap: 5px;
    }

    .fleet-action {
        width: 33px;
        height: 33px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        padding: 0;

        border:
            1px solid var(--app-slate-200);

        border-radius: 9px;

        background: white;

        color:
            var(--app-slate-500);

        text-decoration: none;

        font-size: .73rem;

        transition:
            var(--app-transition);
    }

    .fleet-action.view:hover {
        color:
            #1d4ed8;

        border-color:
            #bfdbfe;

        background:
            #eff6ff;
    }

    .fleet-action.edit:hover {
        color:
            #b45309;

        border-color:
            #fde68a;

        background:
            #fffbeb;
    }

    .fleet-action.delete:hover {
        color:
            #b91c1c;

        border-color:
            #fecaca;

        background:
            #fff1f2;
    }


    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    .fleet-pagination {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 15px;

        padding:
            14px 18px;

        border-top:
            1px solid var(--app-slate-100);

        background:
            var(--app-slate-50);
    }

    .fleet-pagination-info {
        color:
            var(--app-slate-400);

        font-size: .63rem;

        font-weight: 600;
    }

    .fleet-pagination-info strong {
        color:
            var(--app-slate-600);
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY
    |--------------------------------------------------------------------------
    */

    .fleet-empty {
        padding:
            70px 20px;

        text-align: center;
    }

    .fleet-empty-icon {
        width: 76px;
        height: 76px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin:
            0 auto
            16px;

        border-radius: 22px;

        color:
            var(--app-slate-400);

        background:
            var(--app-slate-100);

        font-size: 1.9rem;
    }

    .fleet-empty h3 {
        margin:
            0 0 6px;

        color:
            var(--app-slate-700);

        font-size: .92rem;

        font-weight: 900;
    }

    .fleet-empty p {
        max-width: 430px;

        margin:
            0 auto 16px;

        color:
            var(--app-slate-400);

        font-size: .71rem;

        line-height: 1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (
        max-width: 1199px
    ) {

        .fleet-stats {
            grid-template-columns:
                repeat(
                    3,
                    minmax(0, 1fr)
                );
        }

        .fleet-filter-form {
            grid-template-columns:
                repeat(
                    2,
                    minmax(0, 1fr)
                );
        }

        .fleet-filter-actions {
            grid-column:
                1 / -1;
        }
    }


    @media (
        max-width: 767.98px
    ) {

        .fleet-header {
            align-items:
                flex-start;

            flex-direction:
                column;

            padding:
                20px;
        }

        .fleet-header-actions {
            width: 100%;
        }

        .fleet-create-btn {
            flex: 1;
        }

        .fleet-stats {
            grid-template-columns:
                repeat(
                    2,
                    minmax(0, 1fr)
                );
        }

        .fleet-filter-form {
            grid-template-columns:
                1fr;
        }

        .fleet-filter-actions {
            grid-column:
                auto;
        }

        .fleet-filter-btn {
            flex: 1;
        }

        .fleet-pagination {
            align-items:
                flex-start;

            flex-direction:
                column;
        }
    }


    @media (
        max-width: 430px
    ) {

        .fleet-stats {
            grid-template-columns:
                1fr;
        }

        .fleet-header-icon {
            width: 45px;
            height: 45px;

            border-radius: 13px;
        }

        .fleet-header h1 {
            font-size:
                1.12rem;
        }
    }

</style>


<div
    class="fleet-page"
    id="fleet-page"
>

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <header class="fleet-header">

        <div class="fleet-header-content">

            <div class="fleet-header-icon">
                <i class="bi bi-truck-front-fill"></i>
            </div>

            <div>

                <h1>
                    Parc ambulancier
                </h1>

                <p>

                    @if($isAdmin)

                        Supervision technique,
                        opérationnelle et humaine
                        de l'ensemble des ambulances.

                    @else

                        Consultez l'état opérationnel
                        et les affectations du parc ambulancier.

                    @endif

                </p>

            </div>

        </div>


        <div class="fleet-header-actions">

            <button
                type="button"
                class="fleet-refresh"
                onclick="window.location.reload()"
                title="Actualiser"
                aria-label="Actualiser"
            >
                <i class="bi bi-arrow-clockwise"></i>
            </button>


            @if($isAdmin)

                <a
                    href="{{ route('ambulances.create') }}"
                    class="fleet-create-btn"
                >
                    <i class="bi bi-plus-lg"></i>

                    Ajouter une ambulance
                </a>

            @endif

        </div>

    </header>


    {{-- =========================================================
         STATISTIQUES
    ========================================================== --}}

    <section
        class="fleet-stats"
        aria-label="Statistiques du parc"
    >

        <article class="fleet-stat total">

            <div class="fleet-stat-top">

                <div class="fleet-stat-icon">
                    <i class="bi bi-truck-front-fill"></i>
                </div>

                <span class="fleet-stat-value">
                    {{ $total }}
                </span>

            </div>

            <div class="fleet-stat-label">
                Ambulances
            </div>

        </article>


        <article class="fleet-stat available">

            <div class="fleet-stat-top">

                <div class="fleet-stat-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <span class="fleet-stat-value">
                    {{ $disponibles }}
                </span>

            </div>

            <div class="fleet-stat-label">
                Disponibles
            </div>

        </article>


        <article class="fleet-stat mission">

            <div class="fleet-stat-top">

                <div class="fleet-stat-icon">
                    <i class="bi bi-activity"></i>
                </div>

                <span class="fleet-stat-value">
                    {{ $enIntervention }}
                </span>

            </div>

            <div class="fleet-stat-label">
                En intervention
            </div>

        </article>


        <article class="fleet-stat maintenance">

            <div class="fleet-stat-top">

                <div class="fleet-stat-icon">
                    <i class="bi bi-tools"></i>
                </div>

                <span class="fleet-stat-value">
                    {{ $maintenance }}
                </span>

            </div>

            <div class="fleet-stat-label">
                En maintenance
            </div>

        </article>


        <article class="fleet-stat unavailable">

            <div class="fleet-stat-top">

                <div class="fleet-stat-icon">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                </div>

                <span class="fleet-stat-value">
                    {{
                        $horsService
                        + $indisponibles
                    }}
                </span>

            </div>

            <div class="fleet-stat-label">
                Indisponibles / hors service
            </div>

        </article>

    </section>


    {{-- =========================================================
         FILTRES V2
    ========================================================== --}}

    <section class="fleet-filter-card">

        <form
            method="GET"
            action="{{ route('ambulances.index') }}"
            class="fleet-filter-form"
        >

            {{-- Recherche --}}

            <div>

                <label
                    for="search"
                    class="fleet-filter-label"
                >
                    Recherche
                </label>

                <div class="fleet-input-wrap">

                    <i class="bi bi-search"></i>

                    <input
                        type="search"
                        name="search"
                        id="search"
                        class="fleet-search-input"
                        value="{{ request('search') }}"
                        placeholder="Immatriculation, marque, modèle..."
                        autocomplete="off"
                    >

                </div>

            </div>


            {{-- Statut technique --}}

            <div>

                <label
                    for="statut_technique"
                    class="fleet-filter-label"
                >
                    État technique
                </label>

                <select
                    name="statut_technique"
                    id="statut_technique"
                    class="fleet-select"
                >

                    <option value="">
                        Tous les états
                    </option>

                    <option
                        value="operationnelle"
                        @selected(
                            request('statut_technique')
                            === 'operationnelle'
                        )
                    >
                        Opérationnelle
                    </option>

                    <option
                        value="maintenance"
                        @selected(
                            request('statut_technique')
                            === 'maintenance'
                        )
                    >
                        Maintenance
                    </option>

                    <option
                        value="hors_service"
                        @selected(
                            request('statut_technique')
                            === 'hors_service'
                        )
                    >
                        Hors service
                    </option>

                </select>

            </div>


            {{-- Disponibilité --}}

            <div>

                <label
                    for="statut_disponibilite"
                    class="fleet-filter-label"
                >
                    Disponibilité
                </label>

                <select
                    name="statut_disponibilite"
                    id="statut_disponibilite"
                    class="fleet-select"
                >

                    <option value="">
                        Toutes
                    </option>

                    <option
                        value="disponible"
                        @selected(
                            request(
                                'statut_disponibilite'
                            )
                            === 'disponible'
                        )
                    >
                        Disponible
                    </option>

                    <option
                        value="en_intervention"
                        @selected(
                            request(
                                'statut_disponibilite'
                            )
                            === 'en_intervention'
                        )
                    >
                        En intervention
                    </option>

                    <option
                        value="indisponible"
                        @selected(
                            request(
                                'statut_disponibilite'
                            )
                            === 'indisponible'
                        )
                    >
                        Indisponible
                    </option>

                </select>

            </div>


            {{-- Actions --}}

            <div class="fleet-filter-actions">

                <button
                    type="submit"
                    class="fleet-filter-btn"
                >
                    <i class="bi bi-funnel-fill"></i>

                    Filtrer
                </button>


                @if(
                    request()->filled('search')
                    ||
                    request()->filled(
                        'statut_technique'
                    )
                    ||
                    request()->filled(
                        'statut_disponibilite'
                    )
                )

                    <a
                        href="{{ route('ambulances.index') }}"
                        class="fleet-reset-btn"
                        title="Réinitialiser"
                        aria-label="Réinitialiser les filtres"
                    >
                        <i class="bi bi-x-lg"></i>
                    </a>

                @endif

            </div>

        </form>

    </section>


    {{-- =========================================================
         LISTE
    ========================================================== --}}

    <section class="fleet-card">

        <div class="fleet-card-header">

            <div class="fleet-card-title">

                <span class="fleet-card-title-icon">
                    <i class="bi bi-list-ul"></i>
                </span>

                Parc ambulancier

                <span class="fleet-total-badge">
                    {{ $ambulances->total() }}
                </span>

            </div>

        </div>


        @if($ambulances->count() > 0)

            <div class="table-responsive">

                <table class="fleet-table">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Ambulance
                            </th>

                            <th>
                                Technique
                            </th>

                            <th>
                                Disponibilité
                            </th>

                            <th>
                                Ambulancier de service
                            </th>

                            <th>
                                GPS
                            </th>

                            <th>
                                Kilométrage
                            </th>

                            <th>
                                Maintenance
                            </th>

                            <th class="text-end">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach(
                            $ambulances
                            as $ambulance
                        )

                            @php

                                /*
                                 * Affectation de service courante.
                                 *
                                 * Si le contrôleur a chargé
                                 * affectationsService, on utilise
                                 * la collection déjà disponible.
                                 *
                                 * Sinon, le helper métier du modèle
                                 * sert de fallback.
                                 */

                                if (
                                    $ambulance
                                        ->relationLoaded(
                                            'affectationsService'
                                        )
                                ) {

                                    $affectationActive =
                                        $ambulance
                                            ->affectationsService
                                            ->first(
                                                fn ($affectation) =>
                                                    method_exists(
                                                        $affectation,
                                                        'estActive'
                                                    )
                                                        ? $affectation
                                                            ->estActive()
                                                        : (
                                                            !$affectation
                                                                ->fin_service
                                                            ||
                                                            $affectation
                                                                ->fin_service
                                                                > now()
                                                        )
                                            );

                                } else {

                                    $affectationActive =
                                        $ambulance
                                            ->affectationServiceActive();
                                }


                                $ambulancier =
                                    $affectationActive
                                        ?->ambulancier;


                                /*
                                 * Fallback temporaire V1.
                                 *
                                 * chauffeur ne doit plus être
                                 * considéré comme la source métier.
                                 */

                                if (
                                    !$ambulancier
                                    &&
                                    $ambulance
                                        ->relationLoaded(
                                            'chauffeur'
                                        )
                                ) {
                                    $ambulancier =
                                        $ambulance->chauffeur;
                                }


                                /*
                                 * Technique.
                                 */

                                $techniqueClass =
                                    match(
                                        $ambulance
                                            ->statut_technique
                                    ) {

                                        'operationnelle' =>
                                            'tech-operationnelle',

                                        'maintenance' =>
                                            'tech-maintenance',

                                        'hors_service' =>
                                            'tech-hors-service',

                                        default =>
                                            'tech-hors-service',
                                    };


                                /*
                                 * Disponibilité.
                                 */

                                $disponibiliteClass =
                                    match(
                                        $ambulance
                                            ->statut_disponibilite
                                    ) {

                                        'disponible' =>
                                            'avail-disponible',

                                        'en_intervention' =>
                                            'avail-intervention',

                                        default =>
                                            'avail-indisponible',
                                    };


                                /*
                                 * GPS.
                                 */

                                $positionDate =
                                    $ambulance
                                        ->position_updated_at;

                                if (!$positionDate) {

                                    $gpsClass =
                                        'none';

                                    $gpsLabel =
                                        'Aucune position';

                                } elseif (
                                    $positionDate->gte(
                                        now()
                                            ->subMinutes(5)
                                    )
                                ) {

                                    $gpsClass =
                                        'fresh';

                                    $gpsLabel =
                                        'Position récente';

                                } else {

                                    $gpsClass =
                                        'old';

                                    $gpsLabel =
                                        'Position ancienne';
                                }


                                /*
                                 * Initiales ambulancier.
                                 */

                                $driverInitials =
                                    '—';

                                if ($ambulancier) {

                                    $parts =
                                        preg_split(
                                            '/\s+/',
                                            trim(
                                                $ambulancier
                                                    ->name
                                            )
                                        );

                                    $driverInitials =
                                        mb_strtoupper(
                                            (
                                                mb_substr(
                                                    $parts[0]
                                                        ?? '',
                                                    0,
                                                    1
                                                )
                                            )
                                            .
                                            (
                                                count($parts)
                                                    > 1
                                                    ? mb_substr(
                                                        $parts[
                                                            count(
                                                                $parts
                                                            )
                                                            - 1
                                                        ],
                                                        0,
                                                        1
                                                    )
                                                    : ''
                                            )
                                        );
                                }

                            @endphp


                            <tr
                                data-ambulance-id="{{ $ambulance->id }}"
                            >

                                {{-- Numéro --}}

                                <td>

                                    <span
                                        class="text-muted fw-bold"
                                    >
                                        {{
                                            ($ambulances
                                                ->firstItem()
                                                ?? 1)
                                            +
                                            $loop->index
                                        }}
                                    </span>

                                </td>


                                {{-- Véhicule --}}

                                <td>

                                    <div class="fleet-vehicle">

                                        <div
                                            class="fleet-vehicle-icon"
                                        >
                                            <i
                                                class="bi bi-truck-front-fill"
                                            ></i>
                                        </div>

                                        <div>

                                            <span
                                                class="fleet-registration"
                                            >
                                                {{
                                                    $ambulance
                                                        ->immatriculation
                                                }}
                                            </span>

                                            <span
                                                class="fleet-model"
                                            >
                                                {{
                                                    $ambulance
                                                        ->marque
                                                }}

                                                ·

                                                {{
                                                    $ambulance
                                                        ->modele
                                                }}

                                                @if(
                                                    $ambulance
                                                        ->annee_fabrication
                                                )

                                                    ·

                                                    {{
                                                        $ambulance
                                                            ->annee_fabrication
                                                    }}

                                                @endif

                                            </span>

                                        </div>

                                    </div>

                                </td>


                                {{-- Technique --}}

                                <td>

                                    <span
                                        class="
                                            fleet-status
                                            {{ $techniqueClass }}
                                        "
                                    >

                                        <span
                                            class="fleet-status-dot"
                                        ></span>

                                        {{
                                            $ambulance
                                                ->statut_technique_label
                                        }}

                                    </span>

                                </td>


                                {{-- Disponibilité --}}

                                <td>

                                    <span
                                        class="
                                            fleet-status
                                            {{ $disponibiliteClass }}
                                        "
                                    >

                                        <span
                                            class="fleet-status-dot"
                                        ></span>

                                        {{
                                            $ambulance
                                                ->statut_disponibilite_label
                                        }}

                                    </span>

                                </td>


                                {{-- Ambulancier --}}

                                <td>

                                    @if($ambulancier)

                                        <div class="fleet-driver">

                                            <div
                                                class="fleet-driver-avatar"
                                            >
                                                {{
                                                    $driverInitials
                                                }}
                                            </div>

                                            <div>

                                                <span
                                                    class="fleet-driver-name"
                                                >
                                                    {{
                                                        $ambulancier
                                                            ->name
                                                    }}
                                                </span>

                                                <span
                                                    class="fleet-driver-meta"
                                                >

                                                    @if($affectationActive)

                                                        Service actif

                                                    @else

                                                        Affectation historique

                                                    @endif

                                                </span>

                                            </div>

                                        </div>

                                    @else

                                        <span
                                            class="fleet-no-driver"
                                        >
                                            <i
                                                class="bi bi-person-dash"
                                            ></i>

                                            Aucun ambulancier
                                        </span>

                                    @endif

                                </td>


                                {{-- GPS --}}

                                <td>

                                    <div class="fleet-gps">

                                        <span
                                            class="
                                                fleet-gps-dot
                                                {{ $gpsClass }}
                                            "
                                        ></span>

                                        <div class="fleet-gps-text">

                                            <span
                                                class="fleet-gps-label"
                                            >
                                                {{ $gpsLabel }}
                                            </span>

                                            @if($positionDate)

                                                <span
                                                    class="fleet-gps-time"
                                                    title="{{
                                                        $positionDate
                                                            ->format(
                                                                'd/m/Y H:i:s'
                                                            )
                                                    }}"
                                                >
                                                    {{
                                                        $positionDate
                                                            ->diffForHumans()
                                                    }}
                                                </span>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Kilométrage --}}

                                <td>

                                    <strong
                                        class="text-dark"
                                    >
                                        {{
                                            number_format(
                                                (int)
                                                (
                                                    $ambulance
                                                        ->kilometrage
                                                    ?? 0
                                                ),
                                                0,
                                                ',',
                                                ' '
                                            )
                                        }}
                                    </strong>

                                    <span
                                        class="text-muted"
                                    >
                                        km
                                    </span>

                                </td>


                                {{-- Maintenance --}}

                                <td>

                                    @if(
                                        $ambulance
                                            ->prochaine_maintenance
                                    )

                                        @php

                                            $maintenanceDate =
                                                $ambulance
                                                    ->prochaine_maintenance;

                                            $maintenanceUrgente =
                                                $maintenanceDate
                                                    ->lte(
                                                        now()
                                                            ->addDays(
                                                                7
                                                            )
                                                    );

                                        @endphp

                                        <div>

                                            <span
                                                class="
                                                    fw-bold
                                                    {{
                                                        $maintenanceUrgente
                                                            ? 'text-warning'
                                                            : 'text-dark'
                                                    }}
                                                "
                                            >
                                                {{
                                                    $maintenanceDate
                                                        ->format(
                                                            'd/m/Y'
                                                        )
                                                }}
                                            </span>

                                            <div
                                                class="text-muted"
                                                style="
                                                    font-size:
                                                        .58rem;
                                                "
                                            >

                                                @if(
                                                    $maintenanceUrgente
                                                )

                                                    <i
                                                        class="
                                                            bi
                                                            bi-exclamation-triangle-fill
                                                            text-warning
                                                            me-1
                                                        "
                                                    ></i>

                                                    À surveiller

                                                @else

                                                    Prochaine maintenance

                                                @endif

                                            </div>

                                        </div>

                                    @else

                                        <span
                                            class="text-muted"
                                        >
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- Actions --}}

                                <td>

                                    <div class="fleet-actions">

                                        <a
                                            href="{{
                                                route(
                                                    'ambulances.show',
                                                    $ambulance->id
                                                )
                                            }}"
                                            class="
                                                fleet-action
                                                view
                                            "
                                            title="Consulter"
                                            aria-label="Consulter l'ambulance"
                                        >
                                            <i
                                                class="bi bi-eye-fill"
                                            ></i>
                                        </a>


                                        @if($isAdmin)

                                            <a
                                                href="{{
                                                    route(
                                                        'ambulances.edit',
                                                        $ambulance->id
                                                    )
                                                }}"
                                                class="
                                                    fleet-action
                                                    edit
                                                "
                                                title="Modifier"
                                                aria-label="Modifier l'ambulance"
                                            >
                                                <i
                                                    class="bi bi-pencil-fill"
                                                ></i>
                                            </a>


                                            <form
                                                method="POST"
                                                action="{{
                                                    route(
                                                        'ambulances.destroy',
                                                        $ambulance->id
                                                    )
                                                }}"
                                                onsubmit="
                                                    return confirm(
                                                        'Supprimer définitivement l’ambulance {{ addslashes($ambulance->immatriculation) }} ?'
                                                    );
                                                "
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="
                                                        fleet-action
                                                        delete
                                                    "
                                                    title="Supprimer"
                                                    aria-label="Supprimer l'ambulance"
                                                >
                                                    <i
                                                        class="bi bi-trash3-fill"
                                                    ></i>
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- =================================================
                 PAGINATION
            ================================================== --}}

            <div class="fleet-pagination">

                <div class="fleet-pagination-info">

                    Affichage de

                    <strong>
                        {{
                            $ambulances
                                ->firstItem()
                            ?? 0
                        }}
                    </strong>

                    à

                    <strong>
                        {{
                            $ambulances
                                ->lastItem()
                            ?? 0
                        }}
                    </strong>

                    sur

                    <strong>
                        {{
                            $ambulances
                                ->total()
                        }}
                    </strong>

                    ambulance{{
                        $ambulances->total()
                            > 1
                            ? 's'
                            : ''
                    }}

                </div>


                @if(
                    $ambulances
                        ->hasPages()
                )

                    <div>

                        {{
                            $ambulances
                                ->withQueryString()
                                ->links(
                                    'pagination::bootstrap-5'
                                )
                        }}

                    </div>

                @endif

            </div>


        @else

            {{-- =================================================
                 VIDE
            ================================================== --}}

            <div class="fleet-empty">

                <div class="fleet-empty-icon">
                    <i class="bi bi-truck-front"></i>
                </div>

                <h3>
                    Aucune ambulance trouvée
                </h3>

                <p>

                    @if(
                        request()->hasAny([
                            'search',
                            'statut_technique',
                            'statut_disponibilite',
                        ])
                    )

                        Aucune ambulance ne correspond aux
                        critères actuellement sélectionnés.

                    @elseif($isAdmin)

                        Le parc ambulancier est vide.
                        Ajoutez le premier véhicule pour
                        commencer à configurer les ressources.

                    @else

                        Aucune ambulance n'est actuellement
                        disponible dans votre périmètre.

                    @endif

                </p>


                @if(
                    request()->hasAny([
                        'search',
                        'statut_technique',
                        'statut_disponibilite',
                    ])
                )

                    <a
                        href="{{ route('ambulances.index') }}"
                        class="fleet-create-btn"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>

                        Réinitialiser les filtres
                    </a>

                @elseif($isAdmin)

                    <a
                        href="{{ route('ambulances.create') }}"
                        class="fleet-create-btn"
                    >
                        <i class="bi bi-plus-lg"></i>

                        Ajouter une ambulance
                    </a>

                @endif

            </div>

        @endif

    </section>

</div>

@endsection


@push('scripts')

<script>

(function () {

    'use strict';


    /*
    |--------------------------------------------------------------------------
    | MISE À JOUR TEMPS RÉEL
    |--------------------------------------------------------------------------
    |
    | partials.notification diffuse déjà les événements Pusher
    | à travers :
    |
    | ambulance:realtime
    |
    | Pour cette page de gestion, on évite de créer
    | une seconde connexion Pusher.
    |
    | Lorsqu'une intervention change, le statut opérationnel
    | d'une ambulance peut également changer.
    |
    | Pour l'instant nous rafraîchissons la page avec un léger
    | délai afin de garantir une cohérence parfaite avec la BDD.
    |
    */

    let refreshTimer =
        null;


    window.addEventListener(
        'ambulance:realtime',
        function (event) {

            const detail =
                event?.detail;

            if (
                !detail
                ||
                detail.type
                    !== 'statut.change'
            ) {
                return;
            }


            /*
             * Seuls les événements impliquant
             * une ambulance nous intéressent ici.
             */
            if (
                !detail
                    ?.data
                    ?.ambulance
                    ?.id
            ) {
                return;
            }


            /*
             * Anti-refresh successifs lorsque plusieurs
             * événements arrivent presque simultanément.
             */
            window.clearTimeout(
                refreshTimer
            );


            refreshTimer =
                window.setTimeout(
                    function () {

                        window.location.reload();

                    },
                    1200
                );
        }
    );

})();

</script>

@endpush
