@extends('layouts.app')

@section('title', 'Équipement de l’ambulance')

@section('content')

<style>
    .ambulance-equipment-v2 {
        --ae-red: #dc2626;
        --ae-dark: #0f172a;
        --ae-text: #334155;
        --ae-muted: #64748b;
        --ae-border: #e2e8f0;
        --ae-bg: #f8fafc;

        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .ae-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .ae-header h1 {
        margin: 0;
        color: var(--ae-dark);
        font-size: 1.55rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .ae-header p {
        margin: 5px 0 0;
        color: var(--ae-muted);
        font-size: .58rem;
    }

    .ae-back {
        padding: 9px 12px;
        border: 1px solid var(--ae-border);
        border-radius: 10px;
        color: var(--ae-muted);
        background: white;
        text-decoration: none;
        font-size: .52rem;
        font-weight: 850;
    }

    .ae-card {
        overflow: hidden;
        border: 1px solid var(--ae-border);
        border-radius: 18px;
        background: white;
        box-shadow: 0 10px 35px rgba(15,23,42,.05);
    }

    .ae-table-wrap {
        overflow-x: auto;
    }

    .ae-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    .ae-table th {
        padding: 11px 14px;
        border-bottom: 1px solid var(--ae-border);
        background: var(--ae-bg);
        color: #94a3b8;
        font-size: .45rem;
        text-transform: uppercase;
    }

    .ae-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--ae-text);
        font-size: .54rem;
    }

    .ae-equipment strong {
        display: block;
        color: var(--ae-dark);
        font-size: .57rem;
    }

    .ae-equipment span {
        display: block;
        margin-top: 2px;
        color: #94a3b8;
        font-size: .44rem;
    }

    .ae-input {
        width: 100%;
        min-height: 36px;
        padding: 7px 9px;
        border: 1px solid var(--ae-border);
        border-radius: 8px;
        background: white;
        font-size: .53rem;
    }

    .ae-inactive {
        display: inline-flex;
        margin-top: 4px;
        padding: 3px 6px;
        border-radius: 999px;
        color: #991b1b;
        background: #fef2f2;
        font-size: .42rem;
        font-weight: 850;
    }

    .ae-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 15px;
        background: var(--ae-bg);
    }

    .ae-button {
        min-height: 40px;
        padding: 9px 15px;
        border-radius: 10px;
        font-size: .53rem;
        font-weight: 900;
        text-decoration: none;
    }

    .ae-button.secondary {
        color: var(--ae-muted);
        border: 1px solid var(--ae-border);
        background: white;
    }

    .ae-button.primary {
        border: 0;
        color: white;
        background: linear-gradient(135deg,#ef4444,#991b1b);
    }

    .ae-message {
        margin-bottom: 14px;
        padding: 11px 13px;
        border-radius: 11px;
        font-size: .52rem;
    }

    .ae-message.success {
        color: #065f46;
        border: 1px solid #a7f3d0;
        background: #ecfdf5;
    }

    .ae-message.error {
        color: #991b1b;
        border: 1px solid #fecaca;
        background: #fef2f2;
    }
</style>


<div class="ambulance-equipment-v2">

    <header class="ae-header">

        <div>
            <h1>
                Équipement embarqué
            </h1>

            <p>
                {{ $ambulance->immatriculation }}
                ·
                {{
                    trim(
                        ($ambulance->marque ?? '')
                        . ' '
                        . ($ambulance->modele ?? '')
                    )
                }}
            </p>
        </div>

        <a
            href="{{ route('equipements.index') }}"
            class="ae-back"
        >
            <i class="bi bi-arrow-left"></i>
            Catalogue
        </a>

    </header>


    @if(session('success'))
        <div class="ae-message success">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="ae-message error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <form
        method="POST"
        action="{{
            route(
                'equipements.ambulance.update',
                $ambulance
            )
        }}"
    >
        @csrf
        @method('PUT')


        <section class="ae-card">

            <div class="ae-table-wrap">

                <table class="ae-table">

                    <thead>
                        <tr>
                            <th>Équipement</th>
                            <th>Catégorie</th>
                            <th>Quantité</th>
                            <th>État</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse($equipements as $equipement)

                            @php
                                $pivot =
                                    $affectations->get(
                                        $equipement->id
                                    );

                                $quantite =
                                    old(
                                        "equipements.{$equipement->id}.quantite",
                                        $pivot->quantite ?? 0
                                    );

                                $etat =
                                    old(
                                        "equipements.{$equipement->id}.etat",
                                        $pivot->etat ?? 'operationnel'
                                    );
                            @endphp

                            <tr>

                                <td>
                                    <div class="ae-equipment">

                                        <strong>
                                            {{ $equipement->nom }}
                                        </strong>

                                        <span>
                                            {{ $equipement->code }}
                                        </span>

                                        @if(!$equipement->is_active)
                                            <span class="ae-inactive">
                                                Référence inactive
                                            </span>
                                        @endif

                                    </div>
                                </td>


                                <td>
                                    {{ $equipement->categorie ?? '—' }}
                                </td>


                                <td>
                                    <input
                                        type="number"
                                        min="0"
                                        max="10000"
                                        name="equipements[{{ $equipement->id }}][quantite]"
                                        value="{{ $quantite }}"
                                        class="ae-input"
                                    >
                                </td>


                                <td>
                                    <input
                                        type="text"
                                        maxlength="30"
                                        name="equipements[{{ $equipement->id }}][etat]"
                                        value="{{ $etat }}"
                                        class="ae-input"
                                        placeholder="operationnel"
                                    >
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="4"
                                    style="
                                        padding: 45px;
                                        text-align: center;
                                    "
                                >
                                    Aucun équipement disponible
                                    dans le catalogue.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <footer class="ae-footer">

                <a
                    href="{{ route('equipements.index') }}"
                    class="ae-button secondary"
                >
                    Annuler
                </a>

                <button
                    type="submit"
                    class="ae-button primary"
                >
                    <i class="bi bi-save-fill"></i>
                    Enregistrer l'équipement
                </button>

            </footer>

        </section>

    </form>

</div>

@endsection