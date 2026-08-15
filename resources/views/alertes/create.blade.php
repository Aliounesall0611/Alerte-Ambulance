{{-- resources/views/alertes/create.blade.php --}}

@extends('layouts.app')

@section('title', 'Signaler une urgence')

@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    /*
    |--------------------------------------------------------------------------
    | DESIGN SYSTEM - URGENCE V2
    |--------------------------------------------------------------------------
    */

    :root {
        --emergency-red: #dc2626;
        --emergency-red-dark: #991b1b;
        --emergency-red-soft: #fef2f2;

        --medical-blue: #2563eb;
        --medical-blue-soft: #eff6ff;

        --success: #059669;
        --success-soft: #ecfdf5;

        --warning: #d97706;
        --warning-soft: #fffbeb;

        --ink: #0f172a;
        --ink-soft: #475569;
        --muted: #64748b;

        --surface: #ffffff;
        --surface-soft: #f8fafc;
        --border: #e2e8f0;

        --radius-xl: 28px;
        --radius-lg: 20px;
        --radius-md: 14px;

        --shadow-soft:
            0 20px 55px rgba(15, 23, 42, 0.08);

        --shadow-card:
            0 10px 35px rgba(15, 23, 42, 0.07);

        --transition:
            all .28s cubic-bezier(.4, 0, .2, 1);
    }

    body {
        background:
            radial-gradient(
                circle at 0% 0%,
                rgba(220, 38, 38, .08),
                transparent 30%
            ),
            radial-gradient(
                circle at 100% 10%,
                rgba(37, 99, 235, .07),
                transparent 26%
            ),
            #f8fafc;
    }

    /*
    |--------------------------------------------------------------------------
    | PAGE
    |--------------------------------------------------------------------------
    */

    .emergency-page {
        max-width: 1280px;
        margin: 0 auto;
        padding-bottom: 40px;
        animation:
            pageEnter .6s ease both;
    }

    @keyframes pageEnter {
        from {
            opacity: 0;
            transform: translateY(18px);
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

    .emergency-hero {
        position: relative;
        overflow: hidden;

        border-radius: var(--radius-xl);

        padding:
            clamp(24px, 5vw, 52px);

        margin-bottom: 26px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #7f1d1d 0%,
                #dc2626 45%,
                #ef4444 100%
            );

        box-shadow:
            0 25px 65px
            rgba(220, 38, 38, .25);
    }

    .emergency-hero::before {
        content: '';

        position: absolute;
        width: 400px;
        height: 400px;

        right: -130px;
        top: -190px;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, .08);
    }

    .emergency-hero::after {
        content: '';

        position: absolute;

        width: 260px;
        height: 260px;

        left: -100px;
        bottom: -150px;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, .05);
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 7px 14px;

        margin-bottom: 14px;

        border-radius: 999px;

        background:
            rgba(255, 255, 255, .15);

        border:
            1px solid
            rgba(255, 255, 255, .18);

        backdrop-filter:
            blur(12px);

        font-size: .76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .hero-live-dot {
        width: 9px;
        height: 9px;

        border-radius: 50%;

        background: #fff;

        box-shadow:
            0 0 0 6px
            rgba(255, 255, 255, .15);

        animation:
            livePulse 1.8s infinite;
    }

    @keyframes livePulse {
        0%,
        100% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(.75);
            opacity: .55;
        }
    }

    .emergency-hero h1 {
        font-size:
            clamp(1.8rem, 4vw, 3rem);

        font-weight: 900;

        letter-spacing: -.04em;

        line-height: 1.05;

        margin-bottom: 12px;
    }

    .emergency-hero p {
        max-width: 700px;

        margin: 0;

        font-size:
            clamp(.95rem, 2vw, 1.08rem);

        color:
            rgba(255, 255, 255, .88);
    }

    .hero-back {
        color: white;

        border:
            1px solid
            rgba(255, 255, 255, .25);

        background:
            rgba(255, 255, 255, .12);

        backdrop-filter:
            blur(10px);

        border-radius: 999px;

        padding: 9px 15px;

        font-weight: 700;

        text-decoration: none;

        transition:
            var(--transition);
    }

    .hero-back:hover {
        color: white;

        background:
            rgba(255, 255, 255, .22);

        transform:
            translateY(-2px);
    }

    /*
    |--------------------------------------------------------------------------
    | PROGRESS
    |--------------------------------------------------------------------------
    */

    .emergency-progress {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 10px;

        margin-bottom: 24px;
    }

    .progress-step {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 15px 17px;

        border-radius: var(--radius-md);

        background: white;

        border:
            1px solid var(--border);

        box-shadow:
            0 4px 14px
            rgba(15, 23, 42, .04);

        transition:
            var(--transition);
    }

    .progress-step.active {
        border-color:
            rgba(220, 38, 38, .3);

        box-shadow:
            0 8px 25px
            rgba(220, 38, 38, .10);
    }

    .progress-step.complete {
        border-color:
            rgba(5, 150, 105, .22);

        background:
            var(--success-soft);
    }

    .progress-number {
        flex:
            0 0 36px;

        width: 36px;
        height: 36px;

        display: grid;
        place-items: center;

        border-radius: 50%;

        background:
            #f1f5f9;

        color:
            var(--muted);

        font-weight: 900;

        transition:
            var(--transition);
    }

    .progress-step.active
    .progress-number {
        background:
            var(--emergency-red);

        color: white;
    }

    .progress-step.complete
    .progress-number {
        background:
            var(--success);

        color: white;
    }

    .progress-label strong {
        display: block;

        color:
            var(--ink);

        font-size:
            .88rem;
    }

    .progress-label span {
        color:
            var(--muted);

        font-size:
            .74rem;
    }

    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    .v2-card {
        overflow: hidden;

        background:
            var(--surface);

        border:
            1px solid
            rgba(226, 232, 240, .9);

        border-radius:
            var(--radius-lg);

        box-shadow:
            var(--shadow-card);
    }

    .v2-card-body {
        padding:
            clamp(20px, 4vw, 34px);
    }

    /*
    |--------------------------------------------------------------------------
    | STEP PANELS
    |--------------------------------------------------------------------------
    */

    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;

        animation:
            stepEnter .35s ease both;
    }

    @keyframes stepEnter {
        from {
            opacity: 0;
            transform: translateX(16px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .step-heading {
        margin-bottom: 24px;
    }

    .step-heading-icon {
        width: 48px;
        height: 48px;

        display: grid;
        place-items: center;

        border-radius: 15px;

        background:
            var(--emergency-red-soft);

        color:
            var(--emergency-red);

        font-size: 1.25rem;

        margin-bottom: 14px;
    }

    .step-heading h3 {
        color:
            var(--ink);

        font-weight: 900;

        font-size: 1.32rem;

        margin-bottom: 5px;

        letter-spacing: -.02em;
    }

    .step-heading p {
        color:
            var(--muted);

        margin: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | LOCATION
    |--------------------------------------------------------------------------
    */

    .gps-card {
        display: flex;
        align-items: center;
        gap: 15px;

        padding: 17px;

        border:
            1px solid
            var(--border);

        background:
            var(--surface-soft);

        border-radius:
            var(--radius-md);

        margin-bottom: 18px;
    }

    .gps-icon {
        width: 46px;
        height: 46px;

        flex: 0 0 46px;

        display: grid;
        place-items: center;

        border-radius: 14px;

        background:
            var(--medical-blue-soft);

        color:
            var(--medical-blue);

        font-size: 1.2rem;
    }

    .gps-copy {
        flex: 1;
        min-width: 0;
    }

    .gps-copy strong {
        display: block;

        color:
            var(--ink);

        font-size: .9rem;
    }

    .gps-copy span {
        display: block;

        color:
            var(--muted);

        font-size: .78rem;

        margin-top: 2px;
    }

    .gps-action {
        border: 0;

        border-radius: 12px;

        padding: 10px 13px;

        color: white;

        background:
            var(--medical-blue);

        font-size: .82rem;

        font-weight: 800;

        transition:
            var(--transition);

        white-space: nowrap;
    }

    .gps-action:hover {
        transform:
            translateY(-2px);

        box-shadow:
            0 8px 20px
            rgba(37, 99, 235, .22);
    }

    /*
    |--------------------------------------------------------------------------
    | INPUTS
    |--------------------------------------------------------------------------
    */

    .field-label {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-bottom: 7px;

        color:
            var(--ink);

        font-size: .86rem;

        font-weight: 800;
    }

    .required-dot {
        color:
            var(--emergency-red);
    }

    .v2-input,
    .v2-textarea,
    .v2-select {
        width: 100%;

        border:
            1.5px solid
            var(--border);

        border-radius:
            var(--radius-md);

        background:
            white;

        color:
            var(--ink);

        padding:
            13px 15px;

        font-size:
            .95rem;

        transition:
            var(--transition);
    }

    .v2-textarea {
        min-height: 118px;
        resize: vertical;
    }

    .v2-input:focus,
    .v2-textarea:focus,
    .v2-select:focus {
        outline: none;

        border-color:
            var(--emergency-red);

        box-shadow:
            0 0 0 4px
            rgba(220, 38, 38, .08);
    }

    .field-help {
        margin-top: 6px;

        color:
            var(--muted);

        font-size:
            .74rem;
    }

    /*
    |--------------------------------------------------------------------------
    | URGENCY CHOICES
    |--------------------------------------------------------------------------
    */

    .urgency-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 11px;
    }

    .urgency-choice {
        position: relative;
    }

    .urgency-choice input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .urgency-card {
        height: 100%;

        cursor: pointer;

        border:
            2px solid
            var(--border);

        border-radius:
            16px;

        padding:
            15px;

        transition:
            var(--transition);

        background:
            white;
    }

    .urgency-card:hover {
        transform:
            translateY(-2px);

        border-color:
            #cbd5e1;
    }

    .urgency-card
    .urgency-indicator {
        width: 12px;
        height: 12px;

        display: inline-block;

        border-radius: 50%;

        margin-right: 6px;
    }

    .urgency-card strong {
        display: block;

        color:
            var(--ink);

        margin-bottom: 4px;
    }

    .urgency-card small {
        display: block;

        color:
            var(--muted);

        line-height: 1.35;
    }

    #urgence_normale:checked
    + .urgency-card {
        border-color:
            #059669;

        background:
            var(--success-soft);

        box-shadow:
            0 0 0 4px
            rgba(5, 150, 105, .07);
    }

    #urgence_elevee:checked
    + .urgency-card {
        border-color:
            #d97706;

        background:
            var(--warning-soft);

        box-shadow:
            0 0 0 4px
            rgba(217, 119, 6, .07);
    }

    #urgence_critique:checked
    + .urgency-card {
        border-color:
            #dc2626;

        background:
            var(--emergency-red-soft);

        box-shadow:
            0 0 0 4px
            rgba(220, 38, 38, .07);
    }

    /*
    |--------------------------------------------------------------------------
    | TYPE URGENCE
    |--------------------------------------------------------------------------
    */

    .emergency-type-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 10px;
    }

    .emergency-type {
        position: relative;
    }

    .emergency-type input {
        position: absolute;

        opacity: 0;

        pointer-events: none;
    }

    .emergency-type-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        text-align: center;

        min-height: 100px;

        cursor: pointer;

        border:
            1.5px solid
            var(--border);

        border-radius:
            15px;

        padding: 12px;

        background:
            white;

        transition:
            var(--transition);
    }

    .emergency-type-card i {
        font-size: 1.35rem;

        color:
            var(--muted);

        margin-bottom: 7px;
    }

    .emergency-type-card span {
        color:
            var(--ink);

        font-size: .8rem;

        font-weight: 800;
    }

    .emergency-type input:checked
    + .emergency-type-card {
        border-color:
            var(--emergency-red);

        background:
            var(--emergency-red-soft);

        transform:
            translateY(-2px);

        box-shadow:
            0 8px 20px
            rgba(220, 38, 38, .10);
    }

    .emergency-type input:checked
    + .emergency-type-card i {
        color:
            var(--emergency-red);
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO DISPATCH
    |--------------------------------------------------------------------------
    */

    .dispatch-info {
        display: flex;
        gap: 14px;

        padding: 16px 18px;

        border-radius:
            16px;

        background:
            linear-gradient(
                135deg,
                #eff6ff,
                #f8fafc
            );

        border:
            1px solid
            #dbeafe;
    }

    .dispatch-info-icon {
        width: 42px;
        height: 42px;

        flex: 0 0 42px;

        display: grid;
        place-items: center;

        border-radius: 13px;

        color:
            var(--medical-blue);

        background:
            white;

        box-shadow:
            0 5px 18px
            rgba(37, 99, 235, .10);
    }

    .dispatch-info strong {
        display: block;

        color:
            #1e3a8a;

        margin-bottom: 3px;

        font-size: .88rem;
    }

    .dispatch-info p {
        margin: 0;

        color:
            #475569;

        line-height: 1.45;

        font-size: .79rem;
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    .admin-panel {
        padding: 17px;

        margin-bottom: 22px;

        border:
            1px solid
            #bae6fd;

        border-radius:
            16px;

        background:
            #f0f9ff;
    }

    .admin-panel-title {
        color:
            #075985;

        font-size: .86rem;

        font-weight: 900;

        margin-bottom: 12px;
    }

    /*
    |--------------------------------------------------------------------------
    | MAP
    |--------------------------------------------------------------------------
    */

    .map-card {
        position: sticky;
        top: 20px;
    }

    .map-header {
        display: flex;
        align-items: center;
        justify-content: space-between;

        padding:
            18px 20px;

        border-bottom:
            1px solid var(--border);
    }

    .map-header-title {
        display: flex;
        align-items: center;
        gap: 9px;

        color:
            var(--ink);

        font-weight: 900;
    }

    .gps-state {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding:
            6px 10px;

        border-radius: 999px;

        background:
            #f1f5f9;

        color:
            var(--muted);

        font-size: .7rem;

        font-weight: 800;
    }

    #map {
        width: 100%;
        height: 430px;
    }

    .map-footer {
        padding:
            14px 18px;

        color:
            var(--muted);

        background:
            var(--surface-soft);

        border-top:
            1px solid var(--border);

        font-size:
            .76rem;
    }

    /*
    |--------------------------------------------------------------------------
    | NAVIGATION
    |--------------------------------------------------------------------------
    */

    .wizard-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;

        padding-top: 24px;

        margin-top: 24px;

        border-top:
            1px solid var(--border);
    }

    .btn-v2-secondary,
    .btn-v2-primary,
    .btn-v2-emergency {
        border: 0;

        border-radius:
            14px;

        padding:
            13px 20px;

        font-weight: 850;

        transition:
            var(--transition);

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-v2-secondary {
        color:
            var(--ink-soft);

        background:
            #f1f5f9;
    }

    .btn-v2-secondary:hover {
        color:
            var(--ink);

        transform:
            translateY(-2px);
    }

    .btn-v2-primary {
        color: white;

        background:
            var(--medical-blue);

        box-shadow:
            0 8px 20px
            rgba(37, 99, 235, .20);
    }

    .btn-v2-primary:hover {
        color: white;

        transform:
            translateY(-2px);
    }

    .btn-v2-emergency {
        color: white;

        background:
            linear-gradient(
                135deg,
                #dc2626,
                #b91c1c
            );

        box-shadow:
            0 10px 25px
            rgba(220, 38, 38, .25);
    }

    .btn-v2-emergency:hover {
        color: white;

        transform:
            translateY(-3px);

        box-shadow:
            0 14px 35px
            rgba(220, 38, 38, .32);
    }

    /*
    |--------------------------------------------------------------------------
    | REVIEW
    |--------------------------------------------------------------------------
    */

    .review-list {
        display: grid;

        gap: 10px;
    }

    .review-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;

        padding:
            14px 15px;

        border:
            1px solid
            var(--border);

        border-radius:
            14px;

        background:
            var(--surface-soft);
    }

    .review-key {
        color:
            var(--muted);

        font-size:
            .76rem;

        font-weight: 800;
    }

    .review-value {
        max-width: 70%;

        text-align: right;

        color:
            var(--ink);

        font-size:
            .84rem;

        font-weight: 750;
    }

    /*
    |--------------------------------------------------------------------------
    | MODALS
    |--------------------------------------------------------------------------
    */

    .modal-content.emergency-modal {
        overflow: hidden;

        border: 0;

        border-radius:
            26px;

        box-shadow:
            0 30px 90px
            rgba(15, 23, 42, .25);

        animation:
            modalEnter .35s
            cubic-bezier(.2, .8, .2, 1);
    }

    @keyframes modalEnter {
        from {
            opacity: 0;
            transform:
                scale(.94)
                translateY(20px);
        }

        to {
            opacity: 1;
            transform:
                scale(1)
                translateY(0);
        }
    }

    .modal-icon {
        width: 76px;
        height: 76px;

        display: grid;
        place-items: center;

        margin:
            0 auto 18px;

        border-radius: 24px;

        font-size: 2rem;
    }

    .modal-icon.red {
        color:
            var(--emergency-red);

        background:
            var(--emergency-red-soft);
    }

    .modal-icon.green {
        color:
            var(--success);

        background:
            var(--success-soft);
    }

    /*
    |--------------------------------------------------------------------------
    | DISPATCH LOADER
    |--------------------------------------------------------------------------
    */

    .dispatch-radar {
        position: relative;

        width: 130px;
        height: 130px;

        margin:
            4px auto 24px;
    }

    .dispatch-radar::before,
    .dispatch-radar::after {
        content: '';

        position: absolute;

        inset: 0;

        border-radius: 50%;

        border:
            2px solid
            rgba(220, 38, 38, .25);

        animation:
            radarPulse 1.8s infinite;
    }

    .dispatch-radar::after {
        animation-delay:
            .9s;
    }

    @keyframes radarPulse {
        0% {
            transform:
                scale(.35);

            opacity: 1;
        }

        100% {
            transform:
                scale(1);

            opacity: 0;
        }
    }

    .dispatch-radar-center {
        position: absolute;

        left: 50%;
        top: 50%;

        width: 58px;
        height: 58px;

        transform:
            translate(-50%, -50%);

        display: grid;
        place-items: center;

        border-radius: 50%;

        color: white;

        background:
            var(--emergency-red);

        font-size: 1.5rem;

        box-shadow:
            0 10px 30px
            rgba(220, 38, 38, .25);
    }

    /*
    |--------------------------------------------------------------------------
    | ERROR
    |--------------------------------------------------------------------------
    */

    .v2-error {
        display: none;

        margin-bottom: 20px;

        padding:
            14px 16px;

        border-radius:
            14px;

        color:
            #991b1b;

        background:
            #fef2f2;

        border:
            1px solid
            #fecaca;

        font-size:
            .84rem;
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 991.98px) {
        .map-card {
            position: static;
        }

        #map {
            height: 340px;
        }
    }

    @media (max-width: 767.98px) {
        .emergency-progress {
            grid-template-columns:
                1fr;
        }

        .progress-step:not(.active) {
            display: none;
        }

        .urgency-grid,
        .emergency-type-grid {
            grid-template-columns:
                1fr 1fr;
        }

        .wizard-actions {
            flex-direction:
                column-reverse;
        }

        .wizard-actions button {
            width: 100%;
        }

        .review-item {
            flex-direction:
                column;

            gap: 5px;
        }

        .review-value {
            max-width: 100%;

            text-align: left;
        }
    }

    @media (max-width: 575.98px) {
        .emergency-hero {
            border-radius:
                20px;

            padding:
                24px 20px;
        }

        .emergency-type-grid,
        .urgency-grid {
            grid-template-columns:
                1fr;
        }

        #map {
            height: 290px;
        }

        .gps-card {
            align-items:
                flex-start;

            flex-wrap:
                wrap;
        }

        .gps-action {
            width: 100%;
        }
    }
