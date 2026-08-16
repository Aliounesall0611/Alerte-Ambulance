@extends('layouts.app')

@section('title', 'Détail de l’activité')

@section('content')

<style>
    .audit-detail-v2 {
        --ad-red: #dc2626;
        --ad-red-soft: #fef2f2;

        --ad-blue: #2563eb;
        --ad-blue-soft: #eff6ff;

        --ad-green: #059669;
        --ad-green-soft: #ecfdf5;

        --ad-purple: #7c3aed;
        --ad-purple-soft: #f5f3ff;

        --ad-dark: #0f172a;
        --ad-text: #334155;
        --ad-muted: #64748b;
        --ad-border: #e2e8f0;
        --ad-bg: #f8fafc;

        max-width: 1200px;
        margin: 0 auto;
        padding-bottom: 50px;
    }


    /*
    |--------------------------------------------------------------------------
    | HEADER
    |--------------------------------------------------------------------------
    */

    .audit-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;

        gap: 15px;
        flex-wrap: wrap;

        margin-bottom: 18px;
    }

    .audit-detail-header h1 {
        margin: 0;

        color: var(--ad-dark);

        font-size: 1.55rem;
        font-weight: 950;

        letter-spacing: -.04em;
    }

    .audit-detail-header p {
        margin: 5px 0 0;

        color: var(--ad-muted);

        font-size: .56rem;
    }

    .audit-back {
        display: inline-flex;
        align-items: center;

        gap: 6px;

        padding: 9px 12px;

        border:
            1px solid
            var(--ad-border);

        border-radius: 10px;

        color: var(--ad-muted);

        background: white;

        text-decoration: none;

        font-size: .52rem;
        font-weight: 850;

        transition: .2s ease;
    }

    .audit-back:hover {
        color: var(--ad-red);

        border-color: #fecaca;

        background: var(--ad-red-soft);
    }


    /*
    |--------------------------------------------------------------------------
    | HERO ÉVÉNEMENT
    |--------------------------------------------------------------------------
    */

    .audit-event-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;

        gap: 18px;
        flex-wrap: wrap;

        margin-bottom: 17px;

        padding: 20px;

        border:
            1px solid
            var(--ad-border);

        border-radius: 19px;

        background:
            linear-gradient(
                135deg,
                #ffffff,
                #f8fafc
            );

        box-shadow:
            0 8px 30px
            rgba(15,23,42,.04);
    }

    .audit-event-main {
        display: flex;
        align-items: center;

        gap: 13px;
    }

    .audit-event-icon {
        width: 46px;
        height: 46px;

        display: grid;
        place-items: center;

        flex: 0 0 46px;

        border-radius: 13px;

        color: var(--ad-red);

        background: var(--ad-red-soft);

        font-size: 1rem;
    }

    .audit-event-main strong {
        display: block;

        color: var(--ad-dark);

        font-size: .78rem;
        font-weight: 950;
    }

    .audit-event-main span {
        display: block;

        margin-top: 4px;

        color: var(--ad-muted);

        font-size: .51rem;
    }

    .audit-event-reference {
        padding: 7px 10px;

        border-radius: 999px;

        color: var(--ad-purple);

        background: var(--ad-purple-soft);

        font-size: .48rem;
        font-weight: 850;
    }


    /*
    |--------------------------------------------------------------------------
    | CARTES
    |--------------------------------------------------------------------------
    */

    .audit-detail-grid {
        display: grid;

        grid-template-columns:
            repeat(2,minmax(0,1fr));

        gap: 15px;
    }

    .audit-card {
        overflow: hidden;

        border:
            1px solid
            var(--ad-border);

        border-radius: 17px;

        background: white;

        box-shadow:
            0 8px 30px
            rgba(15,23,42,.04);
    }

    .audit-card.full {
        grid-column: 1 / -1;
    }

    .audit-card-header {
        display: flex;
        align-items: center;

        gap: 7px;

        padding: 14px 16px;

        border-bottom:
            1px solid
            var(--ad-border);
    }

    .audit-card-header i {
        color: var(--ad-red);
    }

    .audit-card-header strong {
        color: var(--ad-dark);

        font-size: .62rem;
    }

    .audit-card-body {
        padding: 16px;
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMATIONS
    |--------------------------------------------------------------------------
    */

    .audit-info-grid {
        display: grid;

        grid-template-columns:
            repeat(2,minmax(0,1fr));

        gap: 14px;
    }

    .audit-info-item {
        min-width: 0;
    }

    .audit-info-item span {
        display: block;

        color: #94a3b8;

        font-size: .44rem;
        font-weight: 850;

        text-transform: uppercase;

        letter-spacing: .03em;
    }

    .audit-info-item strong {
        display: block;

        margin-top: 5px;

        color: var(--ad-dark);

        font-size: .57rem;
        font-weight: 850;

        overflow-wrap: anywhere;
    }


    /*
    |--------------------------------------------------------------------------
    | VALEURS MÉTIER
    |--------------------------------------------------------------------------
    */

    .audit-values {
        display: grid;

        grid-template-columns:
            repeat(2,minmax(0,1fr));

        gap: 10px;
    }

    .audit-value-item {
        min-width: 0;

        padding: 12px;

        border:
            1px solid
            #eef2f7;

        border-radius: 12px;

        background:
            #fafcff;
    }

    .audit-value-item.old {
        border-left:
            3px solid
            #94a3b8;
    }

    .audit-value-item.new {
        border-left:
            3px solid
            var(--ad-green);
    }

    .audit-value-label {
        display: flex;
        align-items: center;

        gap: 5px;

        color: #94a3b8;

        font-size: .45rem;
        font-weight: 850;

        text-transform: uppercase;
    }

    .audit-value-label i {
        color: var(--ad-blue);
    }

    .audit-value-content {
        display: block;

        margin-top: 6px;

        color: var(--ad-dark);

        font-size: .59rem;
        font-weight: 850;

        line-height: 1.45;

        overflow-wrap: anywhere;
    }


    /*
    |--------------------------------------------------------------------------
    | EMPTY
    |--------------------------------------------------------------------------
    */

    .audit-empty-value {
        display: flex;
        align-items: center;

        gap: 8px;

        padding: 10px;

        color: var(--ad-muted);

        font-size: .53rem;
        font-style: italic;
    }

    .audit-empty-value i {
        color: #94a3b8;
    }


    /*
    |--------------------------------------------------------------------------
    | CLIENT
    |--------------------------------------------------------------------------
    */

    .audit-client {
        display: flex;
        align-items: flex-start;

        gap: 10px;
    }

    .audit-client-icon {
        width: 34px;
        height: 34px;

        display: grid;
        place-items: center;

        flex: 0 0 34px;

        border-radius: 10px;

        color: var(--ad-blue);

        background: var(--ad-blue-soft);
    }

    .audit-client-text {
        color: #475569;

        font-size: .51rem;

        line-height: 1.65;

        overflow-wrap: anywhere;
    }


    /*
    |--------------------------------------------------------------------------
    | NOTE AUDIT
    |--------------------------------------------------------------------------
    */

    .audit-note {
        display: flex;
        align-items: flex-start;

        gap: 9px;

        margin-top: 15px;

        padding: 12px;

        border:
            1px solid
            #bfdbfe;

        border-radius: 12px;

        color: #1e40af;

        background: #eff6ff;

        font-size: .49rem;

        line-height: 1.6;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 750px) {

        .audit-detail-grid,
        .audit-info-grid,
        .audit-values {
            grid-template-columns: 1fr;
        }

        .audit-card.full {
            grid-column: auto;
        }

        .audit-event-hero {
            align-items: flex-start;
        }

    }
</style>


<div class="audit-detail-v2">

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <header class="audit-detail-header">

        <div>

            <h1>
                Détail de l'activité
            </h1>

            <p>
                Consultation de l'événement
                d'audit #{{ $auditLog->id }}
            </p>

        </div>


        <a
            href="{{ route('audit.index') }}"
            class="audit-back"
        >
            <i class="bi bi-arrow-left"></i>

            Retour au journal
        </a>

    </header>


    {{-- =========================================================
         RÉSUMÉ ÉVÉNEMENT
    ========================================================== --}}

    <section class="audit-event-hero">

        <div class="audit-event-main">

            <div class="audit-event-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <div>

                <strong>
                    {{ $actionLabel }}
                </strong>

                <span>
                    {{ $entityLabel }}

                    @if($auditLog->entity_id)
                        · référence #{{ $auditLog->entity_id }}
                    @endif
                </span>

            </div>

        </div>


        <div class="audit-event-reference">

            <i class="bi bi-clock-history me-1"></i>

            {{
                $auditLog->created_at
                    ?->format(
                        'd/m/Y à H:i:s'
                    )
                ?? 'Date inconnue'
            }}

        </div>

    </section>


    <div class="audit-detail-grid">

        {{-- =====================================================
             ACTION
        ====================================================== --}}

        <section class="audit-card">

            <header class="audit-card-header">

                <i class="bi bi-lightning-charge-fill"></i>

                <strong>
                    Événement
                </strong>

            </header>


            <div class="audit-card-body">

                <div class="audit-info-grid">

                    <div class="audit-info-item">

                        <span>
                            Action réalisée
                        </span>

                        <strong>
                            {{ $actionLabel }}
                        </strong>

                    </div>


                    <div class="audit-info-item">

                        <span>
                            Date et heure
                        </span>

                        <strong>
                            {{
                                $auditLog->created_at
                                    ?->format(
                                        'd/m/Y à H:i:s'
                                    )
                                ?? '—'
                            }}
                        </strong>

                    </div>


                    <div class="audit-info-item">

                        <span>
                            Ressource concernée
                        </span>

                        <strong>
                            {{ $entityLabel }}
                        </strong>

                    </div>


                    <div class="audit-info-item">

                        <span>
                            Référence
                        </span>

                        <strong>
                            {{
                                $auditLog->entity_id
                                    ? '#' . $auditLog->entity_id
                                    : '—'
                            }}
                        </strong>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             AUTEUR
        ====================================================== --}}

        <section class="audit-card">

            <header class="audit-card-header">

                <i class="bi bi-person-check-fill"></i>

                <strong>
                    Auteur & contexte
                </strong>

            </header>


            <div class="audit-card-body">

                <div class="audit-info-grid">

                    <div class="audit-info-item">

                        <span>
                            Utilisateur
                        </span>

                        <strong>
                            {{
                                $auditLog->user?->name
                                ?? 'Système'
                            }}
                        </strong>

                    </div>


                    <div class="audit-info-item">

                        <span>
                            E-mail
                        </span>

                        <strong>
                            {{
                                $auditLog->user?->email
                                ?? '—'
                            }}
                        </strong>

                    </div>


                    <div class="audit-info-item">

                        <span>
                            Adresse IP
                        </span>

                        <strong>
                            {{
                                $auditLog->ip_address
                                ?? '—'
                            }}
                        </strong>

                    </div>


                    <div class="audit-info-item">

                        <span>
                            Rôle
                        </span>

                        <strong>
                            {{ $roleLabel }}
                        </strong>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             ANCIENNES VALEURS
        ====================================================== --}}

        <section class="audit-card full">

            <header class="audit-card-header">

                <i class="bi bi-arrow-counterclockwise"></i>

                <strong>
                    Situation avant l'action
                </strong>

            </header>


            <div class="audit-card-body">

                @if(count($oldValuesDisplay))

                    <div class="audit-values">

                        @foreach($oldValuesDisplay as $item)

                            <div class="audit-value-item old">

                                <span class="audit-value-label">

                                    <i class="bi bi-dash-circle"></i>

                                    {{ $item['libelle'] }}

                                </span>

                                <strong class="audit-value-content">
                                    {{ $item['valeur'] }}
                                </strong>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="audit-empty-value">

                        <i class="bi bi-info-circle"></i>

                        <span>
                            Aucune situation précédente :
                            cette action correspond probablement
                            à une création.
                        </span>

                    </div>

                @endif

            </div>

        </section>


        {{-- =====================================================
             NOUVELLES VALEURS
        ====================================================== --}}

        <section class="audit-card full">

            <header class="audit-card-header">

                <i class="bi bi-check-circle-fill"></i>

                <strong>
                    Situation après l'action
                </strong>

            </header>


            <div class="audit-card-body">

                @if(count($newValuesDisplay))

                    <div class="audit-values">

                        @foreach($newValuesDisplay as $item)

                            <div class="audit-value-item new">

                                <span class="audit-value-label">

                                    <i class="bi bi-check2"></i>

                                    {{ $item['libelle'] }}

                                </span>

                                <strong class="audit-value-content">
                                    {{ $item['valeur'] }}
                                </strong>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="audit-empty-value">

                        <i class="bi bi-info-circle"></i>

                        <span>
                            Aucune nouvelle valeur enregistrée.
                        </span>

                    </div>

                @endif

            </div>

        </section>


        {{-- =====================================================
             CLIENT
        ====================================================== --}}

        <section class="audit-card full">

            <header class="audit-card-header">

                <i class="bi bi-laptop"></i>

                <strong>
                    Informations techniques de connexion
                </strong>

            </header>


            <div class="audit-card-body">

                @if($auditLog->user_agent)

                    <div class="audit-client">

                        <div class="audit-client-icon">
                            <i class="bi bi-browser-chrome"></i>
                        </div>

                        <div class="audit-client-text">
                            {{ $auditLog->user_agent }}
                        </div>

                    </div>

                @else

                    <div class="audit-empty-value">

                        <i class="bi bi-info-circle"></i>

                        <span>
                            Informations du navigateur
                            non disponibles.
                        </span>

                    </div>

                @endif

            </div>

        </section>

    </div>


    <div class="audit-note">

        <i class="bi bi-shield-lock-fill"></i>

        <span>
            Le journal d'activité conserve les valeurs
            techniques originales pour assurer la traçabilité.
            Cette page présente uniquement une version
            lisible destinée aux administrateurs.
        </span>

    </div>

</div>

@endsection