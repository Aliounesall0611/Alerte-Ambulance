@extends('layouts.app')

@section('title', 'Gardes & affectations')

@section('content')

<style>
    .services-v2 {
        --sv-red: #dc2626;
        --sv-red-soft: #fef2f2;
        --sv-green: #059669;
        --sv-green-soft: #ecfdf5;
        --sv-blue: #2563eb;
        --sv-blue-soft: #eff6ff;
        --sv-orange: #d97706;
        --sv-orange-soft: #fffbeb;
        --sv-purple: #7c3aed;
        --sv-purple-soft: #f5f3ff;
        --sv-dark: #0f172a;
        --sv-text: #334155;
        --sv-muted: #64748b;
        --sv-border: #e2e8f0;
        --sv-bg: #f8fafc;

        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .services-hero {
        position: relative;
        overflow: hidden;
        padding: 28px;
        margin-bottom: 18px;
        border-radius: 24px;
        color: white;
        background:
            radial-gradient(
                circle at 90% 20%,
                rgba(220,38,38,.25),
                transparent 28%
            ),
            linear-gradient(
                135deg,
                #020617,
                #1e293b
            );
        box-shadow: 0 22px 60px rgba(15,23,42,.15);
    }

    .services-hero h1 {
        margin: 0;
        font-size: clamp(1.4rem, 3vw, 2rem);
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .services-hero p {
        max-width: 700px;
        margin: 8px 0 0;
        color: rgba(255,255,255,.56);
        font-size: .67rem;
        line-height: 1.6;
    }

    .services-hero-row {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .services-create {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 16px;
        border-radius: 11px;
        color: white;
        background: linear-gradient(135deg,#ef4444,#991b1b);
        font-size: .6rem;
        font-weight: 900;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(220,38,38,.26);
        transition: .25s ease;
    }

    .services-create:hover {
        color: white;
        transform: translateY(-2px);
    }

    .services-stats {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 9px;
        margin-bottom: 18px;
    }

    .service-stat {
        padding: 15px;
        border: 1px solid var(--sv-border);
        border-radius: 16px;
        background: white;
        box-shadow: 0 6px 22px rgba(15,23,42,.04);
    }

    .service-stat-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        margin-bottom: 9px;
        border-radius: 10px;
    }

    .service-stat-icon.green {
        color: var(--sv-green);
        background: var(--sv-green-soft);
    }

    .service-stat-icon.red {
        color: var(--sv-red);
        background: var(--sv-red-soft);
    }

    .service-stat-icon.blue {
        color: var(--sv-blue);
        background: var(--sv-blue-soft);
    }

    .service-stat-icon.orange {
        color: var(--sv-orange);
        background: var(--sv-orange-soft);
    }

    .service-stat-icon.purple {
        color: var(--sv-purple);
        background: var(--sv-purple-soft);
    }

    .service-stat strong {
        display: block;
        color: var(--sv-dark);
        font-size: 1.35rem;
        font-weight: 950;
    }

    .service-stat span {
        display: block;
        margin-top: 4px;
        color: var(--sv-muted);
        font-size: .49rem;
        font-weight: 750;
        line-height: 1.4;
    }

    .services-panel {
        overflow: hidden;
        border: 1px solid var(--sv-border);
        border-radius: 19px;
        background: white;
        box-shadow: 0 10px 35px rgba(15,23,42,.05);
    }

    .services-filter {
        padding: 15px;
        border-bottom: 1px solid var(--sv-border);
        background: var(--sv-bg);
    }

    .services-filter-grid {
        display: grid;
        grid-template-columns: 1.5fr repeat(3, 1fr) auto;
        gap: 9px;
        align-items: end;
    }

    .service-label {
        display: block;
        margin-bottom: 5px;
        color: var(--sv-text);
        font-size: .49rem;
        font-weight: 850;
    }

    .service-control {
        width: 100%;
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid var(--sv-border);
        border-radius: 9px;
        color: var(--sv-dark);
        background: white;
        outline: none;
        font-size: .57rem;
    }

    .service-control:focus {
        border-color: var(--sv-red);
        box-shadow: 0 0 0 3px rgba(220,38,38,.07);
    }

    .filter-button {
        min-height: 39px;
        padding: 8px 13px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: var(--sv-dark);
        font-size: .55rem;
        font-weight: 850;
    }

    .services-table-wrap {
        overflow-x: auto;
    }

    .services-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .services-table th {
        padding: 11px 14px;
        color: #94a3b8;
        background: #f8fafc;
        border-bottom: 1px solid var(--sv-border);
        font-size: .46rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .055em;
    }

    .services-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color: var(--sv-text);
        font-size: .56rem;
    }

    .services-table tbody tr:hover {
        background: #fafafa;
    }

    .service-person {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .service-avatar {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        flex: 0 0 34px;
        border-radius: 10px;
        color: var(--sv-red);
        background: var(--sv-red-soft);
        font-weight: 900;
    }

    .service-person strong,
    .service-ambulance strong {
        display: block;
        color: var(--sv-dark);
        font-size: .58rem;
    }

    .service-person span,
    .service-ambulance span {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: .46rem;
    }

    .service-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: .47rem;
        font-weight: 850;
    }

    .service-badge.actif {
        color: #047857;
        background: #ecfdf5;
    }

    .service-badge.planifie {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .service-badge.termine {
        color: #475569;
        background: #f1f5f9;
    }

    .service-badge.annule {
        color: #991b1b;
        background: #fef2f2;
    }

    .service-badge.expire {
        color: #92400e;
        background: #fffbeb;
    }

    .service-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .service-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }

    .service-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 30px;
        padding: 6px 8px;
        border: 1px solid var(--sv-border);
        border-radius: 8px;
        color: var(--sv-text);
        background: white;
        font-size: .46rem;
        font-weight: 850;
    }

    .service-action.start {
        color: #047857;
        border-color: #a7f3d0;
        background: #ecfdf5;
    }

    .service-action.end {
        color: #92400e;
        border-color: #fde68a;
        background: #fffbeb;
    }

    .service-action.cancel {
        color: #991b1b;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .service-message {
        display: flex;
        gap: 8px;
        margin-bottom: 14px;
        padding: 11px 13px;
        border-radius: 11px;
        font-size: .54rem;
    }

    .service-message.success {
        color: #065f46;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
    }

    .service-message.error {
        color: #991b1b;
        border: 1px solid #fecaca;
        background: #fef2f2;
    }

    .services-empty {
        padding: 60px 20px;
        text-align: center;
    }

    .services-empty i {
        display: block;
        margin-bottom: 12px;
        color: #cbd5e1;
        font-size: 2.3rem;
    }

    .services-empty strong {
        display: block;
        color: var(--sv-dark);
        font-size: .7rem;
    }

    .services-empty span {
        display: block;
        margin-top: 5px;
        color: var(--sv-muted);
        font-size: .53rem;
    }

    .services-pagination {
        padding: 14px;
    }

    @media (max-width: 1200px) {
        .services-stats {
            grid-template-columns: repeat(4, 1fr);
        }

        .services-filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .services-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .services-filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="services-v2">

    <section class="services-hero">

        <div class="services-hero-row">

            <div>
                <h1>
                    Gardes & affectations
                </h1>

                <p>
                    Planifiez les équipes, contrôlez les
                    ambulances couvertes et suivez la capacité
                    opérationnelle réellement mobilisable.
                </p>
            </div>

            <a
                href="{{ route('affectations-service.create') }}"
                class="services-create"
            >
                <i class="bi bi-plus-circle-fill"></i>
                Planifier une garde
            </a>

        </div>

    </section>


    @if(session('success'))
        <div class="service-message success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif


    @if($errors->any())
        <div class="service-message error">
            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif


    <section class="services-stats">

        <article class="service-stat">
            <div class="service-stat-icon green">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <strong>
                {{ $stats['services_actifs'] }}
            </strong>
            <span>Équipes actuellement en service</span>
        </article>


        <article class="service-stat">
            <div class="service-stat-icon blue">
                <i class="bi bi-calendar-event-fill"></i>
            </div>
            <strong>
                {{ $stats['services_planifies'] }}
            </strong>
            <span>Gardes à venir</span>
        </article>


        <article class="service-stat">
            <div class="service-stat-icon green">
                <i class="bi bi-truck-front-fill"></i>
            </div>
            <strong>
                {{ $stats['ambulances_couvertes'] }}
            </strong>
            <span>Ambulances couvertes par une équipe</span>
        </article>


        <article class="service-stat">
            <div class="service-stat-icon purple">
                <i class="bi bi-lightning-charge-fill"></i>
            </div>
            <strong>
                {{ $stats['ambulances_dispatchables'] }}
            </strong>
            <span>Ambulances réellement mobilisables</span>
        </article>


        <article class="service-stat">
            <div class="service-stat-icon orange">
                <i class="bi bi-person-dash-fill"></i>
            </div>
            <strong>
                {{ $stats['ambulanciers_sans_service'] }}
            </strong>
            <span>Ambulanciers actifs hors garde</span>
        </article>


        <article class="service-stat">
            <div class="service-stat-icon blue">
                <i class="bi bi-check2-circle"></i>
            </div>
            <strong>
                {{ $stats['services_termines_mois'] }}
            </strong>
            <span>Gardes terminées ce mois</span>
        </article>


        <article class="service-stat">
            <div class="service-stat-icon red">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>
            <strong>
                {{ $stats['services_expires'] }}
            </strong>
            <span>Gardes arrivées à échéance à clôturer</span>
        </article>

    </section>


    <section class="services-panel">

        <form
            method="GET"
            action="{{ route('affectations-service.index') }}"
            class="services-filter"
        >
            <div class="services-filter-grid">

                <div>
                    <label class="service-label">
                        Recherche
                    </label>

                    <input
                        type="search"
                        name="q"
                        class="service-control"
                        value="{{ request('q') }}"
                        placeholder="Ambulancier, email, immatriculation..."
                    >
                </div>


                <div>
                    <label class="service-label">
                        Statut
                    </label>

                    <select
                        name="statut"
                        class="service-control"
                    >
                        <option value="">
                            Tous les statuts
                        </option>

                        <option
                            value="actif"
                            @selected(request('statut') === 'actif')
                        >
                            Actif
                        </option>

                        <option
                            value="planifie"
                            @selected(request('statut') === 'planifie')
                        >
                            Planifié
                        </option>

                        <option
                            value="termine"
                            @selected(request('statut') === 'termine')
                        >
                            Terminé
                        </option>

                        <option
                            value="annule"
                            @selected(request('statut') === 'annule')
                        >
                            Annulé
                        </option>

                        <option
                            value="expire"
                            @selected(request('statut') === 'expire')
                        >
                            À clôturer
                        </option>
                    </select>
                </div>


                <div>
                    <label class="service-label">
                        Ambulancier
                    </label>

                    <select
                        name="ambulancier_id"
                        class="service-control"
                    >
                        <option value="">
                            Tous
                        </option>

                        @foreach($ambulanciers as $ambulancier)
                            <option
                                value="{{ $ambulancier->id }}"
                                @selected(
                                    (string) request('ambulancier_id')
                                    ===
                                    (string) $ambulancier->id
                                )
                            >
                                {{ $ambulancier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div>
                    <label class="service-label">
                        Ambulance
                    </label>

                    <select
                        name="ambulance_id"
                        class="service-control"
                    >
                        <option value="">
                            Toutes
                        </option>

                        @foreach($ambulances as $ambulance)
                            <option
                                value="{{ $ambulance->id }}"
                                @selected(
                                    (string) request('ambulance_id')
                                    ===
                                    (string) $ambulance->id
                                )
                            >
                                {{ $ambulance->immatriculation }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <button
                    type="submit"
                    class="filter-button"
                >
                    <i class="bi bi-funnel-fill me-1"></i>
                    Filtrer
                </button>

            </div>
        </form>


        @if($affectations->count())

            <div class="services-table-wrap">

                <table class="services-table">

                    <thead>
                        <tr>
                            <th>Ambulancier</th>
                            <th>Ambulance</th>
                            <th>Début</th>
                            <th>Fin prévue / réelle</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($affectations as $affectation)

                            @php
                                $expiree =
                                    $affectation->statut
                                        === \App\Models\AffectationService::STATUT_ACTIF
                                    &&
                                    $affectation->fin_service
                                    &&
                                    $affectation->fin_service->isPast();

                                $initials = collect(
                                    preg_split(
                                        '/\s+/',
                                        trim(
                                            $affectation
                                                ->ambulancier
                                                ?->name
                                            ?? 'A'
                                        )
                                    )
                                )
                                ->filter()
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
                            @endphp

                            <tr>

                                <td>
                                    <div class="service-person">

                                        <div class="service-avatar">
                                            {{ $initials }}
                                        </div>

                                        <div>
                                            <strong>
                                                {{ $affectation->ambulancier?->name ?? '—' }}
                                            </strong>

                                            <span>
                                                {{ $affectation->ambulancier?->email ?? '—' }}
                                            </span>
                                        </div>

                                    </div>
                                </td>


                                <td>
                                    <div class="service-ambulance">

                                        <strong>
                                            {{ $affectation->ambulance?->immatriculation ?? '—' }}
                                        </strong>

                                        <span>
                                            {{ trim(
                                                ($affectation->ambulance?->marque ?? '')
                                                . ' '
                                                . ($affectation->ambulance?->modele ?? '')
                                            ) ?: 'Ambulance' }}
                                        </span>

                                    </div>
                                </td>


                                <td>
                                    {{ $affectation->debut_service
                                        ?->format('d/m/Y H:i') ?? '—' }}
                                </td>


                                <td>
                                    {{ $affectation->fin_service
                                        ?->format('d/m/Y H:i') ?? '—' }}
                                </td>


                                <td>

                                    @if($expiree)

                                        <span class="service-badge expire">
                                            <span class="service-dot"></span>
                                            À clôturer
                                        </span>

                                    @else

                                        <span
                                            class="
                                                service-badge
                                                {{ $affectation->statut }}
                                            "
                                        >
                                            <span class="service-dot"></span>

                                            {{ $affectation->statut_label }}
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <div class="service-actions">

                                        @if(
                                            $affectation->statut
                                            ===
                                            \App\Models\AffectationService::STATUT_PLANIFIE
                                        )

                                            @if(
                                                $affectation->debut_service
                                                &&
                                                now()->gte(
                                                    $affectation
                                                        ->debut_service
                                                        ->copy()
                                                        ->subMinutes(5)
                                                )
                                                &&
                                                (
                                                    !$affectation->fin_service
                                                    ||
                                                    now()->lt(
                                                        $affectation->fin_service
                                                    )
                                                )
                                            )

                                                <form
                                                    method="POST"
                                                    action="{{
                                                        route(
                                                            'affectations-service.demarrer',
                                                            $affectation
                                                        )
                                                    }}"
                                                >
                                                    @csrf

                                                    <button
                                                        type="submit"
                                                        class="service-action start"
                                                    >
                                                        <i class="bi bi-play-fill"></i>
                                                        Démarrer
                                                    </button>
                                                </form>

                                            @endif


                                            <form
                                                method="POST"
                                                action="{{
                                                    route(
                                                        'affectations-service.annuler',
                                                        $affectation
                                                    )
                                                }}"
                                                data-confirm-form
                                                data-confirm-message="Annuler cette garde planifiée ?"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="service-action cancel"
                                                >
                                                    <i class="bi bi-x-circle"></i>
                                                    Annuler
                                                </button>
                                            </form>

                                        @endif


                                        @if(
                                            $affectation->statut
                                            ===
                                            \App\Models\AffectationService::STATUT_ACTIF
                                        )

                                            <form
                                                method="POST"
                                                action="{{
                                                    route(
                                                        'affectations-service.terminer',
                                                        $affectation
                                                    )
                                                }}"
                                                data-confirm-form
                                                data-confirm-message="Terminer la garde de cet ambulancier ?"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="service-action end"
                                                >
                                                    <i class="bi bi-stop-fill"></i>

                                                    {{ $expiree
                                                        ? 'Clôturer'
                                                        : 'Terminer'
                                                    }}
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


            <div class="services-pagination">
                {{ $affectations->links() }}
            </div>

        @else

            <div class="services-empty">

                <i class="bi bi-calendar2-x"></i>

                <strong>
                    Aucune garde trouvée
                </strong>

                <span>
                    Modifiez vos filtres ou planifiez
                    une nouvelle affectation de service.
                </span>

            </div>

        @endif

    </section>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener(
    'DOMContentLoaded',
    () => {
        document
            .querySelectorAll(
                '[data-confirm-form]'
            )
            .forEach(
                form => {
                    form.addEventListener(
                        'submit',
                        event => {
                            const message =
                                form.dataset.confirmMessage
                                || 'Confirmer cette opération ?';

                            if (!window.confirm(message)) {
                                event.preventDefault();
                            }
                        }
                    );
                }
            );
    }
);
</script>

@endpush