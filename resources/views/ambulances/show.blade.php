{{-- resources/views/ambulances/show.blade.php --}}

@extends('layouts.app')

@section(
    'title',
    'Ambulance ' . $ambulance->immatriculation
)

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
    | AFFECTATION DE SERVICE ACTIVE
    |--------------------------------------------------------------------------
    */

    $affectationActive =
        $ambulance
            ->affectationsService
            ?->first(
                function ($affectation) {
                    return method_exists(
                        $affectation,
                        'estActive'
                    )
                        ? $affectation->estActive()
                        : (
                            !$affectation->fin_service
                            ||
                            $affectation->fin_service
                                > now()
                        );
                }
            );

    /*
     * Fallback sécurisé :
     * si la relation chargée dans le controller
     * ne contient que les affectations actives,
     * la première suffit.
     */
    if (
        !$affectationActive
        && $ambulance
            ->affectationsService
            ?->isNotEmpty()
    ) {
        $affectationActive =
            $ambulance
                ->affectationsService
                ->first();
    }


    $ambulancierActuel =
        $affectationActive
            ?->ambulancier;


    /*
    |--------------------------------------------------------------------------
    | INTERVENTION ACTIVE
    |--------------------------------------------------------------------------
    */

    $interventionActive =
        $ambulance
            ->interventions
            ?->first(
                function ($intervention) {
                    return $intervention
                        ->estActive();
                }
            );


    /*
    |--------------------------------------------------------------------------
    | INTERVENTIONS RÉCENTES
    |--------------------------------------------------------------------------
    */

    $interventionsRecentes =
        $ambulance
            ->interventions
            ?->sortByDesc(
                function ($intervention) {
                    return
                        $intervention->affectee_at
                        ?? $intervention->created_at;
                }
            )
            ->take(5)
            ?? collect();


    /*
    |--------------------------------------------------------------------------
    | ÉQUIPEMENTS V1
    |--------------------------------------------------------------------------
    */

    $equipementsLegacy =
        is_array(
            $ambulance->equipements
        )
            ? $ambulance->equipements
            : [];


    /*
    |--------------------------------------------------------------------------
    | STATUT TECHNIQUE
    |--------------------------------------------------------------------------
    */

    $technicalConfig =
        match(
            $ambulance->statut_technique
        ) {

            'operationnelle' => [
                'class' =>
                    'success',

                'icon' =>
                    'bi-shield-check',

                'label' =>
                    'Opérationnelle',
            ],

            'maintenance' => [
                'class' =>
                    'warning',

                'icon' =>
                    'bi-tools',

                'label' =>
                    'En maintenance',
            ],

            'hors_service' => [
                'class' =>
                    'danger',

                'icon' =>
                    'bi-x-octagon',

                'label' =>
                    'Hors service',
            ],

            default => [
                'class' =>
                    'secondary',

                'icon' =>
                    'bi-question-circle',

                'label' =>
                    $ambulance
                        ->statut_technique_label
                    ?? 'Non défini',
            ],
        };


    /*
    |--------------------------------------------------------------------------
    | DISPONIBILITÉ
    |--------------------------------------------------------------------------
    */

    $availabilityConfig =
        match(
            $ambulance
                ->statut_disponibilite
        ) {

            'disponible' => [
                'class' =>
                    'success',

                'icon' =>
                    'bi-check-circle-fill',

                'label' =>
                    'Disponible',
            ],

            'en_intervention' => [
                'class' =>
                    'danger',

                'icon' =>
                    'bi-lightning-charge-fill',

                'label' =>
                    'En intervention',
            ],

            'indisponible' => [
                'class' =>
                    'secondary',

                'icon' =>
                    'bi-pause-circle-fill',

                'label' =>
                    'Indisponible',
            ],

            default => [
                'class' =>
                    'secondary',

                'icon' =>
                    'bi-question-circle',

                'label' =>
                    $ambulance
                        ->statut_disponibilite_label
                    ?? 'Non défini',
            ],
        };


    /*
    |--------------------------------------------------------------------------
    | MAINTENANCE
    |--------------------------------------------------------------------------
    */

    $maintenanceProche =
        $ambulance
            ->prochaine_maintenance
        &&
        $ambulance
            ->prochaine_maintenance
            ->lte(
                now()
                    ->addDays(7)
            );


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    $gpsDisponible =
        $ambulance->latitude !== null
        &&
        $ambulance->longitude !== null;


    $gpsRecent =
        $ambulance
            ->position_updated_at
        &&
        $ambulance
            ->position_updated_at
            ->gte(
                now()
                    ->subMinutes(5)
            );