</style>


<div class="emergency-page">

    {{-- ========================================================= --}}
    {{-- HERO --}}
    {{-- ========================================================= --}}

    <section class="emergency-hero">

        <div class="hero-content">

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

                    <div class="hero-kicker">

                        <span
                            class="hero-live-dot"
                        ></span>

                        Service d'urgence actif

                    </div>

                    <h1>
                        Besoin d'aide ?
                        <br>
                        Signalez l'urgence.
                    </h1>

                    <p>
                        Quelques informations suffisent.
                        Nous localisons votre position et
                        recherchons automatiquement
                        l'ambulance la plus adaptée.
                    </p>

                </div>


                <a
                    href="{{ route('dashboard') }}"
                    class="hero-back"
                >
                    <i
                        class="
                            bi
                            bi-arrow-left
                        "
                    ></i>

                    Retour
                </a>

            </div>

        </div>

    </section>


    {{-- ========================================================= --}}
    {{-- PROGRESSION --}}
    {{-- ========================================================= --}}

    <div
        class="emergency-progress"
        id="wizard-progress"
    >

        <div
            class="
                progress-step
                active
            "
            data-progress="1"
        >

            <div
                class="progress-number"
            >
                1
            </div>

            <div
                class="progress-label"
            >
                <strong>
                    Votre position
                </strong>

                <span>
                    Où êtes-vous ?
                </span>
            </div>

        </div>


        <div
            class="progress-step"
            data-progress="2"
        >

            <div
                class="progress-number"
            >
                2
            </div>

            <div
                class="progress-label"
            >
                <strong>
                    L'urgence
                </strong>

                <span>
                    Que se passe-t-il ?
                </span>
            </div>

        </div>


        <div
            class="progress-step"
            data-progress="3"
        >

            <div
                class="progress-number"
            >
                3
            </div>

            <div
                class="progress-label"
            >
                <strong>
                    Vérification
                </strong>

                <span>
                    Confirmer l'envoi
                </span>
            </div>

        </div>

    </div>


    <div class="row g-4">

        {{-- ===================================================== --}}
        {{-- FORMULAIRE --}}
        {{-- ===================================================== --}}

        <div class="col-lg-7 col-xl-8">

            <div class="v2-card">

                <div class="v2-card-body">

                    <div
                        id="form-error"
                        class="v2-error"
                    ></div>


                    <form
                        id="alerte-form"
                        autocomplete="off"
                    >

                        @csrf


                        {{-- ===================================== --}}
                        {{-- ADMIN : victime existante uniquement --}}
                        {{-- ===================================== --}}

                        @if(auth()->user()->isAdmin())

                            <div class="admin-panel">

                                <div
                                    class="
                                        admin-panel-title
                                    "
                                >
                                    <i
                                        class="
                                            bi
                                            bi-person-badge-fill
                                            me-1
                                        "
                                    ></i>

                                    Alerte créée par
                                    l'administration
                                </div>

                                <label
                                    for="etudiant_id"
                                    class="field-label"
                                >
                                    Victime étudiante

                                    <span
                                        class="required-dot"
                                    >
                                        *
                                    </span>
                                </label>

                                <select
                                    id="etudiant_id"
                                    name="etudiant_id"
                                    class="v2-select"
                                    required
                                >

                                    <option value="">
                                        Sélectionner un étudiant
                                    </option>

                                    @if(isset($etudiants))

                                        @foreach($etudiants as $etudiant)

                                            <option
                                                value="{{ $etudiant->id }}"
                                            >
                                                {{ $etudiant->full_name }}
                                                —
                                                {{ $etudiant->code_permanent }}
                                            </option>

                                        @endforeach

                                    @endif

                                </select>

                            </div>

                        @endif


                        {{-- ===================================== --}}
                        {{-- ÉTAPE 1 --}}
                        {{-- ===================================== --}}

                        <section
                            class="
                                form-step
                                active
                            "
                            data-step="1"
                        >

                            <div class="step-heading">

                                <div
                                    class="
                                        step-heading-icon
                                    "
                                >
                                    <i
                                        class="
                                            bi
                                            bi-geo-alt-fill
                                        "
                                    ></i>
                                </div>

                                <h3>
                                    Où se trouve
                                    l'urgence ?
                                </h3>

                                <p>
                                    Nous utilisons votre
                                    position uniquement pour
                                    envoyer les secours au
                                    bon endroit.
                                </p>

                            </div>


                            <div class="gps-card">

                                <div
                                    class="gps-icon"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-crosshair
                                        "
                                    ></i>
                                </div>

                                <div
                                    class="gps-copy"
                                >

                                    <strong
                                        id="gps-title"
                                    >
                                        Recherche de
                                        votre position...
                                    </strong>

                                    <span
                                        id="gps-description"
                                    >
                                        Autorisez la
                                        géolocalisation si
                                        votre navigateur vous
                                        le demande.
                                    </span>

                                </div>

                                <button
                                    type="button"
                                    class="gps-action"
                                    onclick="getLocation()"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-crosshair
                                        "
                                    ></i>

                                    Me localiser
                                </button>

                            </div>


                            <div class="mb-3">

                                <label
                                    for="localisation"
                                    class="field-label"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-pin-map-fill
                                        "
                                    ></i>

                                    Adresse ou lieu

                                    <span
                                        class="required-dot"
                                    >
                                        *
                                    </span>
                                </label>

                                <input
                                    id="localisation"
                                    name="localisation"
                                    type="text"
                                    class="v2-input"
                                    placeholder="Campus, bâtiment, rue, quartier..."
                                    required
                                >

                                <div class="field-help">
                                    Vous pouvez corriger
                                    l'adresse si nécessaire.
                                </div>

                            </div>


                            <div class="mb-3">

                                <label
                                    for="point_rdv"
                                    class="field-label"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-flag-fill
                                        "
                                    ></i>

                                    Point de rendez-vous
                                </label>

                                <input
                                    id="point_rdv"
                                    name="point_rdv"
                                    type="text"
                                    class="v2-input"
                                    placeholder="Ex. portail principal, bâtiment B..."
                                >

                            </div>


                            <input
                                type="hidden"
                                id="latitude"
                                name="latitude"
                            >

                            <input
                                type="hidden"
                                id="longitude"
                                name="longitude"
                            >

                            <input
                                type="hidden"
                                id="precision_gps"
                                name="precision_gps"
                            >


                            <div class="wizard-actions">

                                <a
                                    href="{{ route('dashboard') }}"
                                    class="
                                        btn-v2-secondary
                                        text-decoration-none
                                    "
                                >
                                    <i
                                        class="
                                            bi
                                            bi-x-lg
                                        "
                                    ></i>

                                    Annuler
                                </a>


                                <button
                                    type="button"
                                    class="btn-v2-primary"
                                    onclick="nextStep()"
                                >
                                    Continuer

                                    <i
                                        class="
                                            bi
                                            bi-arrow-right
                                        "
                                    ></i>
                                </button>

                            </div>

                        </section>


                        {{-- ===================================== --}}
                        {{-- ÉTAPE 2 --}}
                        {{-- ===================================== --}}

                        <section
                            class="form-step"
                            data-step="2"
                        >

                            <div class="step-heading">

                                <div
                                    class="
                                        step-heading-icon
                                    "
                                >
                                    <i
                                        class="
                                            bi
                                            bi-heart-pulse-fill
                                        "
                                    ></i>
                                </div>

                                <h3>
                                    Que se passe-t-il ?
                                </h3>

                                <p>
                                    Donnez-nous seulement
                                    les informations utiles.
                                </p>

                            </div>


                            <div class="mb-4">

                                <label
                                    class="field-label"
                                >
                                    Type d'urgence
                                </label>

                                <div
                                    class="
                                        emergency-type-grid
                                    "
                                >

                                    <label
                                        class="emergency-type"
                                    >
                                        <input
                                            type="radio"
                                            name="type_urgence"
                                            value="malaise"
                                        >

                                        <span
                                            class="
                                                emergency-type-card
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-heart-pulse
                                                "
                                            ></i>

                                            <span>
                                                Malaise
                                            </span>
                                        </span>
                                    </label>


                                    <label
                                        class="emergency-type"
                                    >
                                        <input
                                            type="radio"
                                            name="type_urgence"
                                            value="accident"
                                        >

                                        <span
                                            class="
                                                emergency-type-card
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-bandaid
                                                "
                                            ></i>

                                            <span>
                                                Accident
                                            </span>
                                        </span>
                                    </label>


                                    <label
                                        class="emergency-type"
                                    >
                                        <input
                                            type="radio"
                                            name="type_urgence"
                                            value="respiration"
                                        >

                                        <span
                                            class="
                                                emergency-type-card
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-lungs
                                                "
                                            ></i>

                                            <span>
                                                Respiration
                                            </span>
                                        </span>
                                    </label>


                                    <label
                                        class="emergency-type"
                                    >
                                        <input
                                            type="radio"
                                            name="type_urgence"
                                            value="douleur"
                                        >

                                        <span
                                            class="
                                                emergency-type-card
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-activity
                                                "
                                            ></i>

                                            <span>
                                                Douleur
                                            </span>
                                        </span>
                                    </label>


                                    <label
                                        class="emergency-type"
                                    >
                                        <input
                                            type="radio"
                                            name="type_urgence"
                                            value="saignement"
                                        >

                                        <span
                                            class="
                                                emergency-type-card
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-droplet-fill
                                                "
                                            ></i>

                                            <span>
                                                Saignement
                                            </span>
                                        </span>
                                    </label>


                                    <label
                                        class="emergency-type"
                                    >
                                        <input
                                            type="radio"
                                            name="type_urgence"
                                            value="autre"
                                            checked
                                        >

                                        <span
                                            class="
                                                emergency-type-card
                                            "
                                        >
                                            <i
                                                class="
                                                    bi
                                                    bi-three-dots
                                                "
                                            ></i>

                                            <span>
                                                Autre
                                            </span>
                                        </span>
                                    </label>

                                </div>

                            </div>


                            <div class="mb-4">

                                <label
                                    for="description_etat"
                                    class="field-label"
                                >
                                    Description rapide

                                    <span
                                        class="required-dot"
                                    >
                                        *
                                    </span>
                                </label>

                                <textarea
                                    id="description_etat"
                                    name="description_etat"
                                    maxlength="1000"
                                    class="v2-textarea"
                                    placeholder="Ex. douleur abdominale intense depuis 10 minutes, difficulté à rester debout..."
                                    required
                                ></textarea>

                                <div
                                    class="
                                        d-flex
                                        justify-content-between
                                        field-help
                                    "
                                >
                                    <span>
                                        Minimum 10 caractères
                                    </span>

                                    <span
                                        id="char-count"
                                    >
                                        0 / 1000
                                    </span>
                                </div>

                            </div>


                            <div class="mb-4">

                                <label
                                    class="field-label"
                                >
                                    Niveau ressenti
                                </label>

                                <div
                                    class="urgency-grid"
                                >

                                    <label
                                        class="urgency-choice"
                                    >

                                        <input
                                            id="urgence_normale"
                                            type="radio"
                                            name="niveau_urgence"
                                            value="normale"
                                            checked
                                        >

                                        <span
                                            class="urgency-card"
                                        >
                                            <strong>
                                                <span
                                                    class="urgency-indicator"
                                                    style="
                                                        background:#059669;
                                                    "
                                                ></span>

                                                Normal
                                            </strong>

                                            <small>
                                                État stable,
                                                sans signe
                                                immédiat de
                                                détresse.
                                            </small>
                                        </span>

                                    </label>


                                    <label
                                        class="urgency-choice"
                                    >

                                        <input
                                            id="urgence_elevee"
                                            type="radio"
                                            name="niveau_urgence"
                                            value="elevee"
                                        >

                                        <span
                                            class="urgency-card"
                                        >
                                            <strong>
                                                <span
                                                    class="urgency-indicator"
                                                    style="
                                                        background:#d97706;
                                                    "
                                                ></span>

                                                Élevé
                                            </strong>

                                            <small>
                                                Situation
                                                préoccupante,
                                                assistance rapide.
                                            </small>
                                        </span>

                                    </label>


                                    <label
                                        class="urgency-choice"
                                    >

                                        <input
                                            id="urgence_critique"
                                            type="radio"
                                            name="niveau_urgence"
                                            value="critique"
                                        >

                                        <span
                                            class="urgency-card"
                                        >
                                            <strong>
                                                <span
                                                    class="urgency-indicator"
                                                    style="
                                                        background:#dc2626;
                                                    "
                                                ></span>

                                                Critique
                                            </strong>

                                            <small>
                                                Détresse
                                                potentiellement
                                                vitale.
                                            </small>
                                        </span>

                                    </label>

                                </div>

                            </div>


                            <div class="row g-3">

                                <div class="col-md-6">

                                    <label
                                        for="telephone_contact"
                                        class="field-label"
                                    >
                                        <i
                                            class="
                                                bi
                                                bi-telephone-fill
                                            "
                                        ></i>

                                        Téléphone
                                    </label>

                                    <input
                                        id="telephone_contact"
                                        name="telephone_contact"
                                        type="text"
                                        class="v2-input"
                                        value="{{ old('telephone_contact', auth()->user()->telephone ?? '') }}"
                                        placeholder="+221..."
                                    >

                                </div>


                                <div class="col-md-6">

                                    <label
                                        for="premiers_soins"
                                        class="field-label"
                                    >
                                        <i
                                            class="
                                                bi
                                                bi-shield-plus
                                            "
                                        ></i>

                                        Soins déjà effectués
                                    </label>

                                    <input
                                        id="premiers_soins"
                                        name="premiers_soins"
                                        type="text"
                                        class="v2-input"
                                        placeholder="Ex. personne allongée, oxygène..."
                                    >

                                </div>

                            </div>


                            <div class="wizard-actions">

                                <button
                                    type="button"
                                    class="btn-v2-secondary"
                                    onclick="previousStep()"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-arrow-left
                                        "
                                    ></i>

                                    Retour
                                </button>


                                <button
                                    type="button"
                                    class="btn-v2-primary"
                                    onclick="nextStep()"
                                >
                                    Vérifier

                                    <i
                                        class="
                                            bi
                                            bi-arrow-right
                                        "
                                    ></i>
                                </button>

                            </div>

                        </section>


                        {{-- ===================================== --}}
                        {{-- ÉTAPE 3 --}}
                        {{-- ===================================== --}}

                        <section
                            class="form-step"
                            data-step="3"
                        >

                            <div class="step-heading">

                                <div
                                    class="
                                        step-heading-icon
                                    "
                                >
                                    <i
                                        class="
                                            bi
                                            bi-check2-circle
                                        "
                                    ></i>
                                </div>

                                <h3>
                                    Vérifiez avant
                                    l'envoi
                                </h3>

                                <p>
                                    Une fois envoyée,
                                    l'alerte sera analysée
                                    et dispatchée
                                    automatiquement.
                                </p>

                            </div>


                            <div
                                class="
                                    dispatch-info
                                    mb-4
                                "
                            >

                                <div
                                    class="
                                        dispatch-info-icon
                                    "
                                >
                                    <i
                                        class="
                                            bi
                                            bi-truck-front-fill
                                        "
                                    ></i>
                                </div>

                                <div>
                                    <strong>
                                        Attribution automatique
                                    </strong>

                                    <p>
                                        Vous n'avez pas à
                                        choisir une ambulance.
                                        Le système recherche
                                        automatiquement la
                                        ressource disponible
                                        la plus adaptée.
                                    </p>
                                </div>

                            </div>


                            <div
                                class="review-list"
                            >

                                <div
                                    class="review-item"
                                >
                                    <div
                                        class="review-key"
                                    >
                                        Localisation
                                    </div>

                                    <div
                                        class="review-value"
                                        id="review-location"
                                    >
                                        —
                                    </div>
                                </div>


                                <div
                                    class="review-item"
                                >
                                    <div
                                        class="review-key"
                                    >
                                        Type
                                    </div>

                                    <div
                                        class="review-value"
                                        id="review-type"
                                    >
                                        —
                                    </div>
                                </div>


                                <div
                                    class="review-item"
                                >
                                    <div
                                        class="review-key"
                                    >
                                        Niveau
                                    </div>

                                    <div
                                        class="review-value"
                                        id="review-level"
                                    >
                                        —
                                    </div>
                                </div>


                                <div
                                    class="review-item"
                                >
                                    <div
                                        class="review-key"
                                    >
                                        Description
                                    </div>

                                    <div
                                        class="review-value"
                                        id="review-description"
                                    >
                                        —
                                    </div>
                                </div>


                                <div
                                    class="review-item"
                                >
                                    <div
                                        class="review-key"
                                    >
                                        Contact
                                    </div>

                                    <div
                                        class="review-value"
                                        id="review-phone"
                                    >
                                        —
                                    </div>
                                </div>

                            </div>


                            <div class="wizard-actions">

                                <button
                                    type="button"
                                    class="btn-v2-secondary"
                                    onclick="previousStep()"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-arrow-left
                                        "
                                    ></i>

                                    Modifier
                                </button>


                                <button
                                    type="button"
                                    class="btn-v2-emergency"
                                    onclick="openConfirmationModal()"
                                >
                                    <i
                                        class="
                                            bi
                                            bi-send-fill
                                        "
                                    ></i>

                                    Envoyer l'alerte
                                </button>

                            </div>

                        </section>

                    </form>

                </div>

            </div>

        </div>


        {{-- ===================================================== --}}
        {{-- CARTE --}}
        {{-- ===================================================== --}}

        <div class="col-lg-5 col-xl-4">

            <div
                class="
                    v2-card
                    map-card
                "
            >

                <div
                    class="map-header"
                >

                    <div
                        class="
                            map-header-title
                        "
                    >
                        <i
                            class="
                                bi
                                bi-map-fill
                                text-danger
                            "
                        ></i>

                        Votre position
                    </div>


                    <span
                        class="gps-state"
                        id="gps-status"
                    >
                        <i
                            class="
                                bi
                                bi-satellite
                            "
                        ></i>

                        GPS
                    </span>

                </div>


                <div id="map"></div>


                <div
                    class="map-footer"
                >
                    <i
                        class="
                            bi
                            bi-info-circle
                            me-1
                        "
                    ></i>

                    Déplacez le marqueur
                    ou touchez la carte pour
                    préciser votre position.
                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL DE CONFIRMATION --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="confirmationModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div
        class="
            modal-dialog
            modal-dialog-centered
        "
    >

        <div
            class="
                modal-content
                emergency-modal
            "
        >

            <div
                class="
                    modal-body
                    text-center
                    p-4
                    p-md-5
                "
            >

                <div
                    class="
                        modal-icon
                        red
                    "
                >
                    <i
                        class="
                            bi
                            bi-exclamation-triangle-fill
                        "
                    ></i>
                </div>

                <h4
                    class="
                        fw-bold
                        mb-2
                    "
                >
                    Envoyer cette alerte ?
                </h4>

                <p
                    class="
                        text-muted
                        mb-4
                    "
                >
                    Votre position et les
                    informations saisies seront
                    immédiatement transmises
                    au système d'urgence.
                </p>


                <div
                    class="
                        d-grid
                        gap-2
                    "
                >

                    <button
                        type="button"
                        class="btn-v2-emergency"
                        id="confirm-submit"
                    >
                        <i
                            class="
                                bi
                                bi-send-fill
                            "
                        ></i>

                        Oui, envoyer maintenant
                    </button>


                    <button
                        type="button"
                        class="btn-v2-secondary"
                        data-bs-dismiss="modal"
                    >
                        Continuer à vérifier
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL DISPATCH / CHARGEMENT --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="dispatchModal"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    aria-hidden="true"
>

    <div
        class="
            modal-dialog
            modal-dialog-centered
        "
    >

        <div
            class="
                modal-content
                emergency-modal
            "
        >

            <div
                class="
                    modal-body
                    text-center
                    p-4
                    p-md-5
                "
            >

                <div
                    class="dispatch-radar"
                >
                    <div
                        class="
                            dispatch-radar-center
                        "
                    >
                        <i
                            class="
                                bi
                                bi-truck-front-fill
                            "
                        ></i>
                    </div>
                </div>


                <h4
                    class="
                        fw-bold
                        mb-2
                    "
                >
                    Transmission de
                    l'alerte...
                </h4>

                <p
                    class="
                        text-muted
                        mb-0
                    "
                    id="dispatch-message"
                >
                    Nous validons votre demande
                    et recherchons une ambulance.
                </p>

            </div>

        </div>

    </div>

