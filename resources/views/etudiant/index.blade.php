@extends('layouts.app')

@section('title', 'Gestion des étudiants')

@section('content')

<style>
    .students-page {
        animation: studentsFade .45s ease both;
    }

    @keyframes studentsFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .students-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 21px;
    }

    .students-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .students-heading-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        font-size: 1.2rem;
    }

    .students-heading h1 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 900;
        color: var(--app-slate-900);
    }

    .students-heading p {
        margin: 4px 0 0;
        color: var(--app-slate-500);
        font-size: .71rem;
    }

    .students-create {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 11px;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        text-decoration: none;
        font-size: .7rem;
        font-weight: 850;
    }

    .students-create:hover {
        color: white;
    }

    .students-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0,1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .students-stat {
        padding: 15px;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .students-stat strong {
        display: block;
        color: var(--app-slate-900);
        font-size: 1.45rem;
        font-weight: 900;
    }

    .students-stat span {
        display: block;
        margin-top: 5px;
        color: var(--app-slate-400);
        font-size: .59rem;
        font-weight: 800;
    }

    .students-filter {
        padding: 16px;
        margin-bottom: 20px;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
    }

    .students-filter-form {
        display: grid;
        grid-template-columns: 1.4fr .7fr .9fr .7fr auto;
        gap: 9px;
        align-items: end;
    }

    .students-label {
        display: block;
        margin-bottom: 5px;
        color: var(--app-slate-400);
        font-size: .58rem;
        font-weight: 900;
        text-transform: uppercase;
    }

    .students-control {
        width: 100%;
        min-height: 40px;
        padding: 8px 10px;
        border: 1px solid var(--app-slate-200);
        border-radius: 10px;
        background: var(--app-slate-50);
        color: var(--app-slate-700);
        font-size: .68rem;
        outline: none;
    }

    .students-control:focus {
        border-color: var(--app-primary);
        background: white;
    }

    .students-filter-actions {
        display: flex;
        gap: 6px;
    }

    .students-filter-btn {
        min-height: 40px;
        padding: 8px 13px;
        border: none;
        border-radius: 10px;
        color: white;
        background: var(--app-slate-800);
        font-size: .66rem;
        font-weight: 850;
    }

    .students-reset {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--app-slate-200);
        border-radius: 10px;
        color: var(--app-slate-500);
        background: white;
        text-decoration: none;
    }

    .students-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-xl);
        background: white;
        box-shadow: var(--app-shadow);
    }

    .students-card-header {
        padding: 16px 19px;
        border-bottom: 1px solid var(--app-slate-100);
        color: var(--app-slate-800);
        font-size: .74rem;
        font-weight: 900;
    }

    .students-table {
        width: 100%;
        min-width: 1050px;
    }

    .students-table th {
        padding: 10px 12px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-400);
        font-size: .56rem;
        font-weight: 900;
        text-transform: uppercase;
    }

    .students-table td {
        padding: 12px;
        border-bottom: 1px solid var(--app-slate-100);
        vertical-align: middle;
        color: var(--app-slate-600);
        font-size: .65rem;
    }

    .student-user {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .student-avatar {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        font-size: .67rem;
        font-weight: 900;
    }

    .student-name {
        color: var(--app-slate-800);
        font-size: .69rem;
        font-weight: 900;
    }

    .student-email {
        margin-top: 2px;
        color: var(--app-slate-400);
        font-size: .57rem;
    }

    .student-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: .56rem;
        font-weight: 850;
    }

    .student-badge.active {
        color: #047857;
        background: #ecfdf5;
    }

    .student-badge.inactive {
        color: #b91c1c;
        background: #fff1f2;
    }

    .student-badge.neutral {
        color: var(--app-slate-600);
        background: var(--app-slate-100);
    }

    .student-actions {
        display: flex;
        justify-content: flex-end;
        gap: 5px;
    }

    .student-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--app-slate-200);
        border-radius: 9px;
        color: var(--app-slate-500);
        background: white;
        text-decoration: none;
    }

    .student-action:hover {
        color: var(--app-primary);
        background: var(--app-primary-soft);
    }

    .students-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 17px;
        background: var(--app-slate-50);
        color: var(--app-slate-400);
        font-size: .6rem;
    }

    .students-empty {
        padding: 60px 20px;
        text-align: center;
        color: var(--app-slate-400);
    }

    @media(max-width:1150px) {
        .students-filter-form {
            grid-template-columns: repeat(2,1fr);
        }
    }

    @media(max-width:767px) {
        .students-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .students-create {
            width: 100%;
        }

        .students-stats {
            grid-template-columns: repeat(2,1fr);
        }

        .students-filter-form {
            grid-template-columns: 1fr;
        }

        .students-pagination {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="students-page">

    <header class="students-header">

        <div class="students-heading">

            <div class="students-heading-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <h1>Gestion des étudiants</h1>

                <p>
                    Comptes, données académiques et profils étudiants.
                </p>
            </div>

        </div>

        <a
            href="{{ route('etudiants.create') }}"
            class="students-create"
        >
            <i class="bi bi-person-plus-fill"></i>
            Ajouter un étudiant
        </a>

    </header>


    <section class="students-stats">

        <div class="students-stat">
            <strong>{{ $stats['total'] ?? 0 }}</strong>
            <span>Étudiants</span>
        </div>

        <div class="students-stat">
            <strong>{{ $stats['actifs'] ?? 0 }}</strong>
            <span>Comptes actifs</span>
        </div>

        <div class="students-stat">
            <strong>{{ $stats['par_classe']->count() ?? 0 }}</strong>
            <span>Classes représentées</span>
        </div>

        <div class="students-stat">
            <strong>{{ $stats['par_filiere']->count() ?? 0 }}</strong>
            <span>Filières représentées</span>
        </div>

    </section>


    <section class="students-filter">

        <form
            method="GET"
            action="{{ route('etudiants.index') }}"
            class="students-filter-form"
        >

            <div>
                <label class="students-label">
                    Recherche
                </label>

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    class="students-control"
                    placeholder="Nom, prénom, code, email..."
                >
            </div>

            <div>
                <label class="students-label">
                    Classe
                </label>

                <select
                    name="classe"
                    class="students-control"
                >
                    <option value="">Toutes</option>

                    @foreach($classes as $classe)
                        <option
                            value="{{ $classe }}"
                            @selected(request('classe') === $classe)
                        >
                            {{ $classe }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="students-label">
                    Filière
                </label>

                <select
                    name="filiere"
                    class="students-control"
                >
                    <option value="">Toutes</option>

                    @foreach($filieres as $filiere)
                        <option
                            value="{{ $filiere }}"
                            @selected(request('filiere') === $filiere)
                        >
                            {{ $filiere }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="students-label">
                    Compte
                </label>

                <select
                    name="statut_compte"
                    class="students-control"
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

            <div class="students-filter-actions">

                <button
                    type="submit"
                    class="students-filter-btn"
                >
                    <i class="bi bi-funnel-fill"></i>
                    Filtrer
                </button>

                @if(request()->hasAny([
                    'search',
                    'classe',
                    'filiere',
                    'statut_compte',
                ]))
                    <a
                        href="{{ route('etudiants.index') }}"
                        class="students-reset"
                    >
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif

            </div>

        </form>

    </section>


    <section class="students-card">

        <div class="students-card-header">
            <i class="bi bi-people-fill text-danger me-2"></i>
            Étudiants

            <span class="badge bg-light text-dark ms-2">
                {{ $etudiants->total() }}
            </span>
        </div>


        @if($etudiants->count())

            <div class="table-responsive">

                <table class="students-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Étudiant</th>
                            <th>Code</th>
                            <th>Classe</th>
                            <th>Filière</th>
                            <th>Téléphone</th>
                            <th>Compte</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($etudiants as $etudiant)

                            @php
                                $initials =
                                    mb_strtoupper(
                                        mb_substr($etudiant->prenom ?? '', 0, 1)
                                        .
                                        mb_substr($etudiant->nom ?? '', 0, 1)
                                    );
                            @endphp

                            <tr>

                                <td>
                                    <strong>
                                        {{
                                            ($etudiants->firstItem() ?? 1)
                                            + $loop->index
                                        }}
                                    </strong>
                                </td>

                                <td>
                                    <div class="student-user">

                                        <div class="student-avatar">
                                            {{ $initials ?: 'E' }}
                                        </div>

                                        <div>
                                            <div class="student-name">
                                                {{ $etudiant->prenom }}
                                                {{ $etudiant->nom }}
                                            </div>

                                            <div class="student-email">
                                                {{
                                                    $etudiant->user?->email
                                                    ?? $etudiant->email
                                                    ?? '—'
                                                }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="student-badge neutral">
                                        {{ $etudiant->code_permanent }}
                                    </span>
                                </td>

                                <td>
                                    {{ $etudiant->classe ?? '—' }}
                                </td>

                                <td>
                                    {{ $etudiant->filiere ?? '—' }}
                                </td>

                                <td>
                                    {{
                                        $etudiant->telephone
                                        ?? '—'
                                    }}
                                </td>

                                <td>
                                    <span class="student-badge {{
                                        $etudiant->user?->is_active
                                            ? 'active'
                                            : 'inactive'
                                    }}">
                                        <i class="bi bi-{{
                                            $etudiant->user?->is_active
                                                ? 'check-circle-fill'
                                                : 'x-circle-fill'
                                        }}"></i>

                                        {{
                                            $etudiant->user?->is_active
                                                ? 'Actif'
                                                : 'Inactif'
                                        }}
                                    </span>
                                </td>

                                <td>
                                    <div class="student-actions">

                                        <a
                                            href="{{ route('etudiants.show', $etudiant->id) }}"
                                            class="student-action"
                                            title="Voir"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                        <a
                                            href="{{ route('etudiants.edit', $etudiant->id) }}"
                                            class="student-action"
                                            title="Modifier"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('etudiants.destroy', $etudiant->id) }}"
                                            onsubmit="return confirm('Supprimer cet étudiant ? La suppression sera refusée s’il possède un historique d’alertes.')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="student-action"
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


            <div class="students-pagination">

                <div>
                    Affichage de
                    <strong>{{ $etudiants->firstItem() ?? 0 }}</strong>
                    à
                    <strong>{{ $etudiants->lastItem() ?? 0 }}</strong>
                    sur
                    <strong>{{ $etudiants->total() }}</strong>.
                </div>

                @if($etudiants->hasPages())
                    {{
                        $etudiants
                            ->withQueryString()
                            ->links('pagination::bootstrap-5')
                    }}
                @endif

            </div>

        @else

            <div class="students-empty">
                <i class="bi bi-people fs-1 d-block mb-3"></i>

                <strong>Aucun étudiant trouvé</strong>

                <div class="mt-2">
                    Aucun profil ne correspond aux critères sélectionnés.
                </div>
            </div>

        @endif

    </section>

</div>

@endsection
