@extends('layouts.app')

@section('title', 'Journal d’activité')

@section('content')

<style>
    .audit-v2 {
        --a-red: #dc2626;
        --a-dark: #0f172a;
        --a-text: #334155;
        --a-muted: #64748b;
        --a-border: #e2e8f0;
        --a-bg: #f8fafc;
        --a-green: #059669;
        --a-blue: #2563eb;
        --a-orange: #d97706;
        --a-purple: #7c3aed;

        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .audit-hero {
        padding: 27px;
        margin-bottom: 18px;
        border-radius: 23px;
        color: white;

        background:
            radial-gradient(
                circle at 90% 10%,
                rgba(220,38,38,.27),
                transparent 30%
            ),
            linear-gradient(
                135deg,
                #020617,
                #1e293b
            );

        box-shadow:
            0 20px 55px
            rgba(15,23,42,.14);
    }

    .audit-hero h1 {
        margin: 0;
        font-size: 1.7rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .audit-hero p {
        max-width: 760px;
        margin: 7px 0 0;
        color: rgba(255,255,255,.58);
        font-size: .61rem;
        line-height: 1.6;
    }

    .audit-stats {
        display: grid;
        grid-template-columns: repeat(6,1fr);
        gap: 10px;
        margin-bottom: 18px;
    }

    .audit-stat {
        padding: 15px;
        border: 1px solid var(--a-border);
        border-radius: 15px;
        background: white;
        box-shadow:
            0 6px 20px
            rgba(15,23,42,.035);
    }

    .audit-stat i {
        display: block;
        margin-bottom: 8px;
        color: var(--a-red);
        font-size: .95rem;
    }

    .audit-stat strong {
        display: block;
        color: var(--a-dark);
        font-size: 1.25rem;
        font-weight: 950;
    }

    .audit-stat span {
        display: block;
        margin-top: 3px;
        color: var(--a-muted);
        font-size: .47rem;
        line-height: 1.4;
    }

    .audit-panel {
        overflow: hidden;
        border: 1px solid var(--a-border);
        border-radius: 18px;
        background: white;
        box-shadow:
            0 10px 30px
            rgba(15,23,42,.045);
    }

    .audit-filters {
        padding: 15px;
        border-bottom: 1px solid var(--a-border);
        background: var(--a-bg);
    }

    .audit-filter-grid {
        display: grid;
        grid-template-columns:
            1.4fr repeat(5,1fr) auto;
        gap: 8px;
        align-items: end;
    }

    .audit-label {
        display: block;
        margin-bottom: 5px;
        color: var(--a-text);
        font-size: .47rem;
        font-weight: 850;
    }

    .audit-control {
        width: 100%;
        min-height: 39px;
        padding: 8px 9px;
        border: 1px solid var(--a-border);
        border-radius: 9px;
        background: white;
        color: var(--a-dark);
        outline: none;
        font-size: .52rem;
    }

    .audit-control:focus {
        border-color: var(--a-red);
        box-shadow:
            0 0 0 3px
            rgba(220,38,38,.06);
    }

    .audit-filter-button {
        min-height: 39px;
        padding: 8px 13px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: var(--a-dark);
        font-size: .51rem;
        font-weight: 850;
    }

    .audit-table-wrap {
        overflow-x: auto;
    }

    .audit-table {
        width: 100%;
        min-width: 1150px;
        border-collapse: collapse;
    }

    .audit-table th {
        padding: 11px 13px;
        border-bottom: 1px solid var(--a-border);
        background: #f8fafc;
        color: #94a3b8;
        font-size: .43rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .055em;
    }

    .audit-table td {
        padding: 13px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--a-text);
        vertical-align: middle;
        font-size: .52rem;
    }

    .audit-table tbody tr:hover {
        background: #fafafa;
    }

    .audit-user {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .audit-user-avatar {
        width: 31px;
        height: 31px;
        display: grid;
        place-items: center;
        flex: 0 0 31px;
        border-radius: 9px;
        color: var(--a-red);
        background: #fef2f2;
        font-size: .45rem;
        font-weight: 900;
    }

    .audit-user strong {
        display: block;
        color: var(--a-dark);
        font-size: .54rem;
    }

    .audit-user span {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: .43rem;
    }

    .audit-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        color: #1d4ed8;
        background: #eff6ff;
        font-size: .44rem;
        font-weight: 850;
    }

    .audit-action i {
        font-size: .55rem;
    }

    .audit-entity {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--a-purple);
        font-weight: 800;
    }

    .audit-id {
        color: #64748b;
        font-size: .44rem;
        font-weight: 750;
    }

    .audit-date strong {
        display: block;
        color: var(--a-dark);
        font-size: .51rem;
    }

    .audit-date span {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: .43rem;
    }

    .audit-ip {
        color: #64748b;
        font-family: monospace;
        font-size: .47rem;
    }

    .audit-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 8px;
        border: 1px solid var(--a-border);
        border-radius: 8px;
        color: var(--a-text);
        background: white;
        text-decoration: none;
        font-size: .44rem;
        font-weight: 850;
        transition: .2s ease;
    }

    .audit-link:hover {
        color: var(--a-red);
        border-color: #fecaca;
        background: #fef2f2;
    }

    .audit-empty {
        padding: 55px 20px;
        text-align: center;
        color: var(--a-muted);
        font-size: .55rem;
    }

    .audit-empty i {
        display: block;
        margin-bottom: 10px;
        color: #cbd5e1;
        font-size: 2rem;
    }

    .audit-pagination {
        padding: 14px;
    }

    @media (max-width: 1300px) {
        .audit-filter-grid {
            grid-template-columns:
                repeat(3,1fr);
        }

        .audit-stats {
            grid-template-columns:
                repeat(3,1fr);
        }
    }

    @media (max-width: 700px) {
        .audit-filter-grid {
            grid-template-columns: 1fr;
        }

        .audit-stats {
            grid-template-columns:
                repeat(2,1fr);
        }
    }