</div>


{{-- ============================================================= --}}
{{-- MODAL SUCCÈS --}}
{{-- ============================================================= --}}

<div
    class="modal fade"
    id="successModal"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    aria-hidden="true"
>

    <div
        class="
            modal-dialog
            modal-dialog-centered
        "
    >

        <div
            class="
                modal-content
                emergency-modal
            "
        >

            <div
                class="
                    modal-body
                    text-center
                    p-4
                    p-md-5
                "
            >

                <div
                    class="
                        modal-icon
                        green
                    "
                >
                    <i
                        class="
                            bi
                            bi-check-circle-fill
                        "
                    ></i>
                </div>


                <h4
                    class="
                        fw-bold
                        mb-2
                    "
                >
                    Alerte transmise
                </h4>


                <p
                    class="
                        text-muted
                        mb-2
                    "
                    id="success-message"
                >
                    Votre alerte a bien été
                    enregistrée.
                </p>


                <div
                    class="
                        dispatch-info
                        text-start
                        my-4
                    "
                >

                    <div
                        class="
                            dispatch-info-icon
                        "
                    >
                        <i
                            class="
                                bi
                                bi-shield-check
                            "
                        ></i>
                    </div>

                    <div>

                        <strong
                            id="success-dispatch-title"
                        >
                            Prise en charge du signalement
                        </strong>

                        <p
                            id="success-dispatch-text"
                        >
                            Vous allez être redirigé
                            vers le suivi de votre
                            alerte.
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    class="
                        btn-v2-primary
                        w-100
                    "
                    id="go-to-alert"
                >
                    <i
                        class="
                            bi
                            bi-activity
                        "
                    ></i>

                    Suivre mon alerte
                </button>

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
| VARIABLES
|--------------------------------------------------------------------------
*/

