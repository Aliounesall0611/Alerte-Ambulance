{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>

<html lang="fr" data-theme="light" data-bs-theme="light">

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
        @yield(
            'title',
            'Urgences Ambulances - UADB'
        )
    </title>

    <script>
        (function () {
            try {
                const saved = localStorage.getItem('app-theme');
                const theme = saved === 'light' || saved === 'dark'
                    ? saved
                    : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.dataset.theme = theme;
                document.documentElement.dataset.bsTheme = theme;
            } catch (error) {
                document.documentElement.dataset.theme = 'light';
                document.documentElement.dataset.bsTheme = 'light';
            }
        })();
    </script>

    @php
        $needsLeaflet = request()->routeIs(
            'dashboard',
            'alertes.create',
            'alertes.show',
            'alertes.en-cours',
            'ambulances.index'
        );
        $needsCharts = request()->routeIs(
            'dashboard',
            'statistiques.index'
        );
        $needsRealtime = auth()->check();
    @endphp


    {{-- =====================================================
         SECURITY
    ====================================================== --}}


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

    {{-- Réduit le coût des connexions TLS vers les CDN utilisés ci-dessous. --}}
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if ($needsLeaflet)
        <link rel="preconnect" href="https://unpkg.com" crossorigin>
    @endif
    @if ($needsRealtime)
        <link rel="preconnect" href="https://js.pusher.com" crossorigin>
    @endif

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    @if ($needsLeaflet)
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        >
    @endif


    <style>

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

            color-scheme: light;
            --app-surface: #ffffff;
            --app-surface-alt: #f8fafc;
            --app-page: #f8fafc;
            --app-text: #0f172a;
            --app-text-muted: #64748b;
            --app-border: #e2e8f0;
            --app-danger-soft: #fff1f2;
            --app-warning-soft: #fffbeb;
            --app-info-soft: #eff6ff;
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --app-white: #111827;
            --app-slate-50: #0f172a;
            --app-slate-100: #172033;
            --app-slate-200: #253149;
            --app-slate-300: #3b4963;
            --app-slate-400: #94a3b8;
            --app-slate-500: #a8b3c7;
            --app-slate-600: #cbd5e1;
            --app-slate-700: #dbe4f0;
            --app-slate-800: #e8eef7;
            --app-slate-900: #f8fafc;
            --app-surface: #111827;
            --app-surface-alt: #172033;
            --app-page: #0b1120;
            --app-text: #f8fafc;
            --app-text-muted: #b5c0d3;
            --app-border: #334155;
            --app-primary-dark: #fda4af;
            --app-primary-darker: #fecdd3;
            --app-primary-soft: rgba(248, 113, 113, .16);
            --app-danger-soft: rgba(239, 68, 68, .14);
            --app-warning-soft: rgba(245, 158, 11, .13);
            --app-info-soft: rgba(59, 130, 246, .14);
        }


        * {
            box-sizing: border-box;
        }


        html {
            min-height: 100%;

            scroll-behavior: smooth;
        }


        body {
            min-height: 100vh;

            display: flex;
            flex-direction: column;

            margin: 0;

            overflow-x: hidden;

            color:
                var(--app-slate-800);

            background:
                linear-gradient(
                    135deg,
                    #f8fafc 0%,
                    #fffafa 45%,
                    #f8fafc 100%
                );

            font-family:
                'Inter',
                -apple-system,
                BlinkMacSystemFont,
                'Segoe UI',
                sans-serif;
        }

        html[data-theme="dark"] body {
            color: var(--app-text);
            background: var(--app-page);
        }

        html[data-theme="dark"] :is(.card, .modal-content, .dropdown-menu, .offcanvas, .list-group-item, .table, .form-control, .form-select) {
            --bs-body-color: var(--app-text);
            --bs-body-bg: var(--app-surface);
            --bs-border-color: var(--app-border);
        }

        html[data-theme="dark"] :is(.app-content, .student-card, .dashboard-card, .stat-card, .app-sidebar, .app-flash) {
            color: var(--app-text);
            border-color: var(--app-border) !important;
        }

        .app-theme-toggle {
            width: 40px;
            height: 40px;
            display: inline-grid;
            place-items: center;
            border-radius: 11px;
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .app-theme-toggle:hover, .app-theme-toggle:focus-visible { background: rgba(255,255,255,.16); }


        a {
            transition:
                var(--app-transition);
        }


        @keyframes appFadeUp {
            from {
                opacity: 0;

                transform:
                    translateY(15px);
            }

            to {
                opacity: 1;

                transform:
                    translateY(0);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | NAVBAR
        |--------------------------------------------------------------------------
        */

        .app-navbar {
            position: sticky;

            top: 0;

            z-index: 1040;

            min-height: 68px;

            padding: 0;

            border-bottom:
                1px solid
                rgba(255, 255, 255, .06);

            background:
                linear-gradient(
                    135deg,
                    #0f172a 0%,
                    #1e293b 65%,
                    #172033 100%
                );

            box-shadow:
                0 8px 30px
                rgba(15, 23, 42, .16);
        }


        .app-navbar
        .container-fluid {
            min-height: 68px;

            padding:
                0 28px;
        }


        /*
        |--------------------------------------------------------------------------
        | BRAND
        |--------------------------------------------------------------------------
        */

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
                0 7px 18px
                rgba(239, 68, 68, .25);

            font-size: 1.15rem;
        }


        .app-brand-logo::after {
            content: '';

            position: absolute;

            width: 8px;
            height: 8px;

            top: -2px;
            right: -2px;

            border:
                2px solid
                var(--app-slate-900);

            border-radius: 50%;

            background:
                #4ade80;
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

            color:
                rgba(255, 255, 255, .48);

            font-size: .59rem;
            font-weight: 600;

            letter-spacing: .08em;

            text-transform: uppercase;
        }


        /*
        |--------------------------------------------------------------------------
        | DESKTOP NAV
        |--------------------------------------------------------------------------
        */

        .app-nav-desktop {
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

            color:
                rgba(255, 255, 255, .55);

            font-size: .70rem;
            font-weight: 600;
        }


        .app-notification-button {
            position: relative;

            width: 39px;
            height: 39px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border:
                1px solid
                rgba(255, 255, 255, .08);

            border-radius: 12px;

            color:
                rgba(255, 255, 255, .82);

            background:
                rgba(255, 255, 255, .055);

            text-decoration: none;

            font-size: 1rem;
        }


        .app-notification-button:hover {
            color: white;

            background:
                rgba(255, 255, 255, .11);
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

            border:
                2px solid
                #0f172a;

            border-radius: 999px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #ef4444,
                    #b91c1c
                );

            font-size: .56rem;
            font-weight: 900;
        }


        /*
        |--------------------------------------------------------------------------
        | USER MENU DESKTOP
        |--------------------------------------------------------------------------
        */

        .app-user-trigger {
            display: flex;
            align-items: center;

            gap: 9px;

            padding:
                6px 9px 6px 6px;

            border:
                1px solid
                rgba(255, 255, 255, .08);

            border-radius: 13px;

            color: white !important;

            background:
                rgba(255, 255, 255, .045);

            text-decoration: none;
        }


        .app-user-trigger:hover,
        .app-user-trigger.show {
            background:
                rgba(255, 255, 255, .09);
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
        }


        .app-user-info {
            min-width: 0;

            line-height: 1.15;
        }


        .app-user-name {
            display: block;

            max-width: 150px;

            overflow: hidden;

            color: white;

            font-size: .72rem;
            font-weight: 800;

            text-overflow: ellipsis;
            white-space: nowrap;
        }


        .app-user-role {
            display: block;

            margin-top: 3px;

            color:
                rgba(255, 255, 255, .46);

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


        .app-dropdown
        .dropdown-item {
            display: flex;
            align-items: center;

            gap: 10px;

            padding: 10px 11px;

            border-radius: 10px;

            color:
                var(--app-slate-700);

            font-size: .76rem;
            font-weight: 700;
        }


        .app-dropdown
        .dropdown-item i {
            width: 28px;
            height: 28px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;

            color:
                var(--app-slate-500);

            background:
                var(--app-slate-100);
        }


        .app-dropdown
        .logout-item {
            color:
                var(--app-primary-dark);
        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE MENU BUTTON
        |--------------------------------------------------------------------------
        */

        .app-mobile-menu-button {
            width: 42px;
            height: 42px;

            display: none;
            align-items: center;
            justify-content: center;

            margin-left: auto;

            padding: 0;

            border:
                1px solid
                rgba(255, 255, 255, .10);

            border-radius: 12px;

            color: white;

            background:
                rgba(255, 255, 255, .08);

            font-size: 1.3rem;
        }


        /*
        |--------------------------------------------------------------------------
        | APP BODY
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | SIDEBAR DESKTOP
        |--------------------------------------------------------------------------
        */

        .app-sidebar {
            position: sticky;

            top: 94px;

            overflow: hidden;

            border:
                1px solid
                var(--app-slate-100);

            border-radius:
                var(--app-radius-xl);

            background:
                white;

            box-shadow:
                var(--app-shadow);
        }


        .sidebar-profile {
            position: relative;

            overflow: hidden;

            padding:
                20px 18px;

            border-bottom:
                1px solid
                var(--app-slate-100);

            background:
                linear-gradient(
                    135deg,
                    #fff 0%,
                    #fff7f7 100%
                );
        }


        .sidebar-profile-row {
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
                0 7px 16px
                rgba(239, 68, 68, .20);

            font-size: .78rem;
            font-weight: 900;
        }


        .sidebar-user {
            min-width: 0;
        }


        .sidebar-user strong {
            display: block;

            overflow: hidden;

            color:
                var(--app-slate-800);

            font-size: .78rem;

            text-overflow: ellipsis;
            white-space: nowrap;
        }


        .sidebar-role {
            display: inline-flex;
            align-items: center;

            gap: 5px;

            margin-top: 4px;

            color:
                var(--app-slate-400);

            font-size: .62rem;
            font-weight: 700;
        }


        .sidebar-role-dot {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background:
                var(--app-success);
        }


        .sidebar-navigation {
            padding:
                13px 11px 16px;
        }


        .sidebar-section {
            padding:
                11px 11px 6px;

            color:
                var(--app-slate-400);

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

            color:
                var(--app-slate-500);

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

            color:
                var(--app-slate-500);

            background:
                var(--app-slate-50);

            font-size: .90rem;
        }


        .sidebar-link:hover {
            color:
                var(--app-slate-800);

            background:
                var(--app-slate-50);

            transform:
                translateX(2px);
        }


        .sidebar-link.active {
            color:
                var(--app-primary-dark);

            background:
                linear-gradient(
                    90deg,
                    rgba(239, 68, 68, .11),
                    rgba(239, 68, 68, .035)
                );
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
        }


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
                0 7px 18px
                rgba(239, 68, 68, .16);
        }


        .sidebar-link.sidebar-emergency
        .sidebar-link-icon {
            color: white;

            background:
                rgba(255, 255, 255, .13);
        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE OFFCANVAS
        |--------------------------------------------------------------------------
        */

        .app-mobile-offcanvas {
            width:
                min(88vw, 360px) !important;

            border: 0 !important;

            background:
                #ffffff;
        }


        .app-mobile-offcanvas
        .offcanvas-header {
            padding:
                18px;

            border-bottom:
                1px solid
                var(--app-slate-100);
        }


        .mobile-menu-brand {
            display: flex;
            align-items: center;

            gap: 10px;
        }


        .mobile-menu-brand-icon {
            width: 38px;
            height: 38px;

            display: grid;
            place-items: center;

            border-radius: 12px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );
        }


        .mobile-menu-brand strong {
            display: block;

            color:
                var(--app-slate-900);

            font-size: .8rem;
        }


        .mobile-menu-brand span {
            display: block;

            margin-top: 2px;

            color:
                var(--app-slate-400);

            font-size: .62rem;
        }


        .mobile-profile {
            margin:
                14px;

            padding:
                15px;

            border:
                1px solid
                var(--app-slate-100);

            border-radius:
                16px;

            background:
                linear-gradient(
                    135deg,
                    #fff,
                    #fff7f7
                );
        }


        .mobile-profile-row {
            display: flex;
            align-items: center;

            gap: 11px;
        }


        .mobile-profile-avatar {
            width: 46px;
            height: 46px;

            display: grid;
            place-items: center;

            flex: 0 0 46px;

            border-radius: 14px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    var(--app-primary),
                    var(--app-primary-dark)
                );

            font-size: .8rem;
            font-weight: 900;
        }


        .mobile-profile strong {
            display: block;

            color:
                var(--app-slate-900);

            font-size: .8rem;
        }


        .mobile-profile span {
            display: block;

            margin-top: 3px;

            color:
                var(--app-slate-400);

            font-size: .64rem;
            font-weight: 650;
        }


        .mobile-navigation {
            padding:
                0 12px 16px;
        }


        .mobile-navigation
        .sidebar-link {
            min-height: 48px;

            margin-bottom: 4px;

            font-size: .79rem;
        }


        .mobile-account-actions {
            margin:
                0 12px 18px;

            padding-top:
                12px;

            border-top:
                1px solid
                var(--app-slate-100);
        }


        .mobile-logout {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 10px;

            padding:
                11px 10px;

            border: 0;
            border-radius: 11px;

            color:
                var(--app-primary-dark);

            background:
                var(--app-primary-soft);

            font-size: .78rem;
            font-weight: 800;

            text-align: left;
        }


        /*
        |--------------------------------------------------------------------------
        | FLASH
        |--------------------------------------------------------------------------
        */

        .app-flash {
            position: relative;

            display: flex;
            align-items: flex-start;

            gap: 11px;

            margin-bottom: 18px;

            padding:
                13px 45px 13px 14px;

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
            border:
                1px solid
                #d1fae5;

            color:
                #065f46;

            background:
                #ecfdf5;
        }


        .app-flash-success
        .app-flash-icon {
            color:
                #047857;

            background:
                #d1fae5;
        }


        .app-flash-danger {
            border:
                1px solid
                #ffe4e6;

            color:
                #991b1b;

            background:
                #fff1f2;
        }


        .app-flash-danger
        .app-flash-icon {
            color:
                var(--app-primary);

            background:
                #fee2e2;
        }


        .app-flash
        .btn-close {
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


        /*
        |--------------------------------------------------------------------------
        | GLOBAL COMPONENTS
        |--------------------------------------------------------------------------
        */

        .card-modern {
            overflow: hidden;

            border:
                1px solid
                var(--app-slate-100);

            border-radius:
                var(--app-radius-lg);

            background: white;

            box-shadow:
                var(--app-shadow-sm);
        }


        .card-modern
        .card-header {
            padding:
                17px 20px;

            border-bottom:
                1px solid
                var(--app-slate-100);

            background:
                var(--app-slate-50);

            font-weight: 800;
        }


        .card-modern
        .card-body {
            padding: 20px;
        }


        .btn-gradient-primary,
        .btn-gradient-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 7px;

            padding:
                10px 20px;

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
        }


        .btn-outline-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 7px;

            padding:
                9px 19px;

            border:
                1.5px solid
                var(--app-primary);

            border-radius:
                var(--app-radius-sm);

            color:
                var(--app-primary);

            background:
                transparent;

            font-size: .80rem;
            font-weight: 800;
        }


        .form-control-modern {
            padding:
                11px 14px;

            border:
                1.5px solid
                var(--app-slate-200);

            border-radius:
                var(--app-radius-sm);

            color:
                var(--app-slate-700);

            font-size: .82rem;
        }


        .form-label-modern {
            margin-bottom: 6px;

            color:
                var(--app-slate-600);

            font-size: .78rem;
            font-weight: 700;
        }


        .table-modern {
            width: 100%;
        }


        .table-modern
        thead th {
            padding:
                11px 14px;

            border: none;

            color:
                var(--app-slate-400);

            background:
                var(--app-slate-50);

            font-size: .66rem;
            font-weight: 800;

            text-transform: uppercase;

            letter-spacing: .05em;
        }


        .table-modern
        tbody td {
            padding:
                13px 14px;

            border-color:
                var(--app-slate-100);

            vertical-align: middle;

            font-size: .79rem;
        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .app-footer {
            margin-top: auto;

            border-top:
                1px solid
                var(--app-slate-200);

            background:
                white;
        }


        .app-footer-inner {
            max-width: 1540px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 15px;

            margin: 0 auto;
            padding:
                18px 28px;

            color:
                var(--app-slate-400);

            font-size: .67rem;
            font-weight: 600;
        }


        .app-footer strong {
            color:
                var(--app-slate-600);
        }


        .footer-heart {
            color:
                var(--app-primary);
        }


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


        /*
        |--------------------------------------------------------------------------
        | SCROLLBAR
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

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
            /*
             * Navigation mobile :
             * aucune sidebar dans le contenu.
             */

            .app-nav-desktop {
                display: none !important;
            }


            .app-mobile-menu-button {
                display: inline-flex;
            }


            .app-navbar
            .container-fluid {
                padding:
                    0 16px;
            }


            .app-grid {
                display: block;
            }


            .app-sidebar {
                display: none !important;
            }


            .app-main {
                padding:
                    18px 14px 30px;
            }


            .app-content {
                width: 100%;
            }
        }


        @media (max-width: 767.98px) {
            .app-brand-subtitle {
                display: none;
            }


            .app-brand-title {
                font-size: .82rem;
            }


            .app-footer-inner {
                flex-direction: column;

                padding: 16px;

                text-align: center;
            }
        }


        @media (max-width: 480px) {
            .app-main {
                padding:
                    14px 10px 26px;
            }


            .app-navbar
            .container-fluid {
                padding:
                    0 11px;
            }


            .app-brand-logo {
                width: 35px;
                height: 35px;
            }


            .app-brand-title {
                font-size: .75rem;
            }


            .app-mobile-menu-button {
                width: 38px;
                height: 38px;
            }
        }

    </style>


    @stack('styles')

