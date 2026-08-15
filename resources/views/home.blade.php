{{-- resources/views/home.blade.php --}}

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="
            Plateforme de gestion des urgences
            universitaires de l'Université de Bambey.
        "
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >


    <title>
        Urgences UADB — Plateforme de secours universitaire
    </title>


    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    {{-- Inter --}}
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >


    <style>

        /*
        |--------------------------------------------------------------------------
        | DESIGN SYSTEM
        |--------------------------------------------------------------------------
        */

        :root {
            --home-red: #dc2626;
            --home-red-dark: #991b1b;
            --home-red-soft: #fef2f2;

            --home-green: #059669;
            --home-green-light: #10b981;
            --home-green-soft: #ecfdf5;

            --home-blue: #2563eb;
            --home-blue-soft: #eff6ff;

            --home-purple: #7c3aed;
            --home-purple-soft: #f5f3ff;

            --home-orange: #d97706;
            --home-orange-soft: #fffbeb;

            --home-cyan: #0891b2;

            --home-slate-950: #020617;
            --home-slate-900: #0f172a;
            --home-slate-850: #172033;
            --home-slate-800: #1e293b;
            --home-slate-700: #334155;
            --home-slate-600: #475569;
            --home-slate-500: #64748b;
            --home-slate-400: #94a3b8;
            --home-slate-300: #cbd5e1;
            --home-slate-200: #e2e8f0;
            --home-slate-100: #f1f5f9;
            --home-slate-50: #f8fafc;

            --home-white: #ffffff;

            --home-radius-xl: 32px;
            --home-radius-lg: 22px;
            --home-radius-md: 15px;

            --home-shadow:
                0 18px 55px
                rgba(15, 23, 42, .08);

            --home-shadow-lg:
                0 35px 90px
                rgba(2, 6, 23, .24);

            --home-transition:
                all .28s
                cubic-bezier(.4, 0, .2, 1);
        }


        * {
            box-sizing: border-box;
        }


        html {
            scroll-behavior: smooth;
        }


        body {
            margin: 0;

            overflow-x: hidden;

            color:
                var(--home-slate-800);

            background:
                var(--home-slate-50);

            font-family:
                'Inter',
                sans-serif;
        }


        a {
            text-decoration: none;
        }


        /*
        |--------------------------------------------------------------------------
        | GLOBAL ANIMATIONS
        |--------------------------------------------------------------------------
        */

        @keyframes homeFloat {
            0%,
            100% {
                transform:
                    translateY(0);
            }

            50% {
                transform:
                    translateY(-10px);
            }
        }


        @keyframes homePulse {
            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .38;
                transform: scale(.75);
            }
        }


        @keyframes homeRadar {
            from {
                opacity: .85;

                transform:
                    scale(.25);
            }

            to {
                opacity: 0;

                transform:
                    scale(1);
            }
        }


        @keyframes homeGlow {
            0%,
            100% {
                opacity: .35;
            }

            50% {
                opacity: .7;
            }
        }


        @keyframes homeDrive {
            0% {
                transform:
                    translateX(-8px);
            }

            50% {
                transform:
                    translateX(8px);
            }

            100% {
                transform:
                    translateX(-8px);
            }
        }


        .reveal {
            opacity: 0;

            transform:
                translateY(24px);

            transition:
                opacity .7s ease,
                transform .7s ease;
        }


        .reveal.visible {
            opacity: 1;

            transform:
                translateY(0);
        }


        /*
        |--------------------------------------------------------------------------
        | NAVBAR
        |--------------------------------------------------------------------------
        */

        .public-nav {
            position: fixed;

            top: 0;
            left: 0;
            right: 0;

            z-index: 1050;

            padding:
                13px 0;

            border-bottom:
                1px solid
                rgba(255, 255, 255, .08);

            background:
                rgba(2, 6, 23, .72);

            backdrop-filter:
                blur(18px);

            -webkit-backdrop-filter:
                blur(18px);

            transition:
                var(--home-transition);
        }


        .public-nav.scrolled {
            padding:
                9px 0;

            background:
                rgba(2, 6, 23, .94);

            box-shadow:
                0 15px 45px
                rgba(2, 6, 23, .18);
        }


        .brand-v2 {
            display:
                inline-flex;

            align-items:
                center;

            gap:
                11px;

            color: white;

            font-weight: 900;

            letter-spacing:
                -.03em;
        }


        .brand-v2:hover {
            color: white;
        }


        .brand-icon-v2 {
            position: relative;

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
                0 10px 28px
                rgba(220, 38, 38, .30);
        }


        .brand-icon-v2::after {
            content: '';

            position: absolute;

            inset: -4px;

            border:
                1px solid
                rgba(239, 68, 68, .22);

            border-radius:
                16px;
        }


        .brand-copy-v2 strong {
            display: block;

            font-size: .95rem;

            line-height: 1;
        }


        .brand-copy-v2 span {
            display: block;

            margin-top: 4px;

            color:
                rgba(255, 255, 255, .43);

            font-size: .49rem;

            font-weight: 700;

            letter-spacing: .05em;

            text-transform: uppercase;
        }


        .public-nav-link {
            display: inline-flex;

            align-items: center;

            min-height: 38px;

            padding:
                8px 11px !important;

            border-radius: 10px;

            color:
                rgba(255, 255, 255, .66)
                !important;

            font-size: .68rem;

            font-weight: 750;

            transition:
                var(--home-transition);
        }


        .public-nav-link:hover {
            color:
                white !important;

            background:
                rgba(255, 255, 255, .07);
        }


        .nav-login {
            border:
                1px solid
                rgba(255, 255, 255, .14);
        }


        .nav-register {
            padding:
                9px 15px !important;

            color:
                white !important;

            background:
                linear-gradient(
                    135deg,
                    #ef4444,
                    #b91c1c
                );

            box-shadow:
                0 9px 25px
                rgba(220, 38, 38, .19);
        }


        .nav-register:hover {
            transform:
                translateY(-2px);

            background:
                linear-gradient(
                    135deg,
                    #f05252,
                    #991b1b
                );
        }


        .public-toggler {
            width: 40px;
            height: 40px;

            display: grid;

            place-items: center;

            padding: 0;

            border:
                1px solid
                rgba(255, 255, 255, .13);

            border-radius: 11px;

            color: white;

            background:
                rgba(255, 255, 255, .06);
        }


        /*
        |--------------------------------------------------------------------------
        | HERO
        |--------------------------------------------------------------------------
        */

        .hero-v2 {
            position: relative;

            overflow: hidden;

            min-height: 760px;

            display: flex;

            align-items: center;

            padding:
                130px 0 100px;

            color: white;

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(220, 38, 38, .19),
                    transparent 27%
                ),
                radial-gradient(
                    circle at 88% 15%,
                    rgba(37, 99, 235, .15),
                    transparent 24%
                ),
                linear-gradient(
                    135deg,
                    #020617 0%,
                    #0f172a 48%,
                    #1e293b 100%
                );
        }


        .hero-v2::before {
            content: '';

            position: absolute;

            width: 640px;
            height: 640px;

            top: -390px;
            right: -200px;

            border-radius: 50%;

            border:
                1px solid
                rgba(255, 255, 255, .05);
        }


        .hero-v2::after {
            content: '';

            position: absolute;

            width: 410px;
            height: 410px;

            bottom: -300px;
            left: 25%;

            border-radius: 50%;

            background:
                rgba(220, 38, 38, .08);
        }


        .hero-grid {
            position: relative;

            z-index: 3;

            display: grid;

            grid-template-columns:
                minmax(0, 1.02fr)
                minmax(420px, .98fr);

            gap: 70px;

            align-items: center;
        }


        .hero-eyebrow {
            display: inline-flex;

            align-items: center;

            gap: 8px;

            margin-bottom: 18px;

            padding:
                7px 12px;

            border:
                1px solid
                rgba(255, 255, 255, .12);

            border-radius: 999px;

            color:
                rgba(255, 255, 255, .72);

            background:
                rgba(255, 255, 255, .06);

            font-size: .61rem;

            font-weight: 850;

            text-transform: uppercase;

            letter-spacing: .065em;
        }


        .hero-eyebrow-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: #4ade80;

            animation:
                homePulse
                1.4s infinite;
        }


        .hero-title-v2 {
            max-width: 690px;

            margin: 0;

            color: white;

            font-size:
                clamp(
                    2.55rem,
                    5.7vw,
                    5.1rem
                );

            font-weight: 950;

            letter-spacing:
                -.065em;

            line-height: 1.01;
        }


        .hero-title-v2 span {
            color:
                #f87171;
        }


        .hero-description-v2 {
            max-width: 610px;

            margin:
                23px 0 0;

            color:
                rgba(255, 255, 255, .60);

            font-size:
                clamp(
                    .87rem,
                    1.3vw,
                    1rem
                );

            line-height: 1.78;
        }


        .hero-actions-v2 {
            display: flex;

            align-items: center;

            gap: 10px;

            flex-wrap: wrap;

            margin-top: 30px;
        }


        .hero-button-primary,
        .hero-button-secondary {
            min-height: 49px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            padding:
                12px 19px;

            border-radius: 13px;

            font-size: .69rem;

            font-weight: 900;

            transition:
                var(--home-transition);
        }


        .hero-button-primary {
            color: white;

            background:
                linear-gradient(
                    135deg,
                    #ef4444,
                    #b91c1c
                );

            box-shadow:
                0 14px 38px
                rgba(220, 38, 38, .28);
        }


        .hero-button-primary:hover {
            color: white;

            transform:
                translateY(-3px);

            box-shadow:
                0 20px 48px
                rgba(220, 38, 38, .37);
        }


        .hero-button-secondary {
            color:
                rgba(255, 255, 255, .78);

            border:
                1px solid
                rgba(255, 255, 255, .14);

            background:
                rgba(255, 255, 255, .055);
        }


        .hero-button-secondary:hover {
            color: white;

            transform:
                translateY(-3px);

            background:
                rgba(255, 255, 255, .1);
        }


        .hero-trust-row {
            display: flex;

            align-items: center;

            gap: 19px;

            flex-wrap: wrap;

            margin-top: 35px;
        }


        .hero-trust-item {
            display: flex;

            align-items: center;

            gap: 7px;

            color:
                rgba(255, 255, 255, .42);

            font-size: .57rem;

            font-weight: 700;
        }


        .hero-trust-item i {
            color:
                #4ade80;

            font-size: .78rem;
        }


        /*
        |--------------------------------------------------------------------------
        | COMMAND CENTER PREVIEW
        |--------------------------------------------------------------------------
        */

        .command-preview {
            position: relative;

            animation:
                homeFloat
                5s ease-in-out infinite;
        }


        .command-glow {
            position: absolute;

            inset:
                10% 3% -4%;

            border-radius: 50%;

            background:
                rgba(220, 38, 38, .22);

            filter:
                blur(80px);

            animation:
                homeGlow
                3s infinite;
        }


        .command-card {
            position: relative;

            overflow: hidden;

            padding: 18px;

            border:
                1px solid
                rgba(255, 255, 255, .11);

            border-radius: 27px;

            background:
                linear-gradient(
                    145deg,
                    rgba(255, 255, 255, .10),
                    rgba(255, 255, 255, .035)
                );

            backdrop-filter:
                blur(22px);

            -webkit-backdrop-filter:
                blur(22px);

            box-shadow:
                var(--home-shadow-lg);
        }


        .command-top {
            display: flex;

            align-items: center;
            justify-content: space-between;

            gap: 10px;

            margin-bottom: 14px;
        }


        .command-title {
            display: flex;

            align-items: center;

            gap: 9px;

            color: white;

            font-size: .7rem;

            font-weight: 900;
        }


        .command-title-icon {
            width: 32px;
            height: 32px;

            display: grid;

            place-items: center;

            border-radius: 10px;

            color: #f87171;

            background:
                rgba(220, 38, 38, .14);
        }


        .live-operation-badge {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding:
                5px 9px;

            border:
                1px solid
                rgba(74, 222, 128, .17);

            border-radius: 999px;

            color: #86efac;

            background:
                rgba(34, 197, 94, .08);

            font-size: .48rem;

            font-weight: 850;
        }


        .live-operation-badge span {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: #4ade80;

            animation:
                homePulse
                1.3s infinite;
        }


        .command-map {
            position: relative;

            overflow: hidden;

            min-height: 235px;

            border:
                1px solid
                rgba(255, 255, 255, .07);

            border-radius: 19px;

            background:
                linear-gradient(
                    rgba(15, 23, 42, .72),
                    rgba(15, 23, 42, .84)
                ),
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 28px,
                    rgba(148, 163, 184, .08) 29px
                ),
                repeating-linear-gradient(
                    90deg,
                    transparent,
                    transparent 28px,
                    rgba(148, 163, 184, .08) 29px
                );
        }


        .map-road {
            position: absolute;

            width: 160%;

            height: 5px;

            left: -28%;

            top: 52%;

            border-radius: 999px;

            background:
                rgba(148, 163, 184, .12);

            transform:
                rotate(-18deg);
        }


        .map-road.second {
            top: 28%;

            transform:
                rotate(25deg);
        }


        .map-road.third {
            top: 75%;

            transform:
                rotate(10deg);
        }


        .radar-point {
            position: absolute;

            width: 52px;
            height: 52px;
        }


        .radar-point::before,
        .radar-point::after {
            content: '';

            position: absolute;

            inset: 0;

            border:
                1px solid
                rgba(239, 68, 68, .4);

            border-radius: 50%;

            animation:
                homeRadar
                2s infinite;
        }


        .radar-point::after {
            animation-delay: 1s;
        }


        .radar-center {
            position: absolute;

            inset: 14px;

            z-index: 3;

            display: grid;

            place-items: center;

            border-radius: 50%;

            color: white;

            background:
                #dc2626;

            box-shadow:
                0 7px 20px
                rgba(220, 38, 38, .30);
        }


        .radar-one {
            left: 18%;
            top: 24%;
        }


        .radar-two {
            right: 20%;
            top: 38%;
        }


        .ambulance-route {
            position: absolute;

            left: 48%;
            bottom: 25%;

            width: 38px;
            height: 38px;

            display: grid;

            place-items: center;

            border:
                2px solid
                rgba(255, 255, 255, .21);

            border-radius: 11px;

            color: white;

            background:
                #059669;

            box-shadow:
                0 9px 25px
                rgba(5, 150, 105, .28);

            animation:
                homeDrive
                2.8s ease-in-out infinite;
        }


        .command-map-info {
            position: absolute;

            left: 14px;
            right: 14px;
            bottom: 14px;

            display: flex;

            align-items: center;
            justify-content: space-between;

            gap: 10px;

            padding:
                10px 11px;

            border:
                1px solid
                rgba(255, 255, 255, .08);

            border-radius: 12px;

            background:
                rgba(2, 6, 23, .72);

            backdrop-filter:
                blur(8px);
        }


        .command-map-info strong {
            display: block;

            color: white;

            font-size: .58rem;
        }


        .command-map-info span {
            display: block;

            margin-top: 3px;

            color:
                rgba(255, 255, 255, .43);

            font-size: .47rem;
        }


        .command-map-value {
            color: #4ade80;

            font-size: 1.2rem;

            font-weight: 950;
        }


        .command-stats {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 8px;

            margin-top: 9px;
        }


        .command-stat {
            padding: 11px;

            border:
                1px solid
                rgba(255, 255, 255, .075);

            border-radius: 13px;

            background:
                rgba(255, 255, 255, .045);
        }


        .command-stat strong {
            display: block;

            color: white;

            font-size: 1.15rem;

            font-weight: 950;
        }


        .command-stat span {
            display: block;

            margin-top: 3px;

            color:
                rgba(255, 255, 255, .40);

            font-size: .45rem;
        }


        /*
        |--------------------------------------------------------------------------
        | PUBLIC OPERATIONAL STATS
        |--------------------------------------------------------------------------
        */

        .public-stats-section {
            position: relative;

            z-index: 6;

            margin-top: -55px;

            padding-bottom: 75px;
        }


        .public-stats-panel {
            padding:
                16px;

            border:
                1px solid
                rgba(226, 232, 240, .9);

            border-radius: 25px;

            background:
                rgba(255, 255, 255, .95);

            box-shadow:
                0 25px 70px
                rgba(15, 23, 42, .11);

            backdrop-filter:
                blur(18px);
        }


        .public-stats-grid {
            display: grid;

            grid-template-columns:
                repeat(6, 1fr);

            gap: 8px;
        }


        .public-stat-card {
            position: relative;

            min-width: 0;

            padding: 15px;

            border-radius: 16px;

            transition:
                var(--home-transition);
        }


        .public-stat-card:hover {
            background:
                var(--home-slate-50);

            transform:
                translateY(-3px);
        }


        .public-stat-icon {
            width: 34px;
            height: 34px;

            display: grid;

            place-items: center;

            margin-bottom: 10px;

            border-radius: 10px;
        }


        .public-stat-icon.red {
            color:
                var(--home-red);

            background:
                var(--home-red-soft);
        }


        .public-stat-icon.green {
            color:
                var(--home-green);

            background:
                var(--home-green-soft);
        }


        .public-stat-icon.blue {
            color:
                var(--home-blue);

            background:
                var(--home-blue-soft);
        }


        .public-stat-icon.purple {
            color:
                var(--home-purple);

            background:
                var(--home-purple-soft);
        }


        .public-stat-icon.orange {
            color:
                var(--home-orange);

            background:
                var(--home-orange-soft);
        }


        .public-stat-number {
            color:
                var(--home-slate-950);

            font-size: 1.55rem;

            font-weight: 950;

            line-height: 1;

            letter-spacing: -.04em;
        }


        .public-stat-label {
            margin-top: 7px;

            color:
                var(--home-slate-600);

            font-size: .58rem;

            font-weight: 850;

            line-height: 1.4;
        }


        .public-stat-caption {
            margin-top: 4px;

            color:
                var(--home-slate-400);

            font-size: .46rem;
        }


        /*
        |--------------------------------------------------------------------------
        | SECTION GLOBAL
        |--------------------------------------------------------------------------
        */

        .home-section {
            padding:
                90px 0;
        }


        .home-section.white {
            background: white;
        }


        .home-section.soft {
            background:
                var(--home-slate-50);
        }


        .section-eyebrow-v2 {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            margin-bottom: 11px;

            color:
                var(--home-red);

            font-size: .59rem;

            font-weight: 900;

            text-transform: uppercase;

            letter-spacing: .08em;
        }


        .section-eyebrow-v2::before {
            content: '';

            width: 22px;
            height: 2px;

            border-radius: 999px;

            background:
                var(--home-red);
        }


        .section-heading-v2 {
            max-width: 700px;

            margin:
                0 auto;

            color:
                var(--home-slate-950);

            font-size:
                clamp(
                    1.75rem,
                    4vw,
                    3rem
                );

            font-weight: 950;

            letter-spacing:
                -.05em;

            line-height: 1.1;
        }


        .section-heading-v2.left {
            margin: 0;
        }


        .section-heading-v2 span {
            color:
                var(--home-red);
        }


        .section-description-v2 {
            max-width: 650px;

            margin:
                15px auto 0;

            color:
                var(--home-slate-500);

            font-size: .78rem;

            line-height: 1.7;
        }


        .section-description-v2.left {
            margin:
                15px 0 0;
        }


        /*
        |--------------------------------------------------------------------------
        | FEATURES
        |--------------------------------------------------------------------------
        */

        .features-grid-v2 {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 14px;

            margin-top: 45px;
        }


        .feature-v2 {
            position: relative;

            overflow: hidden;

            min-height: 235px;

            padding: 25px;

            border:
                1px solid
                var(--home-slate-200);

            border-radius:
                22px;

            background: white;

            box-shadow:
                0 7px 25px
                rgba(15, 23, 42, .04);

            transition:
                var(--home-transition);
        }


        .feature-v2::after {
            content: '';

            position: absolute;

            width: 110px;
            height: 110px;

            right: -60px;
            bottom: -60px;

            border-radius: 50%;

            background:
                var(--feature-soft);
        }


        .feature-v2:hover {
            transform:
                translateY(-7px);

            border-color:
                rgba(220, 38, 38, .18);

            box-shadow:
                var(--home-shadow);
        }


        .feature-icon-v2 {
            position: relative;

            z-index: 2;

            width: 48px;
            height: 48px;

            display: grid;

            place-items: center;

            margin-bottom: 22px;

            border-radius: 14px;

            color:
                var(--feature-color);

            background:
                var(--feature-soft);

            font-size: 1.15rem;

            transition:
                var(--home-transition);
        }


        .feature-v2:hover
        .feature-icon-v2 {
            color: white;

            background:
                var(--feature-color);

            transform:
                rotate(-5deg)
                scale(1.06);
        }


        .feature-v2 h3 {
            position: relative;

            z-index: 2;

            margin:
                0 0 9px;

            color:
                var(--home-slate-900);

            font-size: .85rem;

            font-weight: 900;
        }


        .feature-v2 p {
            position: relative;

            z-index: 2;

            margin: 0;

            color:
                var(--home-slate-500);

            font-size: .65rem;

            line-height: 1.7;
        }


        /*
        |--------------------------------------------------------------------------
        | OPERATIONAL ANALYTICS
        |--------------------------------------------------------------------------
        */

        .analytics-section {
            overflow: hidden;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #020617,
                    #0f172a
                );
        }


        .analytics-heading {
            display: grid;

            grid-template-columns:
                minmax(0, 1fr)
                minmax(300px, .6fr);

            gap: 30px;

            align-items: end;

            margin-bottom: 36px;
        }


        .analytics-section
        .section-heading-v2 {
            color: white;
        }


        .analytics-section
        .section-description-v2 {
            color:
                rgba(255, 255, 255, .48);
        }


        .privacy-note {
            display: flex;

            align-items: flex-start;

            gap: 9px;

            padding: 14px;

            border:
                1px solid
                rgba(255, 255, 255, .08);

            border-radius: 14px;

            color:
                rgba(255, 255, 255, .48);

            background:
                rgba(255, 255, 255, .04);

            font-size: .56rem;

            line-height: 1.6;
        }


        .privacy-note i {
            color:
                #4ade80;

            margin-top: 1px;
        }


        .analytics-grid {
            display: grid;

            grid-template-columns:
                1.4fr .8fr;

            gap: 15px;
        }


        .analytics-card {
            overflow: hidden;

            border:
                1px solid
                rgba(255, 255, 255, .08);

            border-radius: 21px;

            background:
                rgba(255, 255, 255, .045);
        }


        .analytics-card-header {
            display: flex;

            align-items: center;
            justify-content: space-between;

            gap: 10px;

            padding:
                15px 17px;

            border-bottom:
                1px solid
                rgba(255, 255, 255, .07);
        }


        .analytics-card-title {
            color: white;

            font-size: .66rem;

            font-weight: 900;
        }


        .analytics-card-subtitle {
            margin-top: 3px;

            color:
                rgba(255, 255, 255, .36);

            font-size: .47rem;
        }


        .analytics-card-body {
            padding: 17px;
        }


        .chart-wrapper-v2 {
            position: relative;

            height: 300px;
        }


        .fleet-overview {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 9px;

            margin-top: 12px;
        }


        .fleet-metric {
            padding: 12px;

            border:
                1px solid
                rgba(255, 255, 255, .07);

            border-radius: 13px;

            background:
                rgba(255, 255, 255, .035);
        }


        .fleet-metric strong {
            display: block;

            color: white;

            font-size: 1rem;

            font-weight: 950;
        }


        .fleet-metric span {
            display: block;

            margin-top: 3px;

            color:
                rgba(255, 255, 255, .36);

            font-size: .45rem;
        }


        /*
        |--------------------------------------------------------------------------
        | WORKFLOW
        |--------------------------------------------------------------------------
        */

        .workflow-grid {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 13px;

            margin-top: 47px;
        }


        .workflow-step {
            position: relative;

            min-height: 210px;

            padding: 22px;

            border:
                1px solid
                var(--home-slate-200);

            border-radius: 20px;

            background: white;

            transition:
                var(--home-transition);
        }


        .workflow-step:hover {
            transform:
                translateY(-6px);

            box-shadow:
                var(--home-shadow);
        }


        .workflow-number {
            display: inline-flex;

            align-items: center;
            justify-content: center;

            width: 30px;
            height: 30px;

            margin-bottom: 20px;

            border-radius: 9px;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #ef4444,
                    #991b1b
                );

            font-size: .6rem;

            font-weight: 950;
        }


        .workflow-step h3 {
            margin:
                0 0 8px;

            color:
                var(--home-slate-900);

            font-size: .77rem;

            font-weight: 900;
        }


        .workflow-step p {
            margin: 0;

            color:
                var(--home-slate-500);

            font-size: .61rem;

            line-height: 1.7;
        }


        .workflow-icon {
            position: absolute;

            right: 19px;
            top: 20px;

            color:
                var(--home-red);

            font-size: 1.1rem;

            opacity: .22;
        }


        /*
        |--------------------------------------------------------------------------
        | TRUST / SYSTEM
        |--------------------------------------------------------------------------
        */

        .trust-grid {
            display: grid;

            grid-template-columns:
                .85fr 1.15fr;

            gap: 50px;

            align-items: center;
        }


        .trust-visual {
            position: relative;

            min-height: 440px;
        }


        .trust-circle-main {
            position: absolute;

            left: 50%;
            top: 50%;

            width: 290px;
            height: 290px;

            transform:
                translate(-50%, -50%);

            display: grid;

            place-items: center;

            border:
                1px solid
                var(--home-slate-200);

            border-radius: 50%;

            background: white;

            box-shadow:
                var(--home-shadow);
        }


        .trust-circle-inner {
            width: 160px;
            height: 160px;

            display: grid;

            place-items: center;

            border-radius: 50%;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e293b
                );

            box-shadow:
                0 22px 55px
                rgba(15, 23, 42, .20);
        }


        .trust-circle-inner i {
            font-size: 3.3rem;
        }


        .floating-trust-card {
            position: absolute;

            width: 155px;

            padding: 13px;

            border:
                1px solid
                var(--home-slate-200);

            border-radius: 14px;

            background: white;

            box-shadow:
                var(--home-shadow);

            animation:
                homeFloat
                4s ease-in-out infinite;
        }


        .floating-trust-card.one {
            top: 20px;
            right: 10px;
        }


        .floating-trust-card.two {
            left: 0;
            bottom: 30px;

            animation-delay: 1s;
        }


        .floating-trust-card.three {
            right: -5px;
            bottom: 45px;

            animation-delay: 2s;
        }


        .floating-trust-card i {
            color:
                var(--home-red);
        }


        .floating-trust-card strong {
            display: block;

            margin-top: 7px;

            color:
                var(--home-slate-900);

            font-size: .58rem;
        }


        .floating-trust-card span {
            display: block;

            margin-top: 3px;

            color:
                var(--home-slate-400);

            font-size: .46rem;

            line-height: 1.5;
        }


        .trust-list {
            display: flex;

            flex-direction: column;

            gap: 13px;

            margin-top: 28px;
        }


        .trust-list-item {
            display: flex;

            align-items: flex-start;

            gap: 12px;
        }


        .trust-list-icon {
            width: 35px;
            height: 35px;

            display: grid;

            place-items: center;

            flex: 0 0 35px;

            border-radius: 10px;

            color:
                var(--home-green);

            background:
                var(--home-green-soft);
        }


        .trust-list-item strong {
            display: block;

            color:
                var(--home-slate-900);

            font-size: .67rem;
        }


        .trust-list-item span {
            display: block;

            margin-top: 3px;

            color:
                var(--home-slate-500);

            font-size: .57rem;

            line-height: 1.55;
        }


        /*
        |--------------------------------------------------------------------------
        | CTA
        |--------------------------------------------------------------------------
        */

        .cta-v2 {
            padding:
                30px 0 90px;

            background: white;
        }


        .cta-panel {
            position: relative;

            overflow: hidden;

            display: grid;

            grid-template-columns:
                1fr auto;

            gap: 30px;

            align-items: center;

            padding:
                clamp(
                    28px,
                    5vw,
                    52px
                );

            border-radius: 29px;

            color: white;

            background:
                radial-gradient(
                    circle at 90% 20%,
                    rgba(239, 68, 68, .22),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #020617,
                    #1e293b
                );

            box-shadow:
                var(--home-shadow-lg);
        }


        .cta-panel::before {
            content: '';

            position: absolute;

            width: 350px;
            height: 350px;

            right: -190px;
            bottom: -210px;

            border-radius: 50%;

            background:
                rgba(220, 38, 38, .17);
        }


        .cta-content {
            position: relative;

            z-index: 2;
        }


        .cta-content h2 {
            max-width: 700px;

            margin: 0;

            font-size:
                clamp(
                    1.7rem,
                    4vw,
                    3.1rem
                );

            font-weight: 950;

            letter-spacing:
                -.05em;
        }


        .cta-content h2 span {
            color: #f87171;
        }


        .cta-content p {
            max-width: 610px;

            margin:
                13px 0 0;

            color:
                rgba(255, 255, 255, .54);

            font-size: .7rem;

            line-height: 1.7;
        }


        .cta-buttons {
            position: relative;

            z-index: 2;

            display: flex;

            gap: 9px;

            flex-wrap: wrap;
        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .public-footer {
            padding:
                54px 0 25px;

            color:
                rgba(255, 255, 255, .46);

            background:
                #020617;
        }


        .footer-grid {
            display: grid;

            grid-template-columns:
                1.5fr 1fr 1fr;

            gap: 50px;

            padding-bottom: 35px;
        }


        .footer-brand-text {
            max-width: 390px;

            margin-top: 15px;

            color:
                rgba(255, 255, 255, .40);

            font-size: .57rem;

            line-height: 1.7;
        }


        .footer-title {
            margin-bottom: 14px;

            color: white;

            font-size: .62rem;

            font-weight: 900;
        }


        .footer-links {
            display: flex;

            flex-direction: column;

            gap: 8px;
        }


        .footer-links a,
        .footer-links span {
            color:
                rgba(255, 255, 255, .40);

            font-size: .54rem;

            transition:
                var(--home-transition);
        }


        .footer-links a:hover {
            color: white;
        }


        .footer-bottom {
            display: flex;

            align-items: center;
            justify-content: space-between;

            gap: 15px;

            flex-wrap: wrap;

            padding-top: 21px;

            border-top:
                1px solid
                rgba(255, 255, 255, .07);

            font-size: .48rem;
        }


        .footer-status {
            display: inline-flex;

            align-items: center;

            gap: 6px;
        }


        .footer-status span {
            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: #4ade80;

            animation:
                homePulse
                1.4s infinite;
        }


        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 1200px) {

            .public-stats-grid {
                grid-template-columns:
                    repeat(3, 1fr);
            }


            .features-grid-v2 {
                grid-template-columns:
                    repeat(2, 1fr);
            }


            .workflow-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 991.98px) {

            .public-nav
            .navbar-collapse {
                margin-top: 10px;

                padding: 13px;

                border:
                    1px solid
                    rgba(255, 255, 255, .08);

                border-radius: 15px;

                background:
                    rgba(2, 6, 23, .97);
            }


            .hero-grid {
                grid-template-columns: 1fr;

                gap: 50px;
            }


            .hero-copy {
                text-align: center;
            }


            .hero-description-v2 {
                margin-left: auto;
                margin-right: auto;
            }


            .hero-actions-v2,
            .hero-trust-row {
                justify-content: center;
            }


            .command-preview {
                max-width: 650px;

                margin: auto;
            }


            .analytics-heading {
                grid-template-columns: 1fr;
            }


            .analytics-grid {
                grid-template-columns: 1fr;
            }


            .trust-grid {
                grid-template-columns: 1fr;

                gap: 30px;
            }


            .trust-visual {
                max-width: 600px;

                width: 100%;

                margin: auto;
            }


            .cta-panel {
                grid-template-columns: 1fr;
            }

        }


        @media (max-width: 767px) {

            .hero-v2 {
                min-height: auto;

                padding:
                    115px 0 100px;
            }


            .public-stats-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }


            .features-grid-v2,
            .workflow-grid {
                grid-template-columns: 1fr;
            }


            .footer-grid {
                grid-template-columns: 1fr;

                gap: 28px;
            }


            .analytics-card-header {
                align-items: flex-start;
            }


            .trust-visual {
                min-height: 370px;
            }


            .trust-circle-main {
                width: 230px;
                height: 230px;
            }


            .trust-circle-inner {
                width: 125px;
                height: 125px;
            }


            .floating-trust-card {
                width: 135px;
            }

        }


        @media (max-width: 520px) {

            .brand-copy-v2 span {
                display: none;
            }


            .hero-title-v2 {
                font-size: 2.55rem;
            }


            .hero-actions-v2 {
                flex-direction: column;

                align-items: stretch;
            }


            .hero-button-primary,
            .hero-button-secondary {
                width: 100%;
            }


            .command-stats {
                grid-template-columns: 1fr;
            }


            .public-stats-panel {
                padding: 9px;
            }


            .public-stat-card {
                padding: 12px;
            }


            .public-stat-number {
                font-size: 1.3rem;
            }


            .fleet-overview {
                grid-template-columns: 1fr;
            }


            .cta-buttons {
                flex-direction: column;
            }


            .cta-buttons a {
                width: 100%;
            }

        }

    </style>

