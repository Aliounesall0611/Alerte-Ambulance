{{-- resources/views/profile.blade.php --}}

@extends('layouts.app')

@section('title', 'Mon profil')

@php
    $roleLabel = match ($user->role) {
        'administrateur' => 'Administrateur',
        'ambulancier' => 'Ambulancier',
        'etudiant' => 'Étudiant',
        default => 'Utilisateur',
    };

    $roleIcon = match ($user->role) {
        'administrateur' => 'bi-shield-lock-fill',
        'ambulancier' => 'bi-truck-front-fill',
        'etudiant' => 'bi-mortarboard-fill',
        default => 'bi-person-fill',
    };

    $initials = '';

    if ($user->isEtudiant() && $etudiant) {
        $initials =
            mb_strtoupper(
                mb_substr(
                    $etudiant->prenom ?: '',
                    0,
                    1
                )
                .
                mb_substr(
                    $etudiant->nom ?: '',
                    0,
                    1
                )
            );
    }

    if (!$initials) {
        $parts =
            preg_split(
                '/\s+/',
                trim($user->name)
            );

        $initials =
            mb_strtoupper(
                mb_substr(
                    $parts[0] ?? 'U',
                    0,
                    1
                )
                .
                mb_substr(
                    $parts[1] ?? '',
                    0,
                    1
                )
            );
    }

    $memberSince =
        $user->created_at
            ? $user->created_at->translatedFormat('F Y')
            : '—';
@endphp


@section('content')