@endphp


<style>

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .ambulance-show-page {
        animation:
            ambulanceShowFade .45s ease both;
    }

    @keyframes ambulanceShowFade {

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

    .ambulance-show-header {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 18px;

        margin-bottom: 24px;
    }

    .ambulance-show-title {
        display: flex;

        align-items: center;

        gap: 14px;
    }

    .ambulance-show-title-icon {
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
            0 10px 25px
            rgba(
                239,
                68,
                68,
                .23
            );

        font-size: 1.35rem;
    }

    .ambulance-show-title h1 {
        margin: 0;

        color:
            var(--app-slate-900);

        font-size: 1.35rem;

        font-weight: 900;

        letter-spacing: -.025em;
    }

    .ambulance-show-title p {
        margin:
            5px 0 0;

        color:
            var(--app-slate-500);

        font-size: .76rem;
    }

    .ambulance-show-actions {
        display: flex;

        align-items: center;

        gap: 9px;
    }


    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    .ambulance-action {
        min-height: 40px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding:
            8px 14px;

        border-radius: 11px;

        border:
            1px solid
            var(--app-slate-200);

        color:
            var(--app-slate-600);

        background: white;

        text-decoration: none;

        font-size: .72rem;

        font-weight: 800;

        transition:
            var(--app-transition);
    }

    .ambulance-action:hover {
        color:
            var(--app-slate-900);

        border-color:
            var(--app-slate-300);

        background:
            var(--app-slate-50);

        transform:
            translateY(-1px);
    }

    .ambulance-action.edit {
        color: #92400e;

        border-color: #fde68a;

        background: #fffbeb;
    }

    .ambulance-action.edit:hover {
        color: #78350f;

        background: #fef3c7;
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .ambulance-hero {
        position: relative;

        overflow: hidden;

        margin-bottom: 22px;

        padding: 24px;

        border:
            1px solid
            var(--app-slate-100);

        border-radius:
            var(--app-radius-xl);

        background:
            linear-gradient(
                135deg,
                #ffffff 0%,
                #fffafa 55%,
                #f8fafc 100%
            );

        box-shadow:
            var(--app-shadow);
    }

    .ambulance-hero::after {
        content: '';

        position: absolute;

        width: 230px;
        height: 230px;

        top: -130px;
        right: -80px;

        border-radius: 50%;

        background:
            rgba(
                239,
                68,
                68,
                .055
            );
    }

    .ambulance-hero-content {
        position: relative;

        z-index: 2;

        display: flex;

        justify-content:
            space-between;

        gap: 24px;
    }

    .ambulance-vehicle {
        display: flex;

        align-items: center;

        gap: 17px;

        min-width: 0;
    }

    .ambulance-vehicle-icon {
        width: 70px;
        height: 70px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 21px;

        color:
            var(--app-primary);

        background:
            var(--app-primary-soft);

        font-size: 2rem;
    }

    .ambulance-registration {
        color:
            var(--app-slate-900);

        font-size: 1.35rem;

        font-weight: 900;

        letter-spacing: .03em;
    }

    .ambulance-model {
        margin-top: 4px;

        color:
            var(--app-slate-500);

        font-size: .79rem;

        font-weight: 650;
    }

    .ambulance-statuses {
        display: flex;

        align-items: flex-start;
        justify-content: flex-end;

        flex-wrap: wrap;

        gap: 8px;
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    .ambulance-status {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding:
            7px 11px;

        border-radius: 999px;

        font-size: .66rem;

        font-weight: 850;
    }

    .ambulance-status.success {
        color: #047857;

        background: #ecfdf5;
    }

    .ambulance-status.warning {
        color: #b45309;

        background: #fffbeb;
    }

    .ambulance-status.danger {
        color: #b91c1c;

        background: #fff1f2;
    }

    .ambulance-status.secondary {
        color:
            var(--app-slate-600);

        background:
            var(--app-slate-100);
    }


    /*
    |--------------------------------------------------------------------------
    | GRID
    |--------------------------------------------------------------------------
    */

    .ambulance-show-grid {
        display: grid;

        grid-template-columns:
            minmax(0, 1.55fr)
            minmax(300px, .8fr);

        gap: 22px;

        align-items: start;
    }

    .ambulance-column {
        display: flex;

        flex-direction: column;

        gap: 22px;
    }


    /*
    |--------------------------------------------------------------------------
    | CARD
    |--------------------------------------------------------------------------
    */

    .ambulance-panel {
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

    .ambulance-panel-header {
        min-height: 58px;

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

    .ambulance-panel-title {
        display: flex;

        align-items: center;

        gap: 9px;

        color:
            var(--app-slate-800);

        font-size: .77rem;

        font-weight: 900;
    }

    .ambulance-panel-title i {
        color:
            var(--app-primary);
    }

    .ambulance-panel-body {
        padding: 18px;
    }


    /*
    |--------------------------------------------------------------------------
    | INFO GRID
    |--------------------------------------------------------------------------
    */

    .ambulance-info-grid {
        display: grid;

        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );

        gap: 1px;

        overflow: hidden;

        border:
            1px solid
            var(--app-slate-100);

        border-radius: 14px;

        background:
            var(--app-slate-100);
    }

    .ambulance-info {
        min-height: 82px;

        padding: 14px;

        background: white;
    }

    .ambulance-info-label {
        display: flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 7px;

        color:
            var(--app-slate-400);

        font-size: .61rem;

        font-weight: 800;

        letter-spacing: .04em;

        text-transform: uppercase;
    }

    .ambulance-info-label i {
        color:
            var(--app-slate-400);
    }

    .ambulance-info-value {
        color:
            var(--app-slate-800);

        font-size: .79rem;

        font-weight: 800;

        word-break:
            break-word;
    }


    /*
    |--------------------------------------------------------------------------
    | SERVICE
    |--------------------------------------------------------------------------
    */

    .service-user {
        display: flex;

        align-items: center;

        gap: 11px;
    }

    .service-avatar {
        width: 42px;
        height: 42px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 12px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #3b82f6,
                #1d4ed8
            );

        font-size: .8rem;

        font-weight: 900;
    }

    .service-user-name {
        color:
            var(--app-slate-800);

        font-size: .78rem;

        font-weight: 900;
    }

    .service-user-meta {
        margin-top: 3px;

        color:
            var(--app-slate-400);

        font-size: .65rem;
    }


    /*
    |--------------------------------------------------------------------------
    | CURRENT INTERVENTION
    |--------------------------------------------------------------------------
    */

    .active-intervention {
        position: relative;

        padding: 17px;

        overflow: hidden;

        border:
            1px solid #fecaca;

        border-radius: 15px;

        background:
            linear-gradient(
                135deg,
                #fff7f7,
                #ffffff
            );
    }

    .active-intervention::before {
        content: '';

        position: absolute;

        top: 0;
        left: 0;

        width: 4px;
        height: 100%;

        background:
            var(--app-primary);
    }

    .active-intervention-top {
        display: flex;

        align-items: flex-start;
        justify-content: space-between;

        gap: 12px;
    }

    .active-intervention-reference {
        color:
            var(--app-slate-900);

        font-size: .85rem;

        font-weight: 900;
    }

    .active-intervention-label {
        margin-top: 4px;

        color:
            var(--app-slate-500);

        font-size: .7rem;
    }

    .active-intervention-status {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding:
            5px 9px;

        border-radius: 999px;

        color:
            var(--app-primary-dark);

        background:
            var(--app-primary-soft);

        font-size: .61rem;

        font-weight: 850;
    }

    .active-intervention-details {
        display: grid;

        grid-template-columns:
            repeat(
                3,
                minmax(0, 1fr)
            );

        gap: 9px;

        margin-top: 14px;
    }

    .active-intervention-detail {
        padding: 9px 10px;

        border-radius: 10px;

        background:
            rgba(
                248,
                250,
                252,
                .9
            );
    }

    .active-intervention-detail span {
        display: block;

        color:
            var(--app-slate-400);

        font-size: .57rem;

        font-weight: 750;

        text-transform: uppercase;
    }

    .active-intervention-detail strong {
        display: block;

        margin-top: 3px;

        color:
            var(--app-slate-700);

        font-size: .68rem;
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORY
    |--------------------------------------------------------------------------
    */

    .intervention-history-item {
        display: flex;

        gap: 12px;

        padding:
            12px 0;

        border-bottom:
            1px solid
            var(--app-slate-100);
    }

    .intervention-history-item:last-child {
        padding-bottom: 0;

        border-bottom: none;
    }

    .intervention-history-icon {
        width: 34px;
        height: 34px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 10px;

        color:
            var(--app-primary);

        background:
            var(--app-primary-soft);

        font-size: .78rem;
    }

    .intervention-history-content {
        min-width: 0;

        flex: 1;
    }

    .intervention-history-reference {
        color:
            var(--app-slate-800);

        font-size: .71rem;

        font-weight: 900;
    }

    .intervention-history-description {
        margin-top: 2px;

        color:
            var(--app-slate-500);

        font-size: .66rem;
    }

    .intervention-history-meta {
        margin-top: 5px;

        display: flex;

        align-items: center;

        flex-wrap: wrap;

        gap: 6px;

        color:
            var(--app-slate-400);

        font-size: .59rem;
    }

    .history-status {
        padding:
            3px 7px;

        border-radius: 999px;

        background:
            var(--app-slate-100);

        color:
            var(--app-slate-600);

        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | EQUIPMENT
    |--------------------------------------------------------------------------
    */

    .equipment-list {
        display: flex;

        flex-wrap: wrap;

        gap: 7px;
    }

    .equipment-tag {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding:
            6px 9px;

        border:
            1px solid
            var(--app-slate-200);

        border-radius: 999px;

        color:
            var(--app-slate-600);

        background:
            var(--app-slate-50);

        font-size: .64rem;

        font-weight: 750;
    }

    .equipment-tag i {
        color:
            var(--app-success);
    }


    /*
    |--------------------------------------------------------------------------
    | MAINTENANCE
    |--------------------------------------------------------------------------
    */

    .maintenance-warning {
        display: flex;

        gap: 10px;

        margin-top: 12px;

        padding: 11px;

        border:
            1px solid #fde68a;

        border-radius: 12px;

        color: #92400e;

        background: #fffbeb;

        font-size: .67rem;

        line-height: 1.5;
    }


    /*
    |--------------------------------------------------------------------------
    | GPS
    |--------------------------------------------------------------------------
    */

    .gps-status {
        display: flex;

        align-items: center;

        gap: 9px;
    }

    .gps-dot {
        width: 9px;
        height: 9px;

        flex-shrink: 0;

        border-radius: 50%;

        background:
            var(--app-slate-300);
    }

    .gps-dot.live {
        background:
            var(--app-success);

        box-shadow:
            0 0 0 4px
            rgba(
                16,
                185,
                129,
                .11
            );

        animation:
            gpsPulse
            1.8s
            infinite;
    }

    @keyframes gpsPulse {

        50% {
            opacity: .45;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY
    |--------------------------------------------------------------------------
    */

    .ambulance-empty {
        padding:
            18px 10px;

        text-align: center;

        color:
            var(--app-slate-400);

        font-size: .69rem;
    }

    .ambulance-empty i {
        display: block;

        margin-bottom: 8px;

        font-size: 1.5rem;

        opacity: .45;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (
        max-width: 991.98px
    ) {

        .ambulance-show-grid {
            grid-template-columns:
                1fr;
        }
    }

    @media (
        max-width: 767.98px
    ) {

        .ambulance-show-header {
            align-items:
                flex-start;

            flex-direction:
                column;
        }

        .ambulance-show-actions {
            width: 100%;
        }

        .ambulance-action {
            flex: 1;
        }

        .ambulance-hero-content {
            flex-direction:
                column;
        }

        .ambulance-statuses {
            justify-content:
                flex-start;
        }

        .ambulance-info-grid {
            grid-template-columns:
                1fr;
        }

        .active-intervention-details {
            grid-template-columns:
                1fr;
        }
    }

</style>


<div class="ambulance-show-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="ambulance-show-header">

        <div class="ambulance-show-title">

            <div class="ambulance-show-title-icon">
                <i class="bi bi-truck-front-fill"></i>
            </div>

            <div>

                <h1>
                    Fiche ambulance
                </h1>

                <p>
                    Informations techniques et opérationnelles du véhicule
                </p>

            </div>

        </div>


        <div class="ambulance-show-actions">

            @if($isAdmin)

                <a
                    href="{{ route('ambulances.edit', $ambulance->id) }}"
                    class="ambulance-action edit"
                >
                    <i class="bi bi-pencil-fill"></i>

                    Modifier
                </a>

            @endif


            <a
                href="{{ route('ambulances.index') }}"
                class="ambulance-action"
            >
                <i class="bi bi-arrow-left"></i>

                Retour
            </a>

        </div>

    </div>


    {{-- =====================================================
         HERO
    ====================================================== --}}

    <section class="ambulance-hero">

        <div class="ambulance-hero-content">

            <div class="ambulance-vehicle">

                <div class="ambulance-vehicle-icon">
                    <i class="bi bi-truck-front-fill"></i>
                </div>

                <div>

                    <div class="ambulance-registration">
                        {{ $ambulance->immatriculation }}
                    </div>

                    <div class="ambulance-model">

                        {{ $ambulance->marque }}

                        {{ $ambulance->modele }}

                        @if($ambulance->annee_fabrication)

                            ·
                            {{ $ambulance->annee_fabrication }}

                        @endif

                    </div>

                </div>

            </div>


            <div class="ambulance-statuses">

                <span
                    class="
                        ambulance-status
                        {{ $technicalConfig['class'] }}
                    "
                >
                    <i
                        class="
                            bi
                            {{ $technicalConfig['icon'] }}
                        "
                    ></i>

                    {{ $technicalConfig['label'] }}
                </span>


                <span
                    class="
                        ambulance-status
                        {{ $availabilityConfig['class'] }}
                    "
                >
                    <i
                        class="
                            bi
                            {{ $availabilityConfig['icon'] }}
                        "
                    ></i>

                    {{ $availabilityConfig['label'] }}
                </span>

            </div>

        </div>

    </section>


    {{-- =====================================================
         GRID
    ====================================================== --}}

    <div class="ambulance-show-grid">


        {{-- =================================================
             COLONNE PRINCIPALE
        ================================================== --}}

        <div class="ambulance-column">


            {{-- =============================================
                 INFORMATIONS DU VÉHICULE
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-info-circle-fill"></i>

                        Informations du véhicule

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    <div class="ambulance-info-grid">

                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                <i class="bi bi-upc-scan"></i>
                                Immatriculation
                            </div>

                            <div class="ambulance-info-value">
                                {{ $ambulance->immatriculation }}
                            </div>

                        </div>


                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                <i class="bi bi-building"></i>
                                Marque
                            </div>

                            <div class="ambulance-info-value">
                                {{ $ambulance->marque }}
                            </div>

                        </div>


                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                <i class="bi bi-car-front"></i>
                                Modèle
                            </div>

                            <div class="ambulance-info-value">
                                {{ $ambulance->modele }}
                            </div>

                        </div>


                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                <i class="bi bi-calendar3"></i>
                                Année
                            </div>

                            <div class="ambulance-info-value">
                                {{ $ambulance->annee_fabrication ?? 'Non renseignée' }}
                            </div>

                        </div>


                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                <i class="bi bi-speedometer2"></i>
                                Kilométrage
                            </div>

                            <div class="ambulance-info-value">

                                {{
                                    number_format(
                                        $ambulance->kilometrage ?? 0,
                                        0,
                                        ',',
                                        ' '
                                    )
                                }}

                                km

                            </div>

                        </div>


                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                <i class="bi bi-people-fill"></i>
                                Capacité
                            </div>

                            <div class="ambulance-info-value">

                                {{ $ambulance->capacite ?? '—' }}

                                @if($ambulance->capacite)
                                    places
                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            {{-- =============================================
                 INTERVENTION ACTIVE
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-lightning-charge-fill"></i>

                        Situation opérationnelle

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    @if($interventionActive)

                        <div class="active-intervention">

                            <div class="active-intervention-top">

                                <div>

                                    <div class="active-intervention-reference">

                                        {{
                                            $interventionActive->reference
                                            ?? '#'
                                                . $interventionActive->id
                                        }}

                                    </div>

                                    <div class="active-intervention-label">

                                        {{
                                            $interventionActive
                                                ->alerte
                                                ?->reference
                                            ?? (
                                                'Alerte #'
                                                . $interventionActive
                                                    ->alerte_id
                                            )
                                        }}

                                    </div>

                                </div>


                                <span class="active-intervention-status">

                                    <i class="bi bi-broadcast-pin"></i>

                                    {{
                                        $interventionActive
                                            ->statut_label
                                        ?? ucfirst(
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


                            <div class="active-intervention-details">

                                <div class="active-intervention-detail">

                                    <span>
                                        Ambulancier
                                    </span>

                                    <strong>

                                        {{
                                            $interventionActive
                                                ->ambulancier
                                                ?->name
                                            ?? 'Non renseigné'
                                        }}

                                    </strong>

                                </div>


                                <div class="active-intervention-detail">

                                    <span>
                                        Distance
                                    </span>

                                    <strong>

                                        @if(
                                            $interventionActive
                                                ->distance_estimee_km
                                            !== null
                                        )

                                            {{
                                                number_format(
                                                    (float)
                                                    $interventionActive
                                                        ->distance_estimee_km,
                                                    1,
                                                    ',',
                                                    ' '
                                                )
                                            }}

                                            km

                                        @else

                                            —

                                        @endif

                                    </strong>

                                </div>


                                <div class="active-intervention-detail">

                                    <span>
                                        ETA
                                    </span>

                                    <strong>

                                        {{
                                            $interventionActive
                                                ->eta_at
                                                ?->format('H:i')
                                            ?? '—'
                                        }}

                                    </strong>

                                </div>

                            </div>


                            <div class="mt-3">

                                <a
                                    href="{{
                                        route(
                                            'alertes.show',
                                            $interventionActive->alerte_id
                                        )
                                    }}"
                                    class="ambulance-action"
                                >

                                    <i class="bi bi-eye-fill"></i>

                                    Voir l’alerte

                                </a>

                            </div>

                        </div>

                    @else

                        <div class="ambulance-empty">

                            <i class="bi bi-check-circle"></i>

                            Cette ambulance n'a aucune intervention active.

                        </div>

                    @endif

                </div>

            </section>


            {{-- =============================================
                 HISTORIQUE INTERVENTIONS
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-clock-history"></i>

                        Interventions récentes

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    @forelse(
                        $interventionsRecentes
                        as $intervention
                    )

                        <div class="intervention-history-item">

                            <div class="intervention-history-icon">

                                <i class="bi bi-activity"></i>

                            </div>


                            <div class="intervention-history-content">

                                <div class="intervention-history-reference">

                                    {{
                                        $intervention->reference
                                        ?? '#'
                                            . $intervention->id
                                    }}

                                </div>


                                <div class="intervention-history-description">

                                    @if($intervention->alerte)

                                        {{
                                            \Illuminate\Support\Str::limit(
                                                $intervention
                                                    ->alerte
                                                    ->description_etat
                                                ?? 'Intervention',
                                                60
                                            )
                                        }}

                                    @else

                                        Intervention enregistrée

                                    @endif

                                </div>


                                <div class="intervention-history-meta">

                                    <span class="history-status">

                                        {{
                                            $intervention
                                                ->statut_label
                                            ?? ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $intervention
                                                        ->statut
                                                )
                                            )
                                        }}

                                    </span>


                                    @if($intervention->affectee_at)

                                        <span>

                                            <i class="bi bi-calendar3 me-1"></i>

                                            {{
                                                $intervention
                                                    ->affectee_at
                                                    ->format(
                                                        'd/m/Y H:i'
                                                    )
                                            }}

                                        </span>

                                    @endif


                                    @if($intervention->ambulancier)

                                        <span>

                                            <i class="bi bi-person me-1"></i>

                                            {{
                                                $intervention
                                                    ->ambulancier
                                                    ->name
                                            }}

                                        </span>

                                    @endif

                                </div>

                            </div>


                            @if($intervention->alerte_id)

                                <a
                                    href="{{
                                        route(
                                            'alertes.show',
                                            $intervention
                                                ->alerte_id
                                        )
                                    }}"
                                    class="ambulance-action"
                                    title="Voir l'alerte"
                                >
                                    <i class="bi bi-chevron-right"></i>
                                </a>

                            @endif

                        </div>

                    @empty

                        <div class="ambulance-empty">

                            <i class="bi bi-inbox"></i>

                            Aucune intervention enregistrée.

                        </div>

                    @endforelse

                </div>

            </section>

        </div>


        {{-- =================================================
             COLONNE LATÉRALE
        ================================================== --}}

        <div class="ambulance-column">


            {{-- =============================================
                 AMBULANCIER DE SERVICE
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-person-badge-fill"></i>

                        Ambulancier de service

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    @if($ambulancierActuel)

                        @php

                            $parts =
                                preg_split(
                                    '/\s+/',
                                    trim(
                                        $ambulancierActuel
                                            ->name
                                    )
                                );

                            $ambulancierInitials =
                                mb_strtoupper(
                                    mb_substr(
                                        $parts[0]
                                        ?? 'A',
                                        0,
                                        1
                                    )
                                    .
                                    (
                                        count($parts) > 1
                                            ? mb_substr(
                                                $parts[
                                                    count($parts)
                                                    - 1
                                                ],
                                                0,
                                                1
                                            )
                                            : ''
                                    )
                                );

                        @endphp


                        <div class="service-user">

                            <div class="service-avatar">
                                {{ $ambulancierInitials }}
                            </div>

                            <div>

                                <div class="service-user-name">

                                    {{ $ambulancierActuel->name }}

                                </div>


                                <div class="service-user-meta">

                                    Affectation active

                                    @if(
                                        $affectationActive
                                            ?->debut_service
                                    )

                                        · depuis

                                        {{
                                            $affectationActive
                                                ->debut_service
                                                ->format(
                                                    'd/m/Y H:i'
                                                )
                                        }}

                                    @endif

                                </div>

                            </div>

                        </div>

                    @else

                        <div class="ambulance-empty">

                            <i class="bi bi-person-x"></i>

                            Aucun ambulancier actuellement affecté.

                        </div>

                    @endif

                </div>

            </section>


            {{-- =============================================
                 GPS
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-geo-alt-fill"></i>

                        Position GPS

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    @if($gpsDisponible)

                        <div class="gps-status">

                            <span
                                class="
                                    gps-dot
                                    {{ $gpsRecent ? 'live' : '' }}
                                "
                            ></span>

                            <div>

                                <div class="ambulance-info-value">

                                    {{ $gpsRecent
                                        ? 'Position récente'
                                        : 'Position disponible'
                                    }}

                                </div>


                                <div class="service-user-meta">

                                    @if(
                                        $ambulance
                                            ->position_updated_at
                                    )

                                        Mise à jour

                                        {{
                                            $ambulance
                                                ->position_updated_at
                                                ->diffForHumans()
                                        }}

                                    @else

                                        Heure inconnue

                                    @endif

                                </div>

                            </div>

                        </div>


                        <div
                            class="ambulance-info-grid mt-3"
                            style="
                                grid-template-columns:
                                    1fr 1fr;
                            "
                        >

                            <div class="ambulance-info">

                                <div class="ambulance-info-label">
                                    Latitude
                                </div>

                                <div class="ambulance-info-value">

                                    {{
                                        number_format(
                                            (float)
                                            $ambulance->latitude,
                                            6,
                                            '.',
                                            ''
                                        )
                                    }}

                                </div>

                            </div>


                            <div class="ambulance-info">

                                <div class="ambulance-info-label">
                                    Longitude
                                </div>

                                <div class="ambulance-info-value">

                                    {{
                                        number_format(
                                            (float)
                                            $ambulance->longitude,
                                            6,
                                            '.',
                                            ''
                                        )
                                    }}

                                </div>

                            </div>

                        </div>

                    @else

                        <div class="ambulance-empty">

                            <i class="bi bi-geo-alt"></i>

                            Position GPS non disponible.

                        </div>

                    @endif

                </div>

            </section>


            {{-- =============================================
                 MAINTENANCE
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-tools"></i>

                        Maintenance

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    <div class="ambulance-info-grid">

                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                Dernière
                            </div>

                            <div class="ambulance-info-value">

                                {{
                                    $ambulance
                                        ->derniere_maintenance
                                        ?->format('d/m/Y')
                                    ?? 'Non renseignée'
                                }}

                            </div>

                        </div>


                        <div class="ambulance-info">

                            <div class="ambulance-info-label">
                                Prochaine
                            </div>

                            <div class="ambulance-info-value">

                                {{
                                    $ambulance
                                        ->prochaine_maintenance
                                        ?->format('d/m/Y')
                                    ?? 'Non planifiée'
                                }}

                            </div>

                        </div>

                    </div>


                    @if($maintenanceProche)

                        <div class="maintenance-warning">

                            <i class="bi bi-exclamation-triangle-fill"></i>

                            <div>

                                <strong>
                                    Maintenance proche
                                </strong>

                                <div>
                                    Une maintenance est prévue dans les sept prochains jours ou est déjà arrivée à échéance.
                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </section>


            {{-- =============================================
                 ÉQUIPEMENTS
            ============================================== --}}

            <section class="ambulance-panel">

                <div class="ambulance-panel-header">

                    <div class="ambulance-panel-title">

                        <i class="bi bi-heart-pulse-fill"></i>

                        Équipements

                    </div>

                </div>


                <div class="ambulance-panel-body">

                    @if(
                        isset($ambulance->equipementsV2)
                        &&
                        $ambulance
                            ->equipementsV2
                            ->isNotEmpty()
                    )

                        <div class="equipment-list">

                            @foreach(
                                $ambulance->equipementsV2
                                as $equipement
                            )

                                <span class="equipment-tag">

                                    <i class="bi bi-check-circle-fill"></i>

                                    {{
                                        $equipement->nom
                                        ?? $equipement->name
                                        ?? 'Équipement'
                                    }}

                                    @if(
                                        ($equipement->pivot->quantite ?? 1)
                                        > 1
                                    )

                                        ×
                                        {{
                                            $equipement
                                                ->pivot
                                                ->quantite
                                        }}

                                    @endif

                                </span>

                            @endforeach

                        </div>

                    @elseif(
                        !empty(
                            $equipementsLegacy
                        )
                    )

                        <div class="equipment-list">

                            @foreach(
                                $equipementsLegacy
                                as $equipement
                            )

                                <span class="equipment-tag">

                                    <i class="bi bi-check-circle-fill"></i>

                                    {{
                                        ucfirst(
                                            str_replace(
                                                '_',
                                                ' ',
                                                is_string(
                                                    $equipement
                                                )
                                                    ? $equipement
                                                    : 'équipement'
                                            )
                                        )
                                    }}

                                </span>

                            @endforeach

                        </div>

                    @else

                        <div class="ambulance-empty">

                            <i class="bi bi-box"></i>

                            Aucun équipement enregistré.

                        </div>

                    @endif

                </div>

            </section>

        </div>

    </div>

</div>

@endsection