</head>


<body>

@php

    $authUser =
        auth()->user();


    $isStudent =
        $authUser?->isEtudiant()
        ?? false;


    $isAmbulancier =
        $authUser?->isAmbulancier()
        ?? false;


    $isAdmin =
        $authUser?->isAdmin()
        ?? false;


    $displayName =
        $authUser?->name
        ?? 'Utilisateur';


    $nameParts =
        preg_split(
            '/\s+/',
            trim(
                $displayName
            )
        );


    $initials = '';


    if (
        !empty(
            $nameParts
        )
    ) {

        $initials .=
            mb_substr(
                $nameParts[0],
                0,
                1
            );


        if (
            count(
                $nameParts
            ) > 1
        ) {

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
            $initials
            ?: 'U'
        );


    $roleLabel =
        match (
            $authUser?->role
        ) {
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

<nav class="navbar app-navbar">

    <div class="container-fluid">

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


        @auth

            {{-- MOBILE UNIQUE MENU BUTTON --}}

            <button
                type="button"
                class="app-mobile-menu-button"
                data-bs-toggle="offcanvas"
                data-bs-target="#appMobileMenu"
                aria-controls="appMobileMenu"
                aria-label="Ouvrir le menu"
            >
                <i class="bi bi-list"></i>
            </button>


            {{-- DESKTOP RIGHT SIDE --}}

            <div class="app-nav-desktop">

                <button type="button" class="app-theme-toggle" data-theme-toggle aria-label="Activer le mode sombre" title="Changer le thème">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>

                <div class="app-date">

                    <i class="bi bi-calendar3"></i>

                    <span>
                        {{ now()->format('d/m/Y') }}
                    </span>

                    <span>·</span>

                    <span>
                        {{ now()->format('H:i') }}
                    </span>

                </div>


                <a
                    href="{{ route('notifications.index') }}"
                    class="app-notification-button"
                    aria-label="Notifications"
                    title="Notifications"
                >
                    <i class="bi bi-bell-fill"></i>

                    <span
                        id="notif-count"
                        class="
                            app-notification-badge
                            d-none
                        "
                    >
                        0
                    </span>
                </a>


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

                            <button
                                type="button"
                                class="
                                    dropdown-item
                                    logout-item
                                "
                                onclick="
                                    document
                                        .getElementById(
                                            'logout-form'
                                        )
                                        .submit();
                                "
                            >
                                <i class="bi bi-box-arrow-right"></i>

                                Déconnexion
                            </button>

                        </li>

                    </ul>

                </div>

            </div>

        @else

            <div class="app-nav-desktop">

                <button type="button" class="app-theme-toggle" data-theme-toggle aria-label="Activer le mode sombre" title="Changer le thème">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>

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

            </div>

        @endauth

    </div>

</nav>


{{-- =========================================================
     MOBILE OFFCANVAS
========================================================= --}}

@auth

    <div
        class="
            offcanvas
            offcanvas-end
            app-mobile-offcanvas
        "
        tabindex="-1"
        id="appMobileMenu"
        aria-labelledby="appMobileMenuLabel"
    >

        <div class="offcanvas-header">

            <div
                class="mobile-menu-brand"
                id="appMobileMenuLabel"
            >

                <div class="mobile-menu-brand-icon">
                    <i class="bi bi-hospital-fill"></i>
                </div>

                <div>

                    <strong>
                        Urgences Ambulances
                    </strong>

                    <span>
                        Menu principal
                    </span>

                </div>

            </div>


            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                aria-label="Fermer"
            ></button>

        </div>


        <div class="offcanvas-body p-0">

            <div class="mobile-profile">

                <div class="mobile-profile-row">

                    <div class="mobile-profile-avatar">
                        {{ $initials }}
                    </div>


                    <div>

                        <strong>
                            {{ $displayName }}
                        </strong>

                        <span>
                            {{ $roleLabel }}
                        </span>

                    </div>

                </div>

            </div>


            <nav class="mobile-navigation">

                <div class="sidebar-section">
                    Principal
                </div>


                <a
                    href="{{ route('dashboard') }}"
                    class="
                        sidebar-link
                        {{
                            request()->routeIs('dashboard')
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


                {{-- STUDENT --}}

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

                    <a href="{{ route('first-aid.index') }}" class="sidebar-link {{ request()->routeIs('first-aid.*') ? 'active' : '' }}">
                        <span class="sidebar-link-icon"><i class="bi bi-chat-heart-fill"></i></span>
                        Premiers secours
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


                {{-- AMBULANCIER --}}

                @if($isAmbulancier)

                    <div class="sidebar-section">
                        Intervention
                    </div>


                    <a
                        href="{{ route('interventions.index') }}"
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


                {{-- ADMIN --}}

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
                        href="{{ route('affectations-service.index') }}"
                        class="
                            sidebar-link
                            {{
                                request()->routeIs(
                                    'affectations-service.*'
                                )
                                    ? 'active'
                                    : ''
                            }}
                        "
                    >
                        <span class="sidebar-link-icon">
                            <i class="bi bi-calendar2-week-fill"></i>
                        </span>

                        Gardes & services
                    </a>


                    <a
                        href="{{ route('maintenances.index') }}"
                        class="
                            sidebar-link
                            {{
                                request()->routeIs(
                                    'maintenances.*'
                                )
                                    ? 'active'
                                    : ''
                            }}
                        "
                    >
                        <span class="sidebar-link-icon">
                            <i class="bi bi-tools"></i>
                        </span>

                        Maintenance
                    </a>


                    <a
                        href="{{ route('equipements.index') }}"
                        class="
                            sidebar-link
                            {{
                                request()->routeIs(
                                    'equipements.*'
                                )
                                    ? 'active'
                                    : ''
                            }}
                        "
                    >
                        <span class="sidebar-link-icon">
                            <i class="bi bi-box-seam-fill"></i>
                        </span>

                        Équipements
                    </a>


                    <div class="sidebar-section">
                        Analyse
                    </div>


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


                    <a
                        href="{{ route('audit.index') }}"
                        class="
                            sidebar-link
                            {{
                                request()->routeIs(
                                    'audit.*'
                                )
                                    ? 'active'
                                    : ''
                            }}
                        "
                    >
                        <span class="sidebar-link-icon">
                            <i class="bi bi-journal-text"></i>
                        </span>

                        Journal d'activité
                    </a>

                @endif


                <div class="sidebar-section">
                    Compte
                </div>

                <button type="button" class="sidebar-link border-0 w-100 text-start" data-theme-toggle aria-label="Changer le thème">
                    <span class="sidebar-link-icon"><i class="bi bi-moon-stars-fill" data-theme-icon></i></span>
                    Thème clair / sombre
                </button>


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

                    Notifications

                </a>


                <a
                    href="{{ route('profile') }}"
                    class="
                        sidebar-link
                        {{
                            request()->routeIs('profile')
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


            <div class="mobile-account-actions">

                <button
                    type="button"
                    class="mobile-logout"
                    onclick="
                        document
                            .getElementById(
                                'logout-form'
                            )
                            .submit();
                    "
                >
                    <span class="sidebar-link-icon">
                        <i class="bi bi-box-arrow-right"></i>
                    </span>

                    Déconnexion
                </button>

            </div>

        </div>

    </div>


    <form
        id="logout-form"
        action="{{ route('logout') }}"
        method="POST"
        class="d-none"
    >
        @csrf
    </form>

@endauth


{{-- =========================================================
     APP
========================================================= --}}

@auth

    <main class="app-main">

        <div class="app-container">

            <div class="app-grid">

                {{-- =================================================
                     DESKTOP SIDEBAR
                ================================================== --}}

                <aside class="app-sidebar">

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

                                    <span class="sidebar-role-dot"></span>

                                    {{ $roleLabel }}

                                </span>

                            </div>

                        </div>

                    </div>


                    <nav class="sidebar-navigation">

                        <div class="sidebar-section">
                            Principal
                        </div>


                        <a
                            href="{{ route('dashboard') }}"
                            class="
                                sidebar-link
                                {{
                                    request()->routeIs('dashboard')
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

                            <a href="{{ route('first-aid.index') }}" class="sidebar-link {{ request()->routeIs('first-aid.*') ? 'active' : '' }}">
                                <span class="sidebar-link-icon"><i class="bi bi-chat-heart-fill"></i></span>
                                Premiers secours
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
                                href="{{ route('affectations-service.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'affectations-service.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >
                                <span class="sidebar-link-icon">
                                    <i class="bi bi-calendar2-week-fill"></i>
                                </span>

                                Gardes & services
                            </a>


                            <a
                                href="{{ route('maintenances.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'maintenances.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >
                                <span class="sidebar-link-icon">
                                    <i class="bi bi-tools"></i>
                                </span>

                                Maintenance
                            </a>


                            <a
                                href="{{ route('equipements.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'equipements.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >
                                <span class="sidebar-link-icon">
                                    <i class="bi bi-box-seam-fill"></i>
                                </span>

                                Équipements
                            </a>


                            <div class="sidebar-section">
                                Analyse
                            </div>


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


                            <a
                                href="{{ route('audit.index') }}"
                                class="
                                    sidebar-link
                                    {{
                                        request()->routeIs(
                                            'audit.*'
                                        )
                                            ? 'active'
                                            : ''
                                    }}
                                "
                            >
                                <span class="sidebar-link-icon">
                                    <i class="bi bi-journal-text"></i>
                                </span>

                                Journal d'activité
                            </a>

                        @endif


                        <div class="sidebar-section">
                            Compte
                        </div>

                        <button type="button" class="sidebar-link border-0 w-100 text-start" data-theme-toggle aria-label="Changer le thème">
                            <span class="sidebar-link-icon"><i class="bi bi-moon-stars-fill" data-theme-icon></i></span>
                            Thème clair / sombre
                        </button>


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
                                class="
                                    badge
                                    rounded-pill
                                    bg-danger
                                    ms-auto
                                    d-none
                                "
                            >
                                0
                            </span>
                        </a>


                        <a
                            href="{{ route('profile') }}"
                            class="
                                sidebar-link
                                {{
                                    request()->routeIs('profile')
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


                    @if(
                        isset($errors)
                        &&
                        $errors->any()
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


                    @yield('content')

                </section>

            </div>

        </div>

    </main>

@else

    <main class="guest-main">

        <div class="guest-container">

            @if(session('success'))

                <div class="app-flash app-flash-success">

                    <span class="app-flash-icon">
                        <i class="bi bi-check-lg"></i>
                    </span>

                    <div>
                        {{ session('success') }}
                    </div>

                </div>

            @endif


            @if(session('error'))

                <div class="app-flash app-flash-danger">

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

@if ($needsCharts)
    <script
        src="https://cdn.jsdelivr.net/npm/chart.js"
    ></script>
@endif

@if ($needsLeaflet)
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    ></script>
@endif

@if ($needsRealtime)
    <script
        src="https://js.pusher.com/8.2.0/pusher.min.js"
    ></script>
@endif


@include('partials.notification')


<script>
    'use strict';

    function applyAppTheme(theme, persist = true) {
        const safeTheme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.dataset.theme = safeTheme;
        document.documentElement.dataset.bsTheme = safeTheme;
        if (persist) {
            try { localStorage.setItem('app-theme', safeTheme); } catch (error) {}
        }

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            const dark = safeTheme === 'dark';
            button.setAttribute('aria-label', dark ? 'Activer le mode clair' : 'Activer le mode sombre');
            button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        });
        document.querySelectorAll('[data-theme-icon]').forEach(function (icon) {
            icon.className = safeTheme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        });

        if (window.Chart) {
            const text = getComputedStyle(document.documentElement).getPropertyValue('--app-text-muted').trim();
            const border = getComputedStyle(document.documentElement).getPropertyValue('--app-border').trim();
            Chart.defaults.color = text;
            Chart.defaults.borderColor = border;
            Object.values(Chart.instances || {}).forEach(function (chart) { chart.update('none'); });
        }
        window.dispatchEvent(new CustomEvent('app:theme-changed', { detail: { theme: safeTheme } }));
    }

    document.addEventListener('DOMContentLoaded', function () {
        applyAppTheme(document.documentElement.dataset.theme, false);
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                applyAppTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
            });
        });

        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
        systemTheme.addEventListener?.('change', function (event) {
            try {
                if (localStorage.getItem('app-theme') === null) {
                    applyAppTheme(event.matches ? 'dark' : 'light', false);
                }
            } catch (error) {}
        });
    });

   window.Laravel = {
        csrfToken:
            {{ \Illuminate\Support\Js::from(
                csrf_token()
            ) }},

        user:
            {{ \Illuminate\Support\Js::from(
                auth()->check()
                    ? [
                        'id' =>
                            (int) auth()->id(),

                        'role' =>
                            auth()->user()->role,
                    ]
                    : null
            ) }},

        baseUrl:
            {{ \Illuminate\Support\Js::from(
                config('app.url')
            ) }}
    };


    /*
    |--------------------------------------------------------------------------
    | FERMER LE MENU MOBILE APRÈS NAVIGATION
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const offcanvasElement =
                document.getElementById(
                    'appMobileMenu'
                );


            if (!offcanvasElement) {
                return;
            }


            offcanvasElement
                .querySelectorAll(
                    'a[href]'
                )
                .forEach(
                    function (link) {

                        link.addEventListener(
                            'click',
                            function () {

                                const instance =
                                    bootstrap
                                        .Offcanvas
                                        .getInstance(
                                            offcanvasElement
                                        );


                                instance
                                    ?.hide();

                            }
                        );

                    }
                );

        }
    );

</script>


@stack('scripts')

</body>

</html>
