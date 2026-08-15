{{-- resources/views/auth/reset-password.blade.php --}}

@extends('layouts.app')

@section('title', 'Nouveau mot de passe')

@section('content')

<style>
    .reset-page {
        --reset-red: #dc2626;
        --reset-red-dark: #991b1b;
        --reset-red-soft: #fef2f2;

        --reset-green: #059669;
        --reset-green-soft: #ecfdf5;

        --reset-blue: #2563eb;
        --reset-blue-soft: #eff6ff;

        --reset-dark: #020617;
        --reset-slate-950: #0f172a;
        --reset-slate-800: #1e293b;
        --reset-slate-700: #334155;
        --reset-slate-600: #475569;
        --reset-slate-500: #64748b;
        --reset-slate-400: #94a3b8;
        --reset-slate-200: #e2e8f0;
        --reset-slate-100: #f1f5f9;
        --reset-slate-50: #f8fafc;

        --reset-transition:
            all .25s
            cubic-bezier(.4, 0, .2, 1);

        position: relative;

        min-height:
            calc(100vh - 120px);

        display: grid;

        place-items: center;

        overflow: hidden;

        margin: -24px;

        padding:
            60px 22px;

        background:
            radial-gradient(
                circle at 10% 15%,
                rgba(220, 38, 38, .17),
                transparent 28%
            ),
            radial-gradient(
                circle at 90% 10%,
                rgba(37, 99, 235, .13),
                transparent 25%
            ),
            linear-gradient(
                135deg,
                #020617,
                #0f172a 55%,
                #1e293b
            );
    }


    .reset-grid {
        position: absolute;

        inset: 0;

        opacity: .1;

        background-image:
            linear-gradient(
                rgba(148, 163, 184, .16) 1px,
                transparent 1px
            ),
            linear-gradient(
                90deg,
                rgba(148, 163, 184, .16) 1px,
                transparent 1px
            );

        background-size:
            42px 42px;
    }


    @keyframes resetEnter {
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


    @keyframes resetPulse {
        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: .4;
            transform: scale(.75);
        }
    }


    .reset-shell {
        position: relative;

        z-index: 3;

        width:
            min(
                100%,
                650px
            );

        padding:
            clamp(
                26px,
                5vw,
                45px
            );

        border:
            1px solid
            rgba(255, 255, 255, .1);

        border-radius: 26px;

        background:
            white;

        box-shadow:
            0 30px 90px
            rgba(2, 6, 23, .32);

        animation:
            resetEnter
            .55s ease both;
    }


    .reset-brand {
        display: flex;

        align-items: center;

        gap: 10px;

        margin-bottom: 28px;
    }


    .reset-brand-icon {
        width: 42px;
        height: 42px;

        display: grid;

        place-items: center;

        border-radius: 13px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );

        box-shadow:
            0 10px 25px
            rgba(220, 38, 38, .23);
    }


    .reset-brand strong {
        display: block;

        color:
            var(--reset-slate-950);

        font-size: .78rem;

        font-weight: 900;
    }


    .reset-brand span {
        display: block;

        margin-top: 2px;

        color:
            var(--reset-slate-400);

        font-size: .48rem;
    }


    .reset-security-status {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 9px;

        color:
            var(--reset-green);

        font-size: .5rem;

        font-weight: 900;

        text-transform: uppercase;

        letter-spacing: .06em;
    }


    .reset-security-status span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            #10b981;

        animation:
            resetPulse 1.3s infinite;
    }


    .reset-shell h1 {
        margin:
            0 0 8px;

        color:
            var(--reset-slate-950);

        font-size:
            clamp(
                1.45rem,
                4vw,
                2rem
            );

        font-weight: 950;

        letter-spacing:
            -.04em;
    }


    .reset-description {
        margin:
            0 0 25px;

        color:
            var(--reset-slate-500);

        font-size: .62rem;

        line-height: 1.65;
    }


    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    .reset-alert {
        display: flex;

        align-items: flex-start;

        gap: 8px;

        margin-bottom: 17px;

        padding:
            11px 13px;

        border:
            1px solid #fecaca;

        border-radius: 11px;

        color: #991b1b;

        background:
            #fef2f2;

        font-size: .53rem;

        line-height: 1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | FIELD
    |--------------------------------------------------------------------------
    */

    .reset-field {
        margin-bottom: 15px;
    }


    .reset-label {
        display: flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 6px;

        color:
            var(--reset-slate-700);

        font-size: .56rem;

        font-weight: 850;
    }


    .reset-label i {
        color:
            var(--reset-red);
    }


    .reset-input-wrapper {
        position: relative;
    }


    .reset-input {
        width: 100%;

        min-height: 47px;

        padding:
            11px 42px 11px 13px;

        border:
            1.5px solid
            var(--reset-slate-200);

        border-radius: 12px;

        color:
            var(--reset-slate-950);

        background:
            var(--reset-slate-50);

        outline: none;

        font-size: .63rem;

        transition:
            var(--reset-transition);
    }


    .reset-input:focus {
        border-color:
            var(--reset-red);

        background: white;

        box-shadow:
            0 0 0 4px
            rgba(220, 38, 38, .08);
    }


    .reset-input[readonly] {
        color:
            var(--reset-slate-500);

        cursor: default;
    }


    .reset-input.is-invalid {
        border-color:
            #ef4444;
    }


    .reset-toggle {
        position: absolute;

        right: 9px;
        top: 50%;

        width: 29px;
        height: 29px;

        transform:
            translateY(-50%);

        display: grid;

        place-items: center;

        border: 0;

        border-radius: 8px;

        color:
            var(--reset-slate-400);

        background:
            transparent;

        cursor: pointer;
    }


    .reset-toggle:hover {
        color:
            var(--reset-red);

        background:
            var(--reset-red-soft);
    }


    .reset-error {
        display: block;

        margin-top: 5px;

        color:
            #dc2626;

        font-size: .48rem;
    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD STRENGTH
    |--------------------------------------------------------------------------
    */

    .password-meter {
        margin:
            6px 0 16px;
    }


    .password-meter-bars {
        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 5px;
    }


    .password-meter-bar {
        height: 4px;

        border-radius: 999px;

        background:
            var(--reset-slate-100);

        transition:
            var(--reset-transition);
    }


    .password-meter-bar.active.level-1 {
        background: #ef4444;
    }

    .password-meter-bar.active.level-2 {
        background: #f59e0b;
    }

    .password-meter-bar.active.level-3 {
        background: #3b82f6;
    }

    .password-meter-bar.active.level-4 {
        background: #10b981;
    }


    .password-meter-text {
        margin-top: 6px;

        color:
            var(--reset-slate-400);

        font-size: .47rem;
    }


    /*
    |--------------------------------------------------------------------------
    | SECURITY HINT
    |--------------------------------------------------------------------------
    */

    .reset-hint {
        display: flex;

        align-items: flex-start;

        gap: 8px;

        margin-bottom: 18px;

        padding:
            10px 12px;

        border:
            1px solid #bfdbfe;

        border-radius: 11px;

        color: #1e40af;

        background:
            var(--reset-blue-soft);

        font-size: .49rem;

        line-height: 1.55;
    }


    /*
    |--------------------------------------------------------------------------
    | SUBMIT
    |--------------------------------------------------------------------------
    */

    .reset-submit {
        width: 100%;

        min-height: 48px;

        display: flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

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
            rgba(220, 38, 38, .2);

        font-size: .61rem;

        font-weight: 900;

        transition:
            var(--reset-transition);
    }


    .reset-submit:hover {
        transform:
            translateY(-2px);

        box-shadow:
            0 16px 37px
            rgba(220, 38, 38, .28);
    }


    .reset-submit:disabled {
        opacity: .65;
        transform: none;
    }


    .reset-back {
        display: flex;

        justify-content: center;

        margin-top: 20px;
    }


    .reset-back a {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        color:
            var(--reset-slate-500);

        font-size: .53rem;

        font-weight: 800;
    }


    .reset-back a:hover {
        color:
            var(--reset-red);
    }


    @media (max-width: 575px) {

        .reset-page {
            margin: -15px;

            padding:
                35px 13px;
        }


        .reset-shell {
            border-radius: 19px;

            padding:
                27px 20px;
        }

    }
</style>


<div class="reset-page">

    <div class="reset-grid"></div>


    <main class="reset-shell">


        {{-- BRAND --}}

        <div class="reset-brand">

            <div class="reset-brand-icon">

                <i class="bi bi-heart-pulse-fill"></i>

            </div>

            <div>

                <strong>
                    Urgences UADB
                </strong>

                <span>
                    Réinitialisation sécurisée
                </span>

            </div>

        </div>


        <div class="reset-security-status">

            <span></span>

            Lien de récupération

        </div>


        <h1>
            Choisissez un nouveau mot de passe
        </h1>


        <p class="reset-description">

            Définissez un nouveau mot de passe
            pour retrouver l'accès à votre compte.

        </p>


        @if($errors->any())

            <div class="reset-alert">

                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>

                    <strong>
                        Réinitialisation impossible.
                    </strong>

                    <ul class="mb-0 mt-1 ps-3">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif


        <form
            action="{{ route('password.update') }}"
            method="POST"
            id="reset-password-form"
        >

            @csrf


            {{-- TOKEN --}}

            <input
                type="hidden"
                name="token"
                value="{{ $token }}"
            >


            {{-- EMAIL --}}

            <div class="reset-field">

                <label
                    for="email"
                    class="reset-label"
                >

                    <i class="bi bi-envelope-fill"></i>

                    Adresse e-mail

                </label>


                <input
                    type="email"
                    id="email"
                    name="email"
                    class="
                        reset-input
                        @error('email')
                            is-invalid
                        @enderror
                    "
                    value="{{ old('email', $email) }}"
                    required
                    autocomplete="email"
                    readonly
                >

            </div>


            {{-- PASSWORD --}}

            <div class="reset-field">

                <label
                    for="password"
                    class="reset-label"
                >

                    <i class="bi bi-key-fill"></i>

                    Nouveau mot de passe

                </label>


                <div class="reset-input-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="
                            reset-input
                            @error('password')
                                is-invalid
                            @enderror
                        "
                        required
                        minlength="8"
                        autofocus
                        autocomplete="new-password"
                        placeholder="Minimum 8 caractères"
                    >


                    <button
                        type="button"
                        class="reset-toggle"
                        data-target="password"
                        aria-label="Afficher le mot de passe"
                    >

                        <i class="bi bi-eye-fill"></i>

                    </button>

                </div>

            </div>


            {{-- METER --}}

            <div class="password-meter">

                <div class="password-meter-bars">

                    <div class="password-meter-bar"></div>

                    <div class="password-meter-bar"></div>

                    <div class="password-meter-bar"></div>

                    <div class="password-meter-bar"></div>

                </div>


                <div
                    class="password-meter-text"
                    id="password-meter-text"
                >

                    Saisissez votre nouveau mot de passe.

                </div>

            </div>


            {{-- CONFIRMATION --}}

            <div class="reset-field">

                <label
                    for="password_confirmation"
                    class="reset-label"
                >

                    <i class="bi bi-check-circle-fill"></i>

                    Confirmation

                </label>


                <div class="reset-input-wrapper">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="reset-input"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Répétez le nouveau mot de passe"
                    >


                    <button
                        type="button"
                        class="reset-toggle"
                        data-target="password_confirmation"
                        aria-label="Afficher la confirmation"
                    >

                        <i class="bi bi-eye-fill"></i>

                    </button>

                </div>

            </div>


            <div class="reset-hint">

                <i class="bi bi-shield-check"></i>

                <span>

                    Après la réinitialisation,
                    les anciens jetons d'accès API
                    associés à votre compte seront révoqués.

                </span>

            </div>


            <button
                type="submit"
                class="reset-submit"
                id="reset-submit"
            >

                <i class="bi bi-shield-check"></i>

                Réinitialiser mon mot de passe

            </button>

        </form>


        <div class="reset-back">

            <a href="{{ route('login') }}">

                <i class="bi bi-arrow-left"></i>

                Retour à la connexion

            </a>

        </div>

    </main>

</div>

@endsection


@push('scripts')

<script>
'use strict';

document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | AFFICHAGE MOT DE PASSE
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.reset-toggle'
            )
            .forEach(
                function (button) {

                    button.addEventListener(
                        'click',
                        function () {

                            const input =
                                document.getElementById(
                                    this.dataset.target
                                );


                            const icon =
                                this.querySelector('i');


                            if (!input) {
                                return;
                            }


                            const show =
                                input.type ===
                                'password';


                            input.type =
                                show
                                    ? 'text'
                                    : 'password';


                            icon
                                ?.classList
                                .toggle(
                                    'bi-eye-fill',
                                    !show
                                );


                            icon
                                ?.classList
                                .toggle(
                                    'bi-eye-slash-fill',
                                    show
                                );
                        }
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | FORCE VISUELLE
        |--------------------------------------------------------------------------
        */

        const password =
            document.getElementById(
                'password'
            );


        const bars =
            Array.from(
                document.querySelectorAll(
                    '.password-meter-bar'
                )
            );


        const meterText =
            document.getElementById(
                'password-meter-text'
            );


        password?.addEventListener(
            'input',
            function () {

                const value =
                    this.value;


                let score = 0;


                if (
                    value.length >= 8
                ) {
                    score++;
                }


                if (
                    /[a-z]/.test(value)
                    &&
                    /[A-Z]/.test(value)
                ) {
                    score++;
                }


                if (
                    /\d/.test(value)
                ) {
                    score++;
                }


                if (
                    /[^A-Za-z0-9]/.test(value)
                    ||
                    value.length >= 12
                ) {
                    score++;
                }


                bars.forEach(
                    function (
                        bar,
                        index
                    ) {

                        bar.className =
                            'password-meter-bar';


                        if (
                            index < score
                        ) {

                            bar.classList.add(
                                'active',
                                `level-${score}`
                            );
                        }
                    }
                );


                const labels = [
                    'Mot de passe trop court.',
                    'Sécurité faible.',
                    'Sécurité moyenne.',
                    'Bon mot de passe.',
                    'Mot de passe robuste.'
                ];


                meterText.textContent =
                    labels[score];

            }
        );


        /*
        |--------------------------------------------------------------------------
        | SUBMIT
        |--------------------------------------------------------------------------
        */

        const form =
            document.getElementById(
                'reset-password-form'
            );


        const submit =
            document.getElementById(
                'reset-submit'
            );


        form?.addEventListener(
            'submit',
            function (event) {

                const passwordValue =
                    document
                        .getElementById(
                            'password'
                        )
                        ?.value
                    || '';


                const confirmation =
                    document
                        .getElementById(
                            'password_confirmation'
                        )
                        ?.value
                    || '';


                if (
                    passwordValue !==
                    confirmation
                ) {

                    event.preventDefault();


                    meterText.textContent =
                        'Les deux mots de passe ne correspondent pas.';


                    return;
                }


                if (submit) {

                    submit.disabled =
                        true;


                    submit.innerHTML = `

                        <span
                            class="
                                spinner-border
                                spinner-border-sm
                            "
                        ></span>

                        Réinitialisation...
                    `;
                }

            }
        );

    }
);
</script>

@endpush