</head>


<body>


{{-- ========================================================================
     NAVBAR
======================================================================== --}}

<nav
    class="
        navbar
        navbar-expand-lg
        public-nav
    "
    id="public-navbar"
>

    <div class="container">

        <a
            href="{{ route('home') }}"
            class="brand-v2"
        >

            <span class="brand-icon-v2">

                <i class="bi bi-heart-pulse-fill"></i>

            </span>


            <span class="brand-copy-v2">

                <strong>
                    Urgences UADB
                </strong>

                <span>
                    Secours universitaire
                </span>

            </span>

        </a>


        <button
            class="public-toggler d-lg-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#publicNavigation"
            aria-controls="publicNavigation"
            aria-expanded="false"
            aria-label="Ouvrir la navigation"
        >

            <i class="bi bi-list"></i>

        </button>


        <div
            class="collapse navbar-collapse"
            id="publicNavigation"
        >

            <ul
                class="
                    navbar-nav
                    ms-auto
                    align-items-lg-center
                    gap-lg-1
                "
            >

                <li class="nav-item">

                    <a
                        class="nav-link public-nav-link"
                        href="#solution"
                    >
                        Solution
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link public-nav-link"
                        href="#activite"
                    >
                        Activité
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link public-nav-link"
                        href="#fonctionnement"
                    >
                        Fonctionnement
                    </a>

                </li>


                <li class="nav-item ms-lg-2">

                    <a
                        class="
                            nav-link
                            public-nav-link
                            nav-login
                        "
                        href="{{ route('login') }}"
                    >

                        <i class="bi bi-box-arrow-in-right me-1"></i>

                        Connexion

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="
                            nav-link
                            public-nav-link
                            nav-register
                        "
                        href="{{ route('register') }}"
                    >

                        <i class="bi bi-person-plus-fill me-1"></i>

                        Créer un compte

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>


