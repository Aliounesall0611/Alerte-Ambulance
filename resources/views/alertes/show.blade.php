{{-- resources/views/alertes/show.blade.php --}}

@extends('layouts.app')

@section(
    'title',
    'Suivi de l\'alerte '
    . ($alerte->reference ?? '#' . $alerte->id)
)

@php
    /*
    |--------------------------------------------------------------------------
    | CONTEXTE V2
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $isEtudiant = $user->isEtudiant();
    $isAmbulancier = $user->isAmbulancier();
    $isAdmin = $user->isAdmin();


    /*
     * Le contrôleur charge déjà les interventions
     * de la plus récente à la plus ancienne.
     */
    $interventions =
        $alerte->interventions
        ?? collect();


    /*
     * Intervention active.
     */
    $interventionActive =
        $interventions->first(
            function ($item) {
                return $item->estActive();
            }
        );


    /*
     * À défaut d'une intervention active,
     * conserver la dernière intervention connue
     * pour le suivi historique.
     */
    $intervention =
        $interventionActive
        ?: $interventions->first();


    $ambulance =
        $intervention?->ambulance;

    $ambulancier =
        $intervention?->ambulancier;


    /*
    |--------------------------------------------------------------------------
    | STATUT DE L'ALERTE
    |--------------------------------------------------------------------------
    */

    $statutAlerte =
        $alerte->statut_v2
        ?? $alerte->statut;


    $alerteAnnulee =
        $statutAlerte === 'annulee';


    $alerteCloturee =
        $statutAlerte === 'cloturee';


    $alerteFinale =
        in_array(
            $statutAlerte,
            [
                'cloturee',
                'annulee',
            ],
            true
        );


    /*
     * Libellé de secours lorsque l'accesseur
     * statut_v2_label n'est pas disponible
     * ou retourne une valeur vide.
     */
    $statutAlerteLabel =
        $alerte->statut_v2_label
        ?? match ($statutAlerte) {
            'soumise' =>
                'Soumise',

            'validee' =>
                'Validée',

            'en_dispatch' =>
                'Recherche des secours',

            'en_attente_ressource' =>
                'En attente d’une ressource',

            'affectee' =>
                'Équipe affectée',

            'en_intervention' =>
                'Intervention en cours',

            'cloturee' =>
                'Clôturée',

            'annulee' =>
                'Annulée',

            default =>
                ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        (string) $statutAlerte
                    )
                ),
        };


    /*
    |--------------------------------------------------------------------------
    | NIVEAU D'URGENCE
    |--------------------------------------------------------------------------
    */

    $niveauUrgence =
        $alerte->niveau_evalue
        ?: $alerte->niveau_signale
        ?: $alerte->niveau_urgence
        ?: 'normale';


    /*
    |--------------------------------------------------------------------------
    | DROIT DE PILOTAGE INTERVENTION
    |--------------------------------------------------------------------------
    */

    $peutPiloterIntervention =
        $isAmbulancier
        &&
        $interventionActive
        &&
        $interventionActive->ambulancier_user_id
            ===
            $user->id;


    /*
    |--------------------------------------------------------------------------
    | WORKFLOW INTERVENTION
    |--------------------------------------------------------------------------
    */

    $statutIntervention =
        $intervention?->statut;


    $workflowSteps = [
        'affectee' => 1,
        'acceptee' => 2,
        'en_route' => 3,
        'sur_place' => 4,
        'prise_en_charge' => 5,
        'en_transport' => 6,
        'terminee' => 7,
    ];


    $currentWorkflowStep =
        $workflowSteps[
            $statutIntervention
        ]
        ?? 0;


    /*
     * Une intervention refusée ou annulée
     * n'est pas présentée comme ayant progressé.
     */
    if (
        $intervention
        &&
        in_array(
            $intervention->statut,
            [
                'refusee',
                'annulee',
            ],
            true
        )
    ) {
        $currentWorkflowStep = 0;
    }
@endphp


@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>


