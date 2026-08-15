{{-- resources/views/ambulanciers/show.blade.php --}}

@extends('layouts.app')

@section('title', 'Ambulancier - ' . $ambulancier->name)

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | CONTEXTE
    |--------------------------------------------------------------------------
    */

    $user =
        auth()->user();

    $isAdmin =
        $user?->isAdmin()
        ?? false;


    /*
    |--------------------------------------------------------------------------
    | INITIALES
    |--------------------------------------------------------------------------
    */

    $nameParts =
        collect(
            preg_split(
                '/\s+/',
                trim($ambulancier->name)
            )
        )
        ->filter()
        ->values();

    $initials =
        $nameParts
            ->take(2)
            ->map(
                fn ($part) =>
                    mb_strtoupper(
                        mb_substr(
                            $part,
                            0,
                            1
                        )
                    )
            )
            ->implode('');

    if ($initials === '') {
        $initials = 'A';
    }


    /*
    |--------------------------------------------------------------------------
    | DERNIÈRE CONNEXION
    |--------------------------------------------------------------------------
    */

    $lastLogin =
        $ambulancier->last_login_at
            ? \Illuminate\Support\Carbon::parse(
                $ambulancier->last_login_at
            )
            : null;


    /*
    |--------------------------------------------------------------------------
    | ÉTAT OPÉRATIONNEL
    |--------------------------------------------------------------------------
    */

    if ($interventionActive) {

        $etatOperationnel = [
            'class' =>
                'intervention',

            'icon' =>
                'bi-lightning-charge-fill',

            'label' =>
                'En intervention',
        ];

    } elseif ($affectationActive) {

        $etatOperationnel = [
            'class' =>
                'service',

            'icon' =>
                'bi-person-workspace',

            'label' =>
                'En service',
        ];

    } else {

        $etatOperationnel = [
            'class' =>
                'off',

            'icon' =>
                'bi-moon-fill',

            'label' =>
                'Hors service',
        ];
    }

@endphp