{{-- ========================================================================
     HERO
======================================================================== --}}

<section class="hero-v2">

    <div class="container">

        <div class="hero-grid">


            {{-- =========================================================
                 COPY
            ========================================================== --}}

            <div class="hero-copy">

                <div class="hero-eyebrow">

                    <span class="hero-eyebrow-dot"></span>

                    Gestion des urgences universitaires

                </div>


                <h1 class="hero-title-v2">

                    Chaque seconde
                    <span>compte.</span>

                    Chaque alerte
                    mérite une réponse.

                </h1>


                <p class="hero-description-v2">

                    Urgences UADB connecte les étudiants,
                    les équipes d'intervention et les ressources
                    ambulancières dans un même système de signalement,
                    de dispatch et de suivi en temps réel.

                </p>


                <div class="hero-actions-v2">

                    <a
                        href="{{ route('register') }}"
                        class="hero-button-primary"
                    >

                        <i class="bi bi-person-plus-fill"></i>

                        Créer mon compte étudiant

                    </a>


                    <a
                        href="#fonctionnement"
                        class="hero-button-secondary"
                    >

                        <i class="bi bi-play-circle-fill"></i>

                        Découvrir le fonctionnement

                    </a>

                </div>


                <div class="hero-trust-row">

                    <div class="hero-trust-item">

                        <i class="bi bi-geo-alt-fill"></i>

                        Géolocalisation des alertes

                    </div>


                    <div class="hero-trust-item">

                        <i class="bi bi-lightning-charge-fill"></i>

                        Dispatch automatisé

                    </div>


                    <div class="hero-trust-item">

                        <i class="bi bi-bell-fill"></i>

                        Suivi en temps réel

                    </div>

                </div>

            </div>


            {{-- =========================================================
                 COMMAND CENTER PREVIEW
            ========================================================== --}}

            <div class="command-preview">

                <div class="command-glow"></div>


                <div class="command-card">


                    <div class="command-top">

                        <div class="command-title">

                            <span class="command-title-icon">

                                <i class="bi bi-broadcast-pin"></i>

                            </span>

                            Centre opérationnel

                        </div>


                        <div class="live-operation-badge">

                            <span></span>

                            Données agrégées

                        </div>

                    </div>


                    <div class="command-map">

                        <div class="map-road"></div>

                        <div class="map-road second"></div>

                        <div class="map-road third"></div>


                        <div
                            class="
                                radar-point
                                radar-one
                            "
                        >

                            <div class="radar-center">

                                <i class="bi bi-geo-alt-fill"></i>

                            </div>

                        </div>


                        <div
                            class="
                                radar-point
                                radar-two
                            "
                        >

                            <div class="radar-center">

                                <i class="bi bi-heart-pulse-fill"></i>

                            </div>

                        </div>


                        <div class="ambulance-route">

                            <i class="bi bi-truck-front-fill"></i>

                        </div>


                        <div class="command-map-info">

                            <div>

                                <strong>
                                    Capacité mobilisable
                                </strong>

                                <span>
                                    Ambulances immédiatement dispatchables
                                </span>

                            </div>


                            <div class="command-map-value">

                                {{ $stats['ambulances_dispatchables'] ?? 0 }}

                            </div>

                        </div>

                    </div>


                    <div class="command-stats">

                        <div class="command-stat">

                            <strong>

                                {{ $stats['equipes_en_service'] ?? 0 }}

                            </strong>

                            <span>
                                équipes en service
                            </span>

                        </div>


                        <div class="command-stat">

                            <strong>

                                {{ $stats['interventions_actives'] ?? 0 }}

                            </strong>

                            <span>
                                interventions actives
                            </span>

                        </div>


                        <div class="command-stat">

                            <strong>

                                {{ $stats['taux_flotte_operationnelle'] ?? 0 }}%

                            </strong>

                            <span>
                                flotte opérationnelle
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     KPIs PUBLICS
======================================================================== --}}