<style>
    /*
    |--------------------------------------------------------------------------
    | DESIGN SYSTEM
    |--------------------------------------------------------------------------
    */

    :root {
        --v2-red: #dc2626;
        --v2-red-dark: #991b1b;
        --v2-red-soft: #fef2f2;

        --v2-blue: #2563eb;
        --v2-blue-dark: #1d4ed8;
        --v2-blue-soft: #eff6ff;

        --v2-green: #059669;
        --v2-green-soft: #ecfdf5;

        --v2-orange: #d97706;
        --v2-orange-soft: #fffbeb;

        --v2-purple: #7c3aed;
        --v2-purple-soft: #f5f3ff;

        --v2-dark: #0f172a;
        --v2-text: #334155;
        --v2-muted: #64748b;

        --v2-surface: #ffffff;
        --v2-bg: #f8fafc;
        --v2-border: #e2e8f0;

        --v2-radius-xl: 28px;
        --v2-radius-lg: 20px;
        --v2-radius-md: 14px;

        --v2-shadow:
            0 18px 55px rgba(15, 23, 42, .08);

        --v2-shadow-sm:
            0 8px 28px rgba(15, 23, 42, .06);

        --v2-transition:
            all .28s cubic-bezier(.4, 0, .2, 1);
    }


    body {
        background:
            radial-gradient(
                circle at 0 0,
                rgba(220, 38, 38, .06),
                transparent 28%
            ),
            radial-gradient(
                circle at 100% 0,
                rgba(37, 99, 235, .06),
                transparent 28%
            ),
            var(--v2-bg);
    }


    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .tracking-page {
        max-width: 1320px;
        margin: 0 auto;
        padding-bottom: 42px;

        animation:
            pageEnter .55s ease both;
    }

    @keyframes pageEnter {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .tracking-hero {
        position: relative;
        overflow: hidden;

        border-radius:
            var(--v2-radius-xl);

        padding:
            clamp(24px, 5vw, 46px);

        margin-bottom: 24px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 48%,
                #334155 100%
            );

        box-shadow:
            0 24px 70px
            rgba(15, 23, 42, .20);
    }

    .tracking-hero::before {
        content: '';

        position: absolute;

        width: 380px;
        height: 380px;

        right: -150px;
        top: -200px;

        border-radius: 50%;

        background:
            rgba(220, 38, 38, .25);
    }

    .tracking-hero::after {
        content: '';

        position: absolute;

        width: 250px;
        height: 250px;

        right: 12%;
        bottom: -190px;

        border-radius: 50%;

        background:
            rgba(37, 99, 235, .20);
    }

    .hero-inner {
        position: relative;
        z-index: 2;
    }

    .reference-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 7px 13px;
        margin-bottom: 14px;

        border:
            1px solid
            rgba(255, 255, 255, .15);

        border-radius: 999px;

        background:
            rgba(255, 255, 255, .10);

        backdrop-filter:
            blur(12px);

        font-weight: 800;
        font-size: .74rem;

        letter-spacing: .06em;
    }

    .hero-title {
        margin-bottom: 8px;

        font-size:
            clamp(1.6rem, 4vw, 2.65rem);

        font-weight: 900;

        letter-spacing: -.04em;
    }

    .hero-subtitle {
        margin: 0;

        max-width: 680px;

        color:
            rgba(255, 255, 255, .72);

        font-size: .95rem;
    }

    .hero-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 9px 14px;

        border-radius: 999px;

        border:
            1px solid
            rgba(255, 255, 255, .16);

        background:
            rgba(255, 255, 255, .10);

        color: white;

        text-decoration: none;
        font-weight: 750;
        font-size: .82rem;

        transition:
            var(--v2-transition);
    }

    .hero-back:hover {
        color: white;

        transform:
            translateY(-2px);

        background:
            rgba(255, 255, 255, .17);
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    .hero-status-row {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;

        margin-top: 22px;
    }

    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;

        padding: 8px 13px;

        border-radius: 999px;

        font-size: .75rem;
        font-weight: 850;
    }

    .status-chip-light {
        color: white;

        background:
            rgba(255, 255, 255, .12);

        border:
            1px solid
            rgba(255, 255, 255, .13);
    }

    .status-chip-critical {
        color: white;

        background:
            rgba(220, 38, 38, .82);
    }

    .status-chip-high {
        color: white;

        background:
            rgba(217, 119, 6, .85);
    }

    .status-chip-normal {
        color: white;

        background:
            rgba(5, 150, 105, .78);
    }

    .live-dot {
        width: 8px;
        height: 8px;

        display: inline-block;

        border-radius: 50%;

        background: currentColor;

        animation:
            livePulse 1.5s infinite;
    }

    @keyframes livePulse {
        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: .4;
            transform: scale(.72);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    .v2-card {
        overflow: hidden;

        border:
            1px solid
            rgba(226, 232, 240, .9);

        border-radius:
            var(--v2-radius-lg);

        background:
            var(--v2-surface);

        box-shadow:
            var(--v2-shadow-sm);

        transition:
            var(--v2-transition);
    }

    .v2-card:hover {
        box-shadow:
            var(--v2-shadow);
    }

    .v2-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;

        padding: 18px 20px;

        border-bottom:
            1px solid
            var(--v2-border);
    }

    .v2-card-title {
        display: flex;
        align-items: center;
        gap: 9px;

        color:
            var(--v2-dark);

        font-size: .94rem;
        font-weight: 900;
    }

    .v2-card-body {
        padding: 22px;
    }


    /*
    |--------------------------------------------------------------------------
    | MAIN STATUS
    |--------------------------------------------------------------------------
    */

    .primary-state-card {
        position: relative;
        overflow: hidden;

        padding: 25px;
        margin-bottom: 20px;

        border-radius: 20px;

        background:
            linear-gradient(
                135deg,
                #eff6ff,
                #ffffff
            );

        border: 1px solid #dbeafe;
    }

    .primary-state-card.cancelled {
        background:
            linear-gradient(
                135deg,
                #fef2f2,
                #ffffff
            );

        border-color: #fecaca;
    }

    .primary-state-card::after {
        content: '';

        position: absolute;

        width: 180px;
        height: 180px;

        right: -80px;
        top: -80px;

        border-radius: 50%;

        background:
            rgba(37, 99, 235, .06);
    }

    .primary-state-card.cancelled::after {
        background:
            rgba(220, 38, 38, .06);
    }

    .state-icon {
        width: 54px;
        height: 54px;

        display: grid;
        place-items: center;

        border-radius: 16px;

        margin-bottom: 15px;

        background:
            var(--v2-blue);

        color: white;

        font-size: 1.3rem;

        box-shadow:
            0 10px 30px
            rgba(37, 99, 235, .22);
    }

    .primary-state-card.cancelled
    .state-icon {
        background:
            var(--v2-red);

        box-shadow:
            0 10px 30px
            rgba(220, 38, 38, .20);
    }

    .state-title {
        position: relative;
        z-index: 2;

        color:
            var(--v2-dark);

        font-size: 1.2rem;
        font-weight: 900;

        margin-bottom: 5px;
    }

    .state-description {
        position: relative;
        z-index: 2;

        margin: 0;

        color:
            var(--v2-muted);

        font-size: .86rem;

        line-height: 1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | KPI
    |--------------------------------------------------------------------------
    */

    .metric-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 12px;

        margin-bottom: 22px;
    }

    .metric {
        padding: 15px;

        border:
            1px solid
            var(--v2-border);

        border-radius: 15px;

        background:
            var(--v2-bg);
    }

    .metric-label {
        display: block;

        margin-bottom: 5px;

        color:
            var(--v2-muted);

        font-size: .68rem;
        font-weight: 850;

        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .metric-value {
        display: block;

        color:
            var(--v2-dark);

        font-weight: 900;
        font-size: .96rem;
    }


    /*
    |--------------------------------------------------------------------------
    | WORKFLOW
    |--------------------------------------------------------------------------
    */

    .workflow {
        position: relative;

        margin-top: 6px;
    }

    .workflow-step {
        position: relative;

        display: flex;
        gap: 14px;

        min-height: 72px;
    }

    .workflow-step:not(:last-child)::before {
        content: '';

        position: absolute;

        left: 18px;
        top: 38px;
        bottom: 0;

        width: 2px;

        background:
            var(--v2-border);
    }

    .workflow-step.done:not(:last-child)::before {
        background:
            var(--v2-green);
    }

    .workflow-step.current:not(:last-child)::before {
        background:
            linear-gradient(
                var(--v2-blue),
                var(--v2-border)
            );
    }

    .workflow-marker {
        position: relative;
        z-index: 2;

        flex: 0 0 38px;

        width: 38px;
        height: 38px;

        display: grid;
        place-items: center;

        border-radius: 50%;

        color:
            #94a3b8;

        background:
            #f1f5f9;

        border:
            3px solid white;

        box-shadow:
            0 0 0 1px
            var(--v2-border);
    }

    .workflow-step.done
    .workflow-marker {
        color: white;

        background:
            var(--v2-green);

        box-shadow:
            0 0 0 1px
            rgba(5, 150, 105, .20);
    }

    .workflow-step.current
    .workflow-marker {
        color: white;

        background:
            var(--v2-blue);

        box-shadow:
            0 0 0 6px
            rgba(37, 99, 235, .08);

        animation:
            currentPulse 1.8s infinite;
    }

    @keyframes currentPulse {
        0%,
        100% {
            box-shadow:
                0 0 0 5px
                rgba(37, 99, 235, .07);
        }

        50% {
            box-shadow:
                0 0 0 10px
                rgba(37, 99, 235, .02);
        }
    }

    .workflow-copy {
        padding-top: 3px;
    }

    .workflow-copy strong {
        display: block;

        color:
            var(--v2-dark);

        font-size: .85rem;
    }

    .workflow-copy span {
        display: block;

        margin-top: 3px;

        color:
            var(--v2-muted);

        font-size: .75rem;
    }


    /*
    |--------------------------------------------------------------------------
    | AMBULANCE
    |--------------------------------------------------------------------------
    */

    .ambulance-hero {
        padding: 20px;

        border-radius: 18px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #1d4ed8,
                #2563eb
            );

        position: relative;
        overflow: hidden;
    }

    .ambulance-hero::after {
        content: '';

        position: absolute;

        width: 160px;
        height: 160px;

        right: -65px;
        top: -75px;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, .10);
    }

    .ambulance-icon {
        width: 50px;
        height: 50px;

        display: grid;
        place-items: center;

        border-radius: 15px;

        margin-bottom: 14px;

        color:
            #1d4ed8;

        background: white;

        font-size: 1.35rem;
    }

    .ambulance-reference {
        font-size: 1.1rem;
        font-weight: 900;
    }

    .ambulance-model {
        color:
            rgba(255, 255, 255, .72);

        font-size: .78rem;
    }

    .driver-row {
        display: flex;
        align-items: center;
        gap: 12px;

        padding-top: 17px;
        margin-top: 17px;

        border-top:
            1px solid
            rgba(255, 255, 255, .15);
    }

    .driver-avatar {
        width: 42px;
        height: 42px;

        flex: 0 0 42px;

        display: grid;
        place-items: center;

        border-radius: 50%;

        color:
            #1d4ed8;

        background:
            rgba(255, 255, 255, .92);

        font-weight: 900;
    }

    .driver-row strong {
        display: block;

        font-size: .84rem;
    }

    .driver-row small {
        color:
            rgba(255, 255, 255, .65);
    }


    /*
    |--------------------------------------------------------------------------
    | NO AMBULANCE
    |--------------------------------------------------------------------------
    */

    .resource-search {
        text-align: center;

        padding:
            30px 20px;
    }

    .resource-radar {
        position: relative;

        width: 100px;
        height: 100px;

        margin:
            0 auto 18px;
    }

    .resource-radar::before,
    .resource-radar::after {
        content: '';

        position: absolute;
        inset: 0;

        border-radius: 50%;

        border:
            2px solid
            rgba(37, 99, 235, .22);

        animation:
            radar 1.8s infinite;
    }

    .resource-radar::after {
        animation-delay: .9s;
    }

    @keyframes radar {
        0% {
            opacity: 1;
            transform: scale(.3);
        }

        100% {
            opacity: 0;
            transform: scale(1);
        }
    }

    .radar-center {
        position: absolute;

        left: 50%;
        top: 50%;

        width: 48px;
        height: 48px;

        transform:
            translate(-50%, -50%);

        display: grid;
        place-items: center;

        border-radius: 50%;

        background:
            var(--v2-blue);

        color: white;
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMATION
    |--------------------------------------------------------------------------
    */

    .info-grid {
        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 13px;
    }

    .info-box {
        padding: 15px;

        border:
            1px solid
            var(--v2-border);

        border-radius: 15px;

        background:
            var(--v2-bg);
    }

    .info-box.full {
        grid-column:
            1 / -1;
    }

    .info-label {
        display: flex;
        align-items: center;
        gap: 6px;

        margin-bottom: 7px;

        color:
            var(--v2-muted);

        font-size: .7rem;
        font-weight: 850;

        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .info-value {
        color:
            var(--v2-dark);

        font-size: .86rem;
        font-weight: 700;

        line-height: 1.5;

        word-break:
            break-word;
    }


    /*
    |--------------------------------------------------------------------------
    | MAP
    |--------------------------------------------------------------------------
    */

    #tracking-map {
        width: 100%;
        height: 430px;
    }

    .map-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;

        padding: 13px 17px;

        border-top:
            1px solid
            var(--v2-border);

        color:
            var(--v2-muted);

        background:
            var(--v2-bg);

        font-size: .72rem;
    }

    .map-dot {
        width: 9px;
        height: 9px;

        display: inline-block;

        margin-right: 5px;

        border-radius: 50%;
    }


    /*
    |--------------------------------------------------------------------------
    | ACTION PANEL
    |--------------------------------------------------------------------------
    */

    .action-panel {
        position: sticky;
        bottom: 16px;

        z-index: 500;

        margin-top: 22px;

        padding: 14px;

        border:
            1px solid
            rgba(226, 232, 240, .92);

        border-radius: 20px;

        background:
            rgba(255, 255, 255, .94);

        backdrop-filter:
            blur(18px);

        box-shadow:
            0 20px 55px
            rgba(15, 23, 42, .13);
    }

    .action-panel-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .action-description strong {
        display: block;

        color:
            var(--v2-dark);

        font-size: .85rem;
    }

    .action-description span {
        color:
            var(--v2-muted);

        font-size: .74rem;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }


    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    .v2-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        border: 0;

        border-radius: 13px;

        padding: 11px 16px;

        font-weight: 850;
        font-size: .82rem;

        text-decoration: none;

        transition:
            var(--v2-transition);
    }

    .v2-btn:hover {
        transform:
            translateY(-2px);
    }

    .v2-btn:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none;
    }

    .v2-btn-primary {
        color: white;

        background:
            var(--v2-blue);

        box-shadow:
            0 8px 22px
            rgba(37, 99, 235, .18);
    }

    .v2-btn-primary:hover {
        color: white;
    }

    .v2-btn-success {
        color: white;

        background:
            var(--v2-green);

        box-shadow:
            0 8px 22px
            rgba(5, 150, 105, .18);
    }

    .v2-btn-success:hover {
        color: white;
    }

    .v2-btn-danger {
        color: white;

        background:
            var(--v2-red);

        box-shadow:
            0 8px 22px
            rgba(220, 38, 38, .18);
    }

    .v2-btn-danger:hover {
        color: white;
    }

    .v2-btn-warning {
        color: white;

        background:
            var(--v2-orange);
    }

    .v2-btn-warning:hover {
        color: white;
    }

    .v2-btn-light {
        color:
            var(--v2-text);

        background:
            #f1f5f9;
    }

    .v2-btn-light:hover {
        color:
            var(--v2-dark);
    }


    /*
    |--------------------------------------------------------------------------
    | HISTORY
    |--------------------------------------------------------------------------
    */

    .history-entry {
        display: flex;
        gap: 11px;

        padding: 10px 0;

        border-bottom:
            1px solid #f1f5f9;
    }

    .history-entry:last-child {
        border-bottom: 0;
    }

    .history-icon {
        width: 32px;
        height: 32px;

        flex: 0 0 32px;

        display: grid;
        place-items: center;

        border-radius: 10px;

        background:
            #f1f5f9;

        color:
            var(--v2-muted);
    }

    .history-entry strong {
        display: block;

        color:
            var(--v2-dark);

        font-size: .78rem;
    }

    .history-entry span {
        display: block;

        margin-top: 2px;

        color:
            var(--v2-muted);

        font-size: .7rem;
    }


    /*
    |--------------------------------------------------------------------------
    | MODALS
    |--------------------------------------------------------------------------
    */

    .modal-content.v2-modal {
        overflow: hidden;

        border: 0;

        border-radius: 25px;

        box-shadow:
            0 35px 100px
            rgba(15, 23, 42, .27);

        animation:
            modalEnter .3s
            cubic-bezier(.2, .8, .2, 1);
    }

    @keyframes modalEnter {
        from {
            opacity: 0;

            transform:
                scale(.94)
                translateY(16px);
        }

        to {
            opacity: 1;

            transform:
                scale(1)
                translateY(0);
        }
    }

    .modal-action-icon {
        width: 68px;
        height: 68px;

        display: grid;
        place-items: center;

        margin:
            0 auto 17px;

        border-radius: 21px;

        font-size: 1.65rem;
    }

    .modal-action-icon.red {
        color:
            var(--v2-red);

        background:
            var(--v2-red-soft);
    }

    .modal-action-icon.blue {
        color:
            var(--v2-blue);

        background:
            var(--v2-blue-soft);
    }

    .modal-action-icon.green {
        color:
            var(--v2-green);

        background:
            var(--v2-green-soft);
    }

    .modal-v2-input {
        width: 100%;

        padding: 12px 14px;

        border:
            1.5px solid
            var(--v2-border);

        border-radius: 13px;

        outline: 0;

        transition:
            var(--v2-transition);
    }

    .modal-v2-input:focus {
        border-color:
            var(--v2-blue);

        box-shadow:
            0 0 0 4px
            rgba(37, 99, 235, .08);
    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 991.98px) {
        .metric-grid {
            grid-template-columns:
                repeat(2, 1fr);
        }

        #tracking-map {
            height: 350px;
        }

        .action-panel {
            position: static;
        }
    }

    @media (max-width: 767.98px) {
        .tracking-hero {
            border-radius: 20px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .info-box.full {
            grid-column: auto;
        }

        .metric-grid {
            grid-template-columns:
                1fr 1fr;
        }

        .action-panel-inner {
            flex-direction: column;

            align-items: stretch;
        }

        .action-buttons {
            display: grid;

            grid-template-columns: 1fr;
        }

        .action-buttons .v2-btn {
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .metric-grid {
            grid-template-columns: 1fr;
        }

        #tracking-map {
            height: 295px;
        }

        .v2-card-body {
            padding: 18px;
        }

        .workflow-step {
            min-height: 68px;
        }
    }
</style>


<div class="tracking-page">

    {{-- ========================================================= --}}
    {{-- HERO --}}
    {{-- ========================================================= --}}

    <section class="tracking-hero">

        <div class="hero-inner">

            <div
                class="
                    d-flex
                    justify-content-between
                    align-items-start
                    gap-3
                    flex-wrap
                "
            >

                <div>

                    <div class="reference-badge">

                        <i class="bi bi-shield-check"></i>

                        {{
                            $alerte->reference
                            ?? 'ALERTE #' . $alerte->id
                        }}

                    </div>


                    <h1 class="hero-title">

                        @if($alerteAnnulee)

                            Alerte annulée

                        @elseif($alerteCloturee)

                            Intervention terminée

                        @elseif($intervention)

                            Suivi de votre intervention

                        @else

                            Recherche des secours

                        @endif

                    </h1>


                    <p class="hero-subtitle">

                        @if($alerteAnnulee)

                            Cette demande de secours a été annulée.
                            Aucune nouvelle mobilisation ne sera
                            effectuée pour cette alerte.

                        @elseif($alerteCloturee)

                            Cette alerte est clôturée.
                            Vous pouvez consulter les détails
                            et l'historique de l'intervention.

                        @elseif($intervention)

                            Suivez l'évolution de la prise en charge,
                            l'équipe affectée et les différentes étapes
                            de l'intervention.

                        @else

                            Votre alerte est enregistrée.
                            Le système recherche actuellement
                            une ressource disponible.

                        @endif

                    </p>

                </div>


                <a
                    href="{{ route('alertes.index') }}"
                    class="hero-back"
                >
                    <i class="bi bi-arrow-left"></i>

                    Mes alertes
                </a>

            </div>


            <div class="hero-status-row">

                <span class="status-chip status-chip-light">

                    @if(!$alerteFinale)
                        <span class="live-dot"></span>
                    @endif

                    {{ $statutAlerteLabel }}

                </span>


                <span
                    class="
                        status-chip

                        @if($niveauUrgence === 'critique')
                            status-chip-critical
                        @elseif($niveauUrgence === 'elevee')
                            status-chip-high
                        @else
                            status-chip-normal
                        @endif
                    "
                >

                    <i class="bi bi-heart-pulse-fill"></i>

                    @if($niveauUrgence === 'critique')
                        Urgence critique
                    @elseif($niveauUrgence === 'elevee')
                        Urgence élevée
                    @else
                        Urgence normale
                    @endif

                </span>


                <span class="status-chip status-chip-light">

                    <i class="bi bi-clock"></i>

                    {{
                        $alerte->date_heure
                            ?->format('d/m/Y H:i')
                        ?? '—'
                    }}

                </span>

            </div>

        </div>

    </section>


    <div class="row g-4">

        {{-- ===================================================== --}}
        {{-- COLONNE PRINCIPALE --}}
        {{-- ===================================================== --}}

        <div class="col-xl-8">

            {{-- ================================================= --}}
            {{-- ÉTAT COURANT --}}
            {{-- ================================================= --}}

            <div class="v2-card mb-4">

                <div class="v2-card-body">

                    <div
                        class="
                            primary-state-card
                            @if($alerteAnnulee)
                                cancelled
                            @endif
                        "
                    >

                        <div class="state-icon">

                            @if($alerteAnnulee)

                                <i class="bi bi-x-circle-fill"></i>

                            @else

                                @switch($statutIntervention)

                                    @case('affectee')
                                        <i class="bi bi-bell-fill"></i>
                                        @break

                                    @case('acceptee')
                                        <i class="bi bi-check2-circle"></i>
                                        @break

                                    @case('en_route')
                                        <i class="bi bi-truck-front-fill"></i>
                                        @break

                                    @case('sur_place')
                                        <i class="bi bi-geo-fill"></i>
                                        @break

                                    @case('prise_en_charge')
                                        <i class="bi bi-person-heart"></i>
                                        @break

                                    @case('en_transport')
                                        <i class="bi bi-hospital-fill"></i>
                                        @break

                                    @case('terminee')
                                        <i class="bi bi-check-circle-fill"></i>
                                        @break

                                    @case('annulee')
                                        <i class="bi bi-x-circle-fill"></i>
                                        @break

                                    @case('refusee')
                                        <i class="bi bi-arrow-repeat"></i>
                                        @break

                                    @default
                                        <i class="bi bi-radar"></i>

                                @endswitch

                            @endif

                        </div>


                        <div class="state-title">

                            @if($alerteAnnulee)

                                Alerte annulée

                            @elseif(!$intervention)

                                Recherche d'une ambulance

                            @else

                                {{
                                    $intervention->statut_label
                                    ?? ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $intervention->statut
                                        )
                                    )
                                }}

                            @endif

                        </div>


                        <p class="state-description">

                            @if($alerteAnnulee)

                                Cette alerte a été annulée.
                                Les secours ne sont plus recherchés
                                pour cette demande.

                            @else

                                @switch($statutIntervention)

                                    @case('affectee')

                                        Une ambulance et un ambulancier
                                        ont été sélectionnés.
                                        L'équipe doit maintenant confirmer
                                        l'intervention.

                                        @break


                                    @case('acceptee')

                                        L'ambulancier a accepté
                                        l'intervention.
                                        Le départ est en préparation.

                                        @break


                                    @case('en_route')

                                        L'ambulance est actuellement
                                        en route vers le lieu de l'urgence.

                                        @break


                                    @case('sur_place')

                                        L'équipe de secours est arrivée
                                        sur place.

                                        @break


                                    @case('prise_en_charge')

                                        La victime est actuellement
                                        prise en charge par l'équipe.

                                        @break


                                    @case('en_transport')

                                        La victime est actuellement
                                        transportée.

                                        @break


                                    @case('terminee')

                                        L'intervention est terminée.

                                        @break


                                    @case('refusee')

                                        Cette affectation a été refusée.
                                        Une autre ressource peut être
                                        recherchée automatiquement.

                                        @break


                                    @case('annulee')

                                        Cette intervention a été annulée.

                                        @break


                                    @default

                                        Votre alerte est enregistrée.
                                        Recherche automatique
                                        d'une ressource disponible.

                                @endswitch

                            @endif

                        </p>

                    </div>


                    {{-- ========================================= --}}
                    {{-- MÉTRIQUES --}}
                    {{-- ========================================= --}}

                    @if(!$alerteAnnulee || $intervention)

                        <div class="metric-grid">

                            <div class="metric">

                                <span class="metric-label">
                                    Distance estimée
                                </span>

                                <span class="metric-value">

                                    @if(
                                        $intervention?->distance_estimee_km
                                        !== null
                                    )

                                        {{
                                            number_format(
                                                (float)
                                                $intervention
                                                    ->distance_estimee_km,
                                                2,
                                                ',',
                                                ' '
                                            )
                                        }} km

                                    @else

                                        —

                                    @endif

                                </span>

                            </div>


                            <div class="metric">

                                <span class="metric-label">
                                    Durée estimée
                                </span>

                                <span class="metric-value">

                                    @if(
                                        $intervention?->duree_estimee_min
                                        !== null
                                    )

                                        {{
                                            number_format(
                                                (float)
                                                $intervention
                                                    ->duree_estimee_min,
                                                0,
                                                ',',
                                                ' '
                                            )
                                        }} min

                                    @else

                                        —

                                    @endif

                                </span>

                            </div>


                            <div class="metric">

                                <span class="metric-label">
                                    Arrivée estimée
                                </span>

                                <span class="metric-value">

                                    @if($intervention?->eta_at)

                                        {{
                                            $intervention
                                                ->eta_at
                                                ->format('H:i')
                                        }}

                                    @else

                                        —

                                    @endif

                                </span>

                            </div>

                        </div>

                    @endif


                    {{-- ========================================= --}}
                    {{-- TIMELINE V2 --}}
                    {{-- ========================================= --}}

                    @if(!$alerteAnnulee || $intervention)

                        <div class="workflow">

                            {{-- Affectée --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep > 1)
                                        done
                                    @elseif($currentWorkflowStep === 1)
                                        current
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep > 1)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-bell-fill"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Ambulance affectée
                                    </strong>

                                    <span>
                                        @if($intervention?->affectee_at)

                                            {{
                                                $intervention
                                                    ->affectee_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                        @else
                                            En attente
                                        @endif
                                    </span>

                                </div>

                            </div>


                            {{-- Acceptée --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep > 2)
                                        done
                                    @elseif($currentWorkflowStep === 2)
                                        current
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep > 2)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-hand-thumbs-up-fill"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Intervention acceptée
                                    </strong>

                                    <span>
                                        @if($intervention?->acceptee_at)

                                            {{
                                                $intervention
                                                    ->acceptee_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                        @else
                                            En attente
                                        @endif
                                    </span>

                                </div>

                            </div>


                            {{-- Route --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep > 3)
                                        done
                                    @elseif($currentWorkflowStep === 3)
                                        current
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep > 3)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-truck-front-fill"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Ambulance en route
                                    </strong>

                                    <span>
                                        @if($intervention?->depart_at)

                                            {{
                                                $intervention
                                                    ->depart_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                        @else
                                            En attente
                                        @endif
                                    </span>

                                </div>

                            </div>


                            {{-- Sur place --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep > 4)
                                        done
                                    @elseif($currentWorkflowStep === 4)
                                        current
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep > 4)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-flag-fill"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Arrivée sur place
                                    </strong>

                                    <span>
                                        @if($intervention?->arrivee_at)

                                            {{
                                                $intervention
                                                    ->arrivee_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                        @else
                                            En attente
                                        @endif
                                    </span>

                                </div>

                            </div>


                            {{-- Prise en charge --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep > 5)
                                        done
                                    @elseif($currentWorkflowStep === 5)
                                        current
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep > 5)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-person-heart"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Victime prise en charge
                                    </strong>

                                    <span>
                                        @if(
                                            $intervention
                                                ?->prise_en_charge_at
                                        )

                                            {{
                                                $intervention
                                                    ->prise_en_charge_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                        @else
                                            En attente
                                        @endif
                                    </span>

                                </div>

                            </div>


                            {{-- Transport --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep > 6)
                                        done
                                    @elseif($currentWorkflowStep === 6)
                                        current
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep > 6)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-hospital-fill"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Transport
                                    </strong>

                                    <span>

                                        @if($intervention?->transport_at)

                                            {{
                                                $intervention
                                                    ->transport_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                            @if($intervention->destination)
                                                • {{ $intervention->destination }}
                                            @endif

                                        @else

                                            En attente

                                        @endif

                                    </span>

                                </div>

                            </div>


                            {{-- Terminée --}}
                            <div
                                class="
                                    workflow-step

                                    @if($currentWorkflowStep >= 7)
                                        done
                                    @endif
                                "
                            >

                                <div class="workflow-marker">

                                    @if($currentWorkflowStep >= 7)
                                        <i class="bi bi-check-lg"></i>
                                    @else
                                        <i class="bi bi-check2-circle"></i>
                                    @endif

                                </div>


                                <div class="workflow-copy">

                                    <strong>
                                        Intervention terminée
                                    </strong>

                                    <span>
                                        @if($intervention?->terminee_at)

                                            {{
                                                $intervention
                                                    ->terminee_at
                                                    ->format(
                                                        'd/m/Y H:i:s'
                                                    )
                                            }}

                                        @else
                                            En attente
                                        @endif
                                    </span>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- INFORMATIONS DE L'ALERTE --}}
            {{-- ================================================= --}}

            <div class="v2-card mb-4">

                <div class="v2-card-header">

                    <div class="v2-card-title">

                        <i class="bi bi-file-medical-fill text-danger"></i>

                        Informations de l'urgence

                    </div>

                </div>


                <div class="v2-card-body">

                    <div class="info-grid">

                        <div class="info-box">

                            <div class="info-label">

                                <i class="bi bi-person-fill"></i>

                                Victime

                            </div>

                            <div class="info-value">

                                {{ $alerte->victime_prenom }}
                                {{ $alerte->victime_nom }}

                                @if(
                                    $alerte
                                        ->victimeEtudiant
                                        ?->code_permanent
                                )

                                    <br>

                                    <small class="text-muted">
                                        {{
                                            $alerte
                                                ->victimeEtudiant
                                                ->code_permanent
                                        }}
                                    </small>

                                @endif

                            </div>

                        </div>


                        <div class="info-box">

                            <div class="info-label">

                                <i class="bi bi-telephone-fill"></i>

                                Contact

                            </div>

                            <div class="info-value">

                                {{
                                    $alerte->telephone_contact
                                    ?: 'Non renseigné'
                                }}

                            </div>

                        </div>


                        <div class="info-box">

                            <div class="info-label">

                                <i class="bi bi-heart-pulse-fill"></i>

                                Type d'urgence

                            </div>

                            <div class="info-value">

                                {{
                                    ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $alerte->type_urgence
                                            ?: 'autre'
                                        )
                                    )
                                }}

                            </div>

                        </div>


                        <div class="info-box">

                            <div class="info-label">

                                <i class="bi bi-flag-fill"></i>

                                Point de rendez-vous

                            </div>

                            <div class="info-value">

                                {{
                                    $alerte->point_rdv
                                    ?: 'Non précisé'
                                }}

                            </div>

                        </div>


                        <div class="info-box full">

                            <div class="info-label">

                                <i class="bi bi-activity"></i>

                                État signalé

                            </div>

                            <div class="info-value">

                                {{
                                    $alerte->description_etat
                                    ?: 'Non renseigné'
                                }}

                            </div>

                        </div>


                        <div class="info-box full">

                            <div class="info-label">

                                <i class="bi bi-geo-alt-fill"></i>

                                Localisation

                            </div>

                            <div class="info-value">

                                {{
                                    $alerte->localisation
                                    ?: 'Non renseignée'
                                }}

                            </div>

                        </div>


                        @if($alerte->premiers_soins)

                            <div class="info-box full">

                                <div class="info-label">

                                    <i class="bi bi-shield-plus"></i>

                                    Soins déjà effectués

                                </div>

                                <div class="info-value">

                                    {{ $alerte->premiers_soins }}

                                </div>

                            </div>

                        @endif


                        @if($alerte->notes)

                            <div class="info-box full">

                                <div class="info-label">

                                    <i class="bi bi-journal-text"></i>

                                    Notes

                                </div>

                                <div class="info-value">

                                    {{ $alerte->notes }}

                                </div>

                            </div>

                        @endif

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- CARTE --}}
            {{-- ================================================= --}}

            @if(
                $alerte->latitude
                &&
                $alerte->longitude
            )

                <div class="v2-card">

                    <div class="v2-card-header">

                        <div class="v2-card-title">

                            <i class="bi bi-map-fill text-danger"></i>

                            Suivi géographique

                        </div>

                    </div>


                    <div id="tracking-map"></div>


                    <div class="map-legend">

                        <span>

                            <span
                                class="map-dot"
                                style="background:#dc2626;"
                            ></span>

                            Lieu de l'urgence

                        </span>


                        @if(
                            $ambulance
                            &&
                            $ambulance->latitude
                            &&
                            $ambulance->longitude
                        )

                            <span>

                                <span
                                    class="map-dot"
                                    style="background:#2563eb;"
                                ></span>

                                Ambulance

                            </span>

                        @endif

                    </div>

                </div>

            @endif

        </div>


        {{-- ===================================================== --}}
        {{-- SIDEBAR --}}
        {{-- ===================================================== --}}

        <div class="col-xl-4">

            {{-- ================================================= --}}
            {{-- AMBULANCE --}}
            {{-- ================================================= --}}

            <div class="v2-card mb-4">

                <div class="v2-card-header">

                    <div class="v2-card-title">

                        <i class="bi bi-truck-front-fill text-primary"></i>

                        Équipe de secours

                    </div>

                </div>


                <div class="v2-card-body">

                    @if(
                        $intervention
                        &&
                        $ambulance
                    )

                        <div class="ambulance-hero">

                            <div class="ambulance-icon">

                                <i class="bi bi-truck-front-fill"></i>

                            </div>


                            <div class="ambulance-reference">

                                {{ $ambulance->immatriculation }}

                            </div>


                            <div class="ambulance-model">

                                {{
                                    trim(
                                        ($ambulance->marque ?? '')
                                        . ' '
                                        . ($ambulance->modele ?? '')
                                    )
                                }}

                            </div>


                            @if($ambulancier)

                                <div class="driver-row">

                                    <div class="driver-avatar">

                                        {{
                                            mb_strtoupper(
                                                mb_substr(
                                                    $ambulancier->name
                                                    ?? 'A',
                                                    0,
                                                    1
                                                )
                                            )
                                        }}

                                    </div>


                                    <div>

                                        <strong>
                                            {{ $ambulancier->name }}
                                        </strong>

                                        <small>
                                            Ambulancier affecté
                                        </small>

                                    </div>

                                </div>

                            @endif

                        </div>


                        <div class="mt-3">

                            <div class="info-box">

                                <div class="info-label">

                                    <i class="bi bi-tag-fill"></i>

                                    Intervention

                                </div>

                                <div class="info-value">

                                    {{
                                        $intervention->reference
                                        ?? '#' . $intervention->id
                                    }}

                                </div>

                            </div>

                        </div>

                    @elseif(
                        !$alerteFinale
                    )

                        <div class="resource-search">

                            <div class="resource-radar">

                                <div class="radar-center">

                                    <i class="bi bi-truck-front-fill"></i>

                                </div>

                            </div>


                            <h6 class="fw-bold">
                                Recherche en cours
                            </h6>


                            <p class="text-muted small mb-0">

                                Le moteur de dispatch recherche
                                automatiquement une ambulance
                                et un ambulancier disponibles.

                            </p>

                        </div>

                    @else

                        <div class="text-center py-4 text-muted">

                            <i
                                class="
                                    bi
                                    @if($alerteAnnulee)
                                        bi-x-circle
                                    @else
                                        bi-truck
                                    @endif
                                "
                                style="
                                    font-size:2.4rem;
                                    opacity:.25;
                                "
                            ></i>

                            <p class="mb-0 mt-2">

                                @if($alerteAnnulee)

                                    Aucune ressource active :
                                    l'alerte est annulée.

                                @else

                                    Aucune ressource associée

                                @endif

                            </p>

                        </div>

                    @endif

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- HISTORIQUE INTERVENTION --}}
            {{-- ================================================= --}}

            @if(
                $intervention
                &&
                $intervention->historique
                &&
                $intervention->historique->count()
            )

                <div class="v2-card mb-4">

                    <div class="v2-card-header">

                        <div class="v2-card-title">

                            <i class="bi bi-clock-history text-primary"></i>

                            Journal de l'intervention

                        </div>

                    </div>


                    <div class="v2-card-body">

                        @foreach(
                            $intervention
                                ->historique
                                ->sortByDesc('created_at')
                                ->take(8)
                            as $history
                        )

                            <div class="history-entry">

                                <div class="history-icon">

                                    <i class="bi bi-arrow-repeat"></i>

                                </div>


                                <div>

                                    <strong>

                                        @if($history->ancien_statut)

                                            {{
                                                ucfirst(
                                                    str_replace(
                                                        '_',
                                                        ' ',
                                                        $history
                                                            ->ancien_statut
                                                    )
                                                )
                                            }}

                                            →

                                        @endif

                                        {{
                                            ucfirst(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $history
                                                        ->nouveau_statut
                                                )
                                            )
                                        }}

                                    </strong>


                                    <span>

                                        {{
                                            $history
                                                ->created_at
                                                ?->format(
                                                    'd/m/Y H:i:s'
                                                )
                                        }}

                                        @if($history->commentaire)

                                            <br>

                                            {{
                                                $history
                                                    ->commentaire
                                            }}

                                        @endif

                                    </span>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endif


            {{-- ================================================= --}}
            {{-- RÉFÉRENCES --}}
            {{-- ================================================= --}}

            <div class="v2-card">

                <div class="v2-card-header">

                    <div class="v2-card-title">

                        <i class="bi bi-info-circle-fill text-primary"></i>

                        Références

                    </div>

                </div>


                <div class="v2-card-body">

                    <div class="info-grid">

                        <div class="info-box full">

                            <div class="info-label">
                                Alerte
                            </div>

                            <div class="info-value">

                                {{
                                    $alerte->reference
                                    ?? '#' . $alerte->id
                                }}

                            </div>

                        </div>


                        @if($intervention)

                            <div class="info-box full">

                                <div class="info-label">
                                    Intervention
                                </div>

                                <div class="info-value">

                                    {{
                                        $intervention->reference
                                        ?? '#' . $intervention->id
                                    }}

                                </div>

                            </div>

                        @endif


                        <div class="info-box full">

                            <div class="info-label">
                                Créée le
                            </div>

                            <div class="info-value">

                                {{
                                    $alerte
                                        ->created_at
                                        ?->format(
                                            'd/m/Y à H:i:s'
                                        )
                                    ?? '—'
                                }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- ACTIONS AMBULANCIER --}}
    {{-- ========================================================= --}}

    @if($peutPiloterIntervention)

        <div class="action-panel">

            <div class="action-panel-inner">

                <div class="action-description">

                    <strong>
                        Action intervention
                    </strong>

                    <span>
                        {{
                            $interventionActive->statut_label
                            ?? ucfirst(
                                str_replace(
                                    '_',
                                    ' ',
                                    $interventionActive->statut
                                )
                            )
                        }}
                    </span>

                </div>


                <div class="action-buttons">

                    @if(
                        $interventionActive->statut
                        === 'affectee'
                    )

                        <button
                            type="button"
                            class="v2-btn v2-btn-success"
                            onclick="
                                executeSimpleAction(
                                    'accepter',
                                    'Accepter cette intervention ?'
                                )
                            "
                        >
                            <i class="bi bi-check-lg"></i>

                            Accepter
                        </button>


                        <button
                            type="button"
                            class="v2-btn v2-btn-danger"
                            onclick="openRefusalModal()"
                        >
                            <i class="bi bi-x-lg"></i>

                            Refuser
                        </button>

                    @endif


                    @if(
                        $interventionActive->statut
                        === 'acceptee'
                    )

                        <button
                            type="button"
                            class="v2-btn v2-btn-primary"
                            onclick="
                                executeSimpleAction(
                                    'demarrer',
                                    'Confirmer le départ vers la victime ?'
                                )
                            "
                        >
                            <i class="bi bi-play-fill"></i>

                            Démarrer
                        </button>

                    @endif


                    @if(
                        $interventionActive->statut
                        === 'en_route'
                    )

                        <button
                            type="button"
                            class="v2-btn v2-btn-success"
                            onclick="
                                executeSimpleAction(
                                    'arriver',
                                    'Confirmer votre arrivée sur place ?'
                                )
                            "
                        >
                            <i class="bi bi-flag-fill"></i>

                            Je suis arrivé
                        </button>

                    @endif


                    @if(
                        $interventionActive->statut
                        === 'sur_place'
                    )

                        <button
                            type="button"
                            class="v2-btn v2-btn-success"
                            onclick="
                                executeSimpleAction(
                                    'prise-en-charge',
                                    'Confirmer la prise en charge de la victime ?'
                                )
                            "
                        >
                            <i class="bi bi-person-heart"></i>

                            Prendre en charge
                        </button>

                    @endif


                    @if(
                        $interventionActive->statut
                        === 'prise_en_charge'
                    )

                        <button
                            type="button"
                            class="v2-btn v2-btn-primary"
                            onclick="openTransportModal()"
                        >
                            <i class="bi bi-hospital-fill"></i>

                            Transporter
                        </button>


                        <button
                            type="button"
                            class="v2-btn v2-btn-success"
                            onclick="
                                executeSimpleAction(
                                    'terminer',
                                    'Terminer cette intervention sans transport ?'
                                )
                            "
                        >
                            <i class="bi bi-check-circle-fill"></i>

                            Terminer ici
                        </button>

                    @endif


                    @if(
                        $interventionActive->statut
                        === 'en_transport'
                    )

                        <button
                            type="button"
                            class="v2-btn v2-btn-success"
                            onclick="
                                executeSimpleAction(
                                    'terminer',
                                    'Confirmer la fin de l’intervention ?'
                                )
                            "
                        >
                            <i class="bi bi-check-circle-fill"></i>

                            Terminer
                        </button>

                    @endif


                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        onclick="openCancellationModal()"
                    >
                        <i class="bi bi-x-circle"></i>

                        Annuler
                    </button>

                </div>

            </div>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- ACTION ÉTUDIANT : ANNULATION --}}
    {{-- ========================================================= --}}

    @if(
        $isEtudiant
        &&
        !$alerteFinale
    )

        <div class="action-panel">

            <div class="action-panel-inner">

                <div class="action-description">

                    <strong>
                        Vous n'avez plus besoin des secours ?
                    </strong>

                    <span>
                        N'annulez cette alerte que si
                        l'assistance n'est réellement
                        plus nécessaire.
                    </span>

                </div>


                <div class="action-buttons">

                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        onclick="openAlertCancellationModal()"
                    >
                        <i class="bi bi-x-circle"></i>

                        Annuler l'alerte
                    </button>

                </div>

            </div>

        </div>

    @endif

</div>


{{-- ============================================================= --}}
{{-- MODAL CONFIRMATION ACTION --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="actionConfirmModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content v2-modal">

            <div class="modal-body text-center p-4 p-md-5">

                <div class="modal-action-icon blue">

                    <i class="bi bi-check2-circle"></i>

                </div>


                <h4 class="fw-bold mb-2">
                    Confirmer l'action
                </h4>


                <p
                    id="action-confirm-text"
                    class="text-muted mb-4"
                >
                    Confirmer cette opération ?
                </p>


                <div class="d-grid gap-2">

                    <button
                        type="button"
                        id="action-confirm-button"
                        class="v2-btn v2-btn-primary"
                    >
                        Confirmer
                    </button>


                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        data-bs-dismiss="modal"
                    >
                        Retour
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL REFUS --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="refusalModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content v2-modal">

            <div class="modal-body p-4 p-md-5">

                <div class="text-center">

                    <div class="modal-action-icon red">

                        <i class="bi bi-x-circle-fill"></i>

                    </div>


                    <h4 class="fw-bold mb-2">
                        Refuser l'intervention
                    </h4>


                    <p class="text-muted mb-4">

                        Indiquez brièvement pourquoi vous
                        ne pouvez pas prendre cette intervention.
                        Une autre ambulance sera recherchée.

                    </p>

                </div>


                <label
                    for="refusal_reason"
                    class="form-label fw-bold small"
                >
                    Motif du refus
                </label>


                <textarea
                    id="refusal_reason"
                    class="modal-v2-input"
                    rows="3"
                    placeholder="Ex. indisponibilité exceptionnelle de l'équipage..."
                ></textarea>


                <div class="d-grid gap-2 mt-4">

                    <button
                        type="button"
                        class="v2-btn v2-btn-danger"
                        onclick="submitRefusal()"
                    >
                        <i class="bi bi-x-lg"></i>

                        Confirmer le refus
                    </button>


                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        data-bs-dismiss="modal"
                    >
                        Retour
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL TRANSPORT --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="transportModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content v2-modal">

            <div class="modal-body p-4 p-md-5">

                <div class="text-center">

                    <div class="modal-action-icon blue">

                        <i class="bi bi-hospital-fill"></i>

                    </div>


                    <h4 class="fw-bold mb-2">
                        Commencer le transport
                    </h4>


                    <p class="text-muted mb-4">
                        Indiquez la destination si elle est connue.
                    </p>

                </div>


                <label
                    for="transport_destination"
                    class="form-label fw-bold small"
                >
                    Destination
                </label>


                <input
                    id="transport_destination"
                    type="text"
                    class="modal-v2-input"
                    placeholder="Ex. Centre hospitalier de Bambey"
                >


                <div class="d-grid gap-2 mt-4">

                    <button
                        type="button"
                        class="v2-btn v2-btn-primary"
                        onclick="submitTransport()"
                    >
                        <i class="bi bi-truck"></i>

                        Commencer le transport
                    </button>


                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        data-bs-dismiss="modal"
                    >
                        Retour
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL ANNULATION INTERVENTION --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="cancellationModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content v2-modal">

            <div class="modal-body p-4 p-md-5">

                <div class="text-center">

                    <div class="modal-action-icon red">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                    </div>


                    <h4 class="fw-bold mb-2">
                        Annuler l'intervention
                    </h4>


                    <p class="text-muted mb-4">

                        Cette action libérera l'ambulance.
                        Indiquez le motif de l'annulation.

                    </p>

                </div>


                <textarea
                    id="cancellation_reason"
                    class="modal-v2-input"
                    rows="3"
                    placeholder="Motif de l'annulation..."
                ></textarea>


                <div class="d-grid gap-2 mt-4">

                    <button
                        type="button"
                        class="v2-btn v2-btn-danger"
                        onclick="submitInterventionCancellation()"
                    >
                        Confirmer l'annulation
                    </button>


                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        data-bs-dismiss="modal"
                    >
                        Retour
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL ANNULATION ALERTE ÉTUDIANT --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="alertCancellationModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content v2-modal">

            <div class="modal-body p-4 p-md-5">

                <div class="text-center">

                    <div class="modal-action-icon red">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                    </div>


                    <h4 class="fw-bold mb-2">
                        Annuler votre alerte ?
                    </h4>


                    <p class="text-muted mb-4">

                        Annulez uniquement si vous n'avez
                        réellement plus besoin des secours.

                    </p>

                </div>


                <label
                    for="alert_cancellation_reason"
                    class="form-label fw-bold small"
                >
                    Motif de l'annulation
                </label>


                <textarea
                    id="alert_cancellation_reason"
                    class="modal-v2-input"
                    rows="3"
                    placeholder="Pourquoi souhaitez-vous annuler ?"
                ></textarea>


                <div class="d-grid gap-2 mt-4">

                    <button
                        type="button"
                        id="alert-cancel-submit"
                        class="v2-btn v2-btn-danger"
                        onclick="submitAlertCancellation()"
                    >
                        <i class="bi bi-x-circle-fill"></i>

                        Oui, annuler mon alerte
                    </button>


                    <button
                        type="button"
                        class="v2-btn v2-btn-light"
                        data-bs-dismiss="modal"
                    >
                        Garder l'alerte active
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
></script>


<script>
'use strict';


/*
|--------------------------------------------------------------------------
| DONNÉES
|--------------------------------------------------------------------------
*/

const alertId =
    @json($alerte->id);


const interventionId =
    @json($interventionActive?->id);


const isAlertFinal =
    @json($alerteFinale);


/*
 * Route officielle Laravel.
 *
 * On évite ainsi une URL /alertes/... codée
 * manuellement dans le JavaScript.
 */
const alertCancelUrl =
    @json(
        route(
            'alertes.cancel',
            [
                'id' => $alerte->id
            ]
        )
    );


const alertPosition = {

    latitude:
        @json(
            $alerte->latitude !== null
                ? (float) $alerte->latitude
                : null
        ),

    longitude:
        @json(
            $alerte->longitude !== null
                ? (float) $alerte->longitude
                : null
        ),

    label:
        @json(
            $alerte->localisation
        )
};


const ambulancePosition = {

    latitude:
        @json(
            $ambulance?->latitude !== null
                ? (float) $ambulance->latitude
                : null
        ),

    longitude:
        @json(
            $ambulance?->longitude !== null
                ? (float) $ambulance->longitude
                : null
        ),

    label:
        @json(
            $ambulance?->immatriculation
        )
};


/*
|--------------------------------------------------------------------------
| MODALS
|--------------------------------------------------------------------------
*/

let actionConfirmModal = null;
let refusalModal = null;
let transportModal = null;
let cancellationModal = null;
let alertCancellationModal = null;

let pendingAction = null;


/*
|--------------------------------------------------------------------------
| INITIALISATION
|--------------------------------------------------------------------------
*/

$(document).ready(
    function () {

        initModals();

        initTrackingMap();


        /*
         * Rafraîchissement de sécurité.
         *
         * Les alertes finales ne se rechargent
         * plus automatiquement.
         */
        if (!isAlertFinal) {

            setTimeout(
                function () {

                    /*
                     * Ne pas recharger pendant que
                     * l'utilisateur remplit un modal.
                     */
                    if (
                        !document.hidden
                        &&
                        !document.querySelector(
                            '.modal.show'
                        )
                    ) {
                        window.location.reload();
                    }

                },
                30000
            );
        }

    }
);


/*
|--------------------------------------------------------------------------
| MODALS
|--------------------------------------------------------------------------
*/

function initModals()
{
    const actionElement =
        document.getElementById(
            'actionConfirmModal'
        );

    if (actionElement) {

        actionConfirmModal =
            new bootstrap.Modal(
                actionElement
            );
    }


    const refusalElement =
        document.getElementById(
            'refusalModal'
        );

    if (refusalElement) {

        refusalModal =
            new bootstrap.Modal(
                refusalElement
            );
    }


    const transportElement =
        document.getElementById(
            'transportModal'
        );

    if (transportElement) {

        transportModal =
            new bootstrap.Modal(
                transportElement
            );
    }


    const cancellationElement =
        document.getElementById(
            'cancellationModal'
        );

    if (cancellationElement) {

        cancellationModal =
            new bootstrap.Modal(
                cancellationElement
            );
    }


    const alertCancellationElement =
        document.getElementById(
            'alertCancellationModal'
        );

    if (alertCancellationElement) {

        alertCancellationModal =
            new bootstrap.Modal(
                alertCancellationElement
            );
    }


    $('#action-confirm-button')
        .on(
            'click',
            function () {

                if (!pendingAction) {
                    return;
                }


                const action =
                    pendingAction;


                pendingAction =
                    null;


                actionConfirmModal
                    ?.hide();


                performInterventionAction(
                    action
                );

            }
        );
}


/*
|--------------------------------------------------------------------------
| MAP
|--------------------------------------------------------------------------
*/

function initTrackingMap()
{
    const container =
        document.getElementById(
            'tracking-map'
        );


    if (
        !container
        ||
        alertPosition.latitude === null
        ||
        alertPosition.longitude === null
    ) {
        return;
    }


    if (typeof L === 'undefined') {
        return;
    }


    const map =
        L.map(
            'tracking-map'
        )
        .setView(
            [
                alertPosition.latitude,
                alertPosition.longitude
            ],
            15
        );


    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution:
                '&copy; OpenStreetMap contributors',

            maxZoom:
                19
        }
    )
    .addTo(
        map
    );


    const alertIcon =
        L.divIcon({

            className:
                '',

            html:
                `
                    <div
                        style="
                            width:42px;
                            height:42px;
                            display:grid;
                            place-items:center;
                            border-radius:50%;
                            background:#dc2626;
                            border:4px solid white;
                            color:white;
                            box-shadow:
                                0 8px 24px
                                rgba(220,38,38,.35);
                        "
                    >
                        <i
                            class="
                                bi
                                bi-geo-alt-fill
                            "
                        ></i>
                    </div>
                `,

            iconSize:
                [42, 42],

            iconAnchor:
                [21, 21]
        });


    const ambulanceIcon =
        L.divIcon({

            className:
                '',

            html:
                `
                    <div
                        style="
                            width:44px;
                            height:44px;
                            display:grid;
                            place-items:center;
                            border-radius:14px;
                            background:#2563eb;
                            border:4px solid white;
                            color:white;
                            box-shadow:
                                0 8px 24px
                                rgba(37,99,235,.35);
                        "
                    >
                        <i
                            class="
                                bi
                                bi-truck-front-fill
                            "
                        ></i>
                    </div>
                `,

            iconSize:
                [44, 44],

            iconAnchor:
                [22, 22]
        });


    const markers =
        [];


    const alertMarker =
        L.marker(
            [
                alertPosition.latitude,
                alertPosition.longitude
            ],
            {
                icon:
                    alertIcon
            }
        )
        .addTo(
            map
        );


    alertMarker
        .bindPopup(
            `
                <strong>Lieu de l'urgence</strong>
                <br>
                ${escapeHtml(
                    alertPosition.label
                    || ''
                )}
            `
        );


    markers.push(
        alertMarker
    );


    if (
        ambulancePosition.latitude !== null
        &&
        ambulancePosition.longitude !== null
    ) {

        const ambulanceMarker =
            L.marker(
                [
                    ambulancePosition.latitude,
                    ambulancePosition.longitude
                ],
                {
                    icon:
                        ambulanceIcon
                }
            )
            .addTo(
                map
            );


        ambulanceMarker
            .bindPopup(
                `
                    <strong>Ambulance</strong>
                    <br>
                    ${escapeHtml(
                        ambulancePosition.label
                        || ''
                    )}
                `
            );


        markers.push(
            ambulanceMarker
        );


        /*
         * Ligne indicative ambulance → victime.
         *
         * Il ne s'agit pas d'un itinéraire routier.
         */
        L.polyline(
            [
                [
                    ambulancePosition.latitude,
                    ambulancePosition.longitude
                ],

                [
                    alertPosition.latitude,
                    alertPosition.longitude
                ]
            ],
            {
                weight:
                    3,

                opacity:
                    .45,

                dashArray:
                    '8, 8'
            }
        )
        .addTo(
            map
        );
    }


    if (
        markers.length > 1
    ) {

        const group =
            L.featureGroup(
                markers
            );


        map.fitBounds(
            group
                .getBounds()
                .pad(.25)
        );
    }
}


/*
|--------------------------------------------------------------------------
| ACTION SIMPLE
|--------------------------------------------------------------------------
*/

function executeSimpleAction(
    action,
    message
) {
    if (!interventionId) {

        notifyError(
            'Aucune intervention active.'
        );

        return;
    }


    pendingAction =
        action;


    $('#action-confirm-text')
        .text(
            message
        );


    actionConfirmModal
        ?.show();
}


/*
|--------------------------------------------------------------------------
| EXÉCUTER UNE ACTION INTERVENTION
|--------------------------------------------------------------------------
*/

function performInterventionAction(
    action,
    data = {}
) {
    if (!interventionId) {

        notifyError(
            'Aucune intervention active.'
        );

        return;
    }


    $.ajax({

        url:
            `/interventions/${interventionId}/${action}`,

        method:
            'POST',

        headers: {

            'Accept':
                'application/json',

            'X-CSRF-TOKEN':
                $(
                    'meta[name="csrf-token"]'
                )
                .attr(
                    'content'
                )
        },

        data:
            data,


        success:
            function (response) {

                notifySuccess(
                    response.message
                    ||
                    'Action enregistrée.'
                );


                setTimeout(
                    function () {

                        window.location.reload();

                    },
                    650
                );

            },


        error:
            function (xhr) {

                notifyError(
                    extractAjaxError(
                        xhr,
                        'Impossible d’effectuer cette action.'
                    )
                );

            }

    });
}


/*
|--------------------------------------------------------------------------
| REFUS
|--------------------------------------------------------------------------
*/

function openRefusalModal()
{
    $('#refusal_reason')
        .val('');


    refusalModal
        ?.show();
}


function submitRefusal()
{
    const motif =
        $('#refusal_reason')
            .val()
            .trim();


    if (!motif) {

        notifyError(
            'Veuillez indiquer le motif du refus.'
        );

        return;
    }


    refusalModal
        ?.hide();


    performInterventionAction(
        'refuser',
        {
            motif:
                motif
        }
    );
}


/*
|--------------------------------------------------------------------------
| TRANSPORT
|--------------------------------------------------------------------------
*/

function openTransportModal()
{
    $('#transport_destination')
        .val('');


    transportModal
        ?.show();
}


function submitTransport()
{
    const destination =
        $('#transport_destination')
            .val()
            .trim();


    transportModal
        ?.hide();


    performInterventionAction(
        'transport',
        {
            destination:
                destination
        }
    );
}


/*
|--------------------------------------------------------------------------
| ANNULATION INTERVENTION
|--------------------------------------------------------------------------
*/

function openCancellationModal()
{
    $('#cancellation_reason')
        .val('');


    cancellationModal
        ?.show();
}


function submitInterventionCancellation()
{
    const motif =
        $('#cancellation_reason')
            .val()
            .trim();


    if (!motif) {

        notifyError(
            'Veuillez indiquer le motif de l’annulation.'
        );

        return;
    }


    cancellationModal
        ?.hide();


    performInterventionAction(
        'annuler',
        {
            motif:
                motif
        }
    );
}


/*
|--------------------------------------------------------------------------
| ANNULATION ALERTE
|--------------------------------------------------------------------------
*/

function openAlertCancellationModal()
{
    if (isAlertFinal) {
        return;
    }


    $('#alert_cancellation_reason')
        .val('');


    const button =
        document.getElementById(
            'alert-cancel-submit'
        );


    if (button) {

        button.disabled =
            false;

        button.innerHTML =
            `
                <i class="bi bi-x-circle-fill"></i>
                Oui, annuler mon alerte
            `;
    }


    alertCancellationModal
        ?.show();
}


function submitAlertCancellation()
{
    if (isAlertFinal) {

        notifyError(
            'Cette alerte est déjà terminée.'
        );

        return;
    }


    const motif =
        $('#alert_cancellation_reason')
            .val()
            .trim();


    if (!motif) {

        notifyError(
            'Veuillez préciser pourquoi vous souhaitez annuler.'
        );

        return;
    }


    const button =
        document.getElementById(
            'alert-cancel-submit'
        );


    $.ajax({

        url:
            alertCancelUrl,

        method:
            'POST',

        headers: {

            'Accept':
                'application/json',

            'X-CSRF-TOKEN':
                $(
                    'meta[name="csrf-token"]'
                )
                .attr(
                    'content'
                )
        },

        data: {
            commentaire:
                motif
        },


        beforeSend:
            function () {

                if (button) {

                    button.disabled =
                        true;

                    button.innerHTML =
                        `
                            <span
                                class="
                                    spinner-border
                                    spinner-border-sm
                                "
                                aria-hidden="true"
                            ></span>

                            Annulation...
                        `;
                }

            },


        success:
            function (response) {

                $('#alert_cancellation_reason')
                    .val('');


                alertCancellationModal
                    ?.hide();


                notifySuccess(
                    response.message
                    ||
                    'Alerte annulée avec succès.'
                );


                /*
                 * Le rechargement récupère l'état
                 * "annulee" depuis le backend.
                 *
                 * Le panneau "Annuler l'alerte"
                 * disparaîtra alors automatiquement.
                 */
                setTimeout(
                    function () {

                        window.location.reload();

                    },
                    700
                );

            },


        error:
            function (xhr) {

                if (button) {

                    button.disabled =
                        false;

                    button.innerHTML =
                        `
                            <i class="bi bi-x-circle-fill"></i>
                            Oui, annuler mon alerte
                        `;
                }


                notifyError(
                    extractAjaxError(
                        xhr,
                        'Impossible d’annuler cette alerte.'
                    )
                );

            }

    });
}


/*
|--------------------------------------------------------------------------
| EXTRACTION ERREUR AJAX
|--------------------------------------------------------------------------
*/

function extractAjaxError(
    xhr,
    fallback
) {
    if (
        xhr?.status === 419
    ) {
        return 'Votre session a expiré. Rechargez la page puis réessayez.';
    }


    const response =
        xhr?.responseJSON;


    if (
        response?.message
    ) {
        return response.message;
    }


    if (
        response?.errors
        &&
        typeof response.errors === 'object'
    ) {

        const firstErrors =
            Object.values(
                response.errors
            );


        if (
            firstErrors.length
        ) {

            const first =
                firstErrors[0];


            if (
                Array.isArray(first)
                &&
                first.length
            ) {
                return first[0];
            }


            if (
                typeof first === 'string'
            ) {
                return first;
            }
        }
    }


    return fallback;
}


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

function notifySuccess(message)
{
    if (
        window.NotificationSystem?.success
    ) {

        window.NotificationSystem
            .success(
                message
            );

        return;
    }


    showLocalToast(
        message,
        'success'
    );
}


function notifyError(message)
{
    if (
        window.NotificationSystem?.error
    ) {

        window.NotificationSystem
            .error(
                message
            );

        return;
    }


    showLocalToast(
        message,
        'danger'
    );
}


/*
|--------------------------------------------------------------------------
| TOAST FALLBACK
|--------------------------------------------------------------------------
*/

function showLocalToast(
    message,
    type = 'success'
) {
    const backgrounds = {

        success:
            '#059669',

        danger:
            '#dc2626',

        warning:
            '#d97706',

        info:
            '#2563eb'
    };


    let container =
        document.getElementById(
            'v2-toast-container'
        );


    if (!container) {

        container =
            document.createElement(
                'div'
            );


        container.id =
            'v2-toast-container';


        container.className =
            'position-fixed bottom-0 end-0 p-3';


        container.style.zIndex =
            '99999';


        document.body
            .appendChild(
                container
            );
    }


    const wrapper =
        document.createElement(
            'div'
        );


    wrapper.innerHTML =
        `
            <div
                class="
                    toast
                    align-items-center
                    text-white
                    border-0
                    mb-2
                "
                role="alert"
                aria-live="assertive"
                aria-atomic="true"
                style="
                    background:
                    ${backgrounds[type]
                        || backgrounds.success};
                "
            >
                <div class="d-flex">

                    <div class="toast-body">
                        ${escapeHtml(message)}
                    </div>

                    <button
                        type="button"
                        class="
                            btn-close
                            btn-close-white
                            me-2
                            m-auto
                        "
                        data-bs-dismiss="toast"
                        aria-label="Fermer"
                    ></button>

                </div>

            </div>
        `;


    const element =
        wrapper.firstElementChild;


    if (!element) {
        return;
    }


    container
        .prepend(
            element
        );


    const toast =
        new bootstrap.Toast(
            element,
            {
                autohide:
                    true,

                delay:
                    4000
            }
        );


    element
        .addEventListener(
            'hidden.bs.toast',
            function () {

                element.remove();

            }
        );


    toast.show();
}


/*
|--------------------------------------------------------------------------
| ESCAPE HTML
|--------------------------------------------------------------------------
*/

function escapeHtml(value)
{
    return String(
        value ?? ''
    )
    .replaceAll(
        '&',
        '&amp;'
    )
    .replaceAll(
        '<',
        '&lt;'
    )
    .replaceAll(
        '>',
        '&gt;'
    )
    .replaceAll(
        '"',
        '&quot;'
    )
    .replaceAll(
        "'",
        '&#039;'
    );
}

</script>

@endpush