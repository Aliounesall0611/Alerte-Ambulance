@extends('layouts.app')

@section(
    'title',
    $etudiant->prenom . ' ' . $etudiant->nom
)

@section('content')

@php
    $user =
        auth()->user();

    $isAdmin =
        $user?->isAdmin()
        ?? false;

    $isSelf =
        $user?->isEtudiant()
        &&
        (int) $user->id
            === (int) $etudiant->user_id;

    $initials =
        mb_strtoupper(
            mb_substr($etudiant->prenom ?? '', 0, 1)
            .
            mb_substr($etudiant->nom ?? '', 0, 1)
        );

    $dateNaissance =
        $etudiant->date_naissance
            ? \Illuminate\Support\Carbon::parse(
                $etudiant->date_naissance
            )
            : null;
@endphp

<style>
    .student-show-page {
        animation: studentShowFade .45s ease both;
    }

    @keyframes studentShowFade {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .student-show-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 21px;
    }

    .student-show-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .student-show-heading-icon {
        width: 51px;
        height: 51px;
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

    .student-show-heading h1 {
        margin: 0;
        color: var(--app-slate-900);
        font-size: 1.28rem;
        font-weight: 900;
    }

    .student-show-heading p {
        margin: 4px 0 0;
        color: var(--app-slate-500);
        font-size: .69rem;
    }

    .student-show-actions {
        display: flex;
        gap: 7px;
    }

    .student-show-btn {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 13px;
        border: 1px solid var(--app-slate-200);
        border-radius: 10px;
        color: var(--app-slate-600);
        background: white;
        font-size: .67rem;
        font-weight: 850;
        text-decoration: none;
    }

    .student-show-btn.edit {
        border-color: #fde68a;
        color: #92400e;
        background: #fffbeb;
    }

    .student-show-grid {
        display: grid;
        grid-template-columns: 315px minmax(0,1fr);
        gap: 20px;
        align-items: start;
    }

    .student-show-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .student-show-card {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-lg);
        background: white;
        box-shadow: var(--app-shadow-sm);
    }

    .student-show-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 9px;
        padding: 15px 18px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
    }

    .student-show-card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--app-slate-800);
        font-size: .71rem;
        font-weight: 900;
    }

    .student-show-card-title i {
        color: var(--app-primary);
    }

    .student-show-card-body {
        padding: 18px;
    }

    .student-profile {
        text-align: center;
    }

    .student-profile-avatar {
        width: 86px;
        height: 86px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        border-radius: 25px;
        color: white;
        background: linear-gradient(
            135deg,
            var(--app-primary),
            var(--app-primary-dark)
        );
        font-size: 1.45rem;
        font-weight: 900;
    }

    .student-profile-name {
        color: var(--app-slate-900);
        font-size: .92rem;
        font-weight: 900;
    }

    .student-profile-code {
        margin-top: 3px;
        color: var(--app-slate-400);
        font-size: .61rem;
    }

    .student-account-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: .58rem;
        font-weight: 850;
    }

    .student-account-status.active {
        color: #047857;
        background: #ecfdf5;
    }

    .student-account-status.inactive {
        color: #b91c1c;
        background: #fff1f2;
    }

    .student-info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid var(--app-slate-100);
        font-size: .61rem;
    }

    .student-info-row:last-child {
        border-bottom: none;
    }

    .student-info-row span {
        color: var(--app-slate-400);
    }

    .student-info-row strong {
        color: var(--app-slate-700);
        text-align: right;
        word-break: break-word;
    }

    .student-show-stats {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 10px;
    }

    .student-show-stat {
        padding: 14px;
        border: 1px solid var(--app-slate-100);
        border-radius: 12px;
        background: white;
    }

    .student-show-stat strong {
        display: block;
        color: var(--app-slate-900);
        font-size: 1.25rem;
        font-weight: 900;
    }

    .student-show-stat span {
        display: block;
        margin-top: 4px;
        color: var(--app-slate-400);
        font-size: .56rem;
        font-weight: 750;
    }

    .student-history-table {
        width: 100%;
        min-width: 780px;
    }

    .student-history-table th {
        padding: 10px 12px;
        border-bottom: 1px solid var(--app-slate-100);
        background: var(--app-slate-50);
        color: var(--app-slate-400);
        font-size: .54rem;
        font-weight: 900;
        text-transform: uppercase;
    }

    .student-history-table td {
        padding: 11px 12px;
        border-bottom: 1px solid var(--app-slate-100);
        color: var(--app-slate-600);
        font-size: .61rem;
        vertical-align: middle;
    }

    .student-alert-status {
        display: inline-flex;
        padding: 4px 7px;
        border-radius: 999px;
        font-size: .54rem;
        font-weight: 850;
    }

    .student-alert-status.soumise,
    .student-alert-status.validee {
        color: #92400e;
        background: #fffbeb;
    }

    .student-alert-status.en_dispatch,
    .student-alert-status.en_attente_ressource {
        color: #7c3aed;
        background: #f5f3ff;
    }

    .student-alert-status.affectee,
    .student-alert-status.en_intervention {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .student-alert-status.cloturee {
        color: #047857;
        background: #ecfdf5;
    }

    .student-alert-status.annulee {
        color: #b91c1c;
        background: #fff1f2;
    }

    .student-alert-link {
        min-height: 29px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 8px;
        border: 1px solid var(--app-slate-200);
        border-radius: 8px;
        color: var(--app-slate-600);
        background: white;
        text-decoration: none;
        font-size: .56rem;
        font-weight: 800;
    }

    .student-empty {
        padding: 28px 15px;
        text-align: center;
        color: var(--app-slate-400);
        font-size: .62rem;
    }

    @media(max-width:991px) {
        .student-show-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width:767px) {
        .student-show-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .student-show-actions {
            width: 100%;
        }

        .student-show-btn {
            flex: 1;
        }

        .student-show-stats {
            grid-template-columns: repeat(2,1fr);
        }
    }
</style>

<div class="student-show-page">

    <header class="student-show-header">

        <div class="student-show-heading">

            <div class="student-show-heading-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div>
                <h1>
                    {{ $etudiant->prenom }} {{ $etudiant->nom }}
                </h1>

                <p>
                    Profil étudiant et historique des urgences.
                </p>
            </div>

        </div>

        <div class="student-show-actions">

            @if($isAdmin || $isSelf)

                <a
                    href="{{ route('etudiants.edit', $etudiant->id) }}"
                    class="student-show-btn edit"
                >
                    <i class="bi bi-pencil-fill"></i>
                    Modifier
                </a>

            @endif

            @if($isAdmin)

                <a
                    href="{{ route('etudiants.index') }}"
                    class="student-show-btn"
                >
                    <i class="bi bi-arrow-left"></i>
                    Retour
                </a>

            @else

                <button
                    type="button"
                    onclick="history.back()"
                    class="student-show-btn"
                >
                    <i class="bi bi-arrow-left"></i>
                    Retour
                </button>

            @endif

        </div>

    </header>


    <div class="student-show-grid">

        <aside class="student-show-column">

            <section class="student-show-card">

                <div class="student-show-card-body">

                    <div class="student-profile">

                        <div class="student-profile-avatar">
                            {{ $initials ?: 'E' }}
                        </div>

                        <div class="student-profile-name">
                            {{ $etudiant->prenom }}
                            {{ $etudiant->nom }}
                        </div>

                        <div class="student-profile-code">
                            {{ $etudiant->code_permanent }}
                        </div>

                        <span class="student-account-status {{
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
                                    ? 'Compte actif'
                                    : 'Compte inactif'
                            }}
                        </span>

                    </div>

                    <hr>

                    <div class="student-info-row">
                        <span>Email</span>

                        <strong>
                            {{
                                $etudiant->user?->email
                                ?? $etudiant->email
                                ?? '—'
                            }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Téléphone</span>

                        <strong>
                            {{ $etudiant->telephone ?? '—' }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Classe</span>

                        <strong>
                            {{ $etudiant->classe ?? '—' }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Filière</span>

                        <strong>
                            {{ $etudiant->filiere ?? '—' }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Naissance</span>

                        <strong>
                            {{
                                $dateNaissance
                                    ?->format('d/m/Y')
                                ?? '—'
                            }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Lieu de naissance</span>

                        <strong>
                            {{ $etudiant->lieu_naissance ?? '—' }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Contact urgence</span>

                        <strong>
                            {{ $etudiant->contact_urgence ?? '—' }}
                        </strong>
                    </div>

                    <div class="student-info-row">
                        <span>Adresse</span>

                        <strong>
                            {{ $etudiant->adresse ?? '—' }}
                        </strong>
                    </div>

                </div>

            </section>

        </aside>


        <main class="student-show-column">

            <section class="student-show-stats">

                <div class="student-show-stat">
                    <strong>{{ $stats['victime'] ?? 0 }}</strong>
                    <span>Alertes comme victime</span>
                </div>

                <div class="student-show-stat">
                    <strong>{{ $stats['signalees'] ?? 0 }}</strong>
                    <span>Alertes signalées</span>
                </div>

                <div class="student-show-stat">
                    <strong>{{ $stats['en_cours'] ?? 0 }}</strong>
                    <span>Urgences en cours</span>
                </div>

                <div class="student-show-stat">
                    <strong>{{ $stats['cloturees'] ?? 0 }}</strong>
                    <span>Urgences clôturées</span>
                </div>

            </section>


            <section class="student-show-card">

                <div class="student-show-card-header">

                    <div class="student-show-card-title">
                        <i class="bi bi-heart-pulse-fill"></i>
                        Alertes où l'étudiant est victime
                    </div>

                    <span class="badge bg-light text-dark">
                        {{ $alertesVictime->count() }}
                    </span>

                </div>

                @if($alertesVictime->isNotEmpty())

                    <div class="table-responsive">

                        <table class="student-history-table">

                            <thead>
                                <tr>
                                    <th>Alerte</th>
                                    <th>Description</th>
                                    <th>Urgence</th>
                                    <th>Statut V2</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($alertesVictime as $alerte)

                                    @php
                                        $statut =
                                            $alerte->statut_v2
                                            ?? $alerte->statut
                                            ?? 'inconnu';

                                        $statutLabel =
                                            $alerte->statut_v2_label
                                            ?? $alerte->statut_label
                                            ?? ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $statut
                                                )
                                            );

                                        $urgence =
                                            $alerte->niveau_evalue
                                            ?? $alerte->niveau_signale
                                            ?? $alerte->niveau_urgence
                                            ?? '—';

                                        $dateAlerte =
                                            $alerte->date_heure
                                                ? \Illuminate\Support\Carbon::parse(
                                                    $alerte->date_heure
                                                )
                                                : $alerte->created_at;
                                    @endphp

                                    <tr>

                                        <td>
                                            <strong>
                                                {{
                                                    $alerte->reference
                                                    ?? '#' . $alerte->id
                                                }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{
                                                \Illuminate\Support\Str::limit(
                                                    $alerte->description_etat
                                                    ?? 'Aucune description',
                                                    50
                                                )
                                            }}
                                        </td>

                                        <td>
                                            {{
                                                ucfirst(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $urgence
                                                    )
                                                )
                                            }}
                                        </td>

                                        <td>
                                            <span class="student-alert-status {{ $statut }}">
                                                {{ $statutLabel }}
                                            </span>
                                        </td>

                                        <td>
                                            {{
                                                $dateAlerte
                                                    ?->format('d/m/Y H:i')
                                                ?? '—'
                                            }}
                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('alertes.show', $alerte->id) }}"
                                                class="student-alert-link"
                                            >
                                                <i class="bi bi-eye-fill"></i>
                                                Voir
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="student-empty">
                        <i class="bi bi-shield-check fs-3 d-block mb-2"></i>
                        Aucune alerte n'enregistre cet étudiant comme victime.
                    </div>

                @endif

            </section>


            <section class="student-show-card">

                <div class="student-show-card-header">

                    <div class="student-show-card-title">
                        <i class="bi bi-megaphone-fill"></i>
                        Alertes signalées par l'étudiant
                    </div>

                    <span class="badge bg-light text-dark">
                        {{ $alertesSignalees->count() }}
                    </span>

                </div>

                @if($alertesSignalees->isNotEmpty())

                    <div class="table-responsive">

                        <table class="student-history-table">

                            <thead>
                                <tr>
                                    <th>Alerte</th>
                                    <th>Description</th>
                                    <th>Statut V2</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($alertesSignalees as $alerte)

                                    @php
                                        $statut =
                                            $alerte->statut_v2
                                            ?? $alerte->statut
                                            ?? 'inconnu';

                                        $statutLabel =
                                            $alerte->statut_v2_label
                                            ?? $alerte->statut_label
                                            ?? ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $statut
                                                )
                                            );

                                        $dateAlerte =
                                            $alerte->date_heure
                                                ? \Illuminate\Support\Carbon::parse(
                                                    $alerte->date_heure
                                                )
                                                : $alerte->created_at;
                                    @endphp

                                    <tr>

                                        <td>
                                            <strong>
                                                {{
                                                    $alerte->reference
                                                    ?? '#' . $alerte->id
                                                }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{
                                                \Illuminate\Support\Str::limit(
                                                    $alerte->description_etat
                                                    ?? 'Aucune description',
                                                    60
                                                )
                                            }}
                                        </td>

                                        <td>
                                            <span class="student-alert-status {{ $statut }}">
                                                {{ $statutLabel }}
                                            </span>
                                        </td>

                                        <td>
                                            {{
                                                $dateAlerte
                                                    ?->format('d/m/Y H:i')
                                                ?? '—'
                                            }}
                                        </td>

                                        <td>
                                            <a
                                                href="{{ route('alertes.show', $alerte->id) }}"
                                                class="student-alert-link"
                                            >
                                                <i class="bi bi-eye-fill"></i>
                                                Voir
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="student-empty">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Cet étudiant n'a encore signalé aucune alerte.
                    </div>

                @endif

            </section>

        </main>

    </div>

</div>

@endsection