<section class="public-stats-section">

    <div class="container">

        <div class="public-stats-panel reveal">

            <div class="public-stats-grid">


                {{-- DISPATCHABLES --}}

                <article class="public-stat-card">

                    <div class="public-stat-icon green">

                        <i class="bi bi-truck-front-fill"></i>

                    </div>

                    <div
                        class="
                            public-stat-number
                            public-counter
                        "
                        data-value="{{ $stats['ambulances_dispatchables'] ?? 0 }}"
                    >
                        0
                    </div>

                    <div class="public-stat-label">

                        Ambulances mobilisables

                    </div>

                    <div class="public-stat-caption">

                        Prêtes pour le dispatch

                    </div>

                </article>


                {{-- DISPONIBLES --}}

                <article class="public-stat-card">

                    <div class="public-stat-icon blue">

                        <i class="bi bi-check2-circle"></i>

                    </div>

                    <div
                        class="
                            public-stat-number
                            public-counter
                        "
                        data-value="{{ $stats['ambulances_disponibles'] ?? 0 }}"
                    >
                        0
                    </div>

                    <div class="public-stat-label">

                        Ambulances disponibles

                    </div>

                    <div class="public-stat-caption">

                        Selon leur état de disponibilité

                    </div>

                </article>


                {{-- ÉQUIPES --}}

                <article class="public-stat-card">

                    <div class="public-stat-icon purple">

                        <i class="bi bi-person-heart"></i>

                    </div>

                    <div
                        class="
                            public-stat-number
                            public-counter
                        "
                        data-value="{{ $stats['equipes_en_service'] ?? 0 }}"
                    >
                        0
                    </div>

                    <div class="public-stat-label">

                        Équipes en service

                    </div>

                    <div class="public-stat-caption">

                        Affectations actives

                    </div>

                </article>


                {{-- INTERVENTIONS ACTIVES --}}

                <article class="public-stat-card">

                    <div class="public-stat-icon red">

                        <i class="bi bi-activity"></i>

                    </div>

                    <div
                        class="
                            public-stat-number
                            public-counter
                        "
                        data-value="{{ $stats['interventions_actives'] ?? 0 }}"
                    >
                        0
                    </div>

                    <div class="public-stat-label">

                        Interventions en cours

                    </div>

                    <div class="public-stat-caption">

                        Activité opérationnelle actuelle

                    </div>

                </article>


                {{-- TERMINÉES --}}

                <article class="public-stat-card">

                    <div class="public-stat-icon green">

                        <i class="bi bi-check-circle-fill"></i>

                    </div>

                    <div
                        class="
                            public-stat-number
                            public-counter
                        "
                        data-value="{{ $stats['interventions_terminees_mois'] ?? 0 }}"
                    >
                        0
                    </div>

                    <div class="public-stat-label">

                        Missions terminées

                    </div>

                    <div class="public-stat-caption">

                        Depuis le début du mois

                    </div>

                </article>


                {{-- TEMPS D'AFFECTATION --}}

                <article class="public-stat-card">

                    <div class="public-stat-icon orange">

                        <i class="bi bi-stopwatch-fill"></i>

                    </div>

                    <div class="public-stat-number">

                        @if(
                            $stats['temps_affectation_moyen']
                            !== null
                        )

                            {{ number_format(
                                $stats['temps_affectation_moyen'],
                                1,
                                ',',
                                ' '
                            ) }}

                            <small
                                style="
                                    font-size:.55rem;
                                    letter-spacing:0;
                                "
                            >
                                min
                            </small>

                        @else

                            —

                        @endif

                    </div>

                    <div class="public-stat-label">

                        Affectation moyenne

                    </div>

                    <div class="public-stat-caption">

                        Sur les 30 derniers jours

                    </div>

                </article>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     SOLUTION
======================================================================== --}}

