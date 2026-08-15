@extends('layouts.app')

@section('title', 'Maintenance des ambulances')

@section('content')

<style>
    .maintenance-v2 {
        --m-red: #dc2626;
        --m-dark: #0f172a;
        --m-text: #334155;
        --m-muted: #64748b;
        --m-border: #e2e8f0;
        --m-bg: #f8fafc;
        --m-green: #059669;
        --m-blue: #2563eb;
        --m-orange: #d97706;

        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .maintenance-hero {
        padding: 26px;
        margin-bottom: 18px;
        border-radius: 22px;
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

    .maintenance-hero-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .maintenance-hero h1 {
        margin: 0;
        font-size: 1.7rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .maintenance-hero p {
        max-width: 720px;
        margin: 7px 0 0;
        color: rgba(255,255,255,.58);
        font-size: .61rem;
        line-height: 1.6;
    }

    .maintenance-new {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 15px;
        border-radius: 11px;
        color: white;
        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );
        text-decoration: none;
        font-size: .56rem;
        font-weight: 900;
    }

    .maintenance-new:hover {
        color: white;
        transform: translateY(-1px);
    }

    .maintenance-stats {
        display: grid;
        grid-template-columns:
            repeat(6, 1fr);
        gap: 10px;
        margin-bottom: 18px;
    }

    .maintenance-stat {
        padding: 15px;
        border: 1px solid var(--m-border);
        border-radius: 15px;
        background: white;
        box-shadow:
            0 6px 20px
            rgba(15,23,42,.035);
    }

    .maintenance-stat i {
        display: block;
        margin-bottom: 8px;
        color: var(--m-red);
        font-size: 1rem;
    }

    .maintenance-stat strong {
        display: block;
        color: var(--m-dark);
        font-size: 1.25rem;
        font-weight: 950;
    }

    .maintenance-stat span {
        display: block;
        margin-top: 3px;
        color: var(--m-muted);
        font-size: .47rem;
        line-height: 1.45;
    }

    .maintenance-panel {
        overflow: hidden;
        border: 1px solid var(--m-border);
        border-radius: 18px;
        background: white;
        box-shadow:
            0 10px 30px
            rgba(15,23,42,.045);
    }

    .maintenance-filters {
        padding: 14px;
        border-bottom: 1px solid var(--m-border);
        background: var(--m-bg);
    }

    .maintenance-filter-grid {
        display: grid;
        grid-template-columns:
            1.5fr 1fr 1fr auto;
        gap: 9px;
        align-items: end;
    }

    .maintenance-label {
        display: block;
        margin-bottom: 5px;
        color: var(--m-text);
        font-size: .48rem;
        font-weight: 850;
    }

    .maintenance-control {
        width: 100%;
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid var(--m-border);
        border-radius: 9px;
        background: white;
        color: var(--m-dark);
        outline: none;
        font-size: .55rem;
    }

    .maintenance-filter-button {
        min-height: 39px;
        padding: 8px 14px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: var(--m-dark);
        font-size: .53rem;
        font-weight: 850;
    }

    .maintenance-table-wrap {
        overflow-x: auto;
    }

    .maintenance-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: collapse;
    }

    .maintenance-table th {
        padding: 11px 13px;
        color: #94a3b8;
        background: #f8fafc;
        border-bottom: 1px solid var(--m-border);
        font-size: .44rem;
        text-transform: uppercase;
        letter-spacing: .055em;
    }

    .maintenance-table td {
        padding: 13px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--m-text);
        vertical-align: middle;
        font-size: .54rem;
    }

    .maintenance-ambulance strong,
    .maintenance-type strong {
        display: block;
        color: var(--m-dark);
        font-size: .57rem;
    }

    .maintenance-ambulance span,
    .maintenance-type span {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: .44rem;
    }

    .maintenance-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: .46rem;
        font-weight: 850;
    }

    .maintenance-status.planifiee {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .maintenance-status.en_cours {
        color: #92400e;
        background: #fffbeb;
    }

    .maintenance-status.terminee {
        color: #047857;
        background: #ecfdf5;
    }

    .maintenance-status.annulee {
        color: #991b1b;
        background: #fef2f2;
    }

    .maintenance-status.retard {
        color: #991b1b;
        background: #fee2e2;
    }

    .maintenance-actions {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .maintenance-action {
        min-height: 30px;
        padding: 6px 8px;
        border: 1px solid var(--m-border);
        border-radius: 8px;
        background: white;
        color: var(--m-text);
        font-size: .45rem;
        font-weight: 850;
    }

    .maintenance-action.start {
        color: #92400e;
        border-color: #fde68a;
        background: #fffbeb;
    }

    .maintenance-action.finish {
        color: #047857;
        border-color: #a7f3d0;
        background: #ecfdf5;
    }

    .maintenance-action.cancel {
        color: #991b1b;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .maintenance-message {
        margin-bottom: 14px;
        padding: 11px 13px;
        border-radius: 11px;
        font-size: .53rem;
    }

    .maintenance-message.success {
        color: #065f46;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
    }

    .maintenance-message.error {
        color: #991b1b;
        border: 1px solid #fecaca;
        background: #fef2f2;
    }

    .maintenance-empty {
        padding: 55px 20px;
        text-align: center;
        color: var(--m-muted);
        font-size: .57rem;
    }

    .maintenance-pagination {
        padding: 14px;
    }

    .maintenance-finish-box {
        margin-top: 6px;
        padding: 8px;
        border: 1px solid #d1fae5;
        border-radius: 9px;
        background: #f0fdf4;
    }

    .maintenance-finish-grid {
        display: grid;
        grid-template-columns:
            repeat(3, minmax(110px, 1fr));
        gap: 5px;
        margin-bottom: 5px;
    }

    .maintenance-mini-input {
        width: 100%;
        min-height: 30px;
        padding: 5px 7px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        font-size: .45rem;
    }

    @media (max-width: 1200px) {
        .maintenance-stats {
            grid-template-columns:
                repeat(3, 1fr);
        }
    }

    @media (max-width: 800px) {
        .maintenance-filter-grid {
            grid-template-columns: 1fr;
        }

        .maintenance-stats {
            grid-template-columns:
                repeat(2, 1fr);
        }
    }
</style>


<div class="maintenance-v2">

    <section class="maintenance-hero">

        <div class="maintenance-hero-row">

            <div>
                <h1>
                    Maintenance des ambulances
                </h1>

                <p>
                    Planifiez les opérations techniques,
                    immobilisez automatiquement les véhicules
                    concernés et conservez l'historique
                    des interventions de maintenance.
                </p>
            </div>

            <a
                href="{{ route('maintenances.create') }}"
                class="maintenance-new"
            >
                <i class="bi bi-tools"></i>

                Planifier une maintenance
            </a>

        </div>

    </section>


    @if(session('success'))
        <div class="maintenance-message success">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="maintenance-message error">
            @foreach($errors->all() as $error)
                <div>
                    {{ $error }}
                </div>
            @endforeach
        </div>
    @endif


    <section class="maintenance-stats">

        <article class="maintenance-stat">
            <i class="bi bi-tools"></i>
            <strong>{{ $stats['en_cours'] }}</strong>
            <span>Maintenances en cours</span>
        </article>

        <article class="maintenance-stat">
            <i class="bi bi-calendar-event"></i>
            <strong>{{ $stats['planifiees'] }}</strong>
            <span>Maintenances planifiées</span>
        </article>

        <article class="maintenance-stat">
            <i class="bi bi-exclamation-triangle"></i>
            <strong>{{ $stats['en_retard'] }}</strong>
            <span>Maintenances à démarrer</span>
        </article>

        <article class="maintenance-stat">
            <i class="bi bi-check-circle"></i>
            <strong>{{ $stats['terminees_mois'] }}</strong>
            <span>Terminées ce mois</span>
        </article>

        <article class="maintenance-stat">
            <i class="bi bi-truck-front"></i>
            <strong>{{ $stats['ambulances_maintenance'] }}</strong>
            <span>Ambulances immobilisées</span>
        </article>

        <article class="maintenance-stat">
            <i class="bi bi-cash-stack"></i>
            <strong>
                {{ number_format(
                    (float) $stats['cout_mois'],
                    0,
                    ',',
                    ' '
                ) }}
            </strong>
            <span>Coût maintenance du mois</span>
        </article>

    </section>


    <section class="maintenance-panel">

        <form
            method="GET"
            action="{{ route('maintenances.index') }}"
            class="maintenance-filters"
        >

            <div class="maintenance-filter-grid">

                <div>
                    <label class="maintenance-label">
                        Recherche
                    </label>

                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        class="maintenance-control"
                        placeholder="Type, ambulance, description..."
                    >
                </div>


                <div>
                    <label class="maintenance-label">
                        Statut
                    </label>

                    <select
                        name="statut"
                        class="maintenance-control"
                    >
                        <option value="">
                            Tous
                        </option>

                        <option
                            value="planifiee"
                            @selected(request('statut') === 'planifiee')
                        >
                            Planifiée
                        </option>

                        <option
                            value="en_cours"
                            @selected(request('statut') === 'en_cours')
                        >
                            En cours
                        </option>

                        <option
                            value="terminee"
                            @selected(request('statut') === 'terminee')
                        >
                            Terminée
                        </option>

                        <option
                            value="annulee"
                            @selected(request('statut') === 'annulee')
                        >
                            Annulée
                        </option>

                        <option
                            value="en_retard"
                            @selected(request('statut') === 'en_retard')
                        >
                            À démarrer
                        </option>
                    </select>
                </div>


                <div>
                    <label class="maintenance-label">
                        Ambulance
                    </label>

                    <select
                        name="ambulance_id"
                        class="maintenance-control"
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
                    class="maintenance-filter-button"
                >
                    <i class="bi bi-funnel"></i>
                    Filtrer
                </button>

            </div>

        </form>


        @if($maintenances->count())

            <div class="maintenance-table-wrap">

                <table class="maintenance-table">

                    <thead>
                        <tr>
                            <th>Ambulance</th>
                            <th>Maintenance</th>
                            <th>Début</th>
                            <th>Fin</th>
                            <th>Kilométrage</th>
                            <th>Coût</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>


                    <tbody>

                        @foreach($maintenances as $maintenance)

                            @php
                                $enRetard =
                                    $maintenance->statut === 'planifiee'
                                    &&
                                    $maintenance->date_debut
                                    &&
                                    $maintenance->date_debut->isPast();
                            @endphp

                            <tr>

                                <td>
                                    <div class="maintenance-ambulance">

                                        <strong>
                                            {{ $maintenance->ambulance?->immatriculation ?? '—' }}
                                        </strong>

                                        <span>
                                            {{
                                                trim(
                                                    ($maintenance->ambulance?->marque ?? '')
                                                    . ' '
                                                    . ($maintenance->ambulance?->modele ?? '')
                                                )
                                                ?: 'Ambulance'
                                            }}
                                        </span>

                                    </div>
                                </td>


                                <td>
                                    <div class="maintenance-type">

                                        <strong>
                                            {{ $maintenance->type_maintenance }}
                                        </strong>

                                        <span>
                                            {{
                                                \Illuminate\Support\Str::limit(
                                                    $maintenance->description
                                                        ?? 'Aucune description',
                                                    55
                                                )
                                            }}
                                        </span>

                                    </div>
                                </td>


                                <td>
                                    {{ $maintenance->date_debut
                                        ?->format('d/m/Y H:i') ?? '—' }}
                                </td>


                                <td>
                                    {{ $maintenance->date_fin
                                        ?->format('d/m/Y H:i') ?? '—' }}
                                </td>


                                <td>
                                    {{
                                        $maintenance->kilometrage
                                        !== null
                                            ? number_format(
                                                $maintenance->kilometrage,
                                                0,
                                                ',',
                                                ' '
                                            ) . ' km'
                                            : '—'
                                    }}
                                </td>


                                <td>
                                    {{
                                        $maintenance->cout
                                        !== null
                                            ? number_format(
                                                (float) $maintenance->cout,
                                                0,
                                                ',',
                                                ' '
                                            )
                                            : '—'
                                    }}
                                </td>


                                <td>

                                    @if($enRetard)

                                        <span class="maintenance-status retard">
                                            À démarrer
                                        </span>

                                    @else

                                        <span
                                            class="
                                                maintenance-status
                                                {{ $maintenance->statut }}
                                            "
                                        >
                                            {{
                                                match($maintenance->statut) {
                                                    'planifiee' => 'Planifiée',
                                                    'en_cours' => 'En cours',
                                                    'terminee' => 'Terminée',
                                                    'annulee' => 'Annulée',
                                                    default => ucfirst($maintenance->statut),
                                                }
                                            }}
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <div class="maintenance-actions">

                                        @if($maintenance->statut === 'planifiee')

                                            <form
                                                method="POST"
                                                action="{{
                                                    route(
                                                        'maintenances.demarrer',
                                                        $maintenance
                                                    )
                                                }}"
                                                data-confirm="Démarrer cette maintenance ? L’ambulance deviendra immédiatement indisponible."
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="maintenance-action start"
                                                >
                                                    <i class="bi bi-play-fill"></i>
                                                    Démarrer
                                                </button>
                                            </form>


                                            <form
                                                method="POST"
                                                action="{{
                                                    route(
                                                        'maintenances.annuler',
                                                        $maintenance
                                                    )
                                                }}"
                                                data-confirm="Annuler cette maintenance planifiée ?"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="maintenance-action cancel"
                                                >
                                                    <i class="bi bi-x-circle"></i>
                                                    Annuler
                                                </button>
                                            </form>

                                        @endif


                                        @if($maintenance->statut === 'en_cours')

                                            <form
                                                method="POST"
                                                action="{{
                                                    route(
                                                        'maintenances.terminer',
                                                        $maintenance
                                                    )
                                                }}"
                                                class="maintenance-finish-box"
                                                data-confirm="Confirmer la fin de cette maintenance ?"
                                            >
                                                @csrf

                                                <div class="maintenance-finish-grid">

                                                    <input
                                                        type="number"
                                                        name="kilometrage"
                                                        min="0"
                                                        class="maintenance-mini-input"
                                                        value="{{ $maintenance->kilometrage }}"
                                                        placeholder="Kilométrage"
                                                    >

                                                    <input
                                                        type="number"
                                                        name="cout"
                                                        min="0"
                                                        step="0.01"
                                                        class="maintenance-mini-input"
                                                        value="{{ $maintenance->cout }}"
                                                        placeholder="Coût"
                                                    >

                                                    <input
                                                        type="date"
                                                        name="prochaine_echeance"
                                                        class="maintenance-mini-input"
                                                        value="{{
                                                            $maintenance->prochaine_echeance
                                                                ?->format('Y-m-d')
                                                        }}"
                                                    >

                                                </div>

                                                <button
                                                    type="submit"
                                                    class="maintenance-action finish"
                                                >
                                                    <i class="bi bi-check-circle"></i>
                                                    Terminer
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


            <div class="maintenance-pagination">
                {{ $maintenances->links() }}
            </div>

        @else

            <div class="maintenance-empty">

                <i class="bi bi-tools"></i>

                <div>
                    Aucune maintenance trouvée.
                </div>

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
                'form[data-confirm]'
            )
            .forEach(
                form => {
                    form.addEventListener(
                        'submit',
                        event => {
                            if (
                                !window.confirm(
                                    form.dataset.confirm
                                )
                            ) {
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