<style>
    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    .profile-v2 {
        --profile-red: #dc2626;
        --profile-red-dark: #991b1b;
        --profile-red-soft: #fef2f2;

        --profile-green: #059669;
        --profile-green-soft: #ecfdf5;

        --profile-orange: #d97706;
        --profile-orange-soft: #fffbeb;

        --profile-blue: #2563eb;
        --profile-blue-soft: #eff6ff;

        --profile-purple: #7c3aed;
        --profile-purple-soft: #f5f3ff;

        --profile-cyan: #0891b2;
        --profile-cyan-soft: #ecfeff;

        --profile-dark: #0f172a;
        --profile-text: #334155;
        --profile-muted: #64748b;
        --profile-light-muted: #94a3b8;

        --profile-border: #e2e8f0;
        --profile-light: #f8fafc;
        --profile-white: #ffffff;

        --profile-radius-xl: 26px;
        --profile-radius-lg: 19px;
        --profile-radius-md: 13px;

        --profile-shadow:
            0 16px 45px
            rgba(15, 23, 42, .08);

        --profile-shadow-lg:
            0 26px 70px
            rgba(15, 23, 42, .15);

        --profile-transition:
            all .25s
            cubic-bezier(.4, 0, .2, 1);

        max-width: 1450px;

        margin: 0 auto;

        padding-bottom: 50px;

        animation:
            profileEnter
            .55s ease both;
    }


    @keyframes profileEnter {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }


    @keyframes profilePulse {
        0%,
        100% {
            opacity: 1;
            transform: scale(1);
        }

        50% {
            opacity: .45;
            transform: scale(.8);
        }
    }


    @keyframes photoPulse {
        0% {
            box-shadow:
                0 0 0 0
                rgba(220, 38, 38, .28);
        }

        70% {
            box-shadow:
                0 0 0 12px
                rgba(220, 38, 38, 0);
        }

        100% {
            box-shadow:
                0 0 0 0
                rgba(220, 38, 38, 0);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | HERO
    |--------------------------------------------------------------------------
    */

    .profile-hero {
        position: relative;

        overflow: hidden;

        margin-bottom: 19px;

        padding:
            clamp(25px, 4vw, 42px);

        border-radius:
            var(--profile-radius-xl);

        color: white;

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 58%,
                #450a0a 100%
            );

        box-shadow:
            var(--profile-shadow-lg);
    }


    .profile-hero::before {
        content: '';

        position: absolute;

        top: -250px;
        right: -150px;

        width: 440px;
        height: 440px;

        border-radius: 50%;

        background:
            rgba(220, 38, 38, .26);
    }


    .profile-hero::after {
        content: '';

        position: absolute;

        left: 34%;
        bottom: -230px;

        width: 300px;
        height: 300px;

        border-radius: 50%;

        background:
            rgba(37, 99, 235, .17);
    }


    .profile-hero-main {
        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        gap: 24px;

        flex-wrap: wrap;
    }


    /*
    |--------------------------------------------------------------------------
    | PHOTO
    |--------------------------------------------------------------------------
    */

    .profile-photo-wrapper {
        position: relative;

        flex:
            0 0 auto;
    }


    .profile-photo {
        width: 106px;
        height: 106px;

        display: grid;

        place-items: center;

        overflow: hidden;

        border:
            4px solid
            rgba(255, 255, 255, .18);

        border-radius: 28px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );

        box-shadow:
            0 18px 42px
            rgba(0, 0, 0, .22);

        font-size: 1.8rem;
        font-weight: 950;
    }


    .profile-photo img {
        width: 100%;
        height: 100%;

        object-fit: cover;
    }


    .profile-photo-button {
        position: absolute;

        right: -6px;
        bottom: -6px;

        width: 35px;
        height: 35px;

        display: grid;

        place-items: center;

        padding: 0;

        border:
            3px solid
            #1e293b;

        border-radius: 11px;

        color:
            var(--profile-red);

        background: white;

        cursor: pointer;

        box-shadow:
            0 8px 20px
            rgba(0, 0, 0, .18);

        transition:
            var(--profile-transition);
    }


    .profile-photo-button:hover {
        transform:
            translateY(-2px)
            scale(1.05);
    }


    .profile-photo-button.loading {
        animation:
            photoPulse
            1s infinite;
    }


    /*
    |--------------------------------------------------------------------------
    | IDENTITÉ HERO
    |--------------------------------------------------------------------------
    */

    .profile-identity {
        min-width: 0;

        flex: 1;
    }


    .profile-online {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 8px;

        padding: 5px 10px;

        border:
            1px solid
            rgba(255, 255, 255, .13);

        border-radius: 999px;

        color:
            rgba(255, 255, 255, .7);

        background:
            rgba(255, 255, 255, .07);

        font-size: .59rem;

        font-weight: 850;
    }


    .profile-online-dot {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            {{ $user->is_active
                ? '#4ade80'
                : '#f87171'
            }};

        animation:
            profilePulse
            1.5s infinite;
    }


    .profile-identity h1 {
        margin:
            0 0 6px;

        font-size:
            clamp(1.55rem, 4vw, 2.3rem);

        font-weight: 950;

        letter-spacing: -.04em;
    }


    .profile-email {
        color:
            rgba(255, 255, 255, .55);

        font-size: .75rem;
    }


    .profile-badges {
        display: flex;

        flex-wrap: wrap;

        gap: 7px;

        margin-top: 14px;
    }


    .profile-badge {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 6px 10px;

        border:
            1px solid
            rgba(255, 255, 255, .11);

        border-radius: 999px;

        color:
            rgba(255, 255, 255, .76);

        background:
            rgba(255, 255, 255, .07);

        font-size: .57rem;

        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | STATS HERO
    |--------------------------------------------------------------------------
    */

    .profile-stats {
        position: relative;

        z-index: 2;

        display: grid;

        grid-template-columns:
            repeat(4, minmax(105px, 1fr));

        gap: 9px;

        width: 100%;

        margin-top: 27px;
    }


    .profile-stat {
        padding: 13px;

        border:
            1px solid
            rgba(255, 255, 255, .1);

        border-radius: 14px;

        background:
            rgba(255, 255, 255, .07);

        backdrop-filter:
            blur(8px);
    }


    .profile-stat-top {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 8px;

        margin-bottom: 8px;
    }


    .profile-stat-icon {
        width: 28px;
        height: 28px;

        display: grid;

        place-items: center;

        border-radius: 8px;

        background:
            rgba(255, 255, 255, .1);

        font-size: .72rem;
    }


    .profile-stat-value {
        color: white;

        font-size: 1.35rem;

        font-weight: 950;
    }


    .profile-stat-label {
        color:
            rgba(255, 255, 255, .55);

        font-size: .52rem;

        font-weight: 750;
    }


    /*
    |--------------------------------------------------------------------------
    | LAYOUT
    |--------------------------------------------------------------------------
    */

    .profile-layout {
        display: grid;

        grid-template-columns:
            330px minmax(0, 1fr);

        gap: 17px;

        align-items: start;
    }


    .profile-sidebar {
        display: flex;

        flex-direction: column;

        gap: 17px;
    }


    .profile-main {
        display: flex;

        flex-direction: column;

        gap: 17px;
    }


    /*
    |--------------------------------------------------------------------------
    | CARD
    |--------------------------------------------------------------------------
    */

    .profile-card {
        overflow: hidden;

        border:
            1px solid
            var(--profile-border);

        border-radius:
            var(--profile-radius-lg);

        background: white;

        box-shadow:
            var(--profile-shadow);
    }


    .profile-card-header {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

        padding: 15px 18px;

        border-bottom:
            1px solid
            var(--profile-border);
    }


    .profile-card-title {
        display: flex;

        align-items: center;

        gap: 9px;

        color:
            var(--profile-dark);

        font-size: .75rem;

        font-weight: 900;
    }


    .profile-card-icon {
        width: 32px;
        height: 32px;

        display: grid;

        place-items: center;

        border-radius: 9px;

        color:
            var(--profile-red);

        background:
            var(--profile-red-soft);
    }


    .profile-card-description {
        margin-top: 2px;

        color:
            var(--profile-light-muted);

        font-size: .49rem;
    }


    .profile-card-body {
        padding: 18px;
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMATIONS
    |--------------------------------------------------------------------------
    */

    .profile-info-list {
        display: flex;

        flex-direction: column;
    }


    .profile-info-item {
        display: flex;

        align-items: center;

        gap: 10px;

        padding: 10px 0;

        border-bottom:
            1px solid
            var(--profile-light);
    }


    .profile-info-item:last-child {
        border-bottom: 0;
    }


    .profile-info-icon {
        width: 34px;
        height: 34px;

        display: grid;

        place-items: center;

        flex: 0 0 34px;

        border-radius: 10px;

        color:
            var(--profile-red);

        background:
            var(--profile-red-soft);
    }


    .profile-info-content {
        min-width: 0;
    }


    .profile-info-label {
        display: block;

        margin-bottom: 2px;

        color:
            var(--profile-light-muted);

        font-size: .46rem;

        font-weight: 800;

        letter-spacing: .04em;

        text-transform: uppercase;
    }


    .profile-info-value {
        display: block;

        overflow: hidden;

        color:
            var(--profile-text);

        font-size: .6rem;

        font-weight: 800;

        text-overflow: ellipsis;
    }


    /*
    |--------------------------------------------------------------------------
    | AFFECTATION AMBULANCIER
    |--------------------------------------------------------------------------
    */

    .service-card {
        padding: 17px;

        border:
            1px solid
            #d1fae5;

        border-radius: 15px;

        background:
            var(--profile-green-soft);
    }


    .service-card.empty {
        border-color:
            var(--profile-border);

        background:
            var(--profile-light);
    }


    .service-status {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        margin-bottom: 10px;

        color:
            var(--profile-green);

        font-size: .52rem;

        font-weight: 900;

        text-transform: uppercase;
    }


    .service-status span {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background:
            var(--profile-green);

        animation:
            profilePulse
            1.3s infinite;
    }


    .service-ambulance {
        color:
            var(--profile-dark);

        font-size: .82rem;

        font-weight: 950;
    }


    .service-description {
        margin-top: 4px;

        color:
            var(--profile-muted);

        font-size: .52rem;
    }


    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    .profile-form-grid {
        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 14px;
    }


    .profile-form-group {
        margin-bottom: 14px;
    }


    .profile-form-group.full {
        grid-column:
            1 / -1;
    }


    .profile-label {
        display: flex;

        align-items: center;

        gap: 6px;

        margin-bottom: 6px;

        color:
            var(--profile-text);

        font-size: .58rem;

        font-weight: 850;
    }


    .profile-label i {
        color:
            var(--profile-red);
    }


    .profile-input {
        width: 100%;

        min-height: 43px;

        padding:
            10px 12px;

        border:
            1.5px solid
            var(--profile-border);

        border-radius: 11px;

        color:
            var(--profile-dark);

        background:
            var(--profile-light);

        font-size: .63rem;

        outline: none;

        transition:
            var(--profile-transition);
    }


    .profile-input:focus {
        border-color:
            var(--profile-red);

        background: white;

        box-shadow:
            0 0 0 4px
            rgba(220, 38, 38, .08);
    }


    .profile-input.is-invalid {
        border-color:
            #ef4444;

        background:
            #fffafa;
    }


    .profile-error {
        display: block;

        margin-top: 5px;

        color:
            #dc2626;

        font-size: .49rem;
    }


    /*
    |--------------------------------------------------------------------------
    | BUTTONS
    |--------------------------------------------------------------------------
    */

    .profile-actions {
        display: flex;

        justify-content: flex-end;

        gap: 8px;

        flex-wrap: wrap;

        margin-top: 5px;
    }


    .profile-button {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        min-height: 40px;

        padding: 9px 15px;

        border: 0;

        border-radius: 11px;

        font-size: .57rem;

        font-weight: 900;

        cursor: pointer;

        transition:
            var(--profile-transition);
    }


    .profile-button.primary {
        color: white;

        background:
            linear-gradient(
                135deg,
                #dc2626,
                #991b1b
            );

        box-shadow:
            0 8px 22px
            rgba(220, 38, 38, .19);
    }


    .profile-button.primary:hover {
        transform:
            translateY(-2px);

        box-shadow:
            0 12px 28px
            rgba(220, 38, 38, .27);
    }


    .profile-button.secondary {
        color:
            var(--profile-muted);

        border:
            1px solid
            var(--profile-border);

        background: white;
    }


    .profile-button.secondary:hover {
        background:
            var(--profile-light);
    }


    .profile-button:disabled {
        opacity: .6;

        cursor: not-allowed;

        transform: none !important;
    }


    /*
    |--------------------------------------------------------------------------
    | PASSWORD
    |--------------------------------------------------------------------------
    */

    .password-grid {
        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 12px;
    }


    .password-wrapper {
        position: relative;
    }


    .password-wrapper .profile-input {
        padding-right: 40px;
    }


    .password-toggle {
        position: absolute;

        top: 50%;
        right: 9px;

        transform:
            translateY(-50%);

        width: 28px;
        height: 28px;

        display: grid;

        place-items: center;

        border: 0;

        border-radius: 7px;

        color:
            var(--profile-light-muted);

        background: transparent;

        cursor: pointer;
    }


    .password-toggle:hover {
        color:
            var(--profile-red);

        background:
            var(--profile-red-soft);
    }


    .password-hint {
        display: flex;

        align-items: center;

        gap: 6px;

        margin-top: 12px;

        padding: 10px 12px;

        border:
            1px solid
            #dbeafe;

        border-radius: 11px;

        color:
            #1e40af;

        background:
            var(--profile-blue-soft);

        font-size: .5rem;
    }


    /*
    |--------------------------------------------------------------------------
    | ALERTS
    |--------------------------------------------------------------------------
    */

    .profile-alert {
        display: flex;

        align-items: flex-start;

        gap: 8px;

        margin-bottom: 15px;

        padding: 11px 13px;

        border-radius: 12px;

        font-size: .55rem;
    }


    .profile-alert.success {
        color: #065f46;

        border:
            1px solid
            #a7f3d0;

        background:
            #ecfdf5;
    }


    .profile-alert.error {
        color: #991b1b;

        border:
            1px solid
            #fecaca;

        background:
            #fef2f2;
    }


    .profile-alert.info {
        color: #1e40af;

        border:
            1px solid
            #bfdbfe;

        background:
            #eff6ff;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1100px) {
        .profile-layout {
            grid-template-columns:
                280px minmax(0, 1fr);
        }
    }


    @media (max-width: 900px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);
        }

        .profile-stats {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .password-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 700px) {
        .profile-form-grid {
            grid-template-columns: 1fr;
        }

        .profile-form-group.full {
            grid-column: auto;
        }

        .profile-hero-main {
            align-items: flex-start;
        }
    }


    @media (max-width: 575px) {
        .profile-hero {
            border-radius: 20px;
        }

        .profile-sidebar {
            grid-template-columns: 1fr;
        }

        .profile-stats {
            grid-template-columns:
                repeat(2, 1fr);
        }

        .profile-photo {
            width: 86px;
            height: 86px;

            border-radius: 22px;
        }

        .profile-actions {
            flex-direction: column;
        }

        .profile-button {
            width: 100%;
        }
    }
</style>


<div class="profile-v2">


    {{-- =========================================================
         HERO
    ========================================================== --}}

    <section class="profile-hero">

        <div class="profile-hero-main">


            {{-- PHOTO --}}

            <div class="profile-photo-wrapper">

                <div
                    class="profile-photo"
                    id="profile-photo-preview"
                >

                    @if($photoUrl)

                        <img
                            src="{{ $photoUrl }}"
                            alt="Photo de {{ $user->name }}"
                        >

                    @else

                        {{ $initials }}

                    @endif

                </div>


                <button
                    type="button"
                    class="profile-photo-button"
                    id="profile-photo-button"
                    title="Changer ma photo"
                >

                    <i class="bi bi-camera-fill"></i>

                </button>


                <input
                    type="file"
                    id="profile-photo-input"
                    class="d-none"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                >

            </div>


            {{-- IDENTITÉ --}}

            <div class="profile-identity">

                <div class="profile-online">

                    <span class="profile-online-dot"></span>

                    {{ $user->is_active
                        ? 'Compte actif'
                        : 'Compte désactivé'
                    }}

                </div>


                <h1>
                    {{ $user->name }}
                </h1>


                <div class="profile-email">

                    <i class="bi bi-envelope me-1"></i>

                    {{ $user->email }}

                </div>


                <div class="profile-badges">

                    <span class="profile-badge">

                        <i class="bi {{ $roleIcon }}"></i>

                        {{ $roleLabel }}

                    </span>


                    <span class="profile-badge">

                        <i class="bi bi-calendar3"></i>

                        Membre depuis
                        {{ $memberSince }}

                    </span>


                    @if($lastLoginAt)

                        <span class="profile-badge">

                            <i class="bi bi-clock-history"></i>

                            Connexion
                            {{ $lastLoginAt->diffForHumans() }}

                        </span>

                    @endif

                </div>

            </div>

        </div>


        {{-- STATS --}}

        <div class="profile-stats">

            @foreach($profileStats as $stat)

                <div class="profile-stat">

                    <div class="profile-stat-top">

                        <div class="profile-stat-icon">

                            <i
                                class="
                                    bi
                                    {{ $stat['icon'] }}
                                "
                            ></i>

                        </div>


                        <div class="profile-stat-value">

                            {{ $stat['value'] }}

                        </div>

                    </div>


                    <div class="profile-stat-label">

                        {{ $stat['label'] }}

                    </div>

                </div>

            @endforeach

        </div>

    </section>


    {{-- =========================================================
         LAYOUT
    ========================================================== --}}

    <div class="profile-layout">


        {{-- =====================================================
             SIDEBAR
        ====================================================== --}}

        <aside class="profile-sidebar">


            {{-- INFORMATIONS --}}

            <section class="profile-card">

                <header class="profile-card-header">

                    <div>

                        <div class="profile-card-title">

                            <span class="profile-card-icon">

                                <i class="bi bi-person-vcard-fill"></i>

                            </span>

                            Mon compte

                        </div>

                    </div>

                </header>


                <div class="profile-card-body">

                    <div class="profile-info-list">


                        <div class="profile-info-item">

                            <div class="profile-info-icon">

                                <i class="bi bi-envelope-fill"></i>

                            </div>

                            <div class="profile-info-content">

                                <span class="profile-info-label">
                                    Adresse e-mail
                                </span>

                                <span class="profile-info-value">
                                    {{ $user->email }}
                                </span>

                            </div>

                        </div>


                        <div class="profile-info-item">

                            <div class="profile-info-icon">

                                <i class="bi bi-telephone-fill"></i>

                            </div>

                            <div class="profile-info-content">

                                <span class="profile-info-label">
                                    Téléphone
                                </span>

                                <span class="profile-info-value">

                                    {{ $user->telephone
                                        ?: 'Non renseigné'
                                    }}

                                </span>

                            </div>

                        </div>


                        <div class="profile-info-item">

                            <div class="profile-info-icon">

                                <i class="bi {{ $roleIcon }}"></i>

                            </div>

                            <div class="profile-info-content">

                                <span class="profile-info-label">
                                    Rôle
                                </span>

                                <span class="profile-info-value">
                                    {{ $roleLabel }}
                                </span>

                            </div>

                        </div>


                        <div class="profile-info-item">

                            <div class="profile-info-icon">

                                <i class="bi bi-clock-fill"></i>

                            </div>

                            <div class="profile-info-content">

                                <span class="profile-info-label">
                                    Dernière connexion
                                </span>

                                <span class="profile-info-value">

                                    {{ $lastLoginAt
                                        ? $lastLoginAt->diffForHumans()
                                        : 'Première connexion'
                                    }}

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            {{-- ===============================================
                 INFORMATIONS ÉTUDIANT
            ================================================ --}}

            @if($user->isEtudiant())

                <section class="profile-card">

                    <header class="profile-card-header">

                        <div>

                            <div class="profile-card-title">

                                <span class="profile-card-icon">

                                    <i class="bi bi-mortarboard-fill"></i>

                                </span>

                                Profil étudiant

                            </div>

                        </div>

                    </header>


                    <div class="profile-card-body">

                        @if($etudiant)

                            <div class="profile-info-list">

                                <div class="profile-info-item">

                                    <div class="profile-info-icon">

                                        <i class="bi bi-fingerprint"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span class="profile-info-label">
                                            Code permanent
                                        </span>

                                        <span class="profile-info-value">

                                            {{ $etudiant->code_permanent
                                                ?: '—'
                                            }}

                                        </span>

                                    </div>

                                </div>


                                <div class="profile-info-item">

                                    <div class="profile-info-icon">

                                        <i class="bi bi-layers-fill"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span class="profile-info-label">
                                            Classe
                                        </span>

                                        <span class="profile-info-value">

                                            {{ $etudiant->classe
                                                ?: 'Non renseignée'
                                            }}

                                        </span>

                                    </div>

                                </div>


                                <div class="profile-info-item">

                                    <div class="profile-info-icon">

                                        <i class="bi bi-book-fill"></i>

                                    </div>

                                    <div class="profile-info-content">

                                        <span class="profile-info-label">
                                            Filière
                                        </span>

                                        <span class="profile-info-value">

                                            {{ $etudiant->filiere
                                                ?: 'Non renseignée'
                                            }}

                                        </span>

                                    </div>

                                </div>

                            </div>

                        @else

                            <div class="profile-alert error mb-0">

                                <i class="bi bi-exclamation-triangle-fill"></i>

                                <span>

                                    Aucun profil étudiant n'est
                                    associé à votre compte.

                                </span>

                            </div>

                        @endif

                    </div>

                </section>

            @endif


            {{-- ===============================================
                 AMBULANCIER / SERVICE ACTIF
            ================================================ --}}

            @if($user->isAmbulancier())

                <section class="profile-card">

                    <header class="profile-card-header">

                        <div>

                            <div class="profile-card-title">

                                <span class="profile-card-icon">

                                    <i class="bi bi-truck-front-fill"></i>

                                </span>

                                Service actuel

                            </div>

                        </div>

                    </header>


                    <div class="profile-card-body">

                        @if($affectationActive)

                            <div class="service-card">

                                <div class="service-status">

                                    <span></span>

                                    Service actif

                                </div>


                                <div class="service-ambulance">

                                    <i class="bi bi-truck-front-fill me-1"></i>

                                    {{ $affectationActive
                                        ->ambulance
                                        ?->immatriculation
                                        ?: 'Ambulance'
                                    }}

                                </div>


                                @if(
                                    $affectationActive
                                    ->ambulance
                                )

                                    <div class="service-description">

                                        {{
                                            trim(
                                                (
                                                    $affectationActive
                                                        ->ambulance
                                                        ->marque
                                                    ?? ''
                                                )
                                                .
                                                ' '
                                                .
                                                (
                                                    $affectationActive
                                                        ->ambulance
                                                        ->modele
                                                    ?? ''
                                                )
                                            )
                                        }}

                                    </div>

                                @endif


                                @if($affectationActive->debut_service)

                                    <div class="service-description mt-2">

                                        <i class="bi bi-clock me-1"></i>

                                        Début :
                                        {{
                                            \Illuminate\Support\Carbon::parse(
                                                $affectationActive->debut_service
                                            )
                                            ->format('d/m/Y H:i')
                                        }}

                                    </div>

                                @endif

                            </div>

                        @else

                            <div class="service-card empty">

                                <div
                                    class="service-status"
                                    style="color:#64748b;"
                                >

                                    <i class="bi bi-pause-circle-fill"></i>

                                    Hors service actuellement

                                </div>


                                <div class="service-description">

                                    Aucune ambulance ne vous est
                                    actuellement attribuée via une
                                    affectation de service active.

                                </div>

                            </div>

                        @endif

                    </div>

                </section>

            @endif

        </aside>


        {{-- =====================================================
             CONTENU PRINCIPAL
        ====================================================== --}}

        <main class="profile-main">


            {{-- MESSAGES --}}

            @if(session('success'))

                <div class="profile-alert success">

                    <i class="bi bi-check-circle-fill"></i>

                    <span>
                        {{ session('success') }}
                    </span>

                </div>

            @endif


            @if($errors->any())

                <div class="profile-alert error">

                    <i class="bi bi-exclamation-circle-fill"></i>

                    <div>

                        <strong>
                            Certaines informations doivent être corrigées.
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


            {{-- =================================================
                 INFORMATIONS PERSONNELLES
            ================================================== --}}

            <section class="profile-card">

                <header class="profile-card-header">

                    <div>

                        <div class="profile-card-title">

                            <span class="profile-card-icon">

                                <i class="bi bi-pencil-square"></i>

                            </span>

                            Informations personnelles

                        </div>

                        <div class="profile-card-description">

                            Gérez les informations utilisées
                            par votre compte.

                        </div>

                    </div>

                </header>


                <div class="profile-card-body">

                    <form
                        method="POST"
                        action="{{ route('profile.update') }}"
                        id="profile-information-form"
                    >

                        @csrf
                        @method('PUT')


                        <div class="profile-form-grid">


                            {{-- ÉTUDIANT --}}

                            @if($user->isEtudiant())

                                <div class="profile-form-group">

                                    <label
                                        for="prenom"
                                        class="profile-label"
                                    >

                                        <i class="bi bi-person-fill"></i>

                                        Prénom

                                    </label>

                                    <input
                                        type="text"
                                        id="prenom"
                                        name="prenom"
                                        class="
                                            profile-input
                                            @error('prenom')
                                                is-invalid
                                            @enderror
                                        "
                                        value="{{
                                            old(
                                                'prenom',
                                                $etudiant?->prenom
                                            )
                                        }}"
                                        maxlength="100"
                                        required
                                        autocomplete="given-name"
                                    >

                                    @error('prenom')

                                        <span class="profile-error">
                                            {{ $message }}
                                        </span>

                                    @enderror

                                </div>


                                <div class="profile-form-group">

                                    <label
                                        for="nom"
                                        class="profile-label"
                                    >

                                        <i class="bi bi-person-fill"></i>

                                        Nom

                                    </label>

                                    <input
                                        type="text"
                                        id="nom"
                                        name="nom"
                                        class="
                                            profile-input
                                            @error('nom')
                                                is-invalid
                                            @enderror
                                        "
                                        value="{{
                                            old(
                                                'nom',
                                                $etudiant?->nom
                                            )
                                        }}"
                                        maxlength="100"
                                        required
                                        autocomplete="family-name"
                                    >

                                    @error('nom')

                                        <span class="profile-error">
                                            {{ $message }}
                                        </span>

                                    @enderror

                                </div>

                            @else

                                <div class="profile-form-group full">

                                    <label
                                        for="name"
                                        class="profile-label"
                                    >

                                        <i class="bi bi-person-fill"></i>

                                        Nom complet

                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="
                                            profile-input
                                            @error('name')
                                                is-invalid
                                            @enderror
                                        "
                                        value="{{
                                            old(
                                                'name',
                                                $user->name
                                            )
                                        }}"
                                        maxlength="255"
                                        required
                                        autocomplete="name"
                                    >

                                    @error('name')

                                        <span class="profile-error">
                                            {{ $message }}
                                        </span>

                                    @enderror

                                </div>

                            @endif


                            {{-- EMAIL --}}

                            <div class="profile-form-group">

                                <label
                                    for="email"
                                    class="profile-label"
                                >

                                    <i class="bi bi-envelope-fill"></i>

                                    Adresse e-mail

                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="
                                        profile-input
                                        @error('email')
                                            is-invalid
                                        @enderror
                                    "
                                    value="{{
                                        old(
                                            'email',
                                            $user->email
                                        )
                                    }}"
                                    required
                                    autocomplete="email"
                                >

                                @error('email')

                                    <span class="profile-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>

                            {{-- CONFIRMATION POUR MODIFICATION EMAIL --}}