<section
    class="
        home-section
        white
    "
    id="solution"
>

    <div class="container">

        <div class="text-center reveal">

            <div class="section-eyebrow-v2">
                Une plateforme coordonnée
            </div>

            <h2 class="section-heading-v2">

                Plus qu'une application :
                un véritable
                <span>flux de secours numérique.</span>

            </h2>

            <p class="section-description-v2">

                Chaque module de la plateforme participe
                à une chaîne cohérente allant du signalement
                de l'urgence jusqu'à la clôture de l'intervention.

            </p>

        </div>


        <div class="features-grid-v2">


            <article
                class="feature-v2 reveal"
                style="
                    --feature-color:#dc2626;
                    --feature-soft:#fef2f2;
                "
            >

                <div class="feature-icon-v2">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                </div>

                <h3>
                    Signalement intelligent
                </h3>

                <p>

                    L'étudiant transmet rapidement
                    l'état de la victime, son niveau
                    d'urgence et sa position pour
                    faciliter la prise de décision.

                </p>

            </article>


            <article
                class="feature-v2 reveal"
                style="
                    --feature-color:#2563eb;
                    --feature-soft:#eff6ff;
                "
            >

                <div class="feature-icon-v2">

                    <i class="bi bi-diagram-3-fill"></i>

                </div>

                <h3>
                    Dispatch automatique
                </h3>

                <p>

                    Le système évalue les ressources
                    disponibles et recherche une ambulance
                    réellement opérationnelle et en service.

                </p>

            </article>


            <article
                class="feature-v2 reveal"
                style="
                    --feature-color:#059669;
                    --feature-soft:#ecfdf5;
                "
            >

                <div class="feature-icon-v2">

                    <i class="bi bi-truck-front-fill"></i>

                </div>

                <h3>
                    Intervention structurée
                </h3>

                <p>

                    Acceptation, départ, arrivée,
                    prise en charge, transport et clôture
                    suivent un workflow opérationnel précis.

                </p>

            </article>


            <article
                class="feature-v2 reveal"
                style="
                    --feature-color:#7c3aed;
                    --feature-soft:#f5f3ff;
                "
            >

                <div class="feature-icon-v2">

                    <i class="bi bi-geo-alt-fill"></i>

                </div>

                <h3>
                    Géolocalisation
                </h3>

                <p>

                    Les coordonnées GPS permettent
                    de rapprocher les alertes des ressources
                    disponibles et d'améliorer le dispatch.

                </p>

            </article>


            <article
                class="feature-v2 reveal"
                style="
                    --feature-color:#d97706;
                    --feature-soft:#fffbeb;
                "
            >

                <div class="feature-icon-v2">

                    <i class="bi bi-bell-fill"></i>

                </div>

                <h3>
                    Informations en temps réel
                </h3>

                <p>

                    Les changements importants du workflow
                    peuvent être communiqués aux acteurs
                    concernés au fur et à mesure de l'intervention.

                </p>

            </article>


            <article
                class="feature-v2 reveal"
                style="
                    --feature-color:#0891b2;
                    --feature-soft:#ecfeff;
                "
            >

                <div class="feature-icon-v2">

                    <i class="bi bi-bar-chart-fill"></i>

                </div>

                <h3>
                    Pilotage par les données
                </h3>

                <p>

                    L'administration dispose d'indicateurs
                    sur les alertes, les missions,
                    les ressources et les performances
                    opérationnelles.

                </p>

            </article>

        </div>

    </div>