</style>


<div class="audit-v2">

    <section class="audit-hero">

        <h1>
            Journal d'activité
        </h1>

        <p>
            Consultez les événements importants de la plateforme :
            gardes, ambulances, interventions, maintenances,
            équipements et autres opérations administratives.
        </p>

    </section>


    <section class="audit-stats">

        <article class="audit-stat">
            <i class="bi bi-journal-text"></i>

            <strong>
                {{ $stats['total'] }}
            </strong>

            <span>
                Activités enregistrées
            </span>
        </article>


        <article class="audit-stat">
            <i class="bi bi-calendar-day"></i>

            <strong>
                {{ $stats['aujourdhui'] }}
            </strong>

            <span>
                Actions aujourd'hui
            </span>
        </article>


        <article class="audit-stat">
            <i class="bi bi-calendar-week"></i>

            <strong>
                {{ $stats['sept_derniers_jours'] }}
            </strong>

            <span>
                7 derniers jours
            </span>
        </article>


        <article class="audit-stat">
            <i class="bi bi-people-fill"></i>

            <strong>
                {{ $stats['utilisateurs'] }}
            </strong>

            <span>
                Utilisateurs concernés
            </span>
        </article>


        <article class="audit-stat">
            <i class="bi bi-boxes"></i>

            <strong>
                {{ $stats['entites'] }}
            </strong>

            <span>
                Types de ressources
            </span>
        </article>


        <article class="audit-stat">
            <i class="bi bi-cpu-fill"></i>

            <strong>
                {{ $stats['anonymes'] }}
            </strong>

            <span>
                Actions automatiques
            </span>
        </article>

    </section>


    <section class="audit-panel">

        <form
            method="GET"
            action="{{ route('audit.index') }}"
            class="audit-filters"
        >

            <div class="audit-filter-grid">

                <div>
                    <label class="audit-label">
                        Recherche
                    </label>

                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        class="audit-control"
                        placeholder="Utilisateur, action, IP..."
                    >
                </div>


                <div>
                    <label class="audit-label">
                        Action
                    </label>

                    <select
                        name="action"
                        class="audit-control"
                    >
                        <option value="">
                            Toutes les actions
                        </option>

                        @foreach($actions as $action)

                            <option
                                value="{{ $action }}"
                                @selected(
                                    request('action')
                                    ===
                                    $action
                                )
                            >
                                {{
                                    $actionOptions[$action]
                                    ?? $action
                                }}
                            </option>

                        @endforeach
                    </select>
                </div>


                <div>
                    <label class="audit-label">
                        Ressource
                    </label>

                    <select
                        name="entity_type"
                        class="audit-control"
                    >
                        <option value="">
                            Toutes les ressources
                        </option>

                        @foreach($entityTypes as $entityType)

                            <option
                                value="{{ $entityType }}"
                                @selected(
                                    request('entity_type')
                                    ===
                                    $entityType
                                )
                            >
                                {{
                                    $entityOptions[$entityType]
                                    ?? $entityType
                                }}
                            </option>

                        @endforeach
                    </select>
                </div>


                <div>
                    <label class="audit-label">
                        Utilisateur
                    </label>

                    <select
                        name="user_id"
                        class="audit-control"
                    >
                        <option value="">
                            Tous
                        </option>

                        @foreach($users as $user)

                            <option
                                value="{{ $user->id }}"
                                @selected(
                                    (string) request('user_id')
                                    ===
                                    (string) $user->id
                                )
                            >
                                {{ $user->name }}
                            </option>

                        @endforeach
                    </select>
                </div>


                <div>
                    <label class="audit-label">
                        Du
                    </label>

                    <input
                        type="date"
                        name="date_debut"
                        value="{{ request('date_debut') }}"
                        class="audit-control"
                    >
                </div>


                <div>
                    <label class="audit-label">
                        Au
                    </label>

                    <input
                        type="date"
                        name="date_fin"
                        value="{{ request('date_fin') }}"
                        class="audit-control"
                    >
                </div>


                <button
                    type="submit"
                    class="audit-filter-button"
                >
                    <i class="bi bi-funnel-fill"></i>
                    Filtrer
                </button>

            </div>

        </form>


        @if($logs->count())

            <div class="audit-table-wrap">

                <table class="audit-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Utilisateur</th>
                            <th>Action</th>
                            <th>Ressource</th>
                            <th>Référence</th>
                            <th>Adresse IP</th>
                            <th></th>
                        </tr>
                    </thead>


                    <tbody>

                        @foreach($logs as $log)

                            @php
                                $name =
                                    $log->user?->name
                                    ?? 'Système';

                                $initials = collect(
                                    preg_split(
                                        '/\s+/',
                                        trim($name)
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

                                    <div class="audit-date">

                                        <strong>
                                            {{
                                                $log->created_at
                                                    ?->format('d/m/Y')
                                                ?? '—'
                                            }}
                                        </strong>

                                        <span>
                                            {{
                                                $log->created_at
                                                    ?->format('H:i:s')
                                                ?? ''
                                            }}
                                        </span>

                                    </div>

                                </td>


                                <td>

                                    <div class="audit-user">

                                        <div class="audit-user-avatar">
                                            {{ $initials }}
                                        </div>

                                        <div>

                                            <strong>
                                                {{ $name }}
                                            </strong>

                                            <span>
                                                {{
                                                    $log->user?->email
                                                    ?? 'Action système'
                                                }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                                <td>

                                    <span class="audit-action">

                                        <i class="bi bi-check2-circle"></i>

                                        {{
                                            $actionOptions[$log->action]
                                            ?? ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $log->action
                                                )
                                            )
                                        }}

                                    </span>

                                </td>


                                <td>

                                    <span class="audit-entity">

                                        <i class="bi bi-box"></i>

                                        {{
                                            $entityOptions[
                                                $log->entity_type
                                            ]
                                            ?? ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $log->entity_type
                                                )
                                            )
                                        }}

                                    </span>

                                </td>


                                <td>

                                    <span class="audit-id">
                                        {{
                                            $log->entity_id
                                                ? '#' . $log->entity_id
                                                : '—'
                                        }}
                                    </span>

                                </td>


                                <td>

                                    <span class="audit-ip">
                                        {{ $log->ip_address ?? '—' }}
                                    </span>

                                </td>


                                <td>

                                    <a
                                        href="{{
                                            route(
                                                'audit.show',
                                                $log
                                            )
                                        }}"
                                        class="audit-link"
                                    >
                                        <i class="bi bi-eye"></i>

                                        Consulter
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            <div class="audit-pagination">
                {{ $logs->links() }}
            </div>

        @else

            <div class="audit-empty">

                <i class="bi bi-journal-x"></i>

                <div>
                    Aucune activité ne correspond
                    aux critères sélectionnés.
                </div>

            </div>

        @endif

    </section>

</div>

@endsection