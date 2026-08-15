@extends('layouts.app')

@section('title', 'Équipements')

@section('content')

<style>
    .equipments-v2 {
        --e-red: #dc2626;
        --e-dark: #0f172a;
        --e-text: #334155;
        --e-muted: #64748b;
        --e-border: #e2e8f0;
        --e-bg: #f8fafc;

        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .equipments-hero {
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
            linear-gradient(135deg,#020617,#1e293b);
        box-shadow: 0 20px 55px rgba(15,23,42,.14);
    }

    .equipments-hero-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .equipments-hero h1 {
        margin: 0;
        font-size: 1.7rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .equipments-hero p {
        max-width: 720px;
        margin: 7px 0 0;
        color: rgba(255,255,255,.58);
        font-size: .61rem;
        line-height: 1.6;
    }

    .equipment-new {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 15px;
        border-radius: 11px;
        color: white;
        background: linear-gradient(135deg,#ef4444,#991b1b);
        text-decoration: none;
        font-size: .56rem;
        font-weight: 900;
    }

    .equipment-new:hover {
        color: white;
    }

    .equipment-stats {
        display: grid;
        grid-template-columns: repeat(6,1fr);
        gap: 10px;
        margin-bottom: 18px;
    }

    .equipment-stat {
        padding: 15px;
        border: 1px solid var(--e-border);
        border-radius: 15px;
        background: white;
        box-shadow: 0 6px 20px rgba(15,23,42,.035);
    }

    .equipment-stat i {
        display: block;
        margin-bottom: 8px;
        color: var(--e-red);
    }

    .equipment-stat strong {
        display: block;
        color: var(--e-dark);
        font-size: 1.25rem;
        font-weight: 950;
    }

    .equipment-stat span {
        display: block;
        margin-top: 3px;
        color: var(--e-muted);
        font-size: .47rem;
    }

    .ambulance-equipment-box {
        display: flex;
        align-items: end;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 15px;
        border: 1px solid var(--e-border);
        border-radius: 15px;
        background: white;
    }

    .ambulance-equipment-box > div {
        flex: 1;
        min-width: 230px;
    }

    .equipment-label {
        display: block;
        margin-bottom: 5px;
        color: var(--e-text);
        font-size: .49rem;
        font-weight: 850;
    }

    .equipment-control {
        width: 100%;
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid var(--e-border);
        border-radius: 9px;
        background: white;
        font-size: .55rem;
    }

    .equipment-button-dark {
        min-height: 39px;
        padding: 8px 14px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: var(--e-dark);
        font-size: .52rem;
        font-weight: 850;
    }

    .equipment-panel {
        overflow: hidden;
        border: 1px solid var(--e-border);
        border-radius: 18px;
        background: white;
    }

    .equipment-filters {
        padding: 14px;
        border-bottom: 1px solid var(--e-border);
        background: var(--e-bg);
    }

    .equipment-filter-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr auto;
        gap: 9px;
        align-items: end;
    }

    .equipment-table-wrap {
        overflow-x: auto;
    }

    .equipment-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .equipment-table th {
        padding: 11px 13px;
        background: #f8fafc;
        border-bottom: 1px solid var(--e-border);
        color: #94a3b8;
        font-size: .44rem;
        text-transform: uppercase;
    }

    .equipment-table td {
        padding: 13px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--e-text);
        font-size: .54rem;
    }

    .equipment-name strong {
        display: block;
        color: var(--e-dark);
        font-size: .58rem;
    }

    .equipment-name span {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: .45rem;
    }

    .equipment-status {
        display: inline-flex;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: .46rem;
        font-weight: 850;
    }

    .equipment-status.active {
        color: #047857;
        background: #ecfdf5;
    }

    .equipment-status.inactive {
        color: #991b1b;
        background: #fef2f2;
    }

    .equipment-actions {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .equipment-action {
        min-height: 30px;
        padding: 6px 8px;
        border: 1px solid var(--e-border);
        border-radius: 8px;
        color: var(--e-text);
        background: white;
        text-decoration: none;
        font-size: .45rem;
        font-weight: 850;
    }

    .equipment-action.danger {
        color: #991b1b;
        border-color: #fecaca;
        background: #fef2f2;
    }

    .equipment-action.success {
        color: #047857;
        border-color: #a7f3d0;
        background: #ecfdf5;
    }

    .equipment-message {
        margin-bottom: 14px;
        padding: 11px 13px;
        border-radius: 11px;
        font-size: .53rem;
    }

    .equipment-message.success {
        color: #065f46;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
    }

    .equipment-message.error {
        color: #991b1b;
        border: 1px solid #fecaca;
        background: #fef2f2;
    }

    .equipment-pagination {
        padding: 14px;
    }

    @media (max-width: 1100px) {
        .equipment-stats {
            grid-template-columns: repeat(3,1fr);
        }

        .equipment-filter-grid {
            grid-template-columns: repeat(2,1fr);
        }
    }

    @media (max-width: 650px) {
        .equipment-stats {
            grid-template-columns: repeat(2,1fr);
        }

        .equipment-filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="equipments-v2">

    <section class="equipments-hero">

        <div class="equipments-hero-row">

            <div>
                <h1>Équipements</h1>

                <p>
                    Gérez le catalogue du matériel médical
                    et opérationnel ainsi que les équipements
                    réellement embarqués dans chaque ambulance.
                </p>
            </div>

            <a
                href="{{ route('equipements.create') }}"
                class="equipment-new"
            >
                <i class="bi bi-plus-circle-fill"></i>
                Ajouter un équipement
            </a>

        </div>

    </section>


    @if(session('success'))
        <div class="equipment-message success">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="equipment-message error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <section class="equipment-stats">

        <article class="equipment-stat">
            <i class="bi bi-box-seam-fill"></i>
            <strong>{{ $stats['total'] }}</strong>
            <span>Références</span>
        </article>

        <article class="equipment-stat">
            <i class="bi bi-check-circle-fill"></i>
            <strong>{{ $stats['actifs'] }}</strong>
            <span>Équipements actifs</span>
        </article>

        <article class="equipment-stat">
            <i class="bi bi-x-circle-fill"></i>
            <strong>{{ $stats['inactifs'] }}</strong>
            <span>Équipements inactifs</span>
        </article>

        <article class="equipment-stat">
            <i class="bi bi-grid-fill"></i>
            <strong>{{ $stats['categories'] }}</strong>
            <span>Catégories</span>
        </article>

        <article class="equipment-stat">
            <i class="bi bi-boxes"></i>
            <strong>{{ $stats['unites_installees'] }}</strong>
            <span>Unités embarquées</span>
        </article>

        <article class="equipment-stat">
            <i class="bi bi-truck-front-fill"></i>
            <strong>{{ $stats['ambulances_equipees'] }}</strong>
            <span>Ambulances équipées</span>
        </article>

    </section>


    <section class="ambulance-equipment-box">

        <div>
            <label
                for="equipment-ambulance-select"
                class="equipment-label"
            >
                Gérer l'équipement d'une ambulance
            </label>

            <select
                id="equipment-ambulance-select"
                class="equipment-control"
            >
                <option value="">
                    Sélectionner une ambulance
                </option>

                @foreach($ambulances as $ambulance)
                    <option
                        value="{{
                            route(
                                'equipements.ambulance',
                                $ambulance
                            )
                        }}"
                    >
                        {{ $ambulance->immatriculation }}
                        —
                        {{
                            trim(
                                ($ambulance->marque ?? '')
                                . ' '
                                . ($ambulance->modele ?? '')
                            )
                        }}
                    </option>
                @endforeach
            </select>
        </div>

        <button
            type="button"
            class="equipment-button-dark"
            id="equipment-open-ambulance"
        >
            <i class="bi bi-truck-front-fill"></i>
            Ouvrir
        </button>

    </section>


    <section class="equipment-panel">

        <form
            method="GET"
            action="{{ route('equipements.index') }}"
            class="equipment-filters"
        >

            <div class="equipment-filter-grid">

                <div>
                    <label class="equipment-label">
                        Recherche
                    </label>

                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        class="equipment-control"
                        placeholder="Code, nom, catégorie..."
                    >
                </div>


                <div>
                    <label class="equipment-label">
                        Catégorie
                    </label>

                    <select
                        name="categorie"
                        class="equipment-control"
                    >
                        <option value="">
                            Toutes
                        </option>

                        @foreach($categories as $categorie)

                            <option
                                value="{{ $categorie }}"
                                @selected(
                                    request('categorie')
                                    ===
                                    $categorie
                                )
                            >
                                {{ $categorie }}
                            </option>

                        @endforeach
                    </select>
                </div>


                <div>
                    <label class="equipment-label">
                        Statut
                    </label>

                    <select
                        name="statut"
                        class="equipment-control"
                    >
                        <option value="">Tous</option>

                        <option
                            value="actif"
                            @selected(request('statut') === 'actif')
                        >
                            Actif
                        </option>

                        <option
                            value="inactif"
                            @selected(request('statut') === 'inactif')
                        >
                            Inactif
                        </option>
                    </select>
                </div>


                <button
                    type="submit"
                    class="equipment-button-dark"
                >
                    Filtrer
                </button>

            </div>

        </form>


        <div class="equipment-table-wrap">

            <table class="equipment-table">

                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Équipement</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($equipements as $equipement)

                        <tr>

                            <td>
                                <strong>
                                    {{ $equipement->code }}
                                </strong>
                            </td>


                            <td>
                                <div class="equipment-name">

                                    <strong>
                                        {{ $equipement->nom }}
                                    </strong>

                                    <span>
                                        {{
                                            \Illuminate\Support\Str::limit(
                                                $equipement->description
                                                ?? 'Aucune description',
                                                70
                                            )
                                        }}
                                    </span>

                                </div>
                            </td>


                            <td>
                                {{ $equipement->categorie ?? '—' }}
                            </td>


                            <td>

                                <span
                                    class="
                                        equipment-status
                                        {{
                                            $equipement->is_active
                                                ? 'active'
                                                : 'inactive'
                                        }}
                                    "
                                >
                                    {{
                                        $equipement->is_active
                                            ? 'Actif'
                                            : 'Inactif'
                                    }}
                                </span>

                            </td>


                            <td>

                                <div class="equipment-actions">

                                    <a
                                        href="{{
                                            route(
                                                'equipements.edit',
                                                $equipement
                                            )
                                        }}"
                                        class="equipment-action"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Modifier
                                    </a>


                                    <form
                                        method="POST"
                                        action="{{
                                            route(
                                                'equipements.toggle',
                                                $equipement
                                            )
                                        }}"
                                        data-confirm="{{
                                            $equipement->is_active
                                                ? 'Désactiver cet équipement ?'
                                                : 'Réactiver cet équipement ?'
                                        }}"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="
                                                equipment-action
                                                {{
                                                    $equipement->is_active
                                                        ? 'danger'
                                                        : 'success'
                                                }}
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    {{
                                                        $equipement->is_active
                                                            ? 'bi-pause-circle'
                                                            : 'bi-play-circle'
                                                    }}
                                                "
                                            ></i>

                                            {{
                                                $equipement->is_active
                                                    ? 'Désactiver'
                                                    : 'Réactiver'
                                            }}
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                style="
                                    padding: 45px;
                                    text-align: center;
                                "
                            >
                                Aucun équipement trouvé.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="equipment-pagination">
            {{ $equipements->links() }}
        </div>

    </section>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener(
    'DOMContentLoaded',
    () => {
        const select =
            document.getElementById(
                'equipment-ambulance-select'
            );

        const button =
            document.getElementById(
                'equipment-open-ambulance'
            );

        button?.addEventListener(
            'click',
            () => {
                if (select?.value) {
                    window.location.href =
                        select.value;
                }
            }
        );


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