</section>


{{-- ========================================================================
     ANALYTICS PUBLICS
======================================================================== --}}

<section
    class="
        home-section
        analytics-section
    "
    id="activite"
>

    <div class="container">


        <div class="analytics-heading reveal">

            <div>

                <div
                    class="section-eyebrow-v2"
                    style="color:#f87171;"
                >
                    Transparence opérationnelle
                </div>


                <h2
                    class="
                        section-heading-v2
                        left
                    "
                >

                    Un aperçu moderne de
                    l'<span>activité du service.</span>

                </h2>


                <p
                    class="
                        section-description-v2
                        left
                    "
                >

                    La page publique affiche uniquement
                    des informations statistiques agrégées
                    permettant de comprendre l'activité
                    globale du dispositif.

                </p>

            </div>


            <div class="privacy-note">

                <i class="bi bi-shield-check"></i>

                <span>

                    Aucune identité d'étudiant,
                    aucune localisation d'urgence
                    et aucun détail individuel
                    d'intervention n'est affiché publiquement.

                </span>

            </div>

        </div>


        <div class="analytics-grid">


            {{-- ACTIVITÉ 7 JOURS --}}

            <article class="analytics-card reveal">

                <header class="analytics-card-header">

                    <div>

                        <div class="analytics-card-title">

                            Activité des 7 derniers jours

                        </div>

                        <div class="analytics-card-subtitle">

                            Signalements et interventions affectées

                        </div>

                    </div>


                    <i
                        class="bi bi-graph-up-arrow"
                        style="
                            color:#f87171;
                            font-size:1.1rem;
                        "
                    ></i>

                </header>


                <div class="analytics-card-body">

                    <div class="chart-wrapper-v2">

                        <canvas id="activity-chart"></canvas>

                    </div>

                </div>

            </article>


            {{-- FLOTTE --}}

            <article class="analytics-card reveal">

                <header class="analytics-card-header">

                    <div>

                        <div class="analytics-card-title">

                            État de la flotte

                        </div>

                        <div class="analytics-card-subtitle">

                            Répartition par disponibilité

                        </div>

                    </div>


                    <i
                        class="bi bi-truck-front-fill"
                        style="
                            color:#4ade80;
                            font-size:1.1rem;
                        "
                    ></i>

                </header>


                <div class="analytics-card-body">

                    <div
                        class="chart-wrapper-v2"
                        style="height:220px;"
                    >

                        <canvas id="fleet-chart"></canvas>

                    </div>


                    <div class="fleet-overview">

                        <div class="fleet-metric">

                            <strong>

                                {{ $stats['taux_flotte_operationnelle'] ?? 0 }}%

                            </strong>

                            <span>
                                Flotte techniquement opérationnelle
                            </span>

                        </div>


                        <div class="fleet-metric">

                            <strong>

                                {{ $stats['taux_capacite_mobilisable'] ?? 0 }}%

                            </strong>

                            <span>
                                Capacité opérationnelle mobilisable
                            </span>

                        </div>


                        <div class="fleet-metric">

                            <strong>

                                {{ $stats['ambulances_total'] ?? 0 }}

                            </strong>

                            <span>
                                Ambulances enregistrées
                            </span>

                        </div>


                        <div class="fleet-metric">

                            <strong>

                                {{ $stats['alertes_30_jours'] ?? 0 }}

                            </strong>

                            <span>
                                Alertes sur 30 jours
                            </span>

                        </div>

                    </div>

                </div>

            </article>

        </div>

    </div>

