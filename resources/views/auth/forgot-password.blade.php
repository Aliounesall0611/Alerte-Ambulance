{{-- resources/views/auth/forgot-password.blade.php --}}

@extends('layouts.app')

@section('title', 'Mot de passe oublié')

@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | PASSWORD RECOVERY V2
    |--------------------------------------------------------------------------
    */

    .forgot-page {
        --forgot-red: #dc2626;
        --forgot-red-dark: #991b1b;
        --forgot-red-soft: #fef2f2;

        --forgot-green: #10b981;
        --forgot-blue: #3b82f6;

        --forgot-dark: #020617;
        --forgot-slate-950: #0f172a;
        --forgot-slate-900: #1e293b;
        --forgot-slate-700: #334155;
        --forgot-slate-600: #475569;
        --forgot-slate-500: #64748b;
        --forgot-slate-400: #94a3b8;
        --forgot-slate-300: #cbd5e1;
        --forgot-slate-200: #e2e8f0;
        --forgot-slate-100: #f1f5f9;
        --forgot-slate-50: #f8fafc;

        --forgot-white: #ffffff;

        --forgot-shadow:
            0 30px 90px
            rgba(2, 6, 23, .28);

        --forgot-transition:
            all .25s
            cubic-bezier(.4, 0, .2, 1);

        position: relative;

        min-height:
            calc(100vh - 120px);

        display: grid;

        place-items: center;

        overflow: hidden;

        margin:
            -24px;

        padding:
            65px 22px;

        background:
            radial-gradient(
                circle at 10% 20%,
                rgba(220, 38, 38, .17),
                transparent 28%
            ),
            radial-gradient(
                circle at 88% 10%,
                rgba(37, 99, 235, .14),
                transparent 24%
            ),
            linear-gradient(
                135deg,
                #020617 0%,
                #0f172a 52%,
                #1e293b 100%
            );
    }


    /*
    |--------------------------------------------------------------------------
    | BACKGROUND
    |--------------------------------------------------------------------------
    */

    .forgot-grid {
        position: absolute;

        inset: 0;

        opacity: .11;

        background-image:
            linear-gradient(
                rgba(148, 163, 184, .17) 1px,
                transparent 1px
            ),
            linear-gradient(
                90deg,
                rgba(148, 163, 184, .17) 1px,
                transparent 1px
            );

        background-size:
            42px 42px;

        mask-image:
            linear-gradient(
                to bottom,
                black,
                transparent 90%
            );
    }


    .forgot-orb {
        position: absolute;

        border-radius: 50%;

        filter:
            blur(2px);

        animation:
            forgotFloat
            7s ease-in-out infinite;
    }


    .forgot-orb.one {
        width: 320px;
        height: 320px;

        top: -170px;
        right: -100px;

        border:
            1px solid
            rgba(239, 68, 68, .16);
    }


    .forgot-orb.two {
        width: 230px;
        height: 230px;

        left: -100px;
        bottom: -100px;

        background:
            rgba(37, 99, 235, .05);

        animation-delay:
            1.5s;
    }


    @keyframes forgotFloat {
        0%,
        100% {
            transform:
                translateY(0)
                scale(1);
        }

        50% {
            transform:
                translateY(-15px)
                scale(1.03);
        }
    }


    @keyframes forgotEnter {
        from {
            opacity: 0;

            transform:
                translateY(25px)
                scale(.98);
        }

        to {
            opacity: 1;

            transform:
                translateY(0)
                scale(1);
        }
    }


    @keyframes forgotPulse {
        0%,
        100% {
            opacity: 1;

            transform:
                scale(1);
        }

        50% {
            opacity: .4;

            transform:
                scale(.75);
        }
    }


    @keyframes forgotRadar {
        0% {
            opacity: .8;

            transform:
                scale(.3);
        }

        100% {
            opacity: 0;

            transform:
                scale(1.4);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SHELL
    |--------------------------------------------------------------------------
    */

    .forgot-shell {
        position: relative;

        z-index: 4;

        width:
            min(
                100%,
                970px
            );

        display: grid;

        grid-template-columns:
            .9fr 1.1fr;

        overflow: hidden;

        border:
            1px solid
            rgba(255, 255, 255, .1);

        border-radius:
            28px;

        background:
            rgba(255, 255, 255, .05);

        box-shadow:
            var(--forgot-shadow);

        backdrop-filter:
            blur(20px);

        animation:
            forgotEnter
            .6s ease both;
    }


    /*
    |--------------------------------------------------------------------------
    | LEFT
    |--------------------------------------------------------------------------
    */

    .forgot-aside {
        position: relative;

        overflow: hidden;

        display: flex;

        flex-direction: column;

        justify-content: space-between;

        padding:
            42px;

        color: white;

        background:
            linear-gradient(
                145deg,
                rgba(220, 38, 38, .97),
                rgba(127, 29, 29, .94)
            );
    }


    .forgot-aside::before {
        content: '';

        position: absolute;

        width: 350px;
        height: 350px;

        top: -230px;
        right: -160px;

        border:
            1px solid
            rgba(255, 255, 255, .16);

        border-radius: 50%;
    }


    .forgot-aside::after {
        content: '';

        position: absolute;

        width: 220px;
        height: 220px;

        left: -120px;
        bottom: -130px;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, .06);
    }


    .forgot-brand {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        gap: 11px;
    }


    .forgot-brand-icon {
        width: 43px;
        height: 43px;

        display: grid;

        place-items: center;

        border:
            1px solid
            rgba(255, 255, 255, .17);

        border-radius: 13px;

        background:
            rgba(255, 255, 255, .12);

        font-size: 1rem;
    }


    .forgot-brand strong {
        display: block;

        font-size: .85rem;

        font-weight: 900;
    }


    .forgot-brand span {
        display: block;

        margin-top: 2px;

        color:
            rgba(255, 255, 255, .56);

        font-size: .49rem;
    }


    .forgot-aside-main {
        position: relative;

        z-index: 2;

        padding:
            45px 0;
    }


    .forgot-lock-visual {
        position: relative;

        width: 92px;
        height: 92px;

        display: grid;

        place-items: center;

        margin-bottom: 25px;

        border:
            1px solid
            rgba(255, 255, 255, .16);

        border-radius: 27px;

        background:
            rgba(255, 255, 255, .1);

        font-size: 2rem;
    }


    .forgot-lock-visual::before,
    .forgot-lock-visual::after {
        content: '';

        position: absolute;

        inset: -17px;

        border:
            1px solid
            rgba(255, 255, 255, .14);

        border-radius: 35px;

        animation:
            forgotRadar
            2.4s infinite;
    }


    .forgot-lock-visual::after {
        animation-delay:
            1.2s;
    }


    .forgot-aside h1 {
        position: relative;

        z-index: 2;

        margin:
            0 0 13px;

        font-size:
            clamp(
                1.7rem,
                3vw,
                2.4rem
            );

        font-weight: 950;

        letter-spacing:
            -.045em;

        line-height: 1.08;
    }


    .forgot-aside-main p {
        max-width: 340px;

        margin: 0;

        color:
            rgba(255, 255, 255, .66);

        font-size: .68rem;

        line-height: 1.7;
    }


    .forgot-security {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: flex-start;

        gap: 9px;

        padding:
            12px;

        border:
            1px solid
            rgba(255, 255, 255, .12);

        border-radius: 13px;

        color:
            rgba(255, 255, 255, .63);

        background:
            rgba(255, 255, 255, .07);

        font-size: .52rem;

        line-height: 1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | FORM SIDE
    |--------------------------------------------------------------------------
    */

    .forgot-content {
        padding:
            clamp(
                31px,
                5vw,
                52px
            );

        background:
            white;
    }


    .forgot-content-heading {
        margin-bottom:
            27px;
    }


    .forgot-status {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        margin-bottom:
            10px;

        color:
            var(--forgot-green);

        font-size: .51rem;

        font-weight: 850;

        text-transform: uppercase;

        letter-spacing: .06em;
    }


    .forgot-status span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            var(--forgot-green);

        animation:
            forgotPulse
            1.4s infinite;
    }


    .forgot-content h2 {
        margin:
            0 0 8px;

        color:
            var(--forgot-slate-950);

        font-size:
            clamp(
                1.4rem,
                3vw,
                1.9rem
            );

        font-weight: 950;

        letter-spacing:
            -.04em;
    }


    .forgot-description {
        max-width: 470px;

        margin: 0;

        color:
            var(--forgot-slate-500);

        font-size: .63rem;

        line-height: 1.65;
    }


    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    .forgot-alert {
        display: flex;

        align-items: flex-start;

        gap: 9px;

        margin-bottom: 19px;

        padding:
            12px 14px;

        border-radius: 12px;

        font-size: .55rem;

        line-height: 1.55;
    }


    .forgot-alert.success {
        color: #065f46;

        border:
            1px solid #a7f3d0;

        background:
            #ecfdf5;
    }


    .forgot-alert.error {
        color: #991b1b;

        border:
            1px solid #fecaca;

        background:
            #fef2f2;
    }


    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    .forgot-field {
        margin-bottom:
            19px;
    }


    .forgot-label {
        display: flex;

        align-items: center;

        gap: 6px;

        margin-bottom:
            7px;

        color:
            var(--forgot-slate-700);

        font-size: .57rem;

        font-weight: 850;
    }


    .forgot-label i {
        color:
            var(--forgot-red);
    }


    .forgot-input-wrapper {
        position: relative;
    }


    .forgot-input-icon {
        position: absolute;

        left: 13px;
        top: 50%;

        transform:
            translateY(-50%);

        color:
            var(--forgot-slate-400);

        pointer-events: none;
    }


    .forgot-input {
        width: 100%;

        min-height: 48px;

        padding:
            11px 13px 11px 40px;

        border:
            1.5px solid
            var(--forgot-slate-200);

        border-radius: 12px;

        color:
            var(--forgot-slate-900);

        background:
            var(--forgot-slate-50);

        outline: none;

        font-size: .65rem;

        transition:
            var(--forgot-transition);
    }


    .forgot-input:focus {
        border-color:
            var(--forgot-red);

        background:
            white;

        box-shadow:
            0 0 0 4px
            rgba(220, 38, 38, .08);
    }


    .forgot-input.is-invalid {
        border-color:
            #ef4444;
    }


    .forgot-error {
        display: block;

        margin-top: 6px;

        color:
            #dc2626;

        font-size: .5rem;
    }


    .forgot-submit {
        width: 100%;

        min-height: 48px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 8px;

        border: 0;

        border-radius: 12px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );

        box-shadow:
            0 12px 30px
            rgba(220, 38, 38, .20);

        font-size: .62rem;

        font-weight: 900;

        transition:
            var(--forgot-transition);
    }


    .forgot-submit:hover {
        transform:
            translateY(-2px);

        box-shadow:
            0 16px 36px
            rgba(220, 38, 38, .28);
    }


    .forgot-submit:disabled {
        opacity: .65;

        transform: none;

        cursor: not-allowed;
    }


    .forgot-footer {
        display: flex;

        justify-content: center;

        margin-top:
            22px;

        padding-top:
            20px;

        border-top:
            1px solid
            var(--forgot-slate-100);
    }


    .forgot-back {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        color:
            var(--forgot-slate-500);

        font-size: .56rem;

        font-weight: 800;

        transition:
            var(--forgot-transition);
    }


    .forgot-back:hover {
        color:
            var(--forgot-red);

        transform:
            translateX(-2px);
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 850px) {

        .forgot-shell {
            max-width: 580px;

            grid-template-columns: 1fr;
        }


        .forgot-aside {
            padding:
                28px;

            min-height: auto;
        }


        .forgot-aside-main {
            padding:
                32px 0 15px;
        }


        .forgot-lock-visual {
            width: 65px;
            height: 65px;

            margin-bottom: 18px;

            border-radius: 19px;

            font-size: 1.4rem;
        }


        .forgot-security {
            display: none;
        }

    }


    @media (max-width: 575px) {

        .forgot-page {
            margin:
                -15px;

            padding:
                38px 13px;
        }


        .forgot-shell {
            border-radius:
                20px;
        }


        .forgot-content {
            padding:
                27px 20px;
        }

    }