<div
    class="profile-form-group
    full
    {{ old('email', $user->email) !== $user->email
        || $errors->has('current_password_email')
            ? ''
            : 'd-none'
    }}"
    id="email-password-confirmation"
>
    <label
        for="current_password_email"
        class="profile-label"
    >
        <i class="bi bi-shield-lock-fill"></i>

        Confirmez votre mot de passe
    </label>

    <div class="password-wrapper">

        <input
            type="password"
            id="current_password_email"
            name="current_password_email"
            class="
                profile-input
                @error('current_password_email')
                    is-invalid
                @enderror
            "
            autocomplete="current-password"
            placeholder="Votre mot de passe actuel"
        >

        <button
            type="button"
            class="password-toggle"
            data-target="current_password_email"
            aria-label="Afficher ou masquer le mot de passe"
        >
            <i class="bi bi-eye-fill"></i>
        </button>

    </div>

    <div class="password-hint">
        <i class="bi bi-shield-check"></i>

        Pour votre sécurité, votre mot de passe actuel est requis uniquement
        lorsque vous modifiez votre adresse e-mail.
    </div>

    @error('current_password_email')

        <span class="profile-error">
            {{ $message }}
        </span>

    @enderror
</div>


                            {{-- TÉLÉPHONE --}}

                            <div class="profile-form-group">

                                <label
                                    for="telephone"
                                    class="profile-label"
                                >

                                    <i class="bi bi-telephone-fill"></i>

                                    Téléphone

                                </label>

                                <input
                                    type="tel"
                                    id="telephone"
                                    name="telephone"
                                    class="
                                        profile-input
                                        @error('telephone')
                                            is-invalid
                                        @enderror
                                    "
                                    value="{{
                                        old(
                                            'telephone',
                                            $user->telephone
                                        )
                                    }}"
                                    maxlength="20"
                                    placeholder="+221 77 123 45 67"
                                    autocomplete="tel"
                                >

                                @error('telephone')

                                    <span class="profile-error">
                                        {{ $message }}
                                    </span>

                                @enderror

                            </div>

                        </div>


                        <div class="profile-actions">

                            <button
                                type="reset"
                                class="
                                    profile-button
                                    secondary
                                "
                            >

                                <i class="bi bi-arrow-counterclockwise"></i>

                                Réinitialiser

                            </button>


                            <button
                                type="submit"
                                class="
                                    profile-button
                                    primary
                                "
                                id="profile-submit-button"
                            >

                                <i class="bi bi-check2-circle"></i>

                                Enregistrer les modifications

                            </button>

                        </div>

                    </form>

                </div>

            </section>


            {{-- =================================================
                 SÉCURITÉ
            ================================================== --}}

            <section class="profile-card">

                <header class="profile-card-header">

                    <div>

                        <div class="profile-card-title">

                            <span class="profile-card-icon">

                                <i class="bi bi-shield-lock-fill"></i>

                            </span>

                            Sécurité du compte

                        </div>

                        <div class="profile-card-description">

                            Modifiez votre mot de passe
                            indépendamment de vos informations personnelles.

                        </div>

                    </div>

                </header>


                <div class="profile-card-body">

                    <div
                        id="password-message"
                        class="d-none"
                    ></div>


                    <form id="password-form">

                        @csrf


                        <div class="password-grid">


                            {{-- ACTUEL --}}

                            <div class="profile-form-group">

                                <label
                                    for="current_password"
                                    class="profile-label"
                                >

                                    <i class="bi bi-lock-fill"></i>

                                    Mot de passe actuel

                                </label>


                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="current_password"
                                        name="current_password"
                                        class="profile-input"
                                        required
                                        autocomplete="current-password"
                                        placeholder="••••••••"
                                    >


                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="current_password"
                                    >

                                        <i class="bi bi-eye-fill"></i>

                                    </button>

                                </div>

                            </div>


                            {{-- NOUVEAU --}}

                            <div class="profile-form-group">

                                <label
                                    for="password"
                                    class="profile-label"
                                >

                                    <i class="bi bi-key-fill"></i>

                                    Nouveau mot de passe

                                </label>


                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="profile-input"
                                        required
                                        minlength="12"
                                        autocomplete="new-password"
                                        placeholder="Minimum 12 caractères"
                                    >


                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password"
                                    >

                                        <i class="bi bi-eye-fill"></i>

                                    </button>

                                </div>

                            </div>


                            {{-- CONFIRMATION --}}

                            <div class="profile-form-group">

                                <label
                                    for="password_confirmation"
                                    class="profile-label"
                                >

                                    <i class="bi bi-check-circle-fill"></i>

                                    Confirmation

                                </label>


                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="profile-input"
                                        required
                                        minlength="12"
                                        autocomplete="new-password"
                                        placeholder="Répétez le mot de passe"
                                    >


                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password_confirmation"
                                    >

                                        <i class="bi bi-eye-fill"></i>

                                    </button>

                                </div>

                            </div>

                        </div>


                        <div class="password-hint">

                            <i class="bi bi-info-circle-fill"></i>

                            Utilisez au minimum 12 caractères avec des lettres,
    au moins une majuscule, une minuscule et un chiffre.
    Le nouveau mot de passe doit être différent de l’ancien.


                        </div>


                        <div class="profile-actions mt-3">

                            <button
                                type="submit"
                                class="
                                    profile-button
                                    primary
                                "
                                id="password-submit-button"
                            >

                                <i class="bi bi-shield-check"></i>

                                Modifier le mot de passe

                            </button>

                        </div>

                    </form>

                </div>

            </section>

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

        const csrfToken =
            document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                ?.getAttribute(
                    'content'
                );


        /*
        |--------------------------------------------------------------------------
        | PHOTO
        |--------------------------------------------------------------------------
        */

        const photoButton =
            document.getElementById(
                'profile-photo-button'
            );

        const photoInput =
            document.getElementById(
                'profile-photo-input'
            );

        const photoPreview =
            document.getElementById(
                'profile-photo-preview'
            );


        photoButton
            ?.addEventListener(
                'click',
                function () {

                    photoInput?.click();

                }
            );


        photoInput
            ?.addEventListener(
                'change',
                async function () {

                    const file =
                        this.files?.[0];


                    if (!file) {
                        return;
                    }


                    /*
                     * Validation client rapide.
                     */
                    const allowedTypes = [
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ];


                    if (
                        !allowedTypes.includes(
                            file.type
                        )
                    ) {

                        showTemporaryMessage(
                            'Formats autorisés : JPG, PNG ou WEBP.',
                            'error'
                        );

                        this.value = '';

                        return;
                    }


                    if (
                        file.size >
                        2 * 1024 * 1024
                    ) {

                        showTemporaryMessage(
                            'La photo ne doit pas dépasser 2 Mo.',
                            'error'
                        );

                        this.value = '';

                        return;
                    }


                    /*
                     * Aperçu immédiat.
                     */
                    const localUrl =
                        URL.createObjectURL(
                            file
                        );


                    if (photoPreview) {

                        photoPreview.innerHTML = `
                            <img
                                src="${localUrl}"
                                alt="Nouvelle photo"
                            >
                        `;
                    }


                    const formData =
                        new FormData();


                    formData.append(
                        'photo',
                        file
                    );


                    photoButton
                        ?.classList
                        .add(
                            'loading'
                        );


                    photoButton
                        ?.setAttribute(
                            'disabled',
                            'disabled'
                        );


                    try {

                        const response =
                            await fetch(
                                @json(
                                    route(
                                        'profile.photo'
                                    )
                                ),
                                {
                                    method:
                                        'POST',

                                    credentials:
                                        'same-origin',

                                    headers: {
                                        'X-CSRF-TOKEN':
                                            csrfToken,

                                        'Accept':
                                            'application/json',

                                        'X-Requested-With':
                                            'XMLHttpRequest'
                                    },

                                    body:
                                        formData
                                }
                            );


                        const payload =
                            await response.json();


                        if (
                            !response.ok
                            ||
                            !payload.success
                        ) {

                            throw new Error(
                                payload.message
                                || 'Impossible de mettre à jour la photo.'
                            );
                        }


                        if (
                            photoPreview
                            &&
                            payload.photo_url
                        ) {

                            photoPreview.innerHTML = `
                                <img
                                    src="${
                                        escapeHtml(
                                            payload.photo_url
                                        )
                                    }?v=${Date.now()}"
                                    alt="Photo de profil"
                                >
                            `;
                        }


                        showTemporaryMessage(
                            payload.message
                            || 'Photo mise à jour.',
                            'success'
                        );

                    } catch (error) {

                        console.error(
                            'Erreur photo profil:',
                            error
                        );


                        showTemporaryMessage(
                            error.message
                            || 'Impossible de mettre à jour la photo.',
                            'error'
                        );

                    } finally {

                        photoButton
                            ?.classList
                            .remove(
                                'loading'
                            );


                        photoButton
                            ?.removeAttribute(
                                'disabled'
                            );


                        this.value = '';


                        URL.revokeObjectURL(
                            localUrl
                        );
                    }

                }
            );


        /*
        |--------------------------------------------------------------------------
        | MOT DE PASSE
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.password-toggle'
            )
            .forEach(
                function (button) {

                    button.addEventListener(
                        'click',
                        function () {

                            const targetId =
                                this.dataset.target;


                            const input =
                                document.getElementById(
                                    targetId
                                );


                            const icon =
                                this.querySelector(
                                    'i'
                                );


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
        | FORMULAIRE MOT DE PASSE
        |--------------------------------------------------------------------------
        */

        const passwordForm =
            document.getElementById(
                'password-form'
            );

        const passwordButton =
            document.getElementById(
                'password-submit-button'
            );


        passwordForm
            ?.addEventListener(
                'submit',
                async function (event) {

                    event.preventDefault();


                    const currentPassword =
                        document
                            .getElementById(
                                'current_password'
                            )
                            ?.value
                        || '';


                    const password =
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
                        password.length < 12
                    ) {

                        showPasswordMessage(
                            'Le nouveau mot de passe doit contenir au moins 12 caractères.',
                            'error'
                        );

                        return;
                    }


                    if (
                        !/[a-z]/.test(password)
    ||
    !/[A-Z]/.test(password)
    ||
    !/[0-9]/.test(password)
                    ) {

                        showPasswordMessage(
                            'Le mot de passe doit contenir une minuscule, une majuscule et un chiffre.',
        'error'
                        );

                        return;
                    }


                    passwordButton.disabled =
                        true;


                    const originalHtml =
                        passwordButton.innerHTML;


                    passwordButton.innerHTML = `
                        <span
                            class="
                                spinner-border
                                spinner-border-sm
                            "
                        ></span>

                        Modification...
                    `;


                    try {

                        const response =
                            await fetch(
                                @json(
                                    route(
                                        'profile.password'
                                    )
                                ),
                                {
                                    method:
                                        'POST',

                                    credentials:
                                        'same-origin',

                                    headers: {

                                        'Content-Type':
                                            'application/json',

                                        'X-CSRF-TOKEN':
                                            csrfToken,

                                        'Accept':
                                            'application/json',

                                        'X-Requested-With':
                                            'XMLHttpRequest'
                                    },

                                    body:
                                        JSON.stringify({
                                            current_password:
                                                currentPassword,

                                            password:
                                                password,

                                            password_confirmation:
                                                confirmation
                                        })
                                }
                            );


                        const payload =
                            await response.json();


                        if (
                            !response.ok
                            ||
                            !payload.success
                        ) {

                            throw new Error(
                                extractPasswordError(
                                    payload
                                )
                            );
                        }


                        showPasswordMessage(
                            payload.message
                            || 'Mot de passe modifié.',
                            'success'
                        );


                        passwordForm.reset();

                    } catch (error) {

                        console.error(
                            'Erreur mot de passe:',
                            error
                        );


                        showPasswordMessage(
                            error.message
                            || 'Impossible de modifier le mot de passe.',
                            'error'
                        );

                    } finally {

                        passwordButton.disabled =
                            false;


                        passwordButton.innerHTML =
                            originalHtml;
                    }

                }
            );


        /*
        |--------------------------------------------------------------------------
        | ÉTAT ENREGISTREMENT PROFIL
        |--------------------------------------------------------------------------
        */

        const profileForm =
            document.getElementById(
                'profile-information-form'
            );

        const profileSubmitButton =
            document.getElementById(
                'profile-submit-button'
            );

        /*
|--------------------------------------------------------------------------
| CONFIRMATION LORS DU CHANGEMENT D'EMAIL
|--------------------------------------------------------------------------
*/

