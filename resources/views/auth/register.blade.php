{{-- resources/views/auth/register.blade.php --}}

@extends('layouts.app')

@section('title', 'Inscription étudiant | Urgences UADB')

@section('content')

<style>
    :root {
        --reg-red: #ef4444;
        --reg-red-dark: #b91c1c;
        --reg-red-deep: #7f1d1d;

        --reg-slate-950: #020617;
        --reg-slate-900: #0f172a;
        --reg-slate-800: #1e293b;
        --reg-slate-700: #334155;
        --reg-slate-600: #475569;
        --reg-slate-500: #64748b;
        --reg-slate-400: #94a3b8;
        --reg-slate-300: #cbd5e1;
        --reg-slate-200: #e2e8f0;
        --reg-slate-100: #f1f5f9;
        --reg-slate-50: #f8fafc;
    }

    .register-v2-page {
        position: relative;

        min-height: 100vh;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 38px 24px;

        overflow: hidden;

        background:
            radial-gradient(
                circle at 10% 10%,
                rgba(239,68,68,.17),
                transparent 27%
            ),
            radial-gradient(
                circle at 92% 80%,
                rgba(59,130,246,.09),
                transparent 25%
            ),
            linear-gradient(
                145deg,
                #020617,
                #0f172a 52%,
                #111827
            );
    }

    /*
    |--------------------------------------------------------------------------
    | BACKGROUND
    |--------------------------------------------------------------------------
    */

    .register-v2-grid {
        position: absolute;
        inset: 0;

        opacity: .14;

        pointer-events: none;

        background-image:
            linear-gradient(
                rgba(255,255,255,.05) 1px,
                transparent 1px
            ),
            linear-gradient(
                90deg,
                rgba(255,255,255,.05) 1px,
                transparent 1px
            );

        background-size:
            48px 48px;
    }

    .register-v2-orb {
        position: absolute;

        width: 520px;
        height: 520px;

        border-radius: 999px;

        pointer-events: none;

        background:
            radial-gradient(
                circle,
                rgba(239,68,68,.17),
                transparent 68%
            );

        animation:
            registerOrb
            11s ease-in-out infinite;
    }

    .register-v2-orb.one {
        right: -170px;
        top: -170px;
    }

    .register-v2-orb.two {
        left: -230px;
        bottom: -230px;

        opacity: .65;

        animation-delay: -5s;
    }

    @keyframes registerOrb {
        50% {
            transform:
                translate(25px,-22px)
                scale(1.07);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHELL
    |--------------------------------------------------------------------------
    */

    .register-v2-shell {
        position: relative;
        z-index: 2;

        width: min(1120px, 100%);

        overflow: hidden;

        border:
            1px solid
            rgba(255,255,255,.10);

        border-radius: 30px;

        background:
            rgba(248,250,252,.985);

        box-shadow:
            0 40px 100px
            rgba(0,0,0,.42);

        animation:
            registerEnter
            .6s cubic-bezier(.2,.8,.2,1) both;
    }

    @keyframes registerEnter {
        from {
            opacity: 0;

            transform:
                translateY(24px)
                scale(.985);
        }

        to {
            opacity: 1;

            transform:
                translateY(0)
                scale(1);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | TOP
    |--------------------------------------------------------------------------
    */

    .register-v2-top {
        position: relative;

        overflow: hidden;

        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 20px;

        padding:
            28px 32px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #7f1d1d,
                #450a0a
            );
    }

    .register-v2-top::after {
        content: '';

        position: absolute;

        width: 340px;
        height: 340px;

        right: -120px;
        top: -180px;

        border-radius: 999px;

        background:
            rgba(255,255,255,.07);
    }

    .register-v2-brand {
        position: relative;
        z-index: 1;

        display: flex;

        align-items: center;

        gap: 13px;
    }

    .register-v2-brand-icon {
        width: 50px;
        height: 50px;

        display: flex;

        align-items: center;
        justify-content: center;

        border:
            1px solid
            rgba(255,255,255,.18);

        border-radius: 15px;

        background:
            rgba(255,255,255,.10);

        font-size: 1.25rem;
    }

    .register-v2-brand h1 {
        margin: 0;

        font-size: 1.15rem;

        font-weight: 950;

        letter-spacing: -.025em;
    }

    .register-v2-brand p {
        margin:
            4px 0 0;

        color:
            rgba(255,255,255,.62);

        font-size: .61rem;
    }

    .register-v2-top-status {
        position: relative;
        z-index: 1;

        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding:
            7px 11px;

        border:
            1px solid
            rgba(255,255,255,.14);

        border-radius: 999px;

        background:
            rgba(255,255,255,.08);

        font-size: .57rem;

        font-weight: 850;

        text-transform: uppercase;
    }

    .register-v2-status-dot {
        width: 7px;
        height: 7px;

        border-radius: 999px;

        background: #4ade80;

        animation:
            registerDot
            1.5s ease-in-out infinite;
    }

    @keyframes registerDot {
        50% {
            opacity: .35;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CONTENT
    |--------------------------------------------------------------------------
    */

    .register-v2-content {
        display: grid;

        grid-template-columns:
            minmax(0,1fr)
            285px;

        gap: 25px;

        padding:
            30px 32px 32px;
    }

    /*
    |--------------------------------------------------------------------------
    | FORM HEADER
    |--------------------------------------------------------------------------
    */

    .register-v2-heading {
        margin-bottom: 23px;
    }

    .register-v2-eyebrow {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 7px;

        color:
            var(--reg-red);

        font-size: .57rem;

        font-weight: 900;

        letter-spacing: .06em;

        text-transform: uppercase;
    }

    .register-v2-heading h2 {
        margin:
            0 0 6px;

        color:
            var(--reg-slate-950);

        font-size: 1.55rem;

        font-weight: 950;

        letter-spacing: -.035em;
    }

    .register-v2-heading p {
        max-width: 600px;

        margin: 0;

        color:
            var(--reg-slate-500);

        font-size: .68rem;

        line-height: 1.6;
    }

    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    .register-v2-alert {
        display: flex;

        align-items: flex-start;

        gap: 9px;

        margin-bottom: 19px;

        padding:
            11px 13px;

        border:
            1px solid #fecaca;

        border-radius: 11px;

        color: #b91c1c;

        background: #fff1f2;

        font-size: .62rem;

        line-height: 1.5;
    }

    .register-v2-alert-errors {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    /*
    |--------------------------------------------------------------------------
    | SECTION
    |--------------------------------------------------------------------------
    */

    .register-v2-section {
        margin-bottom: 22px;

        padding-bottom: 4px;
    }

    .register-v2-section-title {
        display: flex;

        align-items: center;

        gap: 8px;

        margin-bottom: 13px;

        color:
            var(--reg-slate-800);

        font-size: .65rem;

        font-weight: 900;
    }

    .register-v2-section-icon {
        width: 27px;
        height: 27px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border-radius: 8px;

        color:
            var(--reg-red);

        background: #fff1f2;

        font-size: .68rem;
    }

    /*
    |--------------------------------------------------------------------------
    | FIELDS
    |--------------------------------------------------------------------------
    */

    .register-v2-field {
        margin-bottom: 14px;
    }

    .register-v2-label {
        display: block;

        margin-bottom: 6px;

        color:
            var(--reg-slate-700);

        font-size: .61rem;

        font-weight: 850;
    }

    .register-v2-required {
        color:
            var(--reg-red);
    }

    .register-v2-input-wrap {
        position: relative;
    }

    .register-v2-input {
        width: 100%;
        height: 44px;

        padding:
            9px 12px;

        border:
            1.5px solid
            var(--reg-slate-200);

        border-radius: 11px;

        color:
            var(--reg-slate-900);

        background: white;

        outline: none;

        font-size: .69rem;

        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            background .2s ease;
    }

    .register-v2-input.with-icon {
        padding-left: 40px;
    }

    .register-v2-input.with-toggle {
        padding-right: 43px;
    }

    .register-v2-input:focus {
        border-color:
            var(--reg-red);

        box-shadow:
            0 0 0 4px
            rgba(239,68,68,.07);
    }

    .register-v2-input.is-invalid {
        border-color: #ef4444;
    }

    .register-v2-input::placeholder {
        color:
            var(--reg-slate-400);
    }

    .register-v2-leading {
        position: absolute;

        left: 13px;
        top: 50%;

        transform:
            translateY(-50%);

        color:
            var(--reg-slate-400);

        font-size: .75rem;
    }

    .register-v2-password-toggle {
        position: absolute;

        right: 8px;
        top: 50%;

        width: 31px;
        height: 31px;

        transform:
            translateY(-50%);

        border: none;

        border-radius: 8px;

        color:
            var(--reg-slate-400);

        background: transparent;
    }

    .register-v2-password-toggle:hover {
        color:
            var(--reg-red);

        background:
            #fff1f2;
    }

    .register-v2-hint {
        margin-top: 5px;

        color:
            var(--reg-slate-400);

        font-size: .53rem;

        line-height: 1.45;
    }

    /*
    |--------------------------------------------------------------------------
    | PASSWORD STRENGTH
    |--------------------------------------------------------------------------
    */

    .register-v2-strength {
        display: grid;

        grid-template-columns:
            repeat(4,1fr);

        gap: 4px;

        margin-top: 7px;
    }

    .register-v2-strength-bar {
        height: 3px;

        border-radius: 999px;

        background:
            var(--reg-slate-200);

        transition:
            background .25s ease;
    }

    .register-v2-strength-label {
        min-height: 16px;

        margin-top: 5px;

        color:
            var(--reg-slate-400);

        font-size: .52rem;
    }

    .register-v2-match {
        margin-top: 5px;

        font-size: .53rem;
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT
    |--------------------------------------------------------------------------
    */

    .register-v2-submit {
        width: 100%;
        height: 47px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 8px;

        margin-top: 5px;

        border: none;

        border-radius: 12px;

        color: white;

        background:
            linear-gradient(
                135deg,
                var(--reg-red),
                var(--reg-red-dark)
            );

        box-shadow:
            0 11px 25px
            rgba(239,68,68,.20);

        font-size: .69rem;

        font-weight: 900;

        transition:
            transform .2s ease,
            box-shadow .2s ease;
    }

    .register-v2-submit:hover:not(:disabled) {
        transform:
            translateY(-2px);

        box-shadow:
            0 16px 31px
            rgba(239,68,68,.28);
    }

    .register-v2-submit:disabled {
        opacity: .72;
        cursor: wait;
    }

    .register-v2-login {
        margin-top: 17px;

        text-align: center;

        color:
            var(--reg-slate-500);

        font-size: .59rem;
    }

    .register-v2-login a {
        margin-left: 3px;

        color:
            var(--reg-red);

        font-weight: 900;

        text-decoration: none;
    }

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR
    |--------------------------------------------------------------------------
    */

    .register-v2-sidebar {
        display: flex;

        flex-direction: column;

        gap: 13px;
    }

    .register-v2-side-card {
        padding: 16px;

        border:
            1px solid
            var(--reg-slate-200);

        border-radius: 15px;

        background:
            var(--reg-slate-50);
    }

    .register-v2-side-icon {
        width: 33px;
        height: 33px;

        display: flex;

        align-items: center;
        justify-content: center;

        margin-bottom: 10px;

        border-radius: 9px;

        color:
            var(--reg-red);

        background: #fff1f2;

        font-size: .75rem;
    }

    .register-v2-side-card h3 {
        margin:
            0 0 5px;

        color:
            var(--reg-slate-800);

        font-size: .66rem;

        font-weight: 900;
    }

    .register-v2-side-card p {
        margin: 0;

        color:
            var(--reg-slate-500);

        font-size: .56rem;

        line-height: 1.55;
    }

    .register-v2-steps {
        padding: 17px;

        border-radius: 15px;

        color: white;

        background:
            linear-gradient(
                145deg,
                #1e293b,
                #0f172a
            );
    }

    .register-v2-steps h3 {
        margin:
            0 0 14px;

        font-size: .65rem;

        font-weight: 900;
    }

    .register-v2-step {
        position: relative;

        display: flex;

        gap: 10px;

        padding-bottom: 14px;
    }

    .register-v2-step:last-child {
        padding-bottom: 0;
    }

    .register-v2-step:not(:last-child)::before {
        content: '';

        position: absolute;

        left: 12px;
        top: 24px;
        bottom: 0;

        width: 1px;

        background:
            rgba(255,255,255,.14);
    }

    .register-v2-step-number {
        position: relative;
        z-index: 1;

        width: 25px;
        height: 25px;

        display: flex;

        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border:
            1px solid
            rgba(255,255,255,.18);

        border-radius: 8px;

        color: white;

        background:
            rgba(255,255,255,.09);

        font-size: .53rem;

        font-weight: 900;
    }

    .register-v2-step strong {
        display: block;

        margin-top: 2px;

        font-size: .58rem;
    }

    .register-v2-step span {
        display: block;

        margin-top: 3px;

        color:
            rgba(255,255,255,.48);

        font-size: .51rem;

        line-height: 1.4;
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 900px) {
        .register-v2-content {
            grid-template-columns: 1fr;
        }

        .register-v2-sidebar {
            display: grid;

            grid-template-columns:
                repeat(2,1fr);
        }

        .register-v2-steps {
            grid-column:
                1 / -1;
        }
    }

    @media (max-width: 650px) {
        .register-v2-page {
            padding: 0;

            align-items: stretch;
        }

        .register-v2-shell {
            border: none;
            border-radius: 0;
        }

        .register-v2-top {
            align-items: flex-start;

            flex-direction: column;

            padding:
                23px 20px;
        }

        .register-v2-content {
            padding:
                26px 20px 30px;
        }

        .register-v2-sidebar {
            grid-template-columns: 1fr;
        }

        .register-v2-steps {
            grid-column: auto;
        }
    }
</style>


<div class="register-v2-page">

    <div class="register-v2-grid"></div>

    <div class="register-v2-orb one"></div>
    <div class="register-v2-orb two"></div>


    <div class="register-v2-shell">

        {{-- =====================================================
             TOP
        ====================================================== --}}

        <header class="register-v2-top">

            <div class="register-v2-brand">

                <div class="register-v2-brand-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>

                <div>
                    <h1>Urgences UADB</h1>

                    <p>
                        Plateforme de gestion des urgences universitaires
                    </p>
                </div>

            </div>


            <div class="register-v2-top-status">

                <span class="register-v2-status-dot"></span>

                Inscription étudiant

            </div>

        </header>


        <div class="register-v2-content">

            {{-- =================================================
                 FORM
            ================================================== --}}

            <main>

                <div class="register-v2-heading">

                    <div class="register-v2-eyebrow">
                        <i class="bi bi-person-plus-fill"></i>
                        Nouveau compte
                    </div>

                    <h2>Créer votre espace étudiant</h2>

                    <p>
                        Votre compte vous permettra de signaler une urgence,
                        de suivre vos alertes et de recevoir les mises à jour
                        liées aux interventions.
                    </p>

                </div>


                @if($errors->any())

                    <div class="register-v2-alert">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div class="register-v2-alert-errors">

                            @foreach($errors->all() as $error)
                                <span>{{ $error }}</span>
                            @endforeach

                        </div>

                    </div>

                @endif


                <form
                    method="POST"
                    action="{{ route('register.submit') }}"
                    id="register-form"
                >

                    @csrf


                    {{-- =========================================
                         IDENTITÉ
                    ========================================== --}}

                    <section class="register-v2-section">

                        <div class="register-v2-section-title">

                            <span class="register-v2-section-icon">
                                <i class="bi bi-person-vcard-fill"></i>
                            </span>

                            Identité

                        </div>


                        <div class="row g-3">

                            <div class="col-sm-6">

                                <div class="register-v2-field">

                                    <label
                                        for="prenom"
                                        class="register-v2-label"
                                    >
                                        Prénom
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-person
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="text"
                                            id="prenom"
                                            name="prenom"
                                            value="{{ old('prenom') }}"
                                            class="
                                                register-v2-input
                                                with-icon
                                                @error('prenom')
                                                    is-invalid
                                                @enderror
                                            "
                                            placeholder="Ex : Awa"
                                            maxlength="255"
                                            autocomplete="given-name"
                                            required
                                        >

                                    </div>

                                </div>

                            </div>


                            <div class="col-sm-6">

                                <div class="register-v2-field">

                                    <label
                                        for="nom"
                                        class="register-v2-label"
                                    >
                                        Nom
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-person
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="text"
                                            id="nom"
                                            name="nom"
                                            value="{{ old('nom') }}"
                                            class="
                                                register-v2-input
                                                with-icon
                                                @error('nom')
                                                    is-invalid
                                                @enderror
                                            "
                                            placeholder="Ex : DIOP"
                                            maxlength="255"
                                            autocomplete="family-name"
                                            required
                                        >

                                    </div>

                                </div>

                            </div>


                            <div class="col-sm-6">

                                <div class="register-v2-field">

                                    <label
                                        for="code_permanent"
                                        class="register-v2-label"
                                    >
                                        Code permanent
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-fingerprint
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="text"
                                            id="code_permanent"
                                            name="code_permanent"
                                            value="{{ old('code_permanent') }}"
                                            class="
                                                register-v2-input
                                                with-icon
                                                @error('code_permanent')
                                                    is-invalid
                                                @enderror
                                            "
                                            placeholder="Ex : ETU2026001"
                                            maxlength="20"
                                            autocomplete="off"
                                            required
                                        >

                                    </div>

                                    <div class="register-v2-hint">
                                        Le code sera automatiquement enregistré en majuscules.
                                    </div>

                                </div>

                            </div>


                            <div class="col-sm-6">

                                <div class="register-v2-field">

                                    <label
                                        for="telephone"
                                        class="register-v2-label"
                                    >
                                        Téléphone
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-telephone
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="tel"
                                            id="telephone"
                                            name="telephone"
                                            value="{{ old('telephone') }}"
                                            class="
                                                register-v2-input
                                                with-icon
                                                @error('telephone')
                                                    is-invalid
                                                @enderror
                                            "
                                            placeholder="+221 77 123 45 67"
                                            maxlength="20"
                                            autocomplete="tel"
                                            required
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- =========================================
                         SCOLARITÉ
                    ========================================== --}}

                    <section class="register-v2-section">

                        <div class="register-v2-section-title">

                            <span class="register-v2-section-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </span>

                            Scolarité

                        </div>


                        <div class="row g-3">

                            <div class="col-sm-4">

                                <div class="register-v2-field">

                                    <label
                                        for="classe"
                                        class="register-v2-label"
                                    >
                                        Niveau
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <select
                                        id="classe"
                                        name="classe"
                                        class="
                                            register-v2-input
                                            @error('classe')
                                                is-invalid
                                            @enderror
                                        "
                                        required
                                    >

                                        <option value="">
                                            Sélectionner
                                        </option>

                                        @foreach(
                                            [
                                                'L1' => 'Licence 1',
                                                'L2' => 'Licence 2',
                                                'L3' => 'Licence 3',
                                                'M1' => 'Master 1',
                                                'M2' => 'Master 2',
                                            ]
                                            as $value => $label
                                        )

                                            <option
                                                value="{{ $value }}"
                                                @selected(
                                                    old('classe') === $value
                                                )
                                            >
                                                {{ $value }} — {{ $label }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            <div class="col-sm-8">

                                <div class="register-v2-field">

                                    <label
                                        for="filiere"
                                        class="register-v2-label"
                                    >
                                        Filière
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-book
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="text"
                                            id="filiere"
                                            name="filiere"
                                            value="{{ old('filiere') }}"
                                            class="
                                                register-v2-input
                                                with-icon
                                                @error('filiere')
                                                    is-invalid
                                                @enderror
                                            "
                                            placeholder="Ex : Informatique"
                                            maxlength="255"
                                            required
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- =========================================
                         ACCÈS
                    ========================================== --}}

                    <section class="register-v2-section">

                        <div class="register-v2-section-title">

                            <span class="register-v2-section-icon">
                                <i class="bi bi-shield-lock-fill"></i>
                            </span>

                            Accès au compte

                        </div>


                        <div class="register-v2-field">

                            <label
                                for="email"
                                class="register-v2-label"
                            >
                                Adresse email
                                <span class="register-v2-required">*</span>
                            </label>

                            <div class="register-v2-input-wrap">

                                <i class="
                                    bi
                                    bi-envelope
                                    register-v2-leading
                                "></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="
                                        register-v2-input
                                        with-icon
                                        @error('email')
                                            is-invalid
                                        @enderror
                                    "
                                    placeholder="prenom.nom@uadb.edu.sn"
                                    maxlength="255"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                        </div>


                        <div class="row g-3">

                            <div class="col-sm-6">

                                <div class="register-v2-field">

                                    <label
                                        for="password"
                                        class="register-v2-label"
                                    >
                                        Mot de passe
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-lock
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="
                                                register-v2-input
                                                with-icon
                                                with-toggle
                                                @error('password')
                                                    is-invalid
                                                @enderror
                                            "
                                            placeholder="Minimum 8 caractères"
                                            minlength="8"
                                            autocomplete="new-password"
                                            required
                                        >

                                        <button
                                            type="button"
                                            class="register-v2-password-toggle"
                                            data-password-toggle="password"
                                            tabindex="-1"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                    </div>


                                    <div class="register-v2-strength">

                                        <span
                                            class="register-v2-strength-bar"
                                            data-strength-bar="1"
                                        ></span>

                                        <span
                                            class="register-v2-strength-bar"
                                            data-strength-bar="2"
                                        ></span>

                                        <span
                                            class="register-v2-strength-bar"
                                            data-strength-bar="3"
                                        ></span>

                                        <span
                                            class="register-v2-strength-bar"
                                            data-strength-bar="4"
                                        ></span>

                                    </div>

                                    <div
                                        id="password-strength-label"
                                        class="register-v2-strength-label"
                                    ></div>

                                </div>

                            </div>


                            <div class="col-sm-6">

                                <div class="register-v2-field">

                                    <label
                                        for="password_confirmation"
                                        class="register-v2-label"
                                    >
                                        Confirmation
                                        <span class="register-v2-required">*</span>
                                    </label>

                                    <div class="register-v2-input-wrap">

                                        <i class="
                                            bi
                                            bi-shield-check
                                            register-v2-leading
                                        "></i>

                                        <input
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            class="
                                                register-v2-input
                                                with-icon
                                                with-toggle
                                            "
                                            placeholder="Confirmer le mot de passe"
                                            minlength="8"
                                            autocomplete="new-password"
                                            required
                                        >

                                        <button
                                            type="button"
                                            class="register-v2-password-toggle"
                                            data-password-toggle="password_confirmation"
                                            tabindex="-1"
                                        >
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                    </div>

                                    <div
                                        id="password-match"
                                        class="register-v2-match"
                                    ></div>

                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- =========================================
                         SUBMIT
                    ========================================== --}}

                    <button
                        type="submit"
                        id="register-submit"
                        class="register-v2-submit"
                    >

                        <span id="register-submit-icon">
                            <i class="bi bi-person-check-fill"></i>
                        </span>

                        <span id="register-submit-label">
                            Créer mon compte étudiant
                        </span>

                    </button>


                    <div class="register-v2-login">

                        Vous avez déjà un compte ?

                        <a href="{{ route('login') }}">
                            Se connecter
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </form>

            </main>


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside class="register-v2-sidebar">

                <section class="register-v2-side-card">

                    <div class="register-v2-side-icon">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>

                    <h3>Compte étudiant uniquement</h3>

                    <p>
                        L'inscription publique crée exclusivement
                        un compte avec le rôle étudiant.
                        Les comptes administrateurs et ambulanciers
                        sont créés par l'administration.
                    </p>

                </section>


                <section class="register-v2-side-card">

                    <div class="register-v2-side-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h3>Accès sécurisé</h3>

                    <p>
                        Votre mot de passe est stocké sous forme
                        de hash et n'est jamais conservé en clair
                        par l'application.
                    </p>

                </section>


                <section class="register-v2-steps">

                    <h3>Après votre inscription</h3>


                    <div class="register-v2-step">

                        <div class="register-v2-step-number">
                            1
                        </div>

                        <div>
                            <strong>Connexion</strong>

                            <span>
                                Utilisez votre email et le mot de passe choisi.
                            </span>
                        </div>

                    </div>


                    <div class="register-v2-step">

                        <div class="register-v2-step-number">
                            2
                        </div>

                        <div>
                            <strong>Signalement</strong>

                            <span>
                                Déclarez rapidement une situation d'urgence.
                            </span>
                        </div>

                    </div>


                    <div class="register-v2-step">

                        <div class="register-v2-step-number">
                            3
                        </div>

                        <div>
                            <strong>Suivi temps réel</strong>

                            <span>
                                Recevez les changements de statut
                                liés à l'intervention.
                            </span>
                        </div>

                    </div>

                </section>

            </aside>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | PASSWORD VISIBILITY
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-password-toggle]'
        )
        .forEach(button => {

            button.addEventListener(
                'click',
                () => {

                    const input =
                        document.getElementById(
                            button.dataset.passwordToggle
                        );

                    if (!input) {
                        return;
                    }

                    const visible =
                        input.type === 'text';

                    input.type =
                        visible
                            ? 'password'
                            : 'text';

                    const icon =
                        button.querySelector('i');

                    icon?.classList.toggle(
                        'bi-eye-fill',
                        visible
                    );

                    icon?.classList.toggle(
                        'bi-eye-slash-fill',
                        !visible
                    );
                }
            );
        });


    /*
    |--------------------------------------------------------------------------
    | CODE PERMANENT
    |--------------------------------------------------------------------------
    */

    const codePermanent =
        document.getElementById(
            'code_permanent'
        );

    codePermanent?.addEventListener(
        'input',
        () => {

            const start =
                codePermanent.selectionStart;

            const end =
                codePermanent.selectionEnd;

            codePermanent.value =
                codePermanent
                    .value
                    .toUpperCase();

            try {
                codePermanent.setSelectionRange(
                    start,
                    end
                );
            } catch (_) {
                // Rien.
            }
        }
    );


    /*
    |--------------------------------------------------------------------------
    | PASSWORD STRENGTH
    |--------------------------------------------------------------------------
    */

    const password =
        document.getElementById(
            'password'
        );

    const confirmation =
        document.getElementById(
            'password_confirmation'
        );

    const strengthLabel =
        document.getElementById(
            'password-strength-label'
        );

    const matchLabel =
        document.getElementById(
            'password-match'
        );

    const bars =
        Array.from(
            document.querySelectorAll(
                '[data-strength-bar]'
            )
        );

    const strengthColors = [
        '#ef4444',
        '#f97316',
        '#eab308',
        '#10b981',
    ];

    const strengthLabels = [
        'Faible',
        'Correct',
        'Bon',
        'Fort',
    ];


    function passwordScore(value) {

        if (!value) {
            return 0;
        }

        let score = 0;

        if (value.length >= 8) {
            score++;
        }

        if (
            value.length >= 12
        ) {
            score++;
        }

        if (
            /[A-Z]/.test(value)
            &&
            /[a-z]/.test(value)
        ) {
            score++;
        }

        if (
            /\d/.test(value)
            ||
            /[^A-Za-z0-9]/.test(value)
        ) {
            score++;
        }

        return Math.min(
            score,
            4
        );
    }


    function updateStrength() {

        if (!password) {
            return;
        }

        const value =
            password.value;

        const score =
            passwordScore(value);

        bars.forEach(
            (bar, index) => {

                bar.style.background =
                    index < score
                        ? strengthColors[
                            Math.max(
                                score - 1,
                                0
                            )
                        ]
                        : '#e2e8f0';
            }
        );

        if (!strengthLabel) {
            return;
        }

        if (!value) {
            strengthLabel.textContent =
                '';

            return;
        }

        const index =
            Math.max(
                score - 1,
                0
            );

        strengthLabel.textContent =
            'Sécurité : '
            + strengthLabels[index];

        strengthLabel.style.color =
            strengthColors[index];
    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD MATCH
    |--------------------------------------------------------------------------
    */

    function updateMatch() {

        if (
            !confirmation
            ||
            !password
            ||
            !matchLabel
        ) {
            return;
        }

        if (
            confirmation.value === ''
        ) {
            matchLabel.textContent =
                '';

            return;
        }

        if (
            password.value
            ===
            confirmation.value
        ) {
            matchLabel.textContent =
                '✓ Les mots de passe correspondent.';

            matchLabel.style.color =
                '#059669';

            return;
        }

        matchLabel.textContent =
            'Les mots de passe ne correspondent pas.';

        matchLabel.style.color =
            '#dc2626';
    }


    password?.addEventListener(
        'input',
        () => {
            updateStrength();
            updateMatch();
        }
    );

    confirmation?.addEventListener(
        'input',
        updateMatch
    );


    /*
    |--------------------------------------------------------------------------
    | SUBMIT
    |--------------------------------------------------------------------------
    */

    const form =
        document.getElementById(
            'register-form'
        );

    const submit =
        document.getElementById(
            'register-submit'
        );

    const submitIcon =
        document.getElementById(
            'register-submit-icon'
        );

    const submitLabel =
        document.getElementById(
            'register-submit-label'
        );

    form?.addEventListener(
        'submit',
        () => {

            if (!submit) {
                return;
            }

            submit.disabled =
                true;

            if (submitIcon) {
                submitIcon.innerHTML =
                    `
                        <span
                            class="
                                spinner-border
                                spinner-border-sm
                            "
                            aria-hidden="true"
                        ></span>
                    `;
            }

            if (submitLabel) {
                submitLabel.textContent =
                    'Création du compte...';
            }
        }
    );
});
</script>

@endpush
