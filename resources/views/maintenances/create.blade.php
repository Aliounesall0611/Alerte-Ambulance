@extends('layouts.app')

@section('title', 'Planifier une maintenance')

@section('content')

<style>
    .maintenance-create-v2 {
        --mc-red: #dc2626;
        --mc-dark: #0f172a;
        --mc-text: #334155;
        --mc-muted: #64748b;
        --mc-border: #e2e8f0;
        --mc-bg: #f8fafc;

        max-width: 1050px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .maintenance-create-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .maintenance-create-header h1 {
        margin: 0;
        color: var(--mc-dark);
        font-size: 1.55rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .maintenance-create-header p {
        margin: 6px 0 0;
        color: var(--mc-muted);
        font-size: .58rem;
    }

    .maintenance-back {
        padding: 9px 12px;
        border: 1px solid var(--mc-border);
        border-radius: 10px;
        color: var(--mc-muted);
        background: white;
        text-decoration: none;
        font-size: .53rem;
        font-weight: 850;
    }

    .maintenance-create-card {
        border: 1px solid var(--mc-border);
        border-radius: 18px;
        background: white;
        box-shadow:
            0 10px 35px
            rgba(15,23,42,.05);
    }

    .maintenance-create-card-header {
        padding: 16px 19px;
        border-bottom: 1px solid var(--mc-border);
    }

    .maintenance-create-card-header strong {
        color: var(--mc-dark);
        font-size: .68rem;
    }

    .maintenance-create-body {
        padding: 20px;
    }

    .maintenance-create-grid {
        display: grid;
        grid-template-columns:
            repeat(2, 1fr);
        gap: 14px;
    }

    .maintenance-field.full {
        grid-column: 1 / -1;
    }

    .maintenance-label {
        display: block;
        margin-bottom: 6px;
        color: var(--mc-text);
        font-size: .54rem;
        font-weight: 850;
    }

    .maintenance-control {
        width: 100%;
        min-height: 43px;
        padding: 10px 11px;
        border: 1.5px solid var(--mc-border);
        border-radius: 10px;
        color: var(--mc-dark);
        background: var(--mc-bg);
        outline: none;
        font-size: .58rem;
    }

    textarea.maintenance-control {
        min-height: 110px;
        resize: vertical;
    }

    .maintenance-control:focus {
        border-color: var(--mc-red);
        background: white;
        box-shadow:
            0 0 0 4px
            rgba(220,38,38,.07);
    }

    .maintenance-error {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: .47rem;
    }

    .maintenance-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid var(--mc-border);
    }

    .maintenance-button {
        min-height: 41px;
        padding: 9px 15px;
        border-radius: 10px;
        font-size: .54rem;
        font-weight: 900;
        text-decoration: none;
    }

    .maintenance-button.secondary {
        color: var(--mc-muted);
        border: 1px solid var(--mc-border);
        background: white;
    }

    .maintenance-button.primary {
        border: 0;
        color: white;
        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );
    }

    .maintenance-errors {
        margin-bottom: 15px;
        padding: 11px 13px;
        border: 1px solid #fecaca;
        border-radius: 11px;
        color: #991b1b;
        background: #fef2f2;
        font-size: .51rem;
    }

    @media (max-width: 700px) {
        .maintenance-create-grid {
            grid-template-columns: 1fr;
        }

        .maintenance-field.full {
            grid-column: auto;
        }
    }
</style>