const emailInput =
    document.getElementById(
        'email'
    );

const emailPasswordContainer =
    document.getElementById(
        'email-password-confirmation'
    );

const emailPasswordInput =
    document.getElementById(
        'current_password_email'
    );

const initialEmail =
    @json(
        mb_strtolower(
            trim(
                (string) $user->email
            )
        )
    );


function updateEmailSecurityState() {

    if (
        !emailInput
        ||
        !emailPasswordContainer
        ||
        !emailPasswordInput
    ) {
        return;
    }

    const currentEmail =
        String(
            emailInput.value || ''
        )
            .trim()
            .toLowerCase();

    const changed =
        currentEmail !==
        String(
            initialEmail
        )
            .trim()
            .toLowerCase();

    emailPasswordContainer
        .classList
        .toggle(
            'd-none',
            !changed
        );

    emailPasswordInput.required =
        changed;

    if (!changed) {
        emailPasswordInput.value =
            '';
    }
}


emailInput
    ?.addEventListener(
        'input',
        updateEmailSecurityState
    );


updateEmailSecurityState();    


        profileForm
            ?.addEventListener(
                'submit',
                function () {

                    if (
                        profileSubmitButton
                    ) {

                        profileSubmitButton.disabled =
                            true;


                        profileSubmitButton.innerHTML = `
                            <span
                                class="
                                    spinner-border
                                    spinner-border-sm
                                "
                            ></span>

                            Enregistrement...
                        `;
                    }

                }
            );


        /*
        |--------------------------------------------------------------------------
        | HELPERS
        |--------------------------------------------------------------------------
        */

        function showPasswordMessage(
            message,
            type
        ) {

            const element =
                document.getElementById(
                    'password-message'
                );


            if (!element) {
                return;
            }


            element.className =
                'profile-alert '
                +
                (
                    type === 'success'
                        ? 'success'
                        : 'error'
                );


            element.innerHTML = `

                <i
                    class="
                        bi
                        ${
                            type === 'success'
                                ? 'bi-check-circle-fill'
                                : 'bi-exclamation-circle-fill'
                        }
                    "
                ></i>

                <span>
                    ${escapeHtml(message)}
                </span>
            `;
        }


        function showTemporaryMessage(
            message,
            type
        ) {

            if (
                window.NotificationSystem
            ) {

                if (
                    type === 'success'
                    &&
                    typeof window
                        .NotificationSystem
                        .success
                        === 'function'
                ) {

                    window
                        .NotificationSystem
                        .success(
                            message
                        );

                    return;
                }


                if (
                    type === 'error'
                    &&
                    typeof window
                        .NotificationSystem
                        .error
                        === 'function'
                ) {

                    window
                        .NotificationSystem
                        .error(
                            message
                        );

                    return;
                }
            }


            /*
             * Fallback simple si le système global
             * de notifications n'est pas présent.
             */
            const div =
                document.createElement(
                    'div'
                );


            div.className =
                'profile-alert '
                +
                (
                    type === 'success'
                        ? 'success'
                        : 'error'
                );


            div.style.position =
                'fixed';

            div.style.right =
                '20px';

            div.style.bottom =
                '20px';

            div.style.zIndex =
                '9999';

            div.style.maxWidth =
                '350px';


            div.innerHTML = `

                <i
                    class="
                        bi
                        ${
                            type === 'success'
                                ? 'bi-check-circle-fill'
                                : 'bi-exclamation-circle-fill'
                        }
                    "
                ></i>

                <span>
                    ${escapeHtml(message)}
                </span>
            `;


            document.body.appendChild(
                div
            );


            setTimeout(
                function () {

                    div.remove();

                },
                4000
            );
        }


        function extractPasswordError(
            payload
        ) {

            if (
                payload?.message
            ) {
                return payload.message;
            }


            if (
                payload?.errors
            ) {

                const first =
                    Object
                        .values(
                            payload.errors
                        )
                        .flat()
                        .find(Boolean);


                if (first) {
                    return first;
                }
            }


            return 'Impossible de modifier le mot de passe.';
        }


        function escapeHtml(
            value
        ) {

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

    }
);
</script>

@endpush