<style>

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .ambulancier-show-page {
        animation:
            ambulancierShowFade
            .45s ease both;
    }

    @keyframes ambulancierShowFade {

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

    .ambulancier-show-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 18px;

        margin-bottom: 22px;
    }

    .ambulancier-show-heading {
        display: flex;

        align-items: center;

        gap: 14px;
    }

    .ambulancier-show-heading-icon {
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

        font-size: 1.25rem;
    }

    .ambulancier-show-heading h1 {
        margin: 0;

        color:
            var(--app-slate-900);

        font-size: 1.32rem;

        font-weight: 900;

        letter-spacing: -.025em;
    }

    .ambulancier-show-heading p {
        margin:
            5px 0 0;

        color:
            var(--app-slate-500);

        font-size: .72rem;
    }

    .ambulancier-show-actions {
        display: flex;

        align-items: center;

        gap: 8px;
    }

    .ambulancier-show-btn {
        min-height: 40px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding:
            8px 14px;

        border:
            1px solid
            var(--app-slate-200);

        border-radius: 11px;

        color:
            var(--app-slate-600);

        background: white;

        text-decoration: none;

        font-size: .69rem;

        font-weight: 850;

        transition:
            var(--app-transition);
    }

    .ambulancier-show-btn:hover {
        color:
            var(--app-slate-900);

        background:
            var(--app-slate-50);

        transform:
            translateY(-1px);
    }

    .ambulancier-show-btn.edit {
        color: #92400e;

        border-color: #fde68a;

        background: #fffbeb;
    }

    .ambulancier-show-btn.edit:hover {
        color: #78350f;

        background: #fef3c7;
    }


    /*
    |--------------------------------------------------------------------------
    | GRID
    |--------------------------------------------------------------------------
    */

    .ambulancier-show-grid {
        display: grid;

        grid-template-columns:
            315px
            minmax(0, 1fr);

        gap: 21px;

        align-items: start;
    }

    .ambulancier-show-column {
        display: flex;

        flex-direction: column;

        gap: 20px;
    }


    /*
    |--------------------------------------------------------------------------
    | CARD
    |--------------------------------------------------------------------------
    */

    .ambulancier-card {
        overflow: hidden;

        border:
            1px solid
            var(--app-slate-100);

        border-radius:
            var(--app-radius-lg);

        background: white;

        box-shadow:
            var(--app-shadow-sm);
    }

    .ambulancier-card-header {
        min-height: 55px;

        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 10px;

        padding:
            14px 18px;

        border-bottom:
            1px solid
            var(--app-slate-100);

        background:
            var(--app-slate-50);
    }

    .ambulancier-card-title {
        display: flex;

        align-items: center;

        gap: 8px;

        color:
            var(--app-slate-800);

        font-size: .73rem;

        font-weight: 900;
    }

    .ambulancier-card-title i {
        color:
            var(--app-primary);
    }

    .ambulancier-card-body {
        padding: 18px;
    }


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    .ambulancier-profile {
        text-align: center;
    }

    .ambulancier-profile-avatar {
        width: 86px;
        height: 86px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin:
            0 auto 13px;

        border-radius: 25px;

        color: white;

        background:
            linear-gradient(
                135deg,
                var(--app-primary),
                var(--app-primary-dark)
            );

        box-shadow:
            0 12px 28px
            rgba(239, 68, 68, .20);

        font-size: 1.5rem;

        font-weight: 900;
    }

    .ambulancier-profile-name {
        color:
            var(--app-slate-900);

        font-size: .94rem;

        font-weight: 900;
    }

    .ambulancier-profile-role {
        margin-top: 4px;

        color:
            var(--app-slate-400);

        font-size: .62rem;

        font-weight: 650;
    }

    .ambulancier-profile-badges {
        display: flex;

        align-items: center;
        justify-content: center;

        flex-wrap: wrap;

        gap: 6px;

        margin-top: 11px;
    }


    /*
    |--------------------------------------------------------------------------
    | BADGES
    |--------------------------------------------------------------------------
    */

    .ambulancier-badge {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding:
            5px 9px;

        border-radius: 999px;

        font-size: .59rem;

        font-weight: 850;

        white-space: nowrap;
    }

    .ambulancier-badge.active {
        color: #047857;

        background: #ecfdf5;
    }

    .ambulancier-badge.inactive {
        color: #b91c1c;

        background: #fff1f2;
    }

    .ambulancier-badge.service {
        color: #1d4ed8;

        background: #eff6ff;
    }

    .ambulancier-badge.intervention {
        color: #b91c1c;

        background: #fff1f2;
    }

    .ambulancier-badge.off {
        color:
            var(--app-slate-600);

        background:
            var(--app-slate-100);
    }


    /*
    |--------------------------------------------------------------------------
    | PROFILE INFO
    |--------------------------------------------------------------------------
    */

    .ambulancier-profile-divider {
        margin:
            18px 0 7px;

        border: none;

        border-top:
            1px solid
            var(--app-slate-100);
    }

    .ambulancier-info-row {
        display: flex;

        align-items: flex-start;
        justify-content: space-between;

        gap: 11px;

        padding:
            10px 0;

        border-bottom:
            1px solid
            var(--app-slate-100);
    }

    .ambulancier-info-row:last-child {
        border-bottom: none;
    }

    .ambulancier-info-label {
        display: flex;

        align-items: center;

        gap: 6px;

        flex-shrink: 0;

        color:
            var(--app-slate-400);

        font-size: .61rem;

        font-weight: 700;
    }

    .ambulancier-info-label i {
        width: 15px;

        color:
            var(--app-primary);

        text-align: center;
    }

    .ambulancier-info-value {
        color:
            var(--app-slate-700);

        font-size: .63rem;

        font-weight: 800;

        text-align: right;

        word-break:
            break-word;
    }


    /*
    |--------------------------------------------------------------------------
    | STATS
    |--------------------------------------------------------------------------
    */

    .ambulancier-stats {
        display: grid;

        grid-template-columns:
            repeat(
                4,
                minmax(0, 1fr)
            );

        gap: 11px;
    }

    .ambulancier-stat {
        position: relative;

        overflow: hidden;

        min-height: 96px;

        padding: 14px;

        border:
            1px solid
            var(--app-slate-100);

        border-radius: 13px;

        background: white;

        box-shadow:
            var(--app-shadow-sm);
    }

    .ambulancier-stat-icon {
        width: 31px;
        height: 31px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin-bottom: 8px;

        border-radius: 9px;

        color:
            var(--app-primary);

        background:
            var(--app-primary-soft);

        font-size: .75rem;
    }

    .ambulancier-stat-value {
        color:
            var(--app-slate-900);

        font-size: 1.25rem;

        font-weight: 900;

        line-height: 1;
    }

    .ambulancier-stat-label {
        margin-top: 5px;

        color:
            var(--app-slate-400);

        font-size: .56rem;

        font-weight: 750;
    }


    /*
    |--------------------------------------------------------------------------
    | CURRENT SERVICE
    |--------------------------------------------------------------------------
    */

    .ambulancier-current {
        position: relative;

        overflow: hidden;

        padding: 14px;

        border:
            1px solid
            var(--app-slate-100);

        border-radius: 13px;

        background:
            linear-gradient(
                135deg,
                #ffffff,
                #f8fafc
            );
    }

    .ambulancier-current + .ambulancier-current {
        margin-top: 11px;
    }

    .ambulancier-current.service {
        border-color:
            #bfdbfe;

        background:
            #f8fbff;
    }

    .ambulancier-current.intervention {
        border-color:
            #fecaca;

        background:
            #fffafa;
    }

    .ambulancier-current-header {
        display: flex;

        align-items: flex-start;
        justify-content: space-between;

        gap: 10px;
    }

    .ambulancier-current-title {
        color:
            var(--app-slate-800);

        font-size: .69rem;

        font-weight: 900;
    }

    .ambulancier-current-subtitle {
        margin-top: 3px;

        color:
            var(--app-slate-400);

        font-size: .59rem;
    }

    .ambulancier-current-grid {
        display: grid;

        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );

        gap: 8px;

        margin-top: 12px;
    }

    .ambulancier-current-data {
        padding:
            8px 9px;

        border-radius: 9px;

        background:
            rgba(255, 255, 255, .8);
    }

    .ambulancier-current-data span {
        display: block;

        color:
            var(--app-slate-400);

        font-size: .53rem;

        font-weight: 750;

        text-transform: uppercase;
    }

    .ambulancier-current-data strong {
        display: block;

        margin-top: 3px;

        color:
            var(--app-slate-700);

        font-size: .62rem;
    }

    .ambulancier-current-actions {
        display: flex;

        flex-wrap: wrap;

        gap: 6px;

        margin-top: 11px;
    }

    .ambulancier-small-link {
        min-height: 30px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 5px;

        padding:
            5px 9px;

        border:
            1px solid
            var(--app-slate-200);

        border-radius: 8px;

        color:
            var(--app-slate-600);

        background: white;

        font-size: .58rem;

        font-weight: 800;

        text-decoration: none;

        transition:
            var(--app-transition);
    }

    .ambulancier-small-link:hover {
        color:
            var(--app-primary);

        border-color:
            rgba(239, 68, 68, .25);

        background:
            var(--app-primary-soft);
    }


    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    .ambulancier-history-table {
        width: 100%;

        min-width: 750px;

        margin: 0;
    }

    .ambulancier-history-table th {
        padding:
            10px 12px;

        border-bottom:
            1px solid
            var(--app-slate-100);

        background:
            var(--app-slate-50);

        color:
            var(--app-slate-400);

        font-size: .55rem;

        font-weight: 900;

        letter-spacing: .04em;

        text-transform: uppercase;

        white-space: nowrap;
    }

    .ambulancier-history-table td {
        padding:
            11px 12px;

        border-bottom:
            1px solid
            var(--app-slate-100);

        color:
            var(--app-slate-600);

        font-size: .62rem;

        vertical-align: middle;
    }

    .ambulancier-history-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ambulancier-history-table tbody tr:hover {
        background:
            #fffafa;
    }

    .ambulancier-history-reference {
        color:
            var(--app-slate-800);

        font-weight: 900;
    }

    .ambulancier-history-status {
        display: inline-flex;

        align-items: center;

        padding:
            4px 7px;

        border-radius: 999px;

        color:
            var(--app-slate-600);

        background:
            var(--app-slate-100);

        font-size: .55rem;

        font-weight: 850;
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY
    |--------------------------------------------------------------------------
    */

    .ambulancier-empty {
        padding:
            28px 15px;

        text-align: center;

        color:
            var(--app-slate-400);

        font-size: .64rem;
    }

    .ambulancier-empty i {
        display: block;

        margin-bottom: 8px;

        font-size: 1.45rem;

        opacity: .45;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (
        max-width: 1100px
    ) {

        .ambulancier-stats {
            grid-template-columns:
                repeat(
                    2,
                    minmax(0, 1fr)
                );
        }
    }


    @media (
        max-width: 991.98px
    ) {

        .ambulancier-show-grid {
            grid-template-columns:
                1fr;
        }
    }


    @media (
        max-width: 767.98px
    ) {

        .ambulancier-show-header {
            align-items:
                flex-start;

            flex-direction:
                column;
        }

        .ambulancier-show-actions {
            width: 100%;
        }

        .ambulancier-show-btn {
            flex: 1;
        }

        .ambulancier-current-grid {
            grid-template-columns:
                1fr;
        }
    }


    @media (
        max-width: 430px
    ) {

        .ambulancier-stats {
            grid-template-columns:
                1fr;
        }
    }

</style>


<div class="ambulancier-show-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <header class="ambulancier-show-header">

        <div class="ambulancier-show-heading">

            <div class="ambulancier-show-heading-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <div>

                <h1>
                    {{ $ambulancier->name }}
                </h1>

                <p>
                    Fiche administrative et activité opérationnelle.
                </p>

            </div>

        </div>


        <div class="ambulancier-show-actions">

            @if($isAdmin)

                <a
                    href="{{
                        route(
                            'ambulanciers.edit',
                            $ambulancier->id
                        )
                    }}"
                    class="
                        ambulancier-show-btn
                        edit
                    "
                >
                    <i class="bi bi-pencil-fill"></i>

                    Modifier
                </a>


                <a
                    href="{{
                        route(
                            'ambulanciers.index'
                        )
                    }}"
                    class="ambulancier-show-btn"
                >
                    <i class="bi bi-arrow-left"></i>

                    Retour
                </a>

            @else

                <button
                    type="button"
                    class="ambulancier-show-btn"
                    onclick="history.back()"
                >
                    <i class="bi bi-arrow-left"></i>

                    Retour
                </button>

            @endif

        </div>

    </header>


    {{-- =====================================================
         GRID
    ====================================================== --}}

    <div class="ambulancier-show-grid">


        {{-- =================================================
             SIDEBAR
        ================================================== --}}

        <aside class="ambulancier-show-column">


            {{-- =============================================
                 PROFIL
            ============================================== --}}

            <section class="ambulancier-card">

                <div class="ambulancier-card-body">

                    <div class="ambulancier-profile">

                        <div class="ambulancier-profile-avatar">
                            {{ $initials }}
                        </div>

                        <div class="ambulancier-profile-name">
                            {{ $ambulancier->name }}
                        </div>

                        <div class="ambulancier-profile-role">
                            Ambulancier
                        </div>


                        <div class="ambulancier-profile-badges">

                            <span
                                class="
                                    ambulancier-badge
                                    {{
                                        $ambulancier->is_active
                                            ? 'active'
                                            : 'inactive'
                                    }}
                                "
                            >

                                <i
                                    class="
                                        bi
                                        bi-{{
                                            $ambulancier->is_active
                                                ? 'check-circle-fill'
                                                : 'x-circle-fill'
                                        }}
                                    "
                                ></i>

                                {{
                                    $ambulancier->is_active
                                        ? 'Compte actif'
                                        : 'Compte inactif'
                                }}

                            </span>


                            <span
                                class="
                                    ambulancier-badge
                                    {{
                                        $etatOperationnel['class']
                                    }}
                                "
                            >

                                <i
                                    class="
                                        bi
                                        {{
                                            $etatOperationnel['icon']
                                        }}
                                    "
                                ></i>

                                {{
                                    $etatOperationnel['label']
                                }}

                            </span>

                        </div>

                    </div>


                    <hr class="ambulancier-profile-divider">


                    <div class="ambulancier-info-row">

                        <span class="ambulancier-info-label">

                            <i class="bi bi-envelope-fill"></i>

                            Email

                        </span>

                        <strong class="ambulancier-info-value">
                            {{ $ambulancier->email }}
                        </strong>

                    </div>


                    <div class="ambulancier-info-row">

                        <span class="ambulancier-info-label">

                            <i class="bi bi-telephone-fill"></i>

                            Téléphone

                        </span>

                        <strong class="ambulancier-info-value">

                            {{
                                $ambulancier->telephone
                                ?? 'Non renseigné'
                            }}

                        </strong>

                    </div>


                    <div class="ambulancier-info-row">

                        <span class="ambulancier-info-label">

                            <i class="bi bi-house-fill"></i>

                            Adresse

                        </span>

                        <strong class="ambulancier-info-value">

                            {{
                                $ambulancier->adresse
                                ?? 'Non renseignée'
                            }}

                        </strong>

                    </div>


                    <div class="ambulancier-info-row">

                        <span class="ambulancier-info-label">

                            <i class="bi bi-calendar3"></i>

                            Inscription

                        </span>

                        <strong class="ambulancier-info-value">

                            {{
                                $ambulancier
                                    ->created_at
                                    ?->format(
                                        'd/m/Y H:i'
                                    )
                                ?? '—'
                            }}

                        </strong>

                    </div>


                    <div class="ambulancier-info-row">

                        <span class="ambulancier-info-label">

                            <i class="bi bi-clock-fill"></i>

                            Dernière connexion

                        </span>

                        <strong class="ambulancier-info-value">

                            {{
                                $lastLogin
                                    ?->diffForHumans()
                                ?? 'Jamais'
                            }}

                        </strong>

                    </div>

                </div>

            </section>


            {{-- =============================================
                 SERVICE ACTUEL
            ============================================== --}}

            <section class="ambulancier-card">

                <div class="ambulancier-card-header">

                    <div class="ambulancier-card-title">

                        <i class="bi bi-person-workspace"></i>

                        Service actuel

                    </div>

                </div>


                <div class="ambulancier-card-body">

                    @if($affectationActive)

                        <div
                            class="
                                ambulancier-current
                                service
                            "
                        >

                            <div class="ambulancier-current-header">

                                <div>

                                    <div class="ambulancier-current-title">
                                        Affectation active
                                    </div>

                                    <div class="ambulancier-current-subtitle">
                                        Ambulance actuellement attribuée
                                    </div>

                                </div>


                                <span class="ambulancier-badge service">

                                    <i class="bi bi-check-circle-fill"></i>

                                    En service

                                </span>

                            </div>


                            <div class="ambulancier-current-grid">

                                <div class="ambulancier-current-data">

                                    <span>
                                        Ambulance
                                    </span>

                                    <strong>

                                        {{
                                            $affectationActive
                                                ->ambulance
                                                ?->immatriculation
                                            ?? '—'
                                        }}

                                    </strong>

                                </div>


                                <div class="ambulancier-current-data">

                                    <span>
                                        Début
                                    </span>

                                    <strong>

                                        {{
                                            $affectationActive
                                                ->debut_service
                                                ?->format(
                                                    'd/m/Y H:i'
                                                )
                                            ?? '—'
                                        }}

                                    </strong>

                                </div>

                            </div>


                            @if(
                                $affectationActive
                                    ->ambulance
                            )

                                <div class="ambulancier-current-actions">

                                    <a
                                        href="{{
                                            route(
                                                'ambulances.show',
                                                $affectationActive
                                                    ->ambulance
                                                    ->id
                                            )
                                        }}"
                                        class="ambulancier-small-link"
                                    >

                                        <i class="bi bi-truck-front-fill"></i>

                                        Voir l'ambulance

                                    </a>

                                </div>

                            @endif

                        </div>

                    @else

                        <div class="ambulancier-empty">

                            <i class="bi bi-person-dash"></i>

                            Aucune affectation de service active.

                        </div>

                    @endif


                    @if($interventionActive)

                        <div
                            class="
                                ambulancier-current
                                intervention
                            "
                        >

                            <div class="ambulancier-current-header">

                                <div>

                                    <div class="ambulancier-current-title">

                                        <i
                                            class="
                                                bi
                                                bi-lightning-charge-fill
                                                text-danger
                                                me-1
                                            "
                                        ></i>

                                        Intervention active

                                    </div>


                                    <div class="ambulancier-current-subtitle">

                                        {{
                                            $interventionActive
                                                ->alerte
                                                ?->reference
                                            ?? (
                                                'Alerte #'
                                                .
                                                $interventionActive
                                                    ->alerte_id
                                            )
                                        }}

                                    </div>

                                </div>


                                <span
                                    class="
                                        ambulancier-badge
                                        intervention
                                    "
                                >

                                    {{
                                        $interventionActive
                                            ->statut_label
                                        ??
                                        ucfirst(
                                            str_replace(
                                                '_',
                                                ' ',
                                                $interventionActive
                                                    ->statut
                                            )
                                        )
                                    }}

                                </span>

                            </div>


                            <div class="ambulancier-current-grid">

                                <div class="ambulancier-current-data">

                                    <span>
                                        Ambulance
                                    </span>

                                    <strong>

                                        {{
                                            $interventionActive
                                                ->ambulance
                                                ?->immatriculation
                                            ?? '—'
                                        }}

                                    </strong>

                                </div>


                                <div class="ambulancier-current-data">

                                    <span>
                                        Affectée
                                    </span>

                                    <strong>

                                        {{
                                            $interventionActive
                                                ->affectee_at
                                                ?->format(
                                                    'd/m/Y H:i'
                                                )
                                            ?? '—'
                                        }}

                                    </strong>

                                </div>

                            </div>


                            <div class="ambulancier-current-actions">

                                @if(
                                    $interventionActive
                                        ->ambulance
                                )

                                    <a
                                        href="{{
                                            route(
                                                'ambulances.show',
                                                $interventionActive
                                                    ->ambulance
                                                    ->id
                                            )
                                        }}"
                                        class="ambulancier-small-link"
                                    >

                                        <i class="bi bi-truck-front-fill"></i>

                                        Ambulance

                                    </a>

                                @endif


                                @if(
                                    $interventionActive
                                        ->alerte_id
                                    &&
                                    \Illuminate\Support\Facades\Route::has(
                                        'alertes.show'
                                    )
                                )

                                    <a
                                        href="{{
                                            route(
                                                'alertes.show',
                                                $interventionActive
                                                    ->alerte_id
                                            )
                                        }}"
                                        class="ambulancier-small-link"
                                    >

                                        <i class="bi bi-eye-fill"></i>

                                        Voir l'alerte

                                    </a>

                                @endif

                            </div>

                        </div>

                    @endif

                </div>

            </section>

        </aside>


        {{-- =================================================
             CONTENT
        ================================================== --}}

        <main class="ambulancier-show-column">


            {{-- =============================================
                 STATISTIQUES
            ============================================== --}}

            <section class="ambulancier-stats">

                <article class="ambulancier-stat">

                    <div class="ambulancier-stat-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <div class="ambulancier-stat-value">
                        {{ $stats['affectations'] ?? 0 }}
                    </div>

                    <div class="ambulancier-stat-label">
                        Affectations de service
                    </div>

                </article>


                <article class="ambulancier-stat">

                    <div class="ambulancier-stat-icon">
                        <i class="bi bi-activity"></i>
                    </div>

                    <div class="ambulancier-stat-value">
                        {{ $stats['interventions'] ?? 0 }}
                    </div>

                    <div class="ambulancier-stat-label">
                        Interventions
                    </div>

                </article>


                <article class="ambulancier-stat">

                    <div class="ambulancier-stat-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                    <div class="ambulancier-stat-value">
                        {{ $stats['terminees'] ?? 0 }}
                    </div>

                    <div class="ambulancier-stat-label">
                        Terminées
                    </div>

                </article>


                <article class="ambulancier-stat">

                    <div class="ambulancier-stat-icon">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>

                    <div class="ambulancier-stat-value">
                        {{ $stats['refusees'] ?? 0 }}
                    </div>

                    <div class="ambulancier-stat-label">
                        Refusées
                    </div>

                </article>

            </section>


            {{-- =============================================
                 INTERVENTIONS
            ============================================== --}}

            <section class="ambulancier-card">

                <div class="ambulancier-card-header">

                    <div class="ambulancier-card-title">

                        <i class="bi bi-clock-history"></i>

                        Interventions récentes

                    </div>


                    <span class="ambulancier-badge off">

                        {{
                            $interventionsRecentes
                                ->count()
                        }}

                        affichée{{
                            $interventionsRecentes
                                ->count() > 1
                                    ? 's'
                                    : ''
                        }}

                    </span>

                </div>


                @if(
                    $interventionsRecentes
                        ->isNotEmpty()
                )

                    <div class="table-responsive">

                        <table class="ambulancier-history-table">

                            <thead>

                                <tr>

                                    <th>
                                        Intervention
                                    </th>

                                    <th>
                                        Ambulance
                                    </th>

                                    <th>
                                        Statut
                                    </th>

                                    <th>
                                        Affectation
                                    </th>

                                    <th>
                                        Alerte
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach(
                                    $interventionsRecentes
                                    as $intervention
                                )

                                    <tr>

                                        <td>

                                            <span class="ambulancier-history-reference">

                                                {{
                                                    $intervention
                                                        ->reference
                                                    ??
                                                    '#'
                                                    .
                                                    $intervention
                                                        ->id
                                                }}

                                            </span>

                                        </td>


                                        <td>

                                            @if(
                                                $intervention
                                                    ->ambulance
                                            )

                                                <a
                                                    href="{{
                                                        route(
                                                            'ambulances.show',
                                                            $intervention
                                                                ->ambulance
                                                                ->id
                                                        )
                                                    }}"
                                                    class="text-decoration-none fw-bold"
                                                >

                                                    {{
                                                        $intervention
                                                            ->ambulance
                                                            ->immatriculation
                                                    }}

                                                </a>

                                            @else

                                                —

                                            @endif

                                        </td>


                                        <td>

                                            <span class="ambulancier-history-status">

                                                {{
                                                    $intervention
                                                        ->statut_label
                                                    ??
                                                    ucfirst(
                                                        str_replace(
                                                            '_',
                                                            ' ',
                                                            $intervention
                                                                ->statut
                                                        )
                                                    )
                                                }}

                                            </span>

                                        </td>


                                        <td>

                                            {{
                                                $intervention
                                                    ->affectee_at
                                                    ?->format(
                                                        'd/m/Y H:i'
                                                    )
                                                ?? '—'
                                            }}

                                        </td>


                                        <td>

                                            @if(
                                                $intervention
                                                    ->alerte_id
                                                &&
                                                \Illuminate\Support\Facades\Route::has(
                                                    'alertes.show'
                                                )
                                            )

                                                <a
                                                    href="{{
                                                        route(
                                                            'alertes.show',
                                                            $intervention
                                                                ->alerte_id
                                                        )
                                                    }}"
                                                    class="ambulancier-small-link"
                                                >

                                                    <i class="bi bi-eye-fill"></i>

                                                    Voir

                                                </a>

                                            @elseif(
                                                $intervention
                                                    ->alerte_id
                                            )

                                                #{{
                                                    $intervention
                                                        ->alerte_id
                                                }}

                                            @else

                                                —

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="ambulancier-empty">

                        <i class="bi bi-inbox"></i>

                        Aucune intervention enregistrée.

                    </div>

                @endif

            </section>


            {{-- =============================================
                 AFFECTATIONS
            ============================================== --}}

            <section class="ambulancier-card">

                <div class="ambulancier-card-header">

                    <div class="ambulancier-card-title">

                        <i class="bi bi-calendar-check-fill"></i>

                        Affectations de service récentes

                    </div>


                    <span class="ambulancier-badge off">

                        {{
                            $affectationsRecentes
                                ->count()
                        }}

                        affichée{{
                            $affectationsRecentes
                                ->count() > 1
                                    ? 's'
                                    : ''
                        }}

                    </span>

                </div>


                @if(
                    $affectationsRecentes
                        ->isNotEmpty()
                )

                    <div class="table-responsive">

                        <table class="ambulancier-history-table">

                            <thead>

                                <tr>

                                    <th>
                                        Ambulance
                                    </th>

                                    <th>
                                        Début
                                    </th>

                                    <th>
                                        Fin
                                    </th>

                                    <th>
                                        État
                                    </th>

                                    <th>
                                        Véhicule
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach(
                                    $affectationsRecentes
                                    as $affectation
                                )

                                    @php

                                        $affectationEstActive =
                                            $affectationActive
                                            &&
                                            (int)
                                                $affectationActive->id
                                            ===
                                            (int)
                                                $affectation->id;

                                    @endphp


                                    <tr>

                                        <td>

                                            <span class="ambulancier-history-reference">

                                                {{
                                                    $affectation
                                                        ->ambulance
                                                        ?->immatriculation
                                                    ?? '—'
                                                }}

                                            </span>

                                        </td>


                                        <td>

                                            {{
                                                $affectation
                                                    ->debut_service
                                                    ?->format(
                                                        'd/m/Y H:i'
                                                    )
                                                ?? '—'
                                            }}

                                        </td>


                                        <td>

                                            {{
                                                $affectation
                                                    ->fin_service
                                                    ?->format(
                                                        'd/m/Y H:i'
                                                    )
                                                ?? (
                                                    $affectationEstActive
                                                        ? 'En cours'
                                                        : '—'
                                                )
                                            }}

                                        </td>


                                        <td>

                                            <span
                                                class="
                                                    ambulancier-badge
                                                    {{
                                                        $affectationEstActive
                                                            ? 'service'
                                                            : 'off'
                                                    }}
                                                "
                                            >

                                                <i
                                                    class="
                                                        bi
                                                        bi-{{
                                                            $affectationEstActive
                                                                ? 'play-circle-fill'
                                                                : 'check-circle-fill'
                                                        }}
                                                    "
                                                ></i>

                                                {{
                                                    $affectationEstActive
                                                        ? 'Active'
                                                        : 'Terminée'
                                                }}

                                            </span>

                                        </td>


                                        <td>

                                            @if(
                                                $affectation
                                                    ->ambulance
                                            )

                                                <a
                                                    href="{{
                                                        route(
                                                            'ambulances.show',
                                                            $affectation
                                                                ->ambulance
                                                                ->id
                                                        )
                                                    }}"
                                                    class="ambulancier-small-link"
                                                >

                                                    <i class="bi bi-truck-front-fill"></i>

                                                    Voir

                                                </a>

                                            @else

                                                —

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="ambulancier-empty">

                        <i class="bi bi-calendar-x"></i>

                        Aucune affectation de service enregistrée.

                    </div>

                @endif

            </section>

        </main>

    </div>

</div>

@endsection