</section>


{{-- ========================================================================
     WORKFLOW
======================================================================== --}}

<section
    class="
        home-section
        soft
    "
    id="fonctionnement"
>

    <div class="container">

        <div class="text-center reveal">

            <div class="section-eyebrow-v2">
                Fonctionnement
            </div>

            <h2 class="section-heading-v2">

                De l'alerte à la prise en charge
                en <span>quatre étapes.</span>

            </h2>

            <p class="section-description-v2">

                Le workflow V2 évite les changements
                de statut arbitraires et organise
                chaque intervention étape par étape.

            </p>

        </div>


        <div class="workflow-grid">


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    01
                </span>

                <i
                    class="
                        bi
                        bi-exclamation-triangle-fill
                        workflow-icon
                    "
                ></i>

                <h3>
                    Signaler
                </h3>

                <p>

                    L'urgence est enregistrée
                    avec les informations essentielles
                    et la position de la victime.

                </p>

            </article>


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    02
                </span>

                <i
                    class="
                        bi
                        bi-diagram-3-fill
                        workflow-icon
                    "
                ></i>

                <h3>
                    Dispatcher
                </h3>

                <p>

                    La plateforme identifie
                    les ressources opérationnelles
                    compatibles et affecte une intervention.

                </p>

            </article>


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    03
                </span>

                <i
                    class="
                        bi
                        bi-truck-front-fill
                        workflow-icon
                    "
                ></i>

                <h3>
                    Intervenir
                </h3>

                <p>

                    L'ambulancier accepte la mission,
                    se déplace vers la victime
                    et effectue la prise en charge.

                </p>

            </article>


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    04
                </span>

                <i
                    class="
                        bi
                        bi-broadcast-pin
                        workflow-icon
                    "
                ></i>

                <h3>
                    Suivre
                </h3>

                <p>

                    L'utilisateur concerné
                    suit les étapes importantes
                    jusqu'à la clôture de l'intervention.

                </p>

            </article>

        </div>

    </div>

</section>


{{-- ========================================================================
     TRUST
======================================================================== --}}

<section class="home-section white">

    <div class="container">

        <div class="trust-grid">


            {{-- VISUEL --}}

            <div class="trust-visual reveal">

                <div class="trust-circle-main">

                    <div class="trust-circle-inner">

                        <i class="bi bi-shield-plus"></i>

                    </div>

                </div>


                <div
                    class="
                        floating-trust-card
                        one
                    "
                >

                    <i class="bi bi-person-lock"></i>

                    <strong>
                        Accès par rôle
                    </strong>

                    <span>
                        Chaque acteur accède à son espace métier.
                    </span>

                </div>


                <div
                    class="
                        floating-trust-card
                        two
                    "
                >

                    <i class="bi bi-bell"></i>

                    <strong>
                        Suivi ciblé
                    </strong>

                    <span>
                        Les événements concernent les utilisateurs autorisés.
                    </span>

                </div>


                <div
                    class="
                        floating-trust-card
                        three
                    "
                >

                    <i class="bi bi-graph-up"></i>

                    <strong>
                        Données agrégées
                    </strong>

                    <span>
                        Les statistiques publiques restent non nominatives.
                    </span>

                </div>

            </div>


            {{-- TEXTE --}}

            <div class="reveal">

                <div class="section-eyebrow-v2">
                    Confiance numérique
                </div>

                <h2
                    class="
                        section-heading-v2
                        left
                    "
                >

                    Une interface publique informative,
                    sans exposer les
                    <span>données opérationnelles sensibles.</span>

                </h2>


                <p
                    class="
                        section-description-v2
                        left
                    "
                >

                    L'accueil présente le fonctionnement
                    de la plateforme et quelques indicateurs
                    globaux. Les informations détaillées restent
                    réservées aux utilisateurs authentifiés.

                </p>


                <div class="trust-list">

                    <div class="trust-list-item">

                        <div class="trust-list-icon">

                            <i class="bi bi-person-badge-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Espaces adaptés au rôle
                            </strong>

                            <span>

                                Étudiant, ambulancier et administrateur
                                disposent chacun de fonctionnalités différentes.

                            </span>

                        </div>

                    </div>


                    <div class="trust-list-item">

                        <div class="trust-list-icon">

                            <i class="bi bi-eye-slash-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Pas d'identité sur l'accueil
                            </strong>

                            <span>

                                Les noms de victimes,
                                les chauffeurs et les alertes individuelles
                                ne sont pas publiés.

                            </span>

                        </div>

                    </div>


                    <div class="trust-list-item">

                        <div class="trust-list-icon">

                            <i class="bi bi-clock-history"></i>

                        </div>

                        <div>

                            <strong>
                                Traçabilité opérationnelle
                            </strong>

                            <span>

                                Les différentes étapes d'une intervention
                                constituent un workflow cohérent
                                exploitable par les acteurs autorisés.

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     CTA
======================================================================== --}}

<section class="cta-v2">

    <div class="container">

        <div class="cta-panel reveal">

            <div class="cta-content">

                <div
                    class="section-eyebrow-v2"
                    style="color:#f87171;"
                >
                    Accéder à la plateforme
                </div>


                <h2>

                    Votre sécurité commence
                    par un accès
                    <span>simple et rapide.</span>

                </h2>


                <p>

                    Créez votre compte étudiant
                    pour pouvoir signaler une urgence,
                    consulter vos alertes
                    et suivre les interventions qui vous concernent.

                </p>

            </div>


            <div class="cta-buttons">

                <a
                    href="{{ route('register') }}"
                    class="hero-button-primary"
                >

                    <i class="bi bi-person-plus-fill"></i>

                    Créer un compte

                </a>


                <a
                    href="{{ route('login') }}"
                    class="hero-button-secondary"
                >

                    <i class="bi bi-box-arrow-in-right"></i>

                    Se connecter

                </a>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     FOOTER
======================================================================== --}}

<footer class="public-footer">

    <div class="container">

        <div class="footer-grid">


            <div>

                <a
                    href="{{ route('home') }}"
                    class="brand-v2"
                >

                    <span class="brand-icon-v2">

                        <i class="bi bi-heart-pulse-fill"></i>

                    </span>


                    <span class="brand-copy-v2">

                        <strong>
                            Urgences UADB
                        </strong>

                        <span>
                            Secours universitaire
                        </span>

                    </span>

                </a>


                <p class="footer-brand-text">

                    Plateforme numérique de signalement,
                    de coordination et de suivi
                    des urgences universitaires.

                </p>

            </div>


            <div>

                <div class="footer-title">
                    Navigation
                </div>

                <div class="footer-links">

                    <a href="#solution">
                        La solution
                    </a>

                    <a href="#activite">
                        Activité
                    </a>

                    <a href="#fonctionnement">
                        Fonctionnement
                    </a>

                    <a href="{{ route('login') }}">
                        Connexion
                    </a>

                    <a href="{{ route('register') }}">
                        Inscription
                    </a>

                </div>

            </div>


            <div>

                <div class="footer-title">
                    Plateforme
                </div>

                <div class="footer-links">

                    <span>

                        <i class="bi bi-geo-alt-fill me-1"></i>

                        Université de Bambey, Sénégal

                    </span>

                    <span>

                        <i class="bi bi-shield-check me-1"></i>

                        Gestion des urgences universitaires

                    </span>

                    <span>

                        <i class="bi bi-clock-fill me-1"></i>

                        Signalement accessible 24/7

                    </span>

                </div>

            </div>

        </div>


        <div class="footer-bottom">

            <span>

                © {{ now()->year }}
                Urgences UADB.
                Tous droits réservés.

            </span>


            <span class="footer-status">

                <span></span>

                Version 2

            </span>

        </div>

    </div>

</footer>


{{-- ========================================================================
     SCRIPTS
======================================================================== --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"
></script>


<script>
'use strict';


document.addEventListener(
    'DOMContentLoaded',
    function () {

        /*
        |--------------------------------------------------------------------------
        | NAVBAR
        |--------------------------------------------------------------------------
        */

        const navbar =
            document.getElementById(
                'public-navbar'
            );


        function updateNavbar()
        {
            navbar
                ?.classList
                .toggle(
                    'scrolled',
                    window.scrollY > 40
                );
        }


        updateNavbar();


        window.addEventListener(
            'scroll',
            updateNavbar,
            {
                passive: true
            }
        );


        /*
        |--------------------------------------------------------------------------
        | REVEAL ON SCROLL
        |--------------------------------------------------------------------------
        */

        const observer =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(
                        function (entry) {

                            if (
                                entry.isIntersecting
                            ) {

                                entry.target
                                    .classList
                                    .add(
                                        'visible'
                                    );


                                observer.unobserve(
                                    entry.target
                                );
                            }
                        }
                    );

                },
                {
                    threshold:
                        .12
                }
            );


        document
            .querySelectorAll(
                '.reveal'
            )
            .forEach(
                function (element) {

                    observer.observe(
                        element
                    );

                }
            );


        /*
        |--------------------------------------------------------------------------
        | COUNTERS
        |--------------------------------------------------------------------------
        */

        const counterObserver =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(
                        function (entry) {

                            if (
                                !entry.isIntersecting
                            ) {
                                return;
                            }


                            animateCounter(
                                entry.target
                            );


                            counterObserver
                                .unobserve(
                                    entry.target
                                );
                        }
                    );

                },
                {
                    threshold:
                        .4
                }
            );


        document
            .querySelectorAll(
                '.public-counter'
            )
            .forEach(
                function (element) {

                    counterObserver
                        .observe(
                            element
                        );

                }
            );


        function animateCounter(
            element
        ) {

            const target =
                Number.parseInt(
                    element.dataset.value,
                    10
                )
                || 0;


            if (
                target <= 0
            ) {

                element.textContent =
                    '0';

                return;
            }


            const duration =
                900;


            const start =
                performance.now();


            function update(now)
            {
                const progress =
                    Math.min(
                        1,
                        (
                            now - start
                        )
                        / duration
                    );


                const eased =
                    1
                    - Math.pow(
                        1 - progress,
                        3
                    );


                element.textContent =
                    Math.round(
                        target
                        * eased
                    );


                if (
                    progress < 1
                ) {

                    requestAnimationFrame(
                        update
                    );

                } else {

                    element.textContent =
                        target;
                }
            }


            requestAnimationFrame(
                update
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CHART.JS
        |--------------------------------------------------------------------------
        */

        if (
            typeof Chart ===
            'undefined'
        ) {
            return;
        }


        const activity =
            @json(
                $stats['activite_7_jours']
                ?? []
            );


        const fleet =
            @json(
                $stats['repartition_flotte']
                ?? []
            );


        /*
        |--------------------------------------------------------------------------
        | ACTIVITY CHART
        |--------------------------------------------------------------------------
        */

        const activityCanvas =
            document.getElementById(
                'activity-chart'
            );


        if (
            activityCanvas
        ) {

            new Chart(
                activityCanvas,
                {
                    type:
                        'line',

                    data: {

                        labels:
                            activity.map(
                                item =>
                                    item.label
                            ),

                        datasets: [
                            {
                                label:
                                    'Alertes',

                                data:
                                    activity.map(
                                        item =>
                                            Number(
                                                item.alertes
                                                || 0
                                            )
                                    ),

                                borderColor:
                                    '#ef4444',

                                backgroundColor:
                                    'rgba(239,68,68,.09)',

                                pointBackgroundColor:
                                    '#ef4444',

                                pointBorderColor:
                                    '#ffffff',

                                pointBorderWidth:
                                    2,

                                pointRadius:
                                    3,

                                tension:
                                    .4,

                                borderWidth:
                                    2,

                                fill:
                                    true
                            },

                            {
                                label:
                                    'Interventions',

                                data:
                                    activity.map(
                                        item =>
                                            Number(
                                                item.interventions
                                                || 0
                                            )
                                    ),

                                borderColor:
                                    '#10b981',

                                backgroundColor:
                                    'rgba(16,185,129,.05)',

                                pointBackgroundColor:
                                    '#10b981',

                                pointBorderColor:
                                    '#ffffff',

                                pointBorderWidth:
                                    2,

                                pointRadius:
                                    3,

                                tension:
                                    .4,

                                borderWidth:
                                    2
                            }
                        ]
                    },

                    options: {

                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        interaction: {

                            intersect:
                                false,

                            mode:
                                'index'
                        },

                        plugins: {

                            legend: {

                                position:
                                    'bottom',

                                labels: {

                                    color:
                                        'rgba(255,255,255,.52)',

                                    usePointStyle:
                                        true,

                                    pointStyle:
                                        'circle',

                                    padding:
                                        16,

                                    font: {
                                        size:
                                            10
                                    }
                                }
                            }
                        },

                        scales: {

                            x: {

                                ticks: {

                                    color:
                                        'rgba(255,255,255,.38)',

                                    font: {
                                        size:
                                            10
                                    }
                                },

                                grid: {
                                    display:
                                        false
                                }
                            },

                            y: {

                                beginAtZero:
                                    true,

                                ticks: {

                                    precision:
                                        0,

                                    color:
                                        'rgba(255,255,255,.38)',

                                    font: {
                                        size:
                                            10
                                    }
                                },

                                grid: {

                                    color:
                                        'rgba(255,255,255,.06)'
                                }
                            }
                        }
                    }
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FLEET CHART
        |--------------------------------------------------------------------------
        */

        const fleetCanvas =
            document.getElementById(
                'fleet-chart'
            );


        const fleetColors = {

            disponible:
                '#10b981',

            en_intervention:
                '#f59e0b',

            indisponible:
                '#ef4444'
        };


        if (
            fleetCanvas
        ) {

            new Chart(
                fleetCanvas,
                {
                    type:
                        'doughnut',

                    data: {

                        labels:
                            fleet.map(
                                item =>
                                    item.label
                            ),

                        datasets: [
                            {
                                data:
                                    fleet.map(
                                        item =>
                                            Number(
                                                item.value
                                                || 0
                                            )
                                    ),

                                backgroundColor:
                                    fleet.map(
                                        item =>
                                            fleetColors[
                                                item.key
                                            ]
                                            || '#64748b'
                                    ),

                                borderWidth:
                                    0,

                                hoverOffset:
                                    5
                            }
                        ]
                    },

                    options: {

                        responsive:
                            true,

                        maintainAspectRatio:
                            false,

                        cutout:
                            '69%',

                        plugins: {

                            legend: {

                                position:
                                    'bottom',

                                labels: {

                                    color:
                                        'rgba(255,255,255,.48)',

                                    usePointStyle:
                                        true,

                                    pointStyle:
                                        'circle',

                                    padding:
                                        14,

                                    font: {
                                        size:
                                            9
                                    }
                                }
                            }
                        }
                    }
                }
            );
        }

    }
);
</script>


</body>

</html>