</style>


<div class="forgot-page">

    <div class="forgot-grid"></div>

    <div class="forgot-orb one"></div>

    <div class="forgot-orb two"></div>


    <div class="forgot-shell">


        {{-- =====================================================
             LEFT
        ====================================================== --}}

        <aside class="forgot-aside">


            <div class="forgot-brand">

                <div class="forgot-brand-icon">

                    <i class="bi bi-heart-pulse-fill"></i>

                </div>

                <div>

                    <strong>
                        Urgences UADB
                    </strong>

                    <span>
                        Sécurité du compte
                    </span>

                </div>

            </div>


            <div class="forgot-aside-main">

                <div class="forgot-lock-visual">

                    <i class="bi bi-shield-lock-fill"></i>

                </div>


                <h1>

                    Récupérez votre
                    accès en toute sécurité.

                </h1>


                <p>

                    Indiquez l'adresse e-mail
                    associée à votre compte.
                    Si elle correspond à un compte actif,
                    nous vous transmettrons un lien sécurisé
                    permettant de choisir un nouveau mot de passe.

                </p>

            </div>


            <div class="forgot-security">

                <i class="bi bi-shield-check"></i>

                <span>

                    Pour votre sécurité,
                    nous ne confirmons jamais publiquement
                    si une adresse e-mail est enregistrée
                    dans la plateforme.

                </span>

            </div>

        </aside>


        {{-- =====================================================
             CONTENT
        ====================================================== --}}

        <main class="forgot-content">


            <div class="forgot-content-heading">

                <div class="forgot-status">

                    <span></span>

                    Récupération sécurisée

                </div>


                <h2>
                    Mot de passe oublié ?
                </h2>


                <p class="forgot-description">

                    Saisissez votre adresse e-mail.
                    Vous recevrez les instructions nécessaires
                    pour réinitialiser votre mot de passe.

                </p>

            </div>


            {{-- SUCCESS --}}

            @if(session('status'))

                <div class="forgot-alert success">

                    <i class="bi bi-check-circle-fill"></i>

                    <span>
                        {{ session('status') }}
                    </span>

                </div>

            @endif


            {{-- ERROR GLOBAL --}}

            @if(
                $errors->any()
                &&
                !$errors->has('email')
            )

                <div class="forgot-alert error">

                    <i class="bi bi-exclamation-circle-fill"></i>

                    <span>

                        Une erreur est survenue.
                        Veuillez vérifier votre saisie.

                    </span>

                </div>

            @endif


            <form
                action="{{ route('password.email') }}"
                method="POST"
                id="forgot-password-form"
            >

                @csrf


                <div class="forgot-field">

                    <label
                        for="email"
                        class="forgot-label"
                    >

                        <i class="bi bi-envelope-fill"></i>

                        Adresse e-mail

                    </label>


                    <div class="forgot-input-wrapper">

                        <i
                            class="
                                bi
                                bi-envelope
                                forgot-input-icon
                            "
                        ></i>


                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="
                                forgot-input
                                @error('email')
                                    is-invalid
                                @enderror
                            "
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            maxlength="255"
                            placeholder="prenom.nom@exemple.com"
                        >

                    </div>


                    @error('email')

                        <span class="forgot-error">

                            <i class="bi bi-exclamation-circle me-1"></i>

                            {{ $message }}

                        </span>

                    @enderror

                </div>


                <button
                    type="submit"
                    class="forgot-submit"
                    id="forgot-submit"
                >

                    <i class="bi bi-send-fill"></i>

                    Envoyer le lien de récupération

                </button>

            </form>


            <div class="forgot-footer">

                <a
                    href="{{ route('login') }}"
                    class="forgot-back"
                >

                    <i class="bi bi-arrow-left"></i>

                    Retour à la connexion

                </a>

            </div>

        </main>

    </div>

</div>

@endsection


@push('scripts')

<script>
'use strict';

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const form =
            document.getElementById(
                'forgot-password-form'
            );


        const button =
            document.getElementById(
                'forgot-submit'
            );


        form?.addEventListener(
            'submit',
            function () {

                if (!button) {
                    return;
                }


                button.disabled =
                    true;


                button.innerHTML = `

                    <span
                        class="
                            spinner-border
                            spinner-border-sm
                        "
                    ></span>

                    Envoi en cours...
                `;
            }
        );

    }
);
</script>

@endpush