@extends('layouts.app')

@section('title', 'Planifier une garde')

@section('content')

<style>
    .service-create-v2 {
        --sc-red: #dc2626;
        --sc-red-soft: #fef2f2;
        --sc-green: #059669;
        --sc-green-soft: #ecfdf5;
        --sc-blue: #2563eb;
        --sc-blue-soft: #eff6ff;
        --sc-dark: #0f172a;
        --sc-text: #334155;
        --sc-muted: #64748b;
        --sc-border: #e2e8f0;
        --sc-bg: #f8fafc;

        max-width: 1150px;
        margin: 0 auto;
        padding-bottom: 50px;
    }

    .service-create-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .service-create-header h1 {
        margin: 0;
        color: var(--sc-dark);
        font-size: 1.55rem;
        font-weight: 950;
        letter-spacing: -.04em;
    }

    .service-create-header p {
        margin: 6px 0 0;
        color: var(--sc-muted);
        font-size: .62rem;
    }

    .service-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 12px;
        border: 1px solid var(--sc-border);
        border-radius: 10px;
        color: var(--sc-muted);
        background: white;
        font-size: .54rem;
        font-weight: 850;
        text-decoration: none;
    }

    .service-create-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(280px, .65fr);
        gap: 17px;
        align-items: start;
    }

    .service-form-card,
    .service-help-card {
        overflow: hidden;
        border: 1px solid var(--sc-border);
        border-radius: 19px;
        background: white;
        box-shadow: 0 10px 35px rgba(15,23,42,.05);
    }

    .service-card-header {
        padding: 16px 18px;
        border-bottom: 1px solid var(--sc-border);
    }

    .service-card-header strong {
        display: block;
        color: var(--sc-dark);
        font-size: .7rem;
    }

    .service-card-header span {
        display: block;
        margin-top: 3px;
        color: var(--sc-muted);
        font-size: .5rem;
    }

    .service-card-body {
        padding: 19px;
    }

    .service-form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .service-field.full {
        grid-column: 1 / -1;
    }

    .service-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
        color: var(--sc-text);
        font-size: .55rem;
        font-weight: 850;
    }

    .service-label i {
        color: var(--sc-red);
    }

    .service-control {
        width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1.5px solid var(--sc-border);
        border-radius: 11px;
        color: var(--sc-dark);
        background: var(--sc-bg);
        outline: none;
        font-size: .61rem;
    }

    .service-control:focus {
        border-color: var(--sc-red);
        background: white;
        box-shadow: 0 0 0 4px rgba(220,38,38,.07);
    }

    .service-error {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: .48rem;
    }

    .service-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 20px;
        padding-top: 17px;
        border-top: 1px solid var(--sc-border);
    }

    .service-button {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 0;
        border-radius: 10px;
        font-size: .56rem;
        font-weight: 900;
        text-decoration: none;
    }

    .service-button.secondary {
        color: var(--sc-muted);
        border: 1px solid var(--sc-border);
        background: white;
    }

    .service-button.primary {
        color: white;
        background: linear-gradient(135deg,#ef4444,#991b1b);
        box-shadow: 0 9px 24px rgba(220,38,38,.2);
    }

    .service-help-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .service-help-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .service-help-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        flex: 0 0 34px;
        border-radius: 10px;
        color: var(--sc-green);
        background: var(--sc-green-soft);
    }

    .service-help-item strong {
        display: block;
        color: var(--sc-dark);
        font-size: .56rem;
    }

    .service-help-item span {
        display: block;
        margin-top: 3px;
        color: var(--sc-muted);
        font-size: .49rem;
        line-height: 1.55;
    }

    .service-warning {
        display: flex;
        gap: 8px;
        margin-top: 16px;
        padding: 11px;
        border: 1px solid #bfdbfe;
        border-radius: 11px;
        color: #1e40af;
        background: var(--sc-blue-soft);
        font-size: .49rem;
        line-height: 1.55;
    }

    .service-message {
        display: flex;
        gap: 8px;
        margin-bottom: 15px;
        padding: 11px 13px;
        border: 1px solid #fecaca;
        border-radius: 11px;
        color: #991b1b;
        background: #fef2f2;
        font-size: .52rem;
    }

    @media (max-width: 850px) {
        .service-create-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 620px) {
        .service-form-grid {
            grid-template-columns: 1fr;
        }

        .service-field.full {
            grid-column: auto;
        }
    }
</style>


<div class="service-create-v2">

    <header class="service-create-header">

        <div>
            <h1>
                Planifier une garde
            </h1>

            <p>
                Associez un ambulancier à une ambulance
                pour une période déterminée.
            </p>
        </div>

        <a
            href="{{ route('affectations-service.index') }}"
            class="service-back"
        >
            <i class="bi bi-arrow-left"></i>
            Retour aux gardes
        </a>

    </header>


    @if($errors->any())
        <div class="service-message">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>

        </div>
    @endif


    <div class="service-create-grid">

        <section class="service-form-card">

            <header class="service-card-header">
                <strong>
                    Affectation de service
                </strong>

                <span>
                    Les chevauchements sont contrôlés automatiquement.
                </span>
            </header>


            <div class="service-card-body">

                <form
                    method="POST"
                    action="{{ route('affectations-service.store') }}"
                    id="service-create-form"
                >

                    @csrf


                    <div class="service-form-grid">

                        <div class="service-field">

                            <label
                                for="ambulancier_user_id"
                                class="service-label"
                            >
                                <i class="bi bi-person-heart"></i>
                                Ambulancier
                            </label>

                            <select
                                id="ambulancier_user_id"
                                name="ambulancier_user_id"
                                class="service-control"
                                required
                            >
                                <option value="">
                                    Sélectionner un ambulancier
                                </option>

                                @foreach($ambulanciers as $ambulancier)
                                    <option
                                        value="{{ $ambulancier->id }}"
                                        @selected(
                                            (string) old('ambulancier_user_id')
                                            ===
                                            (string) $ambulancier->id
                                        )
                                    >
                                        {{ $ambulancier->name }}
                                        — {{ $ambulancier->email }}
                                    </option>
                                @endforeach
                            </select>

                            @error('ambulancier_user_id')
                                <span class="service-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <div class="service-field">

                            <label
                                for="ambulance_id"
                                class="service-label"
                            >
                                <i class="bi bi-truck-front-fill"></i>
                                Ambulance
                            </label>

                            <select
                                id="ambulance_id"
                                name="ambulance_id"
                                class="service-control"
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
                                    </option>
                                @endforeach
                            </select>

                            @error('ambulance_id')
                                <span class="service-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <div class="service-field">

                            <label
                                for="debut_service"
                                class="service-label"
                            >
                                <i class="bi bi-calendar-event-fill"></i>
                                Début prévu
                            </label>

                            <input
                                type="datetime-local"
                                id="debut_service"
                                name="debut_service"
                                class="service-control"
                                value="{{
                                    old(
                                        'debut_service',
                                        now()
                                            ->addMinutes(5)
                                            ->format('Y-m-d\TH:i')
                                    )
                                }}"
                                required
                            >

                            @error('debut_service')
                                <span class="service-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <div class="service-field">

                            <label
                                for="fin_service"
                                class="service-label"
                            >
                                <i class="bi bi-calendar-check-fill"></i>
                                Fin prévue
                            </label>

                            <input
                                type="datetime-local"
                                id="fin_service"
                                name="fin_service"
                                class="service-control"
                                value="{{
                                    old(
                                        'fin_service',
                                        now()
                                            ->addHours(8)
                                            ->addMinutes(5)
                                            ->format('Y-m-d\TH:i')
                                    )
                                }}"
                                required
                            >

                            @error('fin_service')
                                <span class="service-error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>


                    <div class="service-form-actions">

                        <a
                            href="{{ route('affectations-service.index') }}"
                            class="service-button secondary"
                        >
                            Annuler
                        </a>

                        <button
                            type="submit"
                            class="service-button primary"
                            id="service-submit"
                        >
                            <i class="bi bi-calendar-plus-fill"></i>
                            Planifier la garde
                        </button>

                    </div>

                </form>

            </div>

        </section>


        <aside class="service-help-card">

            <header class="service-card-header">
                <strong>
                    Conditions opérationnelles
                </strong>

                <span>
                    Avant qu'une ambulance puisse être mobilisée.
                </span>
            </header>


            <div class="service-card-body">

                <div class="service-help-list">

                    <div class="service-help-item">

                        <div class="service-help-icon">
                            <i class="bi bi-person-check-fill"></i>
                        </div>

                        <div>
                            <strong>Ambulancier actif</strong>

                            <span>
                                Seuls les comptes ambulanciers actifs
                                peuvent recevoir une garde.
                            </span>
                        </div>

                    </div>


                    <div class="service-help-item">

                        <div class="service-help-icon">
                            <i class="bi bi-tools"></i>
                        </div>

                        <div>
                            <strong>Ambulance opérationnelle</strong>

                            <span>
                                Une ambulance en maintenance ou hors
                                service n'est pas planifiable ici.
                            </span>
                        </div>

                    </div>


                    <div class="service-help-item">

                        <div class="service-help-icon">
                            <i class="bi bi-calendar2-check-fill"></i>
                        </div>

                        <div>
                            <strong>Aucun chevauchement</strong>

                            <span>
                                Un ambulancier ou une ambulance ne peut
                                pas appartenir à deux gardes simultanément.
                            </span>
                        </div>

                    </div>


                    <div class="service-help-item">

                        <div class="service-help-icon">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>

                        <div>
                            <strong>Mobilisable après démarrage</strong>

                            <span>
                                La planification seule ne rend pas
                                l'ambulance dispatchable. La garde doit
                                être effectivement démarrée.
                            </span>
                        </div>

                    </div>

                </div>


                <div class="service-warning">

                    <i class="bi bi-info-circle-fill"></i>

                    <span>
                        La fin d'une garde sera refusée si
                        l'ambulancier ou l'ambulance possède encore
                        une intervention active.
                    </span>

                </div>

            </div>

        </aside>

    </div>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener(
    'DOMContentLoaded',
    () => {
        const start =
            document.getElementById('debut_service');

        const end =
            document.getElementById('fin_service');

        const form =
            document.getElementById('service-create-form');

        const submit =
            document.getElementById('service-submit');


        start?.addEventListener(
            'change',
            () => {
                if (!start.value) {
                    return;
                }

                const startDate =
                    new Date(start.value);

                const endDate =
                    new Date(
                        startDate.getTime()
                        +
                        (8 * 60 * 60 * 1000)
                    );

                const pad =
                    value =>
                        String(value)
                            .padStart(2, '0');

                end.value =
                    `${endDate.getFullYear()}-`
                    + `${pad(endDate.getMonth() + 1)}-`
                    + `${pad(endDate.getDate())}T`
                    + `${pad(endDate.getHours())}:`
                    + `${pad(endDate.getMinutes())}`;
            }
        );


        form?.addEventListener(
            'submit',
            () => {
                if (!submit) {
                    return;
                }

                submit.disabled = true;

                submit.innerHTML = `
                    <span
                        class="
                            spinner-border
                            spinner-border-sm
                        "
                    ></span>
                    Planification...
                `;
            }
        );
    }
);
</script>

@endpush