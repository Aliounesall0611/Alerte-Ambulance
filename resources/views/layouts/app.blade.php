<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <meta
        http-equiv="X-UA-Compatible"
        content="IE=edge"
    >

    <meta
        name="description"
        content="Plateforme de gestion des urgences et interventions ambulancières"
    >

    <meta
        name="author"
        content="UADB"
    >

    <title>
        @yield('title', 'Urgences Ambulances - UADB')
    </title>

    {{-- =====================================================
         SECURITY
    ====================================================== --}}

    <meta
        http-equiv="Content-Security-Policy"
        content="
            default-src 'self' https: 'unsafe-inline' 'unsafe-eval';
            img-src 'self' data: blob: https:;
            connect-src 'self' https: wss:;
            script-src 'self' https: 'unsafe-inline' 'unsafe-eval';
            style-src 'self' https: 'unsafe-inline';
            font-src 'self' https: data:;
        "
    >

    <meta
        http-equiv="X-Content-Type-Options"
        content="nosniff"
    >

    <meta
        name="referrer"
        content="strict-origin-when-cross-origin"
    >

    {{-- =====================================================
         LIBRARIES
    ====================================================== --}}

    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    {{-- Google Font --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    {{-- Animate --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
    >

    {{-- Leaflet --}}
    <link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    {{-- Pusher --}}
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    <style>

        /* =====================================================
           DESIGN SYSTEM
        ====================================================== */

        :root {

            --app-primary: #ef4444;
            --app-primary-dark: #b91c1c;
            --app-primary-darker: #991b1b;
            --app-primary-soft: rgba(239, 68, 68, .09);

            --app-success: #10b981;
            --app-warning: #f59e0b;
            --app-info: #3b82f6;
            --app-purple: #8b5cf6;

            --app-slate-50: #f8fafc;
            --app-slate-100: #f1f5f9;
            --app-slate-200: #e2e8f0;
            --app-slate-300: #cbd5e1;
            --app-slate-400: #94a3b8;
            --app-slate-500: #64748b;
            --app-slate-600: #475569;
            --app-slate-700: #334155;
            --app-slate-800: #1e293b;
            --app-slate-900: #0f172a;

            --app-white: #ffffff;

            --app-sidebar-width: 255px;

            --app-radius-sm: 10px;
            --app-radius-md: 14px;
            --app-radius-lg: 18px;
            --app-radius-xl: 24px;

            --app-shadow-sm:
                0 2px 10px rgba(15, 23, 42, .05);

            --app-shadow:
                0 8px 25px rgba(15, 23, 42, .07);

            --app-shadow-lg:
                0 18px 45px rgba(15, 23, 42, .12);

            --app-transition:
                all .22s cubic-bezier(.4, 0, .2, 1);
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;

            min-height: 100vh;

            display: flex;
            flex-direction: column;

            overflow-x: hidden;

            font-family:
                'Inter',
                -apple-system,
                BlinkMacSystemFont,
                'Segoe UI',
                sans-serif;

            color: var(--app-slate-800);

            background:
                linear-gradient(
                    135deg,
                    #f8fafc 0%,
                    #fffafa 45%,
                    #f8fafc 100%
                );
        }

        a {
            transition: var(--app-transition);
        }

        /* =====================================================
           ANIMATIONS
        ====================================================== */

        @keyframes appFadeUp {

            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes appPulse {

            0%, 100% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }
        }

        @keyframes appSlideRight {

            from {
                opacity: 0;
                transform: translateX(25px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .fade-in-up {
            animation:
                appFadeUp .45s ease both;
        }

        .slide-in-right {
            animation:
                appSlideRight .35s ease both;
        }

        /* =====================================================
           TOP NAVBAR
        ====================================================== */

        .app-navbar {
            position: sticky;

            top: 0;

            z-index: 1040;

            min-height: 68px;

            padding: 0;

            background:
                linear-gradient(
                    135deg,
                    #0f172a 0%,
                    #1e293b 65%,
                    #172033 100%
                );

            border-bottom:
                1px solid rgba(255, 255, 255, .06);

            box-shadow:
                0 8px 30px rgba(15, 23, 42, .16);
        }

        .app-navbar .container-fluid {
            min-height: 68px;

            padding-left: 28px;
            padding-right: 28px;
        }

        /* =====================================================
           BRAND
        ====================================================== */

        .app-brand {
            display: inline-flex;

            align-items: center;

            gap: 11px;

            color: white !important;

            text-decoration: none;

            font-weight: 900;

            letter-spacing: -.025em;
        }

        .app-brand-logo {
            position: relative;

            width: 39px;
            height: 39px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 12px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            box-shadow:
                0 7px 18px rgba(239, 68, 68, .25);

            font-size: 1.15rem;
        }

        .app-brand-logo::after {
            content: '';

            position: absolute;

            width: 8px;
            height: 8px;

            top: -2px;
            right: -2px;

            border-radius: 50%;

            background: #4ade80;

            border:
                2px solid var(--app-slate-900);
        }

        .app-brand-text {
            display: flex;
            flex-direction: column;

            line-height: 1.05;
        }

        .app-brand-title {
            font-size: .93rem;
        }

        .app-brand-subtitle {
            margin-top: 4px;

            color: rgba(255,255,255,.48);

            font-size: .59rem;

            font-weight: 600;

            letter-spacing: .08em;

            text-transform: uppercase;
        }

        /* =====================================================
           NAVBAR RIGHT
        ====================================================== */

        .app-nav-right {
            display: flex;

            align-items: center;

            gap: 8px;

            margin-left: auto;
        }

        .app-date {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            margin-right: 8px;

            color: rgba(255,255,255,.55);

            font-size: .70rem;

            font-weight: 600;
        }

        .app-date i {
            color: rgba(255,255,255,.75);
        }

        /* =====================================================
   NOTIFICATIONS
===================================================== */

.app-notification-button {
    position: relative;

    width: 39px;
    height: 39px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 12px;

    color: rgba(255,255,255,.82);

    background: rgba(255,255,255,.055);

    border:
        1px solid rgba(255,255,255,.08);

    text-decoration: none;

    font-size: 1rem;

    transition:
        var(--app-transition);
}

.app-notification-button:hover {
    color: white;

    background:
        rgba(255,255,255,.11);

    transform:
        translateY(-1px);
}

.app-notification-badge {
    position: absolute;

    top: -5px;
    right: -5px;

    min-width: 19px;
    height: 19px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    padding:
        0 5px;

    border-radius: 999px;

    color: white;

    background:
        linear-gradient(
            135deg,
            #ef4444,
            #b91c1c
        );

    border:
        2px solid #0f172a;

    box-shadow:
        0 4px 10px rgba(239,68,68,.30);

    font-size: .56rem;

    font-weight: 900;

    line-height: 1;
}

.app-notification-badge:not(.d-none) {
    animation:
        notificationBadgePop .25s ease;
}

@keyframes notificationBadgePop {

    from {
        transform: scale(.55);
        opacity: 0;
    }

    to {
        transform: scale(1);
        opacity: 1;
    }
}

        /* =====================================================
           USER MENU
        ====================================================== */

        .app-user-trigger {
            display: flex;

            align-items: center;

            gap: 9px;

            padding: 6px 9px 6px 6px;

            border-radius: 13px;

            border:
                1px solid rgba(255,255,255,.08);

            color: white !important;

            background: rgba(255,255,255,.045);

            text-decoration: none;
        }

        .app-user-trigger:hover,
        .app-user-trigger.show {
            background: rgba(255,255,255,.09);
        }

        .app-avatar {
            width: 35px;
            height: 35px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 10px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            font-size: .72rem;

            font-weight: 900;

            text-transform: uppercase;
        }

        .app-user-info {
            min-width: 0;

            line-height: 1.15;
        }

        .app-user-name {
            display: block;

            max-width: 150px;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;

            color: white;

            font-size: .72rem;

            font-weight: 800;
        }

        .app-user-role {
            display: block;

            margin-top: 3px;

            color: rgba(255,255,255,.46);

            font-size: .59rem;

            font-weight: 600;
        }

        .app-dropdown {
            min-width: 220px;

            margin-top: 10px !important;

            padding: 8px;

            border: none;

            border-radius: 16px;

            box-shadow:
                var(--app-shadow-lg);
        }

        .app-dropdown .dropdown-item {
            display: flex;

            align-items: center;

            gap: 10px;

            padding: 10px 11px;

            border-radius: 10px;

            color: var(--app-slate-700);

            font-size: .76rem;

            font-weight: 700;
        }

        .app-dropdown .dropdown-item i {
            width: 28px;
            height: 28px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            border-radius: 8px;

            color: var(--app-slate-500);

            background: var(--app-slate-100);
        }

        .app-dropdown .dropdown-item:hover {
            color: var(--app-slate-900);

            background: var(--app-slate-50);
        }

        .app-dropdown .logout-item {
            color: var(--app-primary-dark);
        }

        .app-dropdown .logout-item i {
            color: var(--app-primary);

            background: var(--app-primary-soft);
        }

        /* =====================================================
           MOBILE TOGGLER
        ====================================================== */

        .app-navbar-toggler {
            width: 39px;
            height: 39px;

            display: none;

            align-items: center;
            justify-content: center;

            padding: 0;

            border: none;

            border-radius: 10px;

            color: white;

            background: rgba(255,255,255,.08);

            font-size: 1.25rem;
        }

        /* =====================================================
           APP BODY
        ====================================================== */

        .app-main {
            flex: 1;

            width: 100%;

            padding:
                26px 28px 38px;
        }

        .app-container {
            width: 100%;

            max-width: 1540px;

            margin: 0 auto;
        }

        .app-grid {
            display: grid;

            grid-template-columns:
                var(--app-sidebar-width)
                minmax(0, 1fr);

            gap: 25px;

            align-items: start;
        }

        .app-content {
            min-width: 0;
        }

        /* =====================================================
           SIDEBAR
        ====================================================== */

        .app-sidebar {
            position: sticky;

            top: 94px;

            overflow: hidden;

            border:
                1px solid var(--app-slate-100);

            border-radius:
                var(--app-radius-xl);

            background: white;

            box-shadow:
                var(--app-shadow);
        }

        /* =====================================================
           SIDEBAR PROFILE
        ====================================================== */

        .sidebar-profile {
            position: relative;

            overflow: hidden;

            padding: 20px 18px;

            border-bottom:
                1px solid var(--app-slate-100);

            background:
                linear-gradient(
                    135deg,
                    #fff 0%,
                    #fff7f7 100%
                );
        }

        .sidebar-profile::after {
            content: '';

            position: absolute;

            width: 100px;
            height: 100px;

            top: -55px;
            right: -45px;

            border-radius: 50%;

            background:
                rgba(239, 68, 68, .08);
        }

        .sidebar-profile-row {
            position: relative;

            z-index: 2;

            display: flex;

            align-items: center;

            gap: 11px;
        }

        .sidebar-avatar {
            width: 43px;
            height: 43px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 13px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            box-shadow:
                0 7px 16px rgba(239,68,68,.20);

            font-size: .78rem;

            font-weight: 900;
        }

        .sidebar-user {
            min-width: 0;
        }

        .sidebar-user strong {
            display: block;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;

            color: var(--app-slate-800);

            font-size: .78rem;
        }

        .sidebar-role {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            margin-top: 4px;

            color: var(--app-slate-400);

            font-size: .62rem;

            font-weight: 700;
        }

        .sidebar-role-dot {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: var(--app-success);
        }

        /* =====================================================
           SIDEBAR NAV
        ====================================================== */

        .sidebar-navigation {
            padding: 13px 11px 16px;
        }

        .sidebar-section {
            padding: 11px 11px 6px;

            color: var(--app-slate-400);

            font-size: .59rem;

            font-weight: 800;

            letter-spacing: .09em;

            text-transform: uppercase;
        }

        .sidebar-link {
            position: relative;

            display: flex;

            align-items: center;

            gap: 10px;

            min-height: 43px;

            margin-bottom: 3px;

            padding: 8px 10px;

            border-radius: 11px;

            color: var(--app-slate-500);

            text-decoration: none;

            font-size: .74rem;

            font-weight: 700;

            transition:
                var(--app-transition);
        }

        .sidebar-link-icon {
            width: 30px;
            height: 30px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 9px;

            color: var(--app-slate-500);

            background: var(--app-slate-50);

            font-size: .90rem;

            transition:
                var(--app-transition);
        }

        .sidebar-link:hover {
            color: var(--app-slate-800);

            background: var(--app-slate-50);

            transform: translateX(2px);
        }

        .sidebar-link:hover
        .sidebar-link-icon {
            color: var(--app-primary);

            background: var(--app-primary-soft);
        }

        .sidebar-link.active {
            color: var(--app-primary-dark);

            background:
                linear-gradient(
                    90deg,
                    rgba(239,68,68,.11),
                    rgba(239,68,68,.035)
                );
        }

        .sidebar-link.active::before {
            content: '';

            position: absolute;

            left: -11px;

            top: 9px;
            bottom: 9px;

            width: 3px;

            border-radius:
                0 4px 4px 0;

            background: var(--app-primary);
        }

        .sidebar-link.active
        .sidebar-link-icon {
            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            box-shadow:
                0 5px 12px rgba(239,68,68,.18);
        }

        /* Emergency button */

        .sidebar-link.sidebar-emergency {
            margin-top: 4px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            box-shadow:
                0 7px 18px rgba(239,68,68,.16);
        }

        .sidebar-link.sidebar-emergency
        .sidebar-link-icon {
            color: white;

            background: rgba(255,255,255,.13);
        }

        .sidebar-link.sidebar-emergency:hover {
            color: white;

            transform:
                translateY(-1px);

            box-shadow:
                0 10px 22px rgba(239,68,68,.22);
        }

        /* =====================================================
           FLASH MESSAGES
        ====================================================== */

        .app-flash {
            position: relative;

            display: flex;

            align-items: flex-start;

            gap: 11px;

            margin-bottom: 18px;

            padding: 13px 45px 13px 14px;

            border: none;

            border-radius: 14px;

            box-shadow:
                var(--app-shadow-sm);

            font-size: .78rem;

            animation:
                appFadeUp .35s ease both;
        }

        .app-flash-icon {
            width: 30px;
            height: 30px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 9px;
        }

        .app-flash-success {
            color: #065f46;

            background: #ecfdf5;

            border:
                1px solid #d1fae5;
        }

        .app-flash-success
        .app-flash-icon {
            color: #047857;

            background: #d1fae5;
        }

        .app-flash-danger {
            color: #991b1b;

            background: #fff1f2;

            border:
                1px solid #ffe4e6;
        }

        .app-flash-danger
        .app-flash-icon {
            color: var(--app-primary);

            background: #fee2e2;
        }

        .app-flash .btn-close {
            position: absolute;

            right: 12px;
            top: 50%;

            transform:
                translateY(-50%);

            font-size: .65rem;
        }

        .app-errors {
            margin:
                7px 0 0;

            padding-left: 17px;
        }

        /* =====================================================
           GLOBAL COMPONENTS
        ====================================================== */

        .card-modern {
            overflow: hidden;

            border:
                1px solid var(--app-slate-100);

            border-radius:
                var(--app-radius-lg);

            background: white;

            box-shadow:
                var(--app-shadow-sm);

            transition:
                var(--app-transition);
        }

        .card-modern:hover {
            box-shadow:
                var(--app-shadow);
        }

        .card-modern .card-header {
            padding: 17px 20px;

            border-bottom:
                1px solid var(--app-slate-100);

            background:
                var(--app-slate-50);

            font-weight: 800;
        }

        .card-modern .card-body {
            padding: 20px;
        }

        /* =====================================================
           BUTTONS
        ====================================================== */

        .btn-gradient-primary,
        .btn-gradient-danger {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 7px;

            padding: 10px 20px;

            border: none;

            border-radius:
                var(--app-radius-sm);

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            font-size: .80rem;

            font-weight: 800;

            transition:
                var(--app-transition);
        }

        .btn-gradient-primary:hover,
        .btn-gradient-danger:hover {
            color: white;

            transform:
                translateY(-2px);

            box-shadow:
                0 8px 20px rgba(239,68,68,.20);
        }

        .btn-outline-primary-custom {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 7px;

            padding: 9px 19px;

            border:
                1.5px solid var(--app-primary);

            border-radius:
                var(--app-radius-sm);

            color: var(--app-primary);

            background: transparent;

            font-size: .80rem;

            font-weight: 800;

            transition:
                var(--app-transition);
        }

        .btn-outline-primary-custom:hover {
            color: white;

            background:
                var(--app-primary);
        }

        /* =====================================================
           FORM
        ====================================================== */

        .form-control-modern {
            padding: 11px 14px;

            border:
                1.5px solid var(--app-slate-200);

            border-radius:
                var(--app-radius-sm);

            color: var(--app-slate-700);

            font-size: .82rem;

            transition:
                var(--app-transition);
        }

        .form-control-modern:focus {
            border-color:
                var(--app-primary);

            box-shadow:
                0 0 0 3px rgba(239,68,68,.08);
        }

        .form-label-modern {
            margin-bottom: 6px;

            color: var(--app-slate-600);

            font-size: .78rem;

            font-weight: 700;
        }

        /* =====================================================
           TABLE
        ====================================================== */

        .table-modern {
            width: 100%;
        }

        .table-modern thead th {
            padding: 11px 14px;

            border: none;

            background: var(--app-slate-50);

            color: var(--app-slate-400);

            font-size: .66rem;

            font-weight: 800;

            text-transform: uppercase;

            letter-spacing: .05em;
        }

        .table-modern tbody td {
            padding: 13px 14px;

            border-color:
                var(--app-slate-100);

            vertical-align: middle;

            font-size: .79rem;
        }

        /* =====================================================
           MAP
        ====================================================== */

        #map {
            width: 100%;

            height: 400px;

            overflow: hidden;

            border-radius:
                var(--app-radius-lg);
        }

        /* =====================================================
           FOOTER
        ====================================================== */

        .app-footer {
            margin-top: auto;

            border-top:
                1px solid var(--app-slate-200);

            background: white;
        }

        .app-footer-inner {
            max-width: 1540px;

            margin: 0 auto;

            display: flex;

            align-items: center;
            justify-content: space-between;

            gap: 15px;

            padding: 18px 28px;

            color: var(--app-slate-400);

            font-size: .67rem;

            font-weight: 600;
        }

        .app-footer strong {
            color: var(--app-slate-600);
        }

        .footer-heart {
            color: var(--app-primary);
        }

        /* =====================================================
           GUEST
        ====================================================== */

        .guest-main {
            flex: 1;

            padding:
                35px 20px;
        }

        .guest-container {
            width: 100%;

            max-width: 1400px;

            margin: 0 auto;
        }

        /* =====================================================
           SCROLLBAR
        ====================================================== */

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background:
                var(--app-slate-100);
        }

        ::-webkit-scrollbar-thumb {
            border-radius: 10px;

            background:
                var(--app-slate-300);
        }

        ::-webkit-scrollbar-thumb:hover {
            background:
                var(--app-slate-400);
        }

        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 1199px) {

            :root {
                --app-sidebar-width: 225px;
            }

            .app-main {
                padding:
                    23px 20px 35px;
            }

            .app-grid {
                gap: 20px;
            }
        }

        @media (max-width: 991.98px) {

            .app-navbar-toggler {
                display: inline-flex;
            }

            .app-navbar .container-fluid {
                padding-left: 18px;
                padding-right: 18px;
            }

            .app-navbar-collapse {
                padding:
                    12px 0 16px;
            }

            .app-nav-right {
                width: 100%;

                align-items: stretch;

                flex-direction: column;
            }

            .app-date {
                padding:
                    8px 5px;
            }

            .app-user-trigger {
                justify-content:
                    flex-start;
            }

            .app-grid {
                display: block;
            }

            .app-sidebar {
                position: relative;

                top: 0;

                margin-bottom: 20px;
            }

            .sidebar-navigation {
                display: grid;

                grid-template-columns:
                    repeat(2, minmax(0, 1fr));

                gap: 3px 8px;
            }

            .sidebar-section {
                grid-column: 1 / -1;
            }

            .app-main {
                padding:
                    20px 16px 32px;
            }
        }

        @media (max-width: 767.98px) {

            .app-brand-subtitle {
                display: none;
            }

            .app-brand-title {
                font-size: .85rem;
            }

            .sidebar-profile {
                padding:
                    15px;
            }

            .sidebar-navigation {
                display: block;
            }

            .app-footer-inner {
                flex-direction: column;

                text-align: center;

                padding:
                    16px;
            }

            #map {
                height: 310px;
            }
        }

        @media (max-width: 480px) {

            .app-main {
                padding:
                    16px 11px 28px;
            }

            .app-navbar .container-fluid {
                padding-left: 12px;
                padding-right: 12px;
            }

            .app-brand-logo {
                width: 35px;
                height: 35px;
            }

            .app-brand-title {
                font-size: .76rem;
            }
        }

    </style>

    @stack('styles')

</head>

<body>

@php

    /*
     * =========================================================
     * USER CONTEXT
     * =========================================================
     */

    $authUser = auth()->user();

    $isStudent =
        $authUser?->isEtudiant() ?? false;

    $isAmbulancier =
        $authUser?->isAmbulancier() ?? false;

    $isAdmin =
        $authUser?->isAdmin() ?? false;

    /*
     * Nom affiché
     */

    $displayName =
        $authUser?->name
        ?? 'Utilisateur';

    /*
     * Initiales
     */

    $nameParts =
        preg_split(
            '/\s+/',
            trim($displayName)
        );

    $initials = '';

    if (!empty($nameParts)) {

        $initials .=
            mb_substr(
                $nameParts[0],
                0,
                1
            );

        if (count($nameParts) > 1) {

            $initials .=
                mb_substr(
                    $nameParts[
                        count($nameParts) - 1
                    ],
                    0,
                    1
                );
        }
    }

    $initials =
        mb_strtoupper(
            $initials ?: 'U'
        );

    /*
     * Rôle lisible
     */

    $roleLabel =
        match($authUser?->role) {

            'etudiant' =>
                'Étudiant',

            'ambulancier' =>
                'Ambulancier',

            'administrateur' =>
                'Administrateur',

            default =>
                'Utilisateur',
        };

@endphp


{{-- =========================================================
     NAVBAR
========================================================= --}}

<nav
    class="
        navbar
        navbar-expand-lg
        app-navbar
    "
>

    <div class="container-fluid">

        {{-- BRAND --}}

        <a
            href="{{ url('/') }}"
            class="app-brand"
        >

            <span class="app-brand-logo">
                <i class="bi bi-hospital-fill"></i>
            </span>

            <span class="app-brand-text">

                <span class="app-brand-title">
                    Urgences Ambulances
                </span>

                <span class="app-brand-subtitle">
                    UADB · Assistance médicale
                </span>

            </span>

        </a>


        {{-- MOBILE BUTTON --}}

        <button
            class="app-navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#appNavbar"
            aria-controls="appNavbar"
            aria-expanded="false"
            aria-label="Ouvrir la navigation"
        >
            <i class="bi bi-list"></i>
        </button>


        {{-- NAVBAR CONTENT --}}

        <div
            class="
                collapse
                navbar-collapse
                app-navbar-collapse
            "
            id="appNavbar"
        >

            <div class="app-nav-right">

                @auth

                    <div class="app-date">

                        <i class="bi bi-calendar3"></i>

                        <span>
                            {{ now()->format('d/m/Y') }}
                        </span>

                        <span>
                            ·
                        </span>

                        <span>
                            {{ now()->format('H:i') }}
                        </span>

                    </div>

                    {{-- =====================================================
     NOTIFICATIONS
====================================================== --}}

<a
    href="{{ route('notifications.index') }}"
    class="app-notification-button"
    aria-label="Notifications"
    title="Notifications"
>

    <i class="bi bi-bell-fill"></i>

    <span
        id="notif-count"
        class="app-notification-badge d-none"
    >
        0
    </span>

</a>


                    {{-- USER DROPDOWN --}}

                    <div class="dropdown">

                        <a
                            href="#"
                            class="
                                app-user-trigger
                                dropdown-toggle
                            "
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >

                            <span class="app-avatar">
                                {{ $initials }}
                            </span>

                            <span class="app-user-info">

                                <span class="app-user-name">
                                    {{ $displayName }}
                                </span>

                                <span class="app-user-role">
                                    {{ $roleLabel }}
                                </span>

                            </span>

                        </a>


                        <ul
                            class="
                                dropdown-menu
                                dropdown-menu-end
                                app-dropdown
                            "
                        >

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="{{ route('profile') }}"
                                >

                                    <i class="bi bi-person"></i>

                                    Mon profil

                                </a>

                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>

                                <a
                                    class="
                                        dropdown-item
                                        logout-item
                                    "
                                    href="#"
                                    onclick="
                                        event.preventDefault();
                                        document
                                            .getElementById(
                                                'logout-form'
                                            )
                                            .submit();
                                    "
                                >

                                    <i class="bi bi-box-arrow-right"></i>

                                    Déconnexion

                                </a>

                            </li>

                        </ul>

                    </div>


                    <form
                        id="logout-form"
                        action="{{ route('logout') }}"
                        method="POST"
                        class="d-none"
                    >
                        @csrf
                    </form>

                @else

                    <a
                        href="{{ route('login') }}"
                        class="app-user-trigger"
                    >

                        <i class="bi bi-box-arrow-in-right"></i>

                        Connexion

                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="app-user-trigger"
                    >

                        <i class="bi bi-person-plus"></i>

                        Inscription

                    </a>

                @endauth

            </div>

        </div>

    </div>

</nav>


{{-- =========================================================
     AUTHENTICATED APPLICATION
========================================================= --}}

@auth

    <main class="app-main">

        <div class="app-container">

            <div class="app-grid">

                {{-- =================================================
                     SIDEBAR
                ================================================== --}}

                <aside class="app-sidebar">

                    {{-- USER PROFILE --}}

                    <div class="sidebar-profile">

                        <div class="sidebar-profile-row">

                            <div class="sidebar-avatar">
                                {{ $initials }}
                            </div>

                            <div class="sidebar-user">

                                <strong>
                                    {{ $displayName }}
                                </strong>

                                <span class="sidebar-role">

                                    <span
                                        class="sidebar-role-dot"
                                    ></span>

                                    {{ $roleLabel }}

                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- NAVIGATION --}}

                    <nav class="sidebar-navigation">

                        {{-- PRINCIPAL --}}

                        <div class="sidebar-section">
                            Principal
                        </div>


                        <a
                            href="{{ route('dashboard') }}"
                            class="
                                sidebar-link
                                {{
                                    request()->routeIs(
                                        'dashboard'
                                    )
                                        ? 'active'
                                        : ''
                                }}
                            "
                        >

                            <span class="sidebar-link-icon">
                                <i class="bi bi-grid-1x2-fill"></i>
                            </span>

                            Tableau de bord

                        </a>


                        {{-- =================================================
                             ETUDIANT
                        ================================================== --}}

                        @if($isStudent)

                            <a
                                href="{{ route('alertes.create') }}"
                                class="
                                    sidebar-link
                                    sidebar-emergency
                                    {{
                                        request()->routeIs(
                                            'alertes.create'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </span>

                                Nouvelle alerte

                            </a>


                            <div class="sidebar-section">
                                Mes urgences
                            </div>


                            <a
                                href="{{ route('alertes.historique') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'alertes.historique'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-clock-history"></i>
                                </span>

                                Historique

                            </a>

                        @endif


                        {{-- =================================================
                             AMBULANCIER
                        ================================================== --}}

                        @if($isAmbulancier)

                            <div class="sidebar-section">
                                Intervention
                            </div>


                            <a
                                href="{{ route('alertes.en-cours') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'alertes.en-cours'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-truck-front-fill"></i>
                                </span>

                                Interventions

                            </a>


                            <a
                                href="{{ route('alertes.historique') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'alertes.historique'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-clock-history"></i>
                                </span>

                                Historique

                            </a>


                            <a
                                href="{{ route('ambulances.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'ambulances.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-truck-front"></i>
                                </span>

                                Mes ambulances

                            </a>

                        @endif


                        {{-- =================================================
                             ADMINISTRATEUR
                        ================================================== --}}

                        @if($isAdmin)

                            <div class="sidebar-section">
                                Urgences
                            </div>


                            <a
                                href="{{ route('alertes.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'alertes.index',
                                            'alertes.show'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-exclamation-octagon-fill"></i>
                                </span>

                                Alertes

                            </a>


                            <a
                                href="{{ route('alertes.historique') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'alertes.historique'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-clock-history"></i>
                                </span>

                                Historique

                            </a>


                            <div class="sidebar-section">
                                Administration
                            </div>


                            <a
                                href="{{ route('etudiants.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'etudiants.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </span>

                                Étudiants

                            </a>


                            <a
                                href="{{ route('ambulanciers.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'ambulanciers.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-person-badge-fill"></i>
                                </span>

                                Ambulanciers

                            </a>


                            <a
                                href="{{ route('ambulances.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'ambulances.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-truck-front-fill"></i>
                                </span>

                                Ambulances

                            </a>


                            <a
                                href="{{ route('statistiques.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'statistiques.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >

                                <span class="sidebar-link-icon">
                                    <i class="bi bi-bar-chart-fill"></i>
                                </span>

                                Statistiques

                            </a>

                        @endif


                        {{-- =================================================
     COMPTE
================================================== --}}

<div class="sidebar-section">
    Compte
</div>


{{-- Notifications --}}
<a
    href="{{ route('notifications.index') }}"
    class="
        sidebar-link
        {{
            request()->routeIs(
                'notifications.*'
            )
                ? 'active'
                : ''
        }}
    "
>

    <span class="sidebar-link-icon">
        <i class="bi bi-bell-fill"></i>
    </span>

    <span>
        Notifications
    </span>

    <span
        id="notif-count-dropdown"
        class="badge rounded-pill bg-danger ms-auto d-none"
    >
        0
    </span>

</a>


{{-- Profil --}}
<a
    href="{{ route('profile') }}"
    class="
        sidebar-link
        {{
            request()->routeIs(
                'profile'
            )
                ? 'active'
                : ''
        }}
    "
>

    <span class="sidebar-link-icon">
        <i class="bi bi-person-fill"></i>
    </span>

    Mon profil

</a>

                    </nav>

                </aside>


                {{-- =================================================
                     CONTENT
                ================================================== --}}

                <section class="app-content">

                    {{-- SUCCESS --}}

                    @if(session('success'))

                        <div
                            class="
                                app-flash
                                app-flash-success
                                alert-dismissible
                                fade
                                show
                            "
                            role="alert"
                        >

                            <span class="app-flash-icon">
                                <i class="bi bi-check-lg"></i>
                            </span>

                            <div>

                                <strong>
                                    Opération réussie
                                </strong>

                                <div>
                                    {{ session('success') }}
                                </div>

                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Fermer"
                            ></button>

                        </div>

                    @endif


                    {{-- ERROR --}}

                    @if(session('error'))

                        <div
                            class="
                                app-flash
                                app-flash-danger
                                alert-dismissible
                                fade
                                show
                            "
                            role="alert"
                        >

                            <span class="app-flash-icon">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </span>

                            <div>

                                <strong>
                                    Une erreur est survenue
                                </strong>

                                <div>
                                    {{ session('error') }}
                                </div>

                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Fermer"
                            ></button>

                        </div>

                    @endif


                    {{-- VALIDATION --}}

                    @if(
                        isset($errors)
                        && $errors->any()
                    )

                        <div
                            class="
                                app-flash
                                app-flash-danger
                                alert-dismissible
                                fade
                                show
                            "
                            role="alert"
                        >

                            <span class="app-flash-icon">
                                <i class="bi bi-x-circle-fill"></i>
                            </span>

                            <div>

                                <strong>
                                    Vérifiez les informations saisies
                                </strong>

                                <ul class="app-errors">

                                    @foreach(
                                        $errors->all()
                                        as $error
                                    )

                                        <li>
                                            {{ $error }}
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Fermer"
                            ></button>

                        </div>

                    @endif


                    {{-- PAGE CONTENT --}}

                    @yield('content')

                </section>

            </div>

        </div>

    </main>

@else

    {{-- =========================================================
         GUEST CONTENT
    ========================================================== --}}

    <main class="guest-main">

        <div class="guest-container">

            @if(session('success'))

                <div
                    class="
                        app-flash
                        app-flash-success
                    "
                >

                    <span class="app-flash-icon">
                        <i class="bi bi-check-lg"></i>
                    </span>

                    <div>
                        {{ session('success') }}
                    </div>

                </div>

            @endif


            @if(session('error'))

                <div
                    class="
                        app-flash
                        app-flash-danger
                    "
                >

                    <span class="app-flash-icon">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </span>

                    <div>
                        {{ session('error') }}
                    </div>

                </div>

            @endif


            @yield('content')

        </div>

    </main>

@endauth


{{-- =========================================================
     FOOTER
========================================================= --}}

<footer class="app-footer">

    <div class="app-footer-inner">

        <div>

            © {{ date('Y') }}

            <strong>
                Université Alioune Diop de Bambey
            </strong>

            · Gestion des urgences

        </div>

        <div>

            <i class="bi bi-code-slash me-1"></i>

            Développé

            <i
                class="
                    bi
                    bi-heart-fill
                    footer-heart
                    mx-1
                "
            ></i>

            par

            <strong>
                Alioune SALL
            </strong>

        </div>

    </div>

</footer>


{{-- =========================================================
     SCRIPTS
========================================================= --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
></script>

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
></script>

<script
    src="https://cdn.jsdelivr.net/npm/chart.js"
></script>

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
></script>


{{-- Notifications --}}
@include('partials.notification')


<script>

    /*
     * =========================================================
     * GLOBAL APP CONTEXT
     * =========================================================
     */

    window.Laravel = {

        csrfToken:
            @json(csrf_token()),

        user:
            @json(auth()->user()),

        baseUrl:
            @json(config('app.url'))

    };

    /*
     * =========================================================
     * BROWSER NOTIFICATION
     * =========================================================
     *
     * On ne demande plus automatiquement la permission
     * à chaque chargement.
     *
     * Une demande automatique au démarrage est intrusive
     * et certains navigateurs la bloquent.
     *
     * partials.notification peut déclencher cette demande
     * au moment approprié si nécessaire.
     */


    /*
     * =========================================================
     * MOBILE NAVIGATION
     * =========================================================
     */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const navbar =
                document.getElementById(
                    'appNavbar'
                );


            if (!navbar) {
                return;
            }


            navbar
                .querySelectorAll(
                    'a:not(.dropdown-toggle)'
                )
                .forEach(function (link) {

                    link.addEventListener(
                        'click',
                        function () {

                            if (
                                window.innerWidth
                                >= 992
                            ) {
                                return;
                            }


                            const instance =
                                bootstrap.Collapse
                                    .getInstance(
                                        navbar
                                    );


                            if (instance) {
                                instance.hide();
                            }

                        }
                    );

                });

        }
    );

</script>


@stack('scripts')

</body>
</html>