let map = null;
let marker = null;

let currentStep = 1;

let createdAlertId = null;

let confirmationModal = null;
let dispatchModal = null;
let successModal = null;


/*
|--------------------------------------------------------------------------
| COORDONNÉES PAR DÉFAUT
|--------------------------------------------------------------------------
|
| Bambey, et non les anciennes coordonnées proches de Dakar.
|
*/

const DEFAULT_LATITUDE =
    14.6968;

const DEFAULT_LONGITUDE =
    -16.4586;


/*
|--------------------------------------------------------------------------
| INITIALISATION
|--------------------------------------------------------------------------
*/

$(document).ready(
    function () {

        initMap();

        initModals();

        bindFormEvents();

        updateWizard();

        /*
         * Tentative immédiate de géolocalisation.
         */
        getLocation();

    }
);


/*
|--------------------------------------------------------------------------
| MODALS
|--------------------------------------------------------------------------
*/

function initModals()
{
    confirmationModal =
        new bootstrap.Modal(
            document.getElementById(
                'confirmationModal'
            )
        );


    dispatchModal =
        new bootstrap.Modal(
            document.getElementById(
                'dispatchModal'
            )
        );


    successModal =
        new bootstrap.Modal(
            document.getElementById(
                'successModal'
            )
        );


    $('#confirm-submit').on(
        'click',
        function () {

            confirmationModal.hide();

            submitAlert();

        }
    );


    $('#go-to-alert').on(
        'click',
        function () {

            redirectToCreatedAlert();

        }
    );
}


/*
|--------------------------------------------------------------------------
| CARTE
|--------------------------------------------------------------------------
*/

function initMap()
{
    map =
        L.map(
            'map'
        )
        .setView(
            [
                DEFAULT_LATITUDE,
                DEFAULT_LONGITUDE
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


    const emergencyIcon =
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
                            color:#fff;
                            border:4px solid #fff;
                            box-shadow:
                                0 8px 25px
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


    marker =
        L.marker(
            [
                DEFAULT_LATITUDE,
                DEFAULT_LONGITUDE
            ],
            {
                draggable:
                    true,

                icon:
                    emergencyIcon
            }
        )
        .addTo(
            map
        );


    marker.on(
        'dragend',
        function () {

            const position =
                marker.getLatLng();

            applyPosition(
                position.lat,
                position.lng,
                null,
                true
            );

        }
    );


    map.on(
        'click',
        function (event) {

            marker.setLatLng(
                event.latlng
            );

            applyPosition(
                event.latlng.lat,
                event.latlng.lng,
                null,
                true
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| GPS
|--------------------------------------------------------------------------
*/

function getLocation()
{
    if (
        !navigator.geolocation
    ) {

        setGpsState(
            'error',
            'GPS non disponible',
            'Saisissez votre adresse ou sélectionnez votre position sur la carte.'
        );

        return;
    }


    setGpsState(
        'loading',
        'Localisation en cours...',
        'Recherche de votre position précise.'
    );


    navigator
        .geolocation
        .getCurrentPosition(

            function (position) {

                const latitude =
                    position.coords.latitude;

                const longitude =
                    position.coords.longitude;

                const accuracy =
                    position.coords.accuracy;


                map.setView(
                    [
                        latitude,
                        longitude
                    ],
                    17
                );


                marker.setLatLng(
                    [
                        latitude,
                        longitude
                    ]
                );


                applyPosition(
                    latitude,
                    longitude,
                    accuracy,
                    true
                );


                setGpsState(
                    'success',
                    'Position détectée',
                    accuracy
                        ? `Précision estimée : ${Math.round(accuracy)} m`
                        : 'Votre position GPS est prête.'
                );

            },


            function () {

                setGpsState(
                    'error',
                    'Position non détectée',
                    'Autorisez le GPS ou placez manuellement le marqueur sur la carte.'
                );

            },


            {
                enableHighAccuracy:
                    true,

                timeout:
                    15000,

                maximumAge:
                    0
            }
        );
}


/*
|--------------------------------------------------------------------------
| APPLIQUER UNE POSITION
|--------------------------------------------------------------------------
*/

function applyPosition(
    latitude,
    longitude,
    accuracy = null,
    reverseGeocode = true
) {

    $('#latitude')
        .val(latitude);

    $('#longitude')
        .val(longitude);

    $('#precision_gps')
        .val(
            accuracy ?? ''
        );


    if (reverseGeocode) {

        reverseGeocodePosition(
            latitude,
            longitude
        );
    }
}


/*
|--------------------------------------------------------------------------
| REVERSE GEOCODING
|--------------------------------------------------------------------------
*/

function reverseGeocodePosition(
    latitude,
    longitude
) {

    const url =
        'https://nominatim.openstreetmap.org/reverse'
        + '?format=json'
        + '&lat='
        + encodeURIComponent(latitude)
        + '&lon='
        + encodeURIComponent(longitude)
        + '&zoom=18';


    $.get(url)

        .done(
            function (data) {

                if (
                    data
                    && data.display_name
                ) {

                    $('#localisation')
                        .val(
                            data.display_name
                        );

                }

            }
        )

        .fail(
            function () {

                /*
                 * Ne pas bloquer le formulaire.
                 */
                if (
                    !$('#localisation')
                        .val()
                        .trim()
                ) {

                    $('#localisation')
                        .val(
                            `${latitude}, ${longitude}`
                        );
                }

            }
        );
}


/*
|--------------------------------------------------------------------------
| ÉTAT GPS
|--------------------------------------------------------------------------
*/

function setGpsState(
    type,
    title,
    description
) {

    const iconMap = {

        loading:
            'bi-arrow-repeat',

        success:
            'bi-check-circle-fill',

        error:
            'bi-exclamation-triangle-fill'
    };


    $('#gps-title')
        .text(title);


    $('#gps-description')
        .text(description);


    $('#gps-status')
        .html(
            `
                <i
                    class="
                        bi
                        ${iconMap[type] || 'bi-satellite'}
                        ${type === 'loading' ? 'bi-spin' : ''}
                    "
                ></i>

                ${type === 'success'
                    ? 'Position prête'
                    : type === 'error'
                        ? 'À vérifier'
                        : 'Recherche'}
            `
        );
}


/*
|--------------------------------------------------------------------------
| WIZARD
|--------------------------------------------------------------------------
*/

function nextStep()
{
    if (
        !validateCurrentStep()
    ) {
        return;
    }


    if (
        currentStep < 3
    ) {

        currentStep++;

        if (
            currentStep === 3
        ) {
            populateReview();
        }

        updateWizard();
    }
}


function previousStep()
{
    if (
        currentStep > 1
    ) {

        currentStep--;

        updateWizard();
    }
}


function updateWizard()
{
    $('.form-step')
        .removeClass('active');


    $(
        `.form-step[data-step="${currentStep}"]`
    )
        .addClass('active');


    $('.progress-step')
        .each(
            function () {

                const number =
                    Number(
                        $(this)
                            .data('progress')
                    );


                $(this)
                    .toggleClass(
                        'active',
                        number === currentStep
                    );


                $(this)
                    .toggleClass(
                        'complete',
                        number < currentStep
                    );


                const numberElement =
                    $(this)
                        .find(
                            '.progress-number'
                        );


                if (
                    number < currentStep
                ) {

                    numberElement
                        .html(
                            '<i class="bi bi-check-lg"></i>'
                        );

                }
                else {

                    numberElement
                        .text(number);
                }

            }
        );


    window.scrollTo({
        top:
            $('.emergency-progress')
                .offset()
                .top - 100,

        behavior:
            'smooth'
    });
}


/*
|--------------------------------------------------------------------------
| VALIDATION DES ÉTAPES
|--------------------------------------------------------------------------
*/

function validateCurrentStep()
{
    clearError();


    if (
        currentStep === 1
    ) {

        const latitude =
            $('#latitude')
                .val();

        const longitude =
            $('#longitude')
                .val();

        const localisation =
            $('#localisation')
                .val()
                .trim();


        if (
            !latitude
            || !longitude
        ) {

            showError(
                'Veuillez définir votre position avec le GPS ou directement sur la carte.'
            );

            return false;
        }


        if (
            !localisation
        ) {

            showError(
                'Veuillez indiquer le lieu de l’urgence.'
            );

            $('#localisation')
                .trigger('focus');

            return false;
        }


        @if(auth()->user()->isAdmin())

            if (
                !$('#etudiant_id')
                    .val()
            ) {

                showError(
                    'Veuillez sélectionner l’étudiant concerné.'
                );

                return false;
            }

        @endif
    }


    if (
        currentStep === 2
    ) {

        const description =
            $('#description_etat')
                .val()
                .trim();


        if (
            description.length < 10
        ) {

            showError(
                'Décrivez brièvement l’état de la victime avec au moins 10 caractères.'
            );

            $('#description_etat')
                .trigger('focus');

            return false;
        }
    }


    return true;
}


/*
|--------------------------------------------------------------------------
| RÉCAPITULATIF
|--------------------------------------------------------------------------
*/

function populateReview()
{
    const type =
        $(
            'input[name="type_urgence"]:checked'
        )
        .closest(
            '.emergency-type'
        )
        .find(
            '.emergency-type-card span'
        )
        .text()
        .trim();


    const level =
        $(
            'input[name="niveau_urgence"]:checked'
        )
        .val();


    const levels = {
        normale:
            'Normal',

        elevee:
            'Élevé',

        critique:
            'Critique'
    };


    $('#review-location')
        .text(
            $('#localisation')
                .val()
                .trim()
            || '—'
        );


    $('#review-type')
        .text(
            type || 'Autre'
        );


    $('#review-level')
        .text(
            levels[level]
            || level
            || '—'
        );


    $('#review-description')
        .text(
            $('#description_etat')
                .val()
                .trim()
            || '—'
        );


    $('#review-phone')
        .text(
            $('#telephone_contact')
                .val()
                .trim()
            || 'Non renseigné'
        );
}


/*
|--------------------------------------------------------------------------
| CONFIRMATION
|--------------------------------------------------------------------------
*/

function openConfirmationModal()
{
    if (
        !validateCurrentStep()
    ) {
        return;
    }


    confirmationModal
        .show();
}


/*
|--------------------------------------------------------------------------
| SOUMISSION
|--------------------------------------------------------------------------
*/

function submitAlert()
{
    clearError();


    $('#confirm-submit')
        .prop(
            'disabled',
            true
        );


    /*
     * Afficher immédiatement l'état de traitement.
     */
    setTimeout(
        function () {

            dispatchModal
                .show();

        },
        180
    );


    const formData = {

        localisation:
            $('#localisation')
                .val()
                .trim(),

        latitude:
            $('#latitude')
                .val(),

        longitude:
            $('#longitude')
                .val(),

        precision_gps:
            $('#precision_gps')
                .val()
            || null,

        point_rdv:
            $('#point_rdv')
                .val()
                .trim(),

        type_urgence:
            $(
                'input[name="type_urgence"]:checked'
            )
            .val()
            || 'autre',

        description_etat:
            $('#description_etat')
                .val()
                .trim(),

        niveau_urgence:
            $(
                'input[name="niveau_urgence"]:checked'
            )
            .val()
            || 'normale',

        telephone_contact:
            $('#telephone_contact')
                .val()
                .trim(),

        premiers_soins:
            $('#premiers_soins')
                .val()
                .trim(),

        _token:
            $(
                'meta[name="csrf-token"]'
            )
            .attr('content')
    };


    @if(auth()->user()->isAdmin())

        formData.etudiant_id =
            $('#etudiant_id')
                .val();

    @endif


    $.ajax({

        url:
            '/alertes',

        method:
            'POST',

        headers: {

            'Accept':
                'application/json',

            'X-CSRF-TOKEN':
                $(
                    'meta[name="csrf-token"]'
                )
                .attr('content')
        },

        dataType:
            'json',

        data:
            formData,


        success: function (
            response
        ) {

            createdAlertId =
                response.data?.id
                || null;


            $('#success-message')
                .text(
                    response.message
                    || 'Votre alerte a été transmise.'
                );


            /*
             * Si le backend retourne une intervention,
             * le dispatch a réussi.
             */
            if (
                response.intervention
            ) {

                $('#success-dispatch-title')
                    .text(
                        'Ambulance affectée'
                    );


                $('#success-dispatch-text')
                    .text(
                        'Une équipe a été affectée. Vous pouvez maintenant suivre l’intervention.'
                    );

            }
            else {

                $('#success-dispatch-title')
                    .text(
                        'Recherche en cours'
                    );


                $('#success-dispatch-text')
                    .text(
                        'Votre alerte est enregistrée. Le système recherche une ressource disponible.'
                    );
            }


            setTimeout(
                function () {

                    dispatchModal
                        .hide();


                    setTimeout(
                        function () {

                            successModal
                                .show();

                        },
                        250
                    );

                },
                800
            );

        },


        error: function (
            xhr
        ) {

            console.error(
                'Erreur création alerte:',
                xhr.status,
                xhr.responseText
            );


            dispatchModal
                .hide();


            let message =
                'Impossible d’envoyer l’alerte.';


            if (
                xhr.status === 419
            ) {

                message =
                    'Votre session a expiré. Rechargez la page puis réessayez.';

            }
            else if (
                xhr.status === 401
            ) {

                message =
                    'Vous devez être connecté pour envoyer une alerte.';

            }
            else if (
                xhr.responseJSON?.errors
            ) {

                message =
                    Object
                        .values(
                            xhr.responseJSON.errors
                        )
                        .flat()
                        .join(' ');

            }
            else if (
                xhr.responseJSON?.message
            ) {

                message =
                    xhr.responseJSON.message;
            }


            showError(
                message
            );


            setTimeout(
                function () {

                    currentStep = 3;

                    updateWizard();

                },
                250
            );

        },


        complete: function () {

            $('#confirm-submit')
                .prop(
                    'disabled',
                    false
                );
        }

    });
}


/*
|--------------------------------------------------------------------------
| REDIRECTION
|--------------------------------------------------------------------------
*/

function redirectToCreatedAlert()
{
    if (
        createdAlertId
    ) {

        window.location.href =
            `/alertes/${createdAlertId}`;

        return;
    }


    window.location.href =
        '{{ route("alertes.index") }}';
}


/*
|--------------------------------------------------------------------------
| FORM EVENTS
|--------------------------------------------------------------------------
*/

function bindFormEvents()
{
    $('#description_etat')
        .on(
            'input',
            function () {

                const count =
                    $(this)
                        .val()
                        .length;


                $('#char-count')
                    .text(
                        `${count} / 1000`
                    );

            }
        );


    /*
     * Empêcher Enter de soumettre
     * accidentellement le formulaire.
     */
    $('#alerte-form')
        .on(
            'submit',
            function (event) {

                event.preventDefault();

            }
        );
}


/*
|--------------------------------------------------------------------------
| ERREURS
|--------------------------------------------------------------------------
*/

function showError(message)
{
    $('#form-error')
        .html(
            `
                <i
                    class="
                        bi
                        bi-exclamation-triangle-fill
                        me-2
                    "
                ></i>

                ${escapeHtml(message)}
            `
        )
        .stop(
            true,
            true
        )
        .fadeIn(180);


    $('html, body')
        .animate(
            {
                scrollTop:
                    $('#form-error')
                        .offset()
                        .top - 110
            },
            250
        );
}


function clearError()
{
    $('#form-error')
        .hide()
        .empty();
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
