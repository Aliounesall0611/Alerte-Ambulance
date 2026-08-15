{{-- resources/views/ambulanciers/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Gestion des ambulanciers')

@section('content')

<style>
    .ambulanciers-page {
        animation: ambFade .45s ease both;
    }

    @keyframes ambFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .amb-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .amb-title {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .amb-title-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        font-size: 1.25rem;
        box-shadow: 0 9px 23px rgba(239,68,68,.2);
    }

    .amb-title h1 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 900;
        color: var(--app-slate-900);
    }

    .amb-title p {
        margin: 4px 0 0;
        font-size: .72rem;
        color: var(--app-slate-500);
    }

    .amb-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 41px;
        padding: 9px 15px;
        border-radius: 11px;
        color: white;
        text-decoration: none;
        font-size: .72rem;
        font-weight: 850;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        transition: var(--app-transition);
    }

    .amb-create:hover {
        color: white;
        transform: translateY(-2px);
    }

    .amb-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0,1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .amb-stat {
        padding: 15px;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .amb-stat strong {
        display: block;
        font-size: 1.45rem;
        font-weight: 900;
        color: var(--app-slate-900);
    }

    .amb-stat span {
        display: block;
        margin-top: 5px;
        font-size: .61rem;
        color: var(--app-slate-400);
        font-weight: 800;
    }

    .amb-filter {
        padding: 16px;
        margin-bottom: 20px;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .amb-filter-form {
        display: grid;
        grid-template-columns: 1.4fr .7fr .8fr auto;
        gap: 10px;
        align-items: end;
    }

    .amb-label {
        display: block;
        margin-bottom: 6px;
        font-size: .61rem;
        color: var(--app-slate-400);
        font-weight: 850;
        text-transform: uppercase;
    }

    .amb-control {
        width: 100%;
        min-height: 41px;
        padding: 8px 11px;
        border: 1px solid var(--app-slate-200);
        border-radius: 10px;
        background: var(--app-slate-50);
        color: var(--app-slate-700);
        font-size: .7rem;
        outline: none;
    }

    .amb-control:focus {
        border-color: rgba(239,68,68,.45);
        background: white;
    }

    .amb-filter-actions {
        display: flex;
        gap: 6px;
    }

    .amb-filter-button,
    .amb-reset-button {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 10px;
        font-size: .68rem;
        font-weight: 850;
    }

    .amb-filter-button {
        padding: 8px 14px;
        border: none;
        color: white;
        background: var(--app-slate-800);
    }

    .amb-reset-button {
        width: 41px;
        border: 1px solid var(--app-slate-200);
        color: var(--app-slate-500);
        background: white;
        text-decoration: none;
    }

    .amb-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-xl);
        background: white;
        box-shadow: var(--app-shadow);
    }

    .amb-card-header {
        padding: 16px 19px;
        border-bottom: 1px solid var(--app-slate-100);
        font-size: .76rem;
        font-weight: 900;
        color: var(--app-slate-800);
    }

    .amb-table {
        width: 100%;
        min-width: 1050px;
    }

    .amb-table th {
        padding: 11px 13px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-400);
        font-size: .59rem;
        text-transform: uppercase;
        font-weight: 900;
    }

    .amb-table td {
        padding: 13px;
        border-bottom: 1px solid var(--app-slate-100);
        color: var(--app-slate-600);
        font-size: .69rem;
        vertical-align: middle;
    }

    .amb-user {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .amb-avatar {
        width: 37px;
        height: 37px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        font-size: .68rem;
        font-weight: 900;
    }

    .amb-name {
        font-weight: 900;
        color: var(--app-slate-800);
    }

    .amb-email {
        margin-top: 2px;
        color: var(--app-slate-400);
        font-size: .59rem;
    }

    .amb-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: .59rem;
        font-weight: 850;
        white-space: nowrap;
    }

    .amb-badge.active {
        color: #047857;
        background: #ecfdf5;
    }

    .amb-badge.inactive {
        color: #b91c1c;
        background: #fff1f2;
    }

    .amb-badge.service {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .amb-badge.intervention {
        color: #b91c1c;
        background: #fff1f2;
    }

    .amb-badge.off {
        color: #64748b;
        background: #f1f5f9;
    }

    .amb-actions {
        display: flex;
        justify-content: flex-end;
        gap: 5px;
    }

    .amb-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--app-slate-200);
        border-radius: 9px;
        background: white;
        color: var(--app-slate-500);
        text-decoration: none;
    }

    .amb-action:hover {
        color: var(--app-primary);
        background: var(--app-primary-soft);
    }

    .amb-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 17px;
        background: var(--app-slate-50);
    }

    .amb-pagination-info {
        font-size: .61rem;
        color: var(--app-slate-400);
    }

    .amb-empty {
        padding: 60px 20px;
        text-align: center;
        color: var(--app-slate-400);
    }

    @media (max-width: 1100px) {
        .amb-stats {
            grid-template-columns: repeat(3, 1fr);
        }

        .amb-filter-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 767px) {
        .amb-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .amb-create {
            width: 100%;
        }

        .amb-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .amb-filter-form {
            grid-template-columns: 1fr;
        }

        .amb-pagination {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="ambulanciers-page">

    <header class="amb-header">

        <div class="amb-title">

            <div class="amb-title-icon">
                <i class="bi bi-person-heart"></i>
            </div>

            <div>
                <h1>Gestion des ambulanciers</h1>
                <p>
                    Comptes, affectations de service et activité opérationnelle.
                </p>
            </div>

        </div>

        <a
            href="{{ route('ambulanciers.create') }}"
            class="amb-create"
        >
            <i class="bi bi-person-plus-fill"></i>
            Ajouter un ambulancier
        </a>

    </header>


    <section class="amb-stats">

        <div class="amb-stat">
            <strong>{{ $stats['total'] ?? 0 }}</strong>
            <span>Total</span>
        </div>

        <div class="amb-stat">
            <strong>{{ $stats['actifs'] ?? 0 }}</strong>
            <span>Comptes actifs</span>
        </div>

        <div class="amb-stat">
            <strong>{{ $stats['en_service'] ?? 0 }}</strong>
            <span>En service</span>
        </div>

        <div class="amb-stat">
            <strong>{{ $stats['en_intervention'] ?? 0 }}</strong>
            <span>En intervention</span>
        </div>

        <div class="amb-stat">
            <strong>{{ $stats['inactifs'] ?? 0 }}</strong>
            <span>Comptes inactifs</span>
        </div>

    </section>


    <section class="amb-filter">

        <form
            method="GET"
            action="{{ route('ambulanciers.index') }}"
            class="amb-filter-form"
        >

            <div>
                <label class="amb-label" for="search">
                    Recherche
                </label>

                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="amb-control"
                    placeholder="Nom, email ou téléphone..."
                >
            </div>

            <div>
                <label class="amb-label" for="statut_compte">
                    Compte
                </label>

                <select
                    id="statut_compte"
                    name="statut_compte"
                    class="amb-control"
                >
                    <option value="">Tous</option>

                    <option
                        value="actif"
                        @selected(request('statut_compte') === 'actif')
                    >
                        Actif
                    </option>

                    <option
                        value="inactif"
                        @selected(request('statut_compte') === 'inactif')
                    >
                        Inactif
                    </option>
                </select>
            </div>

            <div>
                <label class="amb-label" for="etat_service">
                    État opérationnel
                </label>

                <select
                    id="etat_service"
                    name="etat_service"
                    class="amb-control"
                >
                    <option value="">Tous</option>

                    <option
                        value="en_service"
                        @selected(request('etat_service') === 'en_service')
                    >
                        En service
                    </option>

                    <option
                        value="en_intervention"
                        @selected(request('etat_service') === 'en_intervention')
                    >
                        En intervention
                    </option>

                    <option
                        value="hors_service"
                        @selected(request('etat_service') === 'hors_service')
                    >
                        Hors service
                    </option>
                </select>
            </div>

            <div class="amb-filter-actions">

                <button
                    type="submit"
                    class="amb-filter-button"
                >
                    <i class="bi bi-funnel-fill"></i>
                    Filtrer
                </button>

                @if(request()->hasAny([
                    'search',
                    'statut_compte',
                    'etat_service',
                ]))
                    <a
                        href="{{ route('ambulanciers.index') }}"
                        class="amb-reset-button"
                        title="Réinitialiser"
                    >
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif

            </div>

        </form>

    </section>


    <section class="amb-card">

        <div class="amb-card-header">
            <i class="bi bi-people-fill me-2 text-danger"></i>
            Ambulanciers
            <span class="badge bg-light text-dark ms-2">
                {{ $ambulanciers->total() }}
            </span>
        </div>

        @if($ambulanciers->count())

            <div class="table-responsive">

                <table class="amb-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ambulancier</th>
                            <th>Téléphone</th>
                            <th>Compte</th>
                            <th>Service</th>
                            <th>Ambulance</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($ambulanciers as $ambulancier)

                            @php
                                $affectation =
                                    $affectationsActives
                                        ->get($ambulancier->id);

                                $intervention =
                                    $interventionsActives
                                        ->get($ambulancier->id);

                                $initials =
                                    collect(
                                        preg_split(
                                            '/\s+/',
                                            trim($ambulancier->name)
                                        )
                                    )
                                    ->filter()
                                    ->take(2)
                                    ->map(
                                        fn ($part) =>
                                            mb_strtoupper(
                                                mb_substr($part, 0, 1)
                                            )
                                    )
                                    ->implode('');
                            @endphp

                            <tr>

                                <td>
                                    <strong>
                                        {{
                                            ($ambulanciers->firstItem() ?? 1)
                                            + $loop->index
                                        }}
                                    </strong>
                                </td>

                                <td>
                                    <div class="amb-user">

                                        <div class="amb-avatar">
                                            {{ $initials ?: 'A' }}
                                        </div>

                                        <div>
                                            <div class="amb-name">
                                                {{ $ambulancier->name }}
                                            </div>

                                            <div class="amb-email">
                                                {{ $ambulancier->email }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    {{ $ambulancier->telephone ?? '—' }}
                                </td>

                                <td>
                                    <span
                                        class="amb-badge {{
                                            $ambulancier->is_active
                                                ? 'active'
                                                : 'inactive'
                                        }}"
                                    >
                                        <i class="bi bi-{{
                                            $ambulancier->is_active
                                                ? 'check-circle-fill'
                                                : 'x-circle-fill'
                                        }}"></i>

                                        {{
                                            $ambulancier->is_active
                                                ? 'Actif'
                                                : 'Inactif'
                                        }}
                                    </span>
                                </td>

                                <td>

                                    @if($intervention)

                                        <span class="amb-badge intervention">
                                            <i class="bi bi-lightning-charge-fill"></i>
                                            En intervention
                                        </span>

                                    @elseif($affectation)

                                        <span class="amb-badge service">
                                            <i class="bi bi-person-workspace"></i>
                                            En service
                                        </span>

                                    @else

                                        <span class="amb-badge off">
                                            <i class="bi bi-moon"></i>
                                            Hors service
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{
                                        $intervention
                                            ?->ambulance
                                            ?->immatriculation
                                        ??
                                        $affectation
                                            ?->ambulance
                                            ?->immatriculation
                                        ??
                                        '—'
                                    }}
                                </td>

                                <td>
                                    <div class="amb-actions">

                                        <a
                                            href="{{ route('ambulanciers.show', $ambulancier->id) }}"
                                            class="amb-action"
                                            title="Voir"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                        <a
                                            href="{{ route('ambulanciers.edit', $ambulancier->id) }}"
                                            class="amb-action"
                                            title="Modifier"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('ambulanciers.toggle', $ambulancier->id) }}"
                                        >
                                            @csrf

                                            <button
                                                type="submit"
                                                class="amb-action"
                                                title="{{
                                                    $ambulancier->is_active
                                                        ? 'Désactiver'
                                                        : 'Activer'
                                                }}"
                                            >
                                                <i class="bi bi-{{
                                                    $ambulancier->is_active
                                                        ? 'pause-circle-fill'
                                                        : 'play-circle-fill'
                                                }}"></i>
                                            </button>
                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('ambulanciers.destroy', $ambulancier->id) }}"
                                            onsubmit="return confirm('Supprimer cet ambulancier ? Cette suppression sera refusée s’il possède un historique opérationnel.')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="amb-action"
                                                title="Supprimer"
                                            >
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="amb-pagination">

                <div class="amb-pagination-info">
                    Affichage de
                    <strong>{{ $ambulanciers->firstItem() ?? 0 }}</strong>
                    à
                    <strong>{{ $ambulanciers->lastItem() ?? 0 }}</strong>
                    sur
                    <strong>{{ $ambulanciers->total() }}</strong>.
                </div>

                @if($ambulanciers->hasPages())
                    {{
                        $ambulanciers
                            ->withQueryString()
                            ->links('pagination::bootstrap-5')
                    }}
                @endif

            </div>

        @else

            <div class="amb-empty">
                <i class="bi bi-person-heart fs-1 d-block mb-3"></i>

                <strong>Aucun ambulancier trouvé</strong>

                <div class="mt-2">
                    Aucun compte ne correspond aux critères sélectionnés.
                </div>
            </div>

        @endif

    </section>

</div>

@endsection