<div class="maintenance-create-v2">

    <header class="maintenance-create-header">

        <div>
            <h1>
                Planifier une maintenance
            </h1>

            <p>
                Enregistrez une intervention technique
                à venir sur une ambulance.
            </p>
        </div>

        <a
            href="{{ route('maintenances.index') }}"
            class="maintenance-back"
        >
            <i class="bi bi-arrow-left"></i>
            Retour
        </a>

    </header>


    @if($errors->any())

        <div class="maintenance-errors">

            @foreach($errors->all() as $error)
                <div>
                    {{ $error }}
                </div>
            @endforeach

        </div>

    @endif


    <section class="maintenance-create-card">

        <header class="maintenance-create-card-header">
            <strong>
                Informations de maintenance
            </strong>
        </header>


        <div class="maintenance-create-body">

            <form
                method="POST"
                action="{{ route('maintenances.store') }}"
            >

                @csrf


                <div class="maintenance-create-grid">

                    <div class="maintenance-field full">

                        <label
                            for="ambulance_id"
                            class="maintenance-label"
                        >
                            Ambulance
                        </label>

                        <select
                            id="ambulance_id"
                            name="ambulance_id"
                            class="maintenance-control"
                            required
                        >
                            <option value="">
                                Sélectionner une ambulance
                            </option>

                            @foreach($ambulances as $ambulance)

                                <option
                                    value="{{ $ambulance->id }}"
                                    @selected(
                                        (string) old('ambulance_id')
                                        ===
                                        (string) $ambulance->id
                                    )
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
                                    —
                                    {{ ucfirst($ambulance->statut_technique) }}
                                </option>

                            @endforeach
                        </select>

                        @error('ambulance_id')
                            <span class="maintenance-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="maintenance-field">

                        <label
                            for="type_maintenance"
                            class="maintenance-label"
                        >
                            Type de maintenance
                        </label>

                        <input
                            type="text"
                            id="type_maintenance"
                            name="type_maintenance"
                            maxlength="100"
                            class="maintenance-control"
                            value="{{ old('type_maintenance') }}"
                            placeholder="Révision, freinage, moteur..."
                            required
                        >

                    </div>


                    <div class="maintenance-field">

                        <label
                            for="kilometrage"
                            class="maintenance-label"
                        >
                            Kilométrage
                        </label>

                        <input
                            type="number"
                            id="kilometrage"
                            name="kilometrage"
                            min="0"
                            class="maintenance-control"
                            value="{{ old('kilometrage') }}"
                            placeholder="Kilométrage actuel"
                        >

                    </div>


                    <div class="maintenance-field">

                        <label
                            for="date_debut"
                            class="maintenance-label"
                        >
                            Début prévu
                        </label>

                        <input
                            type="datetime-local"
                            id="date_debut"
                            name="date_debut"
                            class="maintenance-control"
                            value="{{
                                old(
                                    'date_debut',
                                    now()
                                        ->addDay()
                                        ->format('Y-m-d\TH:i')
                                )
                            }}"
                            required
                        >

                    </div>


                    <div class="maintenance-field">

                        <label
                            for="date_fin"
                            class="maintenance-label"
                        >
                            Fin prévue
                        </label>

                        <input
                            type="datetime-local"
                            id="date_fin"
                            name="date_fin"
                            class="maintenance-control"
                            value="{{ old('date_fin') }}"
                        >

                    </div>


                    <div class="maintenance-field">

                        <label
                            for="cout"
                            class="maintenance-label"
                        >
                            Coût prévisionnel
                        </label>

                        <input
                            type="number"
                            id="cout"
                            name="cout"
                            min="0"
                            step="0.01"
                            class="maintenance-control"
                            value="{{ old('cout') }}"
                            placeholder="0"
                        >

                    </div>


                    <div class="maintenance-field">

                        <label
                            for="prochaine_echeance"
                            class="maintenance-label"
                        >
                            Prochaine échéance
                        </label>

                        <input
                            type="date"
                            id="prochaine_echeance"
                            name="prochaine_echeance"
                            class="maintenance-control"
                            value="{{ old('prochaine_echeance') }}"
                        >

                    </div>


                    <div class="maintenance-field full">

                        <label
                            for="description"
                            class="maintenance-label"
                        >
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            class="maintenance-control"
                            maxlength="5000"
                            placeholder="Travaux à effectuer, observations techniques..."
                        >{{ old('description') }}</textarea>

                    </div>

                </div>


                <div class="maintenance-actions">

                    <a
                        href="{{ route('maintenances.index') }}"
                        class="maintenance-button secondary"
                    >
                        Annuler
                    </a>

                    <button
                        type="submit"
                        class="maintenance-button primary"
                    >
                        <i class="bi bi-calendar-plus"></i>
                        Planifier
                    </button>

                </div>

            </form>

        </div>

    </section>

</div>

@endsection