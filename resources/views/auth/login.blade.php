{{-- resources/views/auth/login.blade.php --}}

@extends('layouts.app')

@section('title', 'Connexion | Urgences UADB')

@section('content')

<style>
    :root {
        --auth-red: #ef4444;
        --auth-red-dark: #b91c1c;
        --auth-red-deep: #7f1d1d;

        --auth-slate-950: #020617;
        --auth-slate-900: #0f172a;
        --auth-slate-800: #1e293b;
        --auth-slate-700: #334155;
        --auth-slate-600: #475569;
        --auth-slate-500: #64748b;
        --auth-slate-400: #94a3b8;
        --auth-slate-300: #cbd5e1;
        --auth-slate-200: #e2e8f0;
        --auth-slate-100: #f1f5f9;
        --auth-slate-50: #f8fafc;

        --auth-green: #10b981;
        --auth-blue: #3b82f6;
    }

    .auth-page {
        min-height: calc(100vh - 1px);

        position: relative;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 34px;

        overflow: hidden;

        background:
            radial-gradient(
                circle at 8% 15%,
                rgba(239, 68, 68, .16),
                transparent 30%
            ),
            radial-gradient(
                circle at 90% 85%,
                rgba(239, 68, 68, .10),
                transparent 28%
            ),
            linear-gradient(
                145deg,
                #020617 0%,
                #0f172a 48%,
                #111827 100%
            );
    }

    /*
    |--------------------------------------------------------------------------
    | BACKGROUND
    |--------------------------------------------------------------------------
    */

    .auth-grid-background {
        position: absolute;
        inset: 0;

        pointer-events: none;

        opacity: .16;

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

        mask-image:
            linear-gradient(
                to bottom,
                black,
                transparent 92%
            );
    }

    .auth-orb {
        position: absolute;

        border-radius: 999px;

        filter: blur(1px);

        pointer-events: none;

        animation:
            authOrbFloat
            10s ease-in-out infinite;
    }

    .auth-orb.one {
        width: 390px;
        height: 390px;

        top: -190px;
        right: 5%;

        background:
            radial-gradient(
                circle,
                rgba(239,68,68,.25),
                transparent 67%
            );
    }

    .auth-orb.two {
        width: 330px;
        height: 330px;

        bottom: -170px;
        left: 3%;

        background:
            radial-gradient(
                circle,
                rgba(59,130,246,.12),
                transparent 70%
            );

        animation-delay: -4s;
    }

    @keyframes authOrbFloat {
        0%,
        100% {
            transform:
                translate3d(0,0,0)
                scale(1);
        }

        50% {
            transform:
                translate3d(25px,-18px,0)
                scale(1.07);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHELL
    |--------------------------------------------------------------------------
    */

    .auth-shell {
        position: relative;
        z-index: 2;

        width: min(1080px, 100%);

        display: grid;

        grid-template-columns:
            minmax(0, 1.08fr)
            minmax(390px, .92fr);

        overflow: hidden;

        border:
            1px solid
            rgba(255,255,255,.11);

        border-radius: 30px;

        background:
            rgba(15,23,42,.74);

        box-shadow:
            0 40px 100px
            rgba(0,0,0,.42);

        backdrop-filter:
            blur(24px);

        -webkit-backdrop-filter:
            blur(24px);

        animation:
            authShellEnter
            .65s cubic-bezier(.2,.8,.2,1) both;
    }

    @keyframes authShellEnter {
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
    | LEFT
    |--------------------------------------------------------------------------
    */

    .auth-visual {
        position: relative;

        min-height: 650px;

        padding: 52px;

        display: flex;
        flex-direction: column;
        justify-content: space-between;

        overflow: hidden;

        color: white;

        background:
            linear-gradient(
                145deg,
                rgba(127,29,29,.90),
                rgba(69,10,10,.68)
            );
    }

    .auth-visual::before {
        content: '';

        position: absolute;
        inset: 0;

        background:
            radial-gradient(
                circle at 70% 15%,
                rgba(255,255,255,.13),
                transparent 25%
            ),
            linear-gradient(
                115deg,
                transparent 0 48%,
                rgba(255,255,255,.035) 49% 50%,
                transparent 51% 100%
            );

        background-size:
            auto,
            34px 34px;
    }

    .auth-brand {
        position: relative;
        z-index: 1;

        display: flex;
        align-items: center;

        gap: 12px;
    }

    .auth-brand-icon {
        position: relative;

        width: 52px;
        height: 52px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border:
            1px solid
            rgba(255,255,255,.20);

        border-radius: 17px;

        color: white;

        background:
            rgba(255,255,255,.11);

        box-shadow:
            inset 0 1px 0
            rgba(255,255,255,.15);
    }

    .auth-brand-icon i {
        font-size: 1.35rem;
    }

    .auth-brand-pulse {
        position: absolute;
        inset: -6px;

        border:
            1px solid
            rgba(255,255,255,.16);

        border-radius: 21px;

        animation:
            authBrandPulse
            2.2s ease-out infinite;
    }

    @keyframes authBrandPulse {
        0% {
            opacity: .7;
            transform: scale(.9);
        }

        100% {
            opacity: 0;
            transform: scale(1.35);
        }
    }

    .auth-brand strong {
        display: block;

        font-size: .9rem;
        font-weight: 900;

        letter-spacing: -.01em;
    }

    .auth-brand span {
        display: block;

        margin-top: 2px;

        color:
            rgba(255,255,255,.64);

        font-size: .62rem;

        font-weight: 600;
    }

    .auth-visual-content {
        position: relative;
        z-index: 1;

        max-width: 470px;
    }

    .auth-live {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        margin-bottom: 17px;

        padding:
            6px 10px;

        border:
            1px solid
            rgba(255,255,255,.15);

        border-radius: 999px;

        background:
            rgba(255,255,255,.08);

        font-size: .58rem;

        font-weight: 850;

        letter-spacing: .04em;

        text-transform: uppercase;
    }

    .auth-live-dot {
        width: 7px;
        height: 7px;

        border-radius: 999px;

        background: #4ade80;

        box-shadow:
            0 0 0 4px
            rgba(74,222,128,.12);

        animation:
            authLivePulse
            1.6s ease-in-out infinite;
    }

    @keyframes authLivePulse {
        50% {
            opacity: .38;
            transform: scale(.82);
        }
    }

    .auth-visual h1 {
        max-width: 450px;

        margin:
            0 0 16px;

        font-size:
            clamp(2.2rem, 4vw, 3.8rem);

        line-height: .98;

        letter-spacing: -.055em;

        font-weight: 950;
    }

    .auth-visual-description {
        max-width: 410px;

        margin: 0;

        color:
            rgba(255,255,255,.67);

        font-size: .82rem;

        line-height: 1.75;
    }

    /*
    |--------------------------------------------------------------------------
    | ECG
    |--------------------------------------------------------------------------
    */

    .auth-ecg {
        position: relative;

        height: 80px;

        margin:
            28px 0 4px;

        overflow: hidden;

        opacity: .8;

        mask-image:
            linear-gradient(
                to right,
                transparent,
                black 10% 90%,
                transparent
            );
    }

    .auth-ecg svg {
        position: absolute;

        width: 180%;
        height: 100%;

        animation:
            authEcgMove
            5.5s linear infinite;
    }

    @keyframes authEcgMove {
        from {
            transform:
                translateX(0);
        }

        to {
            transform:
                translateX(-44%);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | METRICS
    |--------------------------------------------------------------------------
    */

    .auth-metrics {
        position: relative;
        z-index: 1;

        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 10px;
    }

    .auth-metric {
        padding: 13px;

        border:
            1px solid
            rgba(255,255,255,.13);

        border-radius: 15px;

        background:
            rgba(255,255,255,.07);
    }

    .auth-metric-icon {
        color:
            rgba(255,255,255,.62);

        font-size: .74rem;
    }

    .auth-metric strong {
        display: block;

        margin-top: 8px;

        font-size: .76rem;

        font-weight: 850;
    }

    .auth-metric span {
        display: block;

        margin-top: 3px;

        color:
            rgba(255,255,255,.48);

        font-size: .54rem;
    }

    /*
    |--------------------------------------------------------------------------
    | FORM SIDE
    |--------------------------------------------------------------------------
    */

    .auth-form-side {
        min-height: 650px;

        display: flex;
        align-items: center;

        padding:
            48px 44px;

        background:
            rgba(248,250,252,.985);
    }

    .auth-form-container {
        width: 100%;

        max-width: 390px;

        margin: auto;
    }

    .auth-form-top {
        margin-bottom: 26px;
    }

    .auth-form-eyebrow {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 9px;

        color:
            var(--auth-red);

        font-size: .6rem;

        font-weight: 900;

        letter-spacing: .07em;

        text-transform: uppercase;
    }

    .auth-form-top h2 {
        margin:
            0 0 7px;

        color:
            var(--auth-slate-950);

        font-size: 1.75rem;

        font-weight: 950;

        letter-spacing: -.035em;
    }

    .auth-form-top p {
        margin: 0;

        color:
            var(--auth-slate-500);

        font-size: .72rem;

        line-height: 1.6;
    }

    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    .auth-alert {
        display: flex;

        align-items: flex-start;

        gap: 9px;

        margin-bottom: 17px;

        padding:
            11px 12px;

        border-radius: 11px;

        font-size: .64rem;

        line-height: 1.5;
    }

    .auth-alert.success {
        border: 1px solid #a7f3d0;

        color: #047857;

        background: #ecfdf5;
    }

    .auth-alert.danger {
        border: 1px solid #fecaca;

        color: #b91c1c;

        background: #fff1f2;
    }

    .auth-alert-errors {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    /*
    |--------------------------------------------------------------------------
    | FIELD
    |--------------------------------------------------------------------------
    */

    .auth-field {
        margin-bottom: 15px;
    }

    .auth-label {
        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 6px;

        color:
            var(--auth-slate-700);

        font-size: .64rem;

        font-weight: 850;
    }

    .auth-label-icon {
        display: inline-flex;

        align-items: center;

        gap: 6px;
    }

    .auth-label-icon i {
        color:
            var(--auth-red);

        font-size: .7rem;
    }

    .auth-input-wrap {
        position: relative;
    }

    .auth-input {
        width: 100%;
        height: 46px;

        padding:
            10px 13px 10px 42px;

        border:
            1.5px solid
            var(--auth-slate-200);

        border-radius: 12px;

        color:
            var(--auth-slate-900);

        background: white;

        outline: none;

        font-size: .72rem;

        transition:
            border-color .2s ease,
            box-shadow .2s ease,
            transform .2s ease;
    }

    .auth-input.has-toggle {
        padding-right: 46px;
    }

    .auth-input:focus {
        border-color:
            var(--auth-red);

        box-shadow:
            0 0 0 4px
            rgba(239,68,68,.08);
    }

    .auth-input.is-invalid {
        border-color: #ef4444;
    }

    .auth-input::placeholder {
        color:
            var(--auth-slate-400);
    }

    .auth-input-leading {
        position: absolute;

        left: 14px;
        top: 50%;

        transform:
            translateY(-50%);

        color:
            var(--auth-slate-400);

        font-size: .8rem;

        pointer-events: none;
    }

    .auth-password-toggle {
        position: absolute;

        right: 9px;
        top: 50%;

        width: 32px;
        height: 32px;

        transform:
            translateY(-50%);

        border: none;

        border-radius: 8px;

        color:
            var(--auth-slate-400);

        background: transparent;

        transition:
            .2s ease;
    }

    .auth-password-toggle:hover {
        color:
            var(--auth-red);

        background:
            #fff1f2;
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONS
    |--------------------------------------------------------------------------
    */

    .auth-options {
        display: flex;

        align-items: center;
        justify-content: space-between;

        gap: 12px;

        margin:
            3px 0 20px;
    }

    .auth-remember {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        color:
            var(--auth-slate-500);

        font-size: .62rem;

        cursor: pointer;
    }

    .auth-remember input {
        width: 16px;
        height: 16px;

        accent-color:
            var(--auth-red);
    }

    .auth-help-button {
        padding: 0;

        border: none;

        color:
            var(--auth-red);

        background: transparent;

        font-size: .61rem;

        font-weight: 800;
    }

    .auth-help {
        display: none;

        margin:
            -10px 0 17px;

        padding:
            9px 11px;

        border:
            1px solid
            var(--auth-slate-200);

        border-radius: 10px;

        color:
            var(--auth-slate-500);

        background:
            var(--auth-slate-50);

        font-size: .59rem;

        line-height: 1.5;
    }

    .auth-help.visible {
        display: block;

        animation:
            authHelpAppear
            .22s ease both;
    }

    @keyframes authHelpAppear {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SUBMIT
    |--------------------------------------------------------------------------
    */

    .auth-submit {
        width: 100%;
        height: 47px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 8px;

        border: none;

        border-radius: 12px;

        color: white;

        background:
            linear-gradient(
                135deg,
                var(--auth-red),
                var(--auth-red-dark)
            );

        box-shadow:
            0 11px 24px
            rgba(239,68,68,.20);

        font-size: .7rem;

        font-weight: 900;

        transition:
            transform .2s ease,
            box-shadow .2s ease;
    }

    .auth-submit:hover:not(:disabled) {
        transform:
            translateY(-2px);

        box-shadow:
            0 16px 32px
            rgba(239,68,68,.28);
    }

    .auth-submit:disabled {
        opacity: .75;

        cursor: wait;
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    .auth-register-block {
        margin-top: 22px;

        padding-top: 18px;

        border-top:
            1px solid
            var(--auth-slate-200);

        text-align: center;

        color:
            var(--auth-slate-500);

        font-size: .63rem;
    }

    .auth-register-block a {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        margin-left: 3px;

        color:
            var(--auth-red);

        font-weight: 900;

        text-decoration: none;
    }

    .auth-security {
        display: flex;

        align-items: center;
        justify-content: center;

        gap: 6px;

        margin-top: 18px;

        color:
            var(--auth-slate-400);

        font-size: .53rem;
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 900px) {
        .auth-page {
            padding: 20px;
        }

        .auth-shell {
            max-width: 520px;

            grid-template-columns: 1fr;
        }

        .auth-visual {
            min-height: auto;

            padding:
                28px;

            gap: 28px;
        }

        .auth-visual-content h1 {
            font-size: 2rem;
        }

        .auth-visual-description,
        .auth-ecg {
            display: none;
        }

        .auth-metrics {
            grid-template-columns:
                repeat(3,1fr);
        }

        .auth-form-side {
            min-height: auto;

            padding:
                35px 28px;
        }
    }

    @media (max-width: 520px) {
        .auth-page {
            padding: 0;

            align-items: stretch;
        }

        .auth-shell {
            min-height: 100vh;

            border: none;
            border-radius: 0;
        }

        .auth-visual {
            padding:
                23px 20px;
        }

        .auth-metrics {
            display: none;
        }

        .auth-form-side {
            padding:
                32px 21px;
        }

        .auth-form-top h2 {
            font-size: 1.5rem;
        }
    }
</style>


<div class="auth-page">

    <div class="auth-grid-background"></div>

    <div class="auth-orb one"></div>
    <div class="auth-orb two"></div>


    <div class="auth-shell">

        {{-- =====================================================
             VISUAL
        ====================================================== --}}

        <section class="auth-visual">

            <div class="auth-brand">

                <div class="auth-brand-icon">

                    <span class="auth-brand-pulse"></span>

                    <i class="bi bi-heart-pulse-fill"></i>

                </div>

                <div>
                    <strong>Urgences UADB</strong>
                    <span>Système de coordination médicale</span>
                </div>

            </div>


            <div class="auth-visual-content">

                <div class="auth-live">

                    <span class="auth-live-dot"></span>

                    Plateforme opérationnelle

                </div>

                <h1>
                    Chaque seconde
                    compte.
                </h1>

                <p class="auth-visual-description">
                    Accédez à votre espace sécurisé pour signaler,
                    coordonner et suivre les interventions d'urgence
                    sur le campus.
                </p>


                <div class="auth-ecg">

                    <svg
                        viewBox="0 0 900 100"
                        preserveAspectRatio="none"
                    >
                        <path
                            d="
                                M0,55
                                L100,55
                                L130,55
                                L145,25
                                L165,82
                                L190,10
                                L215,55
                                L300,55
                                L330,55
                                L345,30
                                L365,78
                                L390,15
                                L415,55
                                L500,55
                                L530,55
                                L545,25
                                L565,82
                                L590,10
                                L615,55
                                L700,55
                                L730,55
                                L745,30
                                L765,78
                                L790,15
                                L815,55
                                L900,55
                            "
                            fill="none"
                            stroke="rgba(255,255,255,.78)"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                </div>

            </div>


            <div class="auth-metrics">

                <div class="auth-metric">
                    <i class="bi bi-shield-check auth-metric-icon"></i>
                    <strong>Accès sécurisé</strong>
                    <span>Session & Sanctum</span>
                </div>

                <div class="auth-metric">
                    <i class="bi bi-broadcast auth-metric-icon"></i>
                    <strong>Temps réel</strong>
                    <span>Suivi opérationnel</span>
                </div>

                <div class="auth-metric">
                    <i class="bi bi-clock-history auth-metric-icon"></i>
                    <strong>24 / 7</strong>
                    <span>Service d'urgence</span>
                </div>

            </div>

        </section>


        {{-- =====================================================
             LOGIN FORM
        ====================================================== --}}

        <section class="auth-form-side">

            <div class="auth-form-container">

                <div class="auth-form-top">

                    <div class="auth-form-eyebrow">
                        <i class="bi bi-shield-lock-fill"></i>
                        Espace sécurisé
                    </div>

                    <h2>Connexion</h2>

                    <p>
                        Utilisez les identifiants associés à votre
                        compte Urgences UADB.
                    </p>

                </div>


                {{-- SUCCESS --}}

                @if(session('success'))

                    <div class="auth-alert success">

                        <i class="bi bi-check-circle-fill"></i>

                        <div>
                            {{ session('success') }}
                        </div>

                    </div>

                @endif


                {{-- ERRORS --}}

                @if($errors->any())

                    <div class="auth-alert danger">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        <div class="auth-alert-errors">

                            @foreach($errors->all() as $error)
                                <span>{{ $error }}</span>
                            @endforeach

                        </div>

                    </div>

                @endif


                <form
                    method="POST"
                    action="{{ route('login.submit') }}"
                    id="login-form"
                >

                    @csrf


                    {{-- EMAIL --}}

                    <div class="auth-field">

                        <label
                            for="email"
                            class="auth-label"
                        >

                            <span class="auth-label-icon">

                                <i class="bi bi-envelope-fill"></i>

                                Adresse email

                            </span>

                        </label>


                        <div class="auth-input-wrap">

                            <i class="
                                bi
                                bi-envelope
                                auth-input-leading
                            "></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="
                                    auth-input
                                    @error('email')
                                        is-invalid
                                    @enderror
                                "
                                placeholder="prenom.nom@uadb.edu.sn"
                                autocomplete="username"
                                autofocus
                                required
                            >

                        </div>

                    </div>


                    {{-- PASSWORD --}}

                    <div class="auth-field">

                        <label
                            for="password"
                            class="auth-label"
                        >

                            <span class="auth-label-icon">

                                <i class="bi bi-lock-fill"></i>

                                Mot de passe

                            </span>

                        </label>


                        <div class="auth-input-wrap">

                            <i class="
                                bi
                                bi-lock
                                auth-input-leading
                            "></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="
                                    auth-input
                                    has-toggle
                                    @error('password')
                                        is-invalid
                                    @enderror
                                "
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                required
                            >


                            <button
                                type="button"
                                id="toggle-password"
                                class="auth-password-toggle"
                                tabindex="-1"
                                aria-label="Afficher le mot de passe"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </button>

                        </div>

                    </div>


                    {{-- OPTIONS --}}

                    <div class="auth-options">

                        <label class="auth-remember">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                            >

                            Se souvenir de moi

                        </label>


                        <button
                            type="button"
                            id="forgot-help-button"
                            class="auth-help-button"
                        >
                            Mot de passe oublié ?
                        </button>

                    </div>


                    <div
                        id="forgot-help"
                        class="auth-help"
                    >
                     <a
    href="{{ route('password.request') }}"
    class="forgot-link"
>
    Mot de passe oublié ?
</a>    

                    </div>


                    {{-- SUBMIT --}}

                    <button
                        type="submit"
                        id="login-button"
                        class="auth-submit"
                    >

                        <span
                            id="login-button-icon"
                            class="d-inline-flex"
                        >
                            <i class="bi bi-box-arrow-in-right"></i>
                        </span>

                        <span id="login-button-label">
                            Se connecter
                        </span>

                    </button>


                    {{-- REGISTER --}}

                    <div class="auth-register-block">

                        Nouveau sur la plateforme ?

                        <a href="{{ route('register') }}">

                            Créer un compte étudiant

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>


                    <div class="auth-security">

                        <i class="bi bi-lock-fill"></i>

                        Connexion sécurisée et session protégée

                    </div>

                </form>

            </div>

        </section>

    </div>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | PASSWORD
    |--------------------------------------------------------------------------
    */

    const toggle =
        document.getElementById(
            'toggle-password'
        );

    const password =
        document.getElementById(
            'password'
        );

    toggle?.addEventListener(
        'click',
        () => {

            if (!password) {
                return;
            }

            const visible =
                password.type === 'text';

            password.type =
                visible
                    ? 'password'
                    : 'text';

            const icon =
                toggle.querySelector('i');

            icon?.classList.toggle(
                'bi-eye-fill',
                visible
            );

            icon?.classList.toggle(
                'bi-eye-slash-fill',
                !visible
            );

            toggle.setAttribute(
                'aria-label',
                visible
                    ? 'Afficher le mot de passe'
                    : 'Masquer le mot de passe'
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | FORGOT HELP
    |--------------------------------------------------------------------------
    */

    const forgotButton =
        document.getElementById(
            'forgot-help-button'
        );

    const forgotHelp =
        document.getElementById(
            'forgot-help'
        );

    forgotButton?.addEventListener(
        'click',
        () => {
            forgotHelp
                ?.classList
                .toggle('visible');
        }
    );


    /*
    |--------------------------------------------------------------------------
    | SUBMIT LOADING
    |--------------------------------------------------------------------------
    */

    const form =
        document.getElementById(
            'login-form'
        );

    const button =
        document.getElementById(
            'login-button'
        );

    const label =
        document.getElementById(
            'login-button-label'
        );

    const icon =
        document.getElementById(
            'login-button-icon'
        );

    form?.addEventListener(
        'submit',
        () => {

            if (!button) {
                return;
            }

            button.disabled = true;

            if (label) {
                label.textContent =
                    'Connexion...';
            }

            if (icon) {
                icon.innerHTML =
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
        }
    );
});
</script>

@endpush
