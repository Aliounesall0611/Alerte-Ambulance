{{-- resources/views/partials/header.blade.php --}}

@php
    $headerUser = auth()->user();

    $roleLabel = match ($headerUser?->role) {
        'administrateur' => 'Administrateur',
        'ambulancier' => 'Ambulancier',
        'etudiant' => 'Étudiant',
        default => 'Utilisateur',
    };

    $roleClass = match ($headerUser?->role) {
        'administrateur' => 'role-admin',
        'ambulancier' => 'role-ambulancier',
        'etudiant' => 'role-etudiant',
        default => 'role-default',
    };

    $initials = $headerUser
        ? strtoupper(
            mb_substr(
                preg_replace('/\s+/', '', $headerUser->name),
                0,
                2
            )
        )
        : 'U';
@endphp


<style>
    /*
    |--------------------------------------------------------------------------
    | HEADER V2
    |--------------------------------------------------------------------------
    */

    .app-header-v2 {
        --header-red: #dc2626;
        --header-red-dark: #991b1b;
        --header-red-soft: #fef2f2;

        --header-green: #059669;
        --header-blue: #2563eb;
        --header-purple: #7c3aed;

        --header-slate-950: #020617;
        --header-slate-900: #0f172a;
        --header-slate-800: #1e293b;
        --header-slate-700: #334155;
        --header-slate-600: #475569;
        --header-slate-500: #64748b;
        --header-slate-400: #94a3b8;
        --header-slate-300: #cbd5e1;
        --header-slate-200: #e2e8f0;
        --header-slate-100: #f1f5f9;
        --header-slate-50: #f8fafc;

        --header-white: #ffffff;

        position: relative;
        z-index: 1030;

        min-height: 68px;

        padding:
            7px 0;

        border-bottom:
            1px solid
            rgba(255, 255, 255, .08);

        background:
            linear-gradient(
                135deg,
                #0f172a 0%,
                #1e293b 60%,
                #450a0a 100%
            );

        box-shadow:
            0 7px 30px
            rgba(15, 23, 42, .15);
    }


    /*
    |--------------------------------------------------------------------------
    | BRAND
    |--------------------------------------------------------------------------
    */

    .app-header-v2 .navbar-brand-v2 {
        display:
            inline-flex;

        align-items:
            center;

        gap:
            10px;

        color:
            white;

        text-decoration:
            none;

        font-size:
            .95rem;

        font-weight:
            900;

        letter-spacing:
            -.025em;
    }


    .brand-icon-v2 {
        position:
            relative;

        width:
            39px;

        height:
            39px;

        display:
            grid;

        place-items:
            center;

        flex-shrink:
            0;

        border-radius:
            12px;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #b91c1c
            );

        box-shadow:
            0 8px 22px
            rgba(220, 38, 38, .28);
    }


    .brand-icon-v2::after {
        content: '';

        position:
            absolute;

        inset:
            -3px;

        border:
            1px solid
            rgba(239, 68, 68, .24);

        border-radius:
            14px;
    }


    .brand-title-v2 {
        display:
            block;

        line-height:
            1.1;
    }


    .brand-subtitle-v2 {
        display:
            block;

        margin-top:
            3px;

        color:
            rgba(255, 255, 255, .48);

        font-size:
            .48rem;

        font-weight:
            700;

        letter-spacing:
            .055em;

        text-transform:
            uppercase;
    }


    /*
    |--------------------------------------------------------------------------
    | TOGGLER
    |--------------------------------------------------------------------------
    */

    .header-toggler-v2 {
        width:
            39px;

        height:
            39px;

        display:
            grid;

        place-items:
            center;

        padding:
            0;

        border:
            1px solid
            rgba(255, 255, 255, .12);

        border-radius:
            11px;

        color:
            white;

        background:
            rgba(255, 255, 255, .07);
    }


    .header-toggler-v2:focus {
        box-shadow:
            0 0 0 3px
            rgba(239, 68, 68, .15);
    }


    /*
    |--------------------------------------------------------------------------
    | DATE
    |--------------------------------------------------------------------------
    */

    .header-date-v2 {
        display:
            flex;

        align-items:
            center;

        gap:
            7px;

        padding:
            7px 10px;

        border:
            1px solid
            rgba(255, 255, 255, .08);

        border-radius:
            10px;

        color:
            rgba(255, 255, 255, .54);

        background:
            rgba(255, 255, 255, .05);

        font-size:
            .55rem;

        white-space:
            nowrap;
    }


    .header-date-v2 i {
        color:
            #fca5a5;
    }


    /*
    |--------------------------------------------------------------------------
    | NAV ICON
    |--------------------------------------------------------------------------
    */

    .header-icon-link {
        position:
            relative;

        width:
            39px;

        height:
            39px;

        display:
            grid;

        place-items:
            center;

        border:
            1px solid
            rgba(255, 255, 255, .09);

        border-radius:
            11px;

        color:
            rgba(255, 255, 255, .78);

        background:
            rgba(255, 255, 255, .06);

        text-decoration:
            none;

        transition:
            all .22s ease;
    }


    .header-icon-link:hover {
        color:
            white;

        border-color:
            rgba(255, 255, 255, .18);

        background:
            rgba(255, 255, 255, .12);

        transform:
            translateY(-1px);
    }


    .notification-count-v2 {
        position:
            absolute;

        top:
            -5px;

        right:
            -5px;

        min-width:
            18px;

        height:
            18px;

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        padding:
            0 5px;

        border:
            2px solid
            #1e293b;

        border-radius:
            999px;

        color:
            white;

        background:
            #ef4444;

        font-size:
            .43rem;

        font-weight:
            900;

        line-height:
            1;
    }


    /*
    |--------------------------------------------------------------------------
    | USER BUTTON
    |--------------------------------------------------------------------------
    */

    .header-user-button {
        display:
            flex;

        align-items:
            center;

        gap:
            9px;

        min-height:
            43px;

        padding:
            5px 9px 5px 6px;

        border:
            1px solid
            rgba(255, 255, 255, .09);

        border-radius:
            13px;

        color:
            white;

        background:
            rgba(255, 255, 255, .06);

        text-decoration:
            none;

        transition:
            all .22s ease;
    }


    .header-user-button:hover,
    .header-user-button:focus {
        color:
            white;

        background:
            rgba(255, 255, 255, .11);
    }


    .header-user-avatar {
        width:
            32px;

        height:
            32px;

        display:
            grid;

        place-items:
            center;

        flex-shrink:
            0;

        border-radius:
            10px;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );

        font-size:
            .56rem;

        font-weight:
            900;
    }


    .header-user-info {
        min-width:
            0;
    }


    .header-user-name {
        display:
            block;

        max-width:
            145px;

        overflow:
            hidden;

        color:
            white;

        font-size:
            .58rem;

        font-weight:
            850;

        text-overflow:
            ellipsis;

        white-space:
            nowrap;
    }


    .header-user-role {
        display:
            flex;

        align-items:
            center;

        gap:
            4px;

        margin-top:
            2px;

        color:
            rgba(255, 255, 255, .43);

        font-size:
            .45rem;
    }


    .header-role-dot {
        width:
            5px;

        height:
            5px;

        border-radius:
            50%;
    }


    .header-role-dot.role-admin {
        background:
            #f87171;
    }


    .header-role-dot.role-ambulancier {
        background:
            #4ade80;
    }


    .header-role-dot.role-etudiant {
        background:
            #60a5fa;
    }


    .header-role-dot.role-default {
        background:
            #cbd5e1;
    }


    /*
    |--------------------------------------------------------------------------
    | DROPDOWN
    |--------------------------------------------------------------------------
    */

    .header-dropdown-v2 {
        min-width:
            245px;

        margin-top:
            8px !important;

        padding:
            7px;

        border:
            1px solid
            #e2e8f0;

        border-radius:
            15px;

        background:
            white;

        box-shadow:
            0 20px 55px
            rgba(15, 23, 42, .16);
    }


    .header-dropdown-profile {
        display:
            flex;

        align-items:
            center;

        gap:
            10px;

        margin-bottom:
            6px;

        padding:
            9px;

        border-radius:
            11px;

        background:
            #f8fafc;
    }


    .header-dropdown-avatar {
        width:
            35px;

        height:
            35px;

        display:
            grid;

        place-items:
            center;

        flex-shrink:
            0;

        border-radius:
            10px;

        color:
            white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );

        font-size:
            .55rem;

        font-weight:
            900;
    }


    .header-dropdown-profile strong {
        display:
            block;

        max-width:
            160px;

        overflow:
            hidden;

        color:
            #0f172a;

        font-size:
            .59rem;

        text-overflow:
            ellipsis;

        white-space:
            nowrap;
    }


    .header-dropdown-profile span {
        display:
            block;

        margin-top:
            2px;

        color:
            #94a3b8;

        font-size:
            .45rem;
    }


    .header-dropdown-v2 .dropdown-item {
        display:
            flex;

        align-items:
            center;

        gap:
            9px;

        min-height:
            39px;

        padding:
            8px 10px;

        border-radius:
            9px;

        color:
            #475569;

        font-size:
            .56rem;

        font-weight:
            750;

        transition:
            all .18s ease;
    }


    .header-dropdown-v2 .dropdown-item i {
        width:
            26px;

        height:
            26px;

        display:
            grid;

        place-items:
            center;

        flex:
            0 0 26px;

        border-radius:
            8px;

        color:
            #dc2626;

        background:
            #fef2f2;
    }


    .header-dropdown-v2 .dropdown-item:hover {
        color:
            #0f172a;

        background:
            #f8fafc;
    }


    .header-dropdown-v2 .dropdown-item.logout-item {
        color:
            #b91c1c;
    }


    .header-dropdown-v2 .dropdown-item.logout-item i {
        color:
            #b91c1c;

        background:
            #fee2e2;
    }


    .header-dropdown-v2 .dropdown-divider {
        margin:
            6px 4px;

        border-color:
            #f1f5f9;
    }


    .dropdown-notif-badge {
        margin-left:
            auto;

        padding:
            3px 6px;

        border-radius:
            999px;

        color:
            white;

        background:
            #ef4444;

        font-size:
            .42rem;

        font-weight:
            900;
    }


    /*
    |--------------------------------------------------------------------------
    | GUEST
    |--------------------------------------------------------------------------
    */

    .guest-nav-link-v2 {
        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            6px;

        padding:
            8px 12px;

        border-radius:
            10px;

        color:
            rgba(255, 255, 255, .72);

        text-decoration:
            none;

        font-size:
            .57rem;

        font-weight:
            850;

        transition:
            all .2s ease;
    }


    .guest-nav-link-v2:hover {
        color:
            white;

        background:
            rgba(255, 255, 255, .08);
    }


    .guest-nav-link-v2.register {
        color:
            white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #b91c1c
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 991.98px) {

        .app-header-v2 .navbar-collapse {
            margin-top:
                9px;

            padding:
                10px;

            border:
                1px solid
                rgba(255, 255, 255, .08);

            border-radius:
                14px;

            background:
                rgba(15, 23, 42, .96);

            box-shadow:
                0 18px 40px
                rgba(0, 0, 0, .18);
        }


        .header-mobile-list {
            gap:
                6px !important;

            align-items:
                stretch !important;
        }


        .header-user-button {
            width:
                100%;
        }


        .header-icon-link {
            width:
                100%;

            display:
                flex;

            justify-content:
                flex-start;

            gap:
                8px;

            padding:
                0 12px;
        }


        .header-mobile-notif-label {
            display:
                inline !important;
        }


        .notification-count-v2 {
            top:
                50%;

            right:
                10px;

            transform:
                translateY(-50%);

            border-color:
                #0f172a;
        }

    }


    @media (max-width: 575px) {

        .brand-subtitle-v2 {
            display:
                none;
        }


        .app-header-v2 .navbar-brand-v2 {
            font-size:
                .82rem;
        }

    }
</style>


<nav
    class="
        navbar
        navbar-expand-lg
        app-header-v2
    "
>
    <div class="container-fluid px-3 px-lg-4">


        {{-- =====================================================
             BRAND
        ====================================================== --}}

        <a
            class="navbar-brand-v2"
            href="{{ $headerUser
                ? route('dashboard')
                : route('home')
            }}"
        >

            <span class="brand-icon-v2">

                <i class="bi bi-truck-front-fill"></i>

            </span>


            <span>

                <span class="brand-title-v2">
                    Urgences UADB
                </span>

                <span class="brand-subtitle-v2">
                    Plateforme de secours universitaire
                </span>

            </span>

        </a>


        {{-- =====================================================
             MOBILE TOGGLE
        ====================================================== --}}

        <button
            class="navbar-toggler header-toggler-v2"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainHeaderNavigation"
            aria-controls="mainHeaderNavigation"
            aria-expanded="false"
            aria-label="Ouvrir la navigation"
        >
            <i class="bi bi-list"></i>
        </button>


        <div
            class="collapse navbar-collapse"
            id="mainHeaderNavigation"
        >

            <ul
                class="
                    navbar-nav
                    ms-auto
                    align-items-center
                    header-mobile-list
                "
            >

                @auth

                    {{-- =========================================
                         DATE
                    ========================================== --}}

                    <li class="nav-item d-none d-xl-block">

                        <div class="header-date-v2">

                            <i class="bi bi-calendar3"></i>

                            <span id="header-current-date">

                                {{ now()->format('d/m/Y H:i') }}

                            </span>

                        </div>

                    </li>


                    {{-- =========================================
                         NOTIFICATIONS
                    ========================================== --}}

                    <li class="nav-item ms-lg-2">

                        <a
                            class="header-icon-link"
                            href="{{ route('notifications.index') }}"
                            title="Notifications"
                            aria-label="Notifications"
                        >

                            <i class="bi bi-bell-fill"></i>

                            <span
                                class="
                                    d-none
                                    header-mobile-notif-label
                                "
                            >
                                Notifications
                            </span>

                            {{--
                                IMPORTANT :
                                Ces IDs restent utilisés par
                                le système global de notifications.
                            --}}

                            <span
                                class="notification-count-v2"
                                id="notif-count"
                            >
                                0
                            </span>

                        </a>

                    </li>


                    {{-- =========================================
                         USER
                    ========================================== --}}

                    <li class="nav-item dropdown ms-lg-2">

                        <a
                            class="
                                header-user-button
                                dropdown-toggle
                            "
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >

                            <span class="header-user-avatar">

                                {{ $initials }}

                            </span>


                            <span class="header-user-info">

                                <span class="header-user-name">

                                    {{ $headerUser->name }}

                                </span>

                                <span class="header-user-role">

                                    <span
                                        class="
                                            header-role-dot
                                            {{ $roleClass }}
                                        "
                                    ></span>

                                    {{ $roleLabel }}

                                </span>

                            </span>

                        </a>


                        <ul
                            class="
                                dropdown-menu
                                dropdown-menu-end
                                header-dropdown-v2
                            "
                        >

                            {{-- PROFIL UTILISATEUR --}}

                            <li>

                                <div class="header-dropdown-profile">

                                    <span class="header-dropdown-avatar">

                                        {{ $initials }}

                                    </span>

                                    <div>

                                        <strong>
                                            {{ $headerUser->name }}
                                        </strong>

                                        <span>
                                            {{ $roleLabel }}
                                        </span>

                                    </div>

                                </div>

                            </li>


                            {{-- DASHBOARD --}}

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('dashboard') }}"
                                >

                                    <i class="bi bi-grid-fill"></i>

                                    Tableau de bord

                                </a>

                            </li>


                            {{-- PROFIL --}}

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('profile') }}"
                                >

                                    <i class="bi bi-person-fill"></i>

                                    Mon profil

                                </a>

                            </li>


                            {{-- NOTIFICATIONS --}}

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('notifications.index') }}"
                                >

                                    <i class="bi bi-bell-fill"></i>

                                    Notifications

                                    <span
                                        class="dropdown-notif-badge"
                                        id="notif-count-dropdown"
                                    >
                                        0
                                    </span>

                                </a>

                            </li>


                            <li>
                                <hr class="dropdown-divider">
                            </li>


                            {{-- LOGOUT --}}

                            <li>

                                <button
                                    type="button"
                                    class="
                                        dropdown-item
                                        logout-item
                                    "
                                    onclick="
                                        document
                                            .getElementById(
                                                'header-logout-form'
                                            )
                                            .submit();
                                    "
                                >

                                    <i class="bi bi-box-arrow-right"></i>

                                    Se déconnecter

                                </button>


                                <form
                                    id="header-logout-form"
                                    action="{{ route('logout') }}"
                                    method="POST"
                                    class="d-none"
                                >
                                    @csrf
                                </form>

                            </li>

                        </ul>

                    </li>


                @else

                    {{-- =========================================
                         INVITÉ
                    ========================================== --}}

                    <li class="nav-item">

                        <a
                            class="guest-nav-link-v2"
                            href="{{ route('login') }}"
                        >

                            <i class="bi bi-box-arrow-in-right"></i>

                            Connexion

                        </a>

                    </li>


                    <li class="nav-item ms-lg-1">

                        <a
                            class="
                                guest-nav-link-v2
                                register
                            "
                            href="{{ route('register') }}"
                        >

                            <i class="bi bi-person-plus-fill"></i>

                            Inscription

                        </a>

                    </li>

                @endauth

            </ul>

        </div>

    </div>
</nav>
