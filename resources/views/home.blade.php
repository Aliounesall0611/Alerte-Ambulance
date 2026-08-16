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
        content="Plateforme de signalement et de coordination des urgences universitaires de l'UADB."
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >


    <title>
        Urgences UADB — Secours universitaire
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
            --home-green-soft: #ecfdf5;

            --home-blue: #2563eb;
            --home-blue-soft: #eff6ff;

            --home-purple: #7c3aed;
            --home-purple-soft: #f5f3ff;

            --home-orange: #d97706;
            --home-orange-soft: #fffbeb;

            --home-cyan: #0891b2;
            --home-cyan-soft: #ecfeff;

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

            --home-shadow:
                0 18px 55px
                rgba(15, 23, 42, .08);

            --home-shadow-lg:
                0 35px 90px
                rgba(2, 6, 23, .22);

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
        | ANIMATIONS
        |--------------------------------------------------------------------------
        */

        @keyframes homeFloat {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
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
                transform: scale(.78);
            }
        }


        @keyframes homeRadar {
            from {
                opacity: .75;
                transform: scale(.25);
            }

            to {
                opacity: 0;
                transform: scale(1);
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
                rgba(2, 6, 23, .95);

            box-shadow:
                0 15px 45px
                rgba(2, 6, 23, .18);
        }


        .brand-v2 {
            display: inline-flex;

            align-items: center;

            gap: 11px;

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

            border-radius: 16px;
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
            color: white !important;

            transform:
                translateY(-2px);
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
                130px 0 105px;

            color: white;

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(220, 38, 38, .19),
                    transparent 27%
                ),
                radial-gradient(
                    circle at 88% 15%,
                    rgba(37, 99, 235, .14),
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
                minmax(410px, .98fr);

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
            max-width: 700px;

            margin: 0;

            color: white;

            font-size:
                clamp(
                    2.55rem,
                    5.7vw,
                    5.05rem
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
                rgba(255, 255, 255, .43);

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
        | HERO VISUAL — PARCOURS D'UNE ALERTE
        |--------------------------------------------------------------------------
        */

        .alert-preview {
            position: relative;

            animation:
                homeFloat
                5s ease-in-out infinite;
        }


        .alert-preview-glow {
            position: absolute;

            inset:
                8% 5% -5%;

            border-radius: 50%;

            background:
                rgba(220, 38, 38, .18);

            filter:
                blur(80px);
        }


        .alert-preview-card {
            position: relative;

            overflow: hidden;

            padding: 19px;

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


        .preview-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 12px;

            margin-bottom: 16px;
        }


        .preview-header-title {
            display: flex;

            align-items: center;

            gap: 10px;

            color: white;

            font-size: .72rem;

            font-weight: 900;
        }


        .preview-header-icon {
            width: 34px;
            height: 34px;

            display: grid;

            place-items: center;

            border-radius: 10px;

            color: #f87171;

            background:
                rgba(220, 38, 38, .15);
        }


        .preview-private {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding:
                5px 9px;

            border:
                1px solid
                rgba(74, 222, 128, .15);

            border-radius: 999px;

            color: #86efac;

            background:
                rgba(34, 197, 94, .07);

            font-size: .47rem;

            font-weight: 850;
        }


        .alert-journey {
            position: relative;

            display: flex;

            flex-direction: column;

            gap: 9px;
        }


        .alert-journey::before {
            content: '';

            position: absolute;

            left: 19px;
            top: 35px;
            bottom: 35px;

            width: 1px;

            background:
                rgba(255, 255, 255, .09);
        }


        .journey-item {
            position: relative;

            z-index: 2;

            display: grid;

            grid-template-columns:
                40px 1fr;

            gap: 11px;

            align-items: center;

            padding: 11px;

            border:
                1px solid
                rgba(255, 255, 255, .07);

            border-radius: 14px;

            background:
                rgba(255, 255, 255, .04);
        }


        .journey-icon {
            width: 40px;
            height: 40px;

            display: grid;

            place-items: center;

            border-radius: 12px;

            color:
                var(--journey-color);

            background:
                var(--journey-bg);

            font-size: .86rem;
        }


        .journey-item strong {
            display: block;

            color: white;

            font-size: .62rem;
        }


        .journey-item span {
            display: block;

            margin-top: 3px;

            color:
                rgba(255, 255, 255, .40);

            font-size: .48rem;

            line-height: 1.5;
        }


        .preview-note {
            display: flex;

            align-items: flex-start;

            gap: 8px;

            margin-top: 12px;

            padding: 11px 12px;

            border-radius: 12px;

            color:
                rgba(255, 255, 255, .48);

            background:
                rgba(2, 6, 23, .42);

            font-size: .49rem;

            line-height: 1.55;
        }


        .preview-note i {
            color: #60a5fa;

            margin-top: 1px;
        }


        /*
        |--------------------------------------------------------------------------
        | PUBLIC ORIENTATION STRIP
        |--------------------------------------------------------------------------
        */

        .orientation-section {
            position: relative;

            z-index: 5;

            margin-top: -48px;

            padding-bottom: 72px;
        }


        .orientation-panel {
            display: grid;

            grid-template-columns:
                1.25fr repeat(3, 1fr);

            overflow: hidden;

            border:
                1px solid
                rgba(226, 232, 240, .92);

            border-radius: 24px;

            background:
                rgba(255, 255, 255, .97);

            box-shadow:
                0 25px 70px
                rgba(15, 23, 42, .11);
        }


        .orientation-intro,
        .orientation-item {
            padding:
                24px;
        }


        .orientation-intro {
            color: white;

            background:
                linear-gradient(
                    135deg,
                    #991b1b,
                    #dc2626
                );
        }


        .orientation-intro i {
            display: block;

            margin-bottom: 15px;

            font-size: 1.35rem;
        }


        .orientation-intro strong {
            display: block;

            font-size: .86rem;

            font-weight: 900;
        }


        .orientation-intro span {
            display: block;

            margin-top: 7px;

            color:
                rgba(255, 255, 255, .68);

            font-size: .57rem;

            line-height: 1.6;
        }


        .orientation-item {
            border-left:
                1px solid
                var(--home-slate-100);
        }


        .orientation-item-icon {
            width: 37px;
            height: 37px;

            display: grid;

            place-items: center;

            margin-bottom: 12px;

            border-radius: 11px;

            color:
                var(--item-color);

            background:
                var(--item-bg);
        }


        .orientation-item strong {
            display: block;

            color:
                var(--home-slate-900);

            font-size: .65rem;
        }


        .orientation-item span {
            display: block;

            margin-top: 5px;

            color:
                var(--home-slate-500);

            font-size: .53rem;

            line-height: 1.55;
        }


        /*
        |--------------------------------------------------------------------------
        | GENERIC SECTION
        |--------------------------------------------------------------------------
        */

        .home-section {
            padding:
                92px 0;
        }


        .home-section.white {
            background:
                white;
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
                currentColor;
        }


        .section-heading-v2 {
            max-width: 760px;

            margin:
                0 auto;

            color:
                var(--home-slate-950);

            font-size:
                clamp(
                    1.8rem,
                    4vw,
                    3.15rem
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
            max-width: 675px;

            margin:
                15px auto 0;

            color:
                var(--home-slate-500);

            font-size: .78rem;

            line-height: 1.72;
        }


        .section-description-v2.left {
            margin:
                15px 0 0;
        }


        /*
        |--------------------------------------------------------------------------
        | QUAND ALERTER
        |--------------------------------------------------------------------------
        */

        .reasons-section {
            background: white;
        }


        .reasons-intro {
            display: grid;

            grid-template-columns:
                minmax(0, 1fr)
                minmax(300px, .55fr);

            gap: 45px;

            align-items: end;
        }


        .reasons-info-note {
            display: flex;

            align-items: flex-start;

            gap: 10px;

            padding: 16px;

            border:
                1px solid
                #fed7aa;

            border-radius: 15px;

            color:
                #9a3412;

            background:
                #fff7ed;

            font-size: .57rem;

            line-height: 1.65;
        }


        .reasons-info-note i {
            margin-top: 1px;

            font-size: .85rem;
        }


        .reasons-grid {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 14px;

            margin-top: 44px;
        }


        .reason-card {
            position: relative;

            overflow: hidden;

            min-height: 228px;

            padding: 24px;

            border:
                1px solid
                var(--home-slate-200);

            border-radius: 21px;

            background: white;

            box-shadow:
                0 7px 24px
                rgba(15, 23, 42, .035);

            transition:
                var(--home-transition);
        }


        .reason-card:hover {
            transform:
                translateY(-6px);

            border-color:
                rgba(220, 38, 38, .19);

            box-shadow:
                var(--home-shadow);
        }


        .reason-number {
            position: absolute;

            right: 20px;
            top: 16px;

            color:
                var(--home-slate-100);

            font-size: 2.6rem;

            font-weight: 950;
        }


        .reason-icon {
            position: relative;

            z-index: 2;

            width: 47px;
            height: 47px;

            display: grid;

            place-items: center;

            margin-bottom: 20px;

            border-radius: 14px;

            color:
                var(--reason-color);

            background:
                var(--reason-bg);

            font-size: 1.05rem;
        }


        .reason-card h3 {
            position: relative;

            z-index: 2;

            margin:
                0 0 9px;

            color:
                var(--home-slate-900);

            font-size: .79rem;

            font-weight: 900;
        }


        .reason-card p {
            position: relative;

            z-index: 2;

            margin: 0;

            color:
                var(--home-slate-500);

            font-size: .61rem;

            line-height: 1.7;
        }


        /*
        |--------------------------------------------------------------------------
        | OBSERVER AVANT D'ALERTER
        |--------------------------------------------------------------------------
        */

        .observe-section {
            overflow: hidden;

            color: white;

            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(37, 99, 235, .13),
                    transparent 30%
                ),
                linear-gradient(
                    135deg,
                    #020617,
                    #0f172a
                );
        }


        .observe-section
        .section-heading-v2 {
            color: white;
        }


        .observe-section
        .section-description-v2 {
            color:
                rgba(255, 255, 255, .50);
        }


        .observe-grid {
            display: grid;

            grid-template-columns:
                .7fr 1.3fr;

            gap: 45px;

            align-items: center;
        }


        .observe-visual {
            position: relative;

            min-height: 430px;
        }


        .observe-circle {
            position: absolute;

            left: 50%;
            top: 50%;

            width: 285px;
            height: 285px;

            transform:
                translate(-50%, -50%);

            display: grid;

            place-items: center;

            border:
                1px solid
                rgba(255, 255, 255, .09);

            border-radius: 50%;

            background:
                rgba(255, 255, 255, .035);
        }


        .observe-circle::before,
        .observe-circle::after {
            content: '';

            position: absolute;

            inset: -30px;

            border:
                1px solid
                rgba(239, 68, 68, .12);

            border-radius: 50%;
        }


        .observe-circle::after {
            inset: -65px;

            border-color:
                rgba(255, 255, 255, .045);
        }


        .observe-heart {
            width: 135px;
            height: 135px;

            display: grid;

            place-items: center;

            border-radius: 50%;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #ef4444,
                    #991b1b
                );

            box-shadow:
                0 25px 65px
                rgba(220, 38, 38, .27);

            font-size: 3rem;
        }


        .observe-list {
            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 11px;

            margin-top: 30px;
        }


        .observe-item {
            display: flex;

            align-items: flex-start;

            gap: 11px;

            padding: 16px;

            border:
                1px solid
                rgba(255, 255, 255, .075);

            border-radius: 15px;

            background:
                rgba(255, 255, 255, .04);
        }


        .observe-item-icon {
            width: 37px;
            height: 37px;

            display: grid;

            place-items: center;

            flex: 0 0 37px;

            border-radius: 11px;

            color:
                var(--observe-color);

            background:
                var(--observe-bg);
        }


        .observe-item strong {
            display: block;

            color: white;

            font-size: .64rem;
        }


        .observe-item span {
            display: block;

            margin-top: 4px;

            color:
                rgba(255, 255, 255, .42);

            font-size: .52rem;

            line-height: 1.55;
        }


        .triage-public-note {
            display: flex;

            align-items: flex-start;

            gap: 10px;

            margin-top: 16px;

            padding: 15px;

            border:
                1px solid
                rgba(96, 165, 250, .16);

            border-radius: 14px;

            color:
                rgba(255, 255, 255, .55);

            background:
                rgba(37, 99, 235, .08);

            font-size: .54rem;

            line-height: 1.65;
        }


        .triage-public-note i {
            color: #60a5fa;

            margin-top: 1px;
        }


        /*
        |--------------------------------------------------------------------------
        | SOLUTION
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

            min-height: 230px;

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
        }


        .feature-v2 h3 {
            position: relative;

            z-index: 2;

            margin:
                0 0 9px;

            color:
                var(--home-slate-900);

            font-size: .82rem;

            font-weight: 900;
        }


        .feature-v2 p {
            position: relative;

            z-index: 2;

            margin: 0;

            color:
                var(--home-slate-500);

            font-size: .62rem;

            line-height: 1.7;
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

            min-height: 215px;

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
        | CONFIDENTIALITÉ
        |--------------------------------------------------------------------------
        */

        .trust-grid {
            display: grid;

            grid-template-columns:
                .85fr 1.15fr;

            gap: 55px;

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

            width: 158px;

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
            color:
                #f87171;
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

            .orientation-panel {
                grid-template-columns:
                    repeat(2, 1fr);
            }


            .orientation-item {
                border-top:
                    1px solid
                    var(--home-slate-100);
            }


            .reasons-grid,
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


            .alert-preview {
                max-width: 650px;

                margin: auto;
            }


            .reasons-intro {
                grid-template-columns: 1fr;
            }


            .observe-grid,
            .trust-grid {
                grid-template-columns: 1fr;
            }


            .observe-visual {
                min-height: 360px;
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


            .orientation-panel,
            .reasons-grid,
            .features-grid-v2,
            .workflow-grid,
            .observe-list {
                grid-template-columns: 1fr;
            }


            .orientation-item {
                border-left: 0;

                border-top:
                    1px solid
                    var(--home-slate-100);
            }


            .footer-grid {
                grid-template-columns: 1fr;

                gap: 28px;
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


            .hero-actions-v2,
            .cta-buttons {
                flex-direction: column;

                align-items: stretch;
            }


            .hero-button-primary,
            .hero-button-secondary,
            .cta-buttons a {
                width: 100%;
            }


            .preview-header {
                align-items: flex-start;

                flex-direction: column;
            }


            .observe-circle {
                width: 220px;
                height: 220px;
            }


            .observe-heart {
                width: 105px;
                height: 105px;

                font-size: 2.3rem;
            }

        }

    </style>

</head>


<body>


{{-- ========================================================================
     NAVBAR
======================================================================== --}}

<nav
    class="navbar navbar-expand-lg public-nav"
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
                class="navbar-nav ms-auto align-items-lg-center gap-lg-1"
            >

                <li class="nav-item">

                    <a
                        class="nav-link public-nav-link"
                        href="#quand-alerter"
                    >
                        Quand alerter ?
                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link public-nav-link"
                        href="#solution"
                    >
                        La plateforme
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
                        class="nav-link public-nav-link nav-login"
                        href="{{ route('login') }}"
                    >

                        <i class="bi bi-box-arrow-in-right me-1"></i>

                        Connexion

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link public-nav-link nav-register"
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


            {{-- TEXTE --}}

            <div class="hero-copy">

                <div class="hero-eyebrow">

                    <span class="hero-eyebrow-dot"></span>

                    Urgences universitaires UADB

                </div>


                <h1 class="hero-title-v2">

                    Face à une urgence,
                    <span>signalez.</span>

                    La plateforme organise
                    la suite.

                </h1>


                <p class="hero-description-v2">

                    Urgences UADB permet aux étudiants
                    de signaler rapidement une situation préoccupante,
                    de transmettre les observations essentielles
                    et de suivre les étapes qui les concernent
                    dans un espace sécurisé.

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
                        href="#quand-alerter"
                        class="hero-button-secondary"
                    >

                        <i class="bi bi-exclamation-circle-fill"></i>

                        Quand faut-il alerter ?

                    </a>

                </div>


                <div class="hero-trust-row">

                    <div class="hero-trust-item">

                        <i class="bi bi-geo-alt-fill"></i>

                        Position transmise avec l'alerte

                    </div>


                    <div class="hero-trust-item">

                        <i class="bi bi-shield-check"></i>

                        Informations protégées

                    </div>


                    <div class="hero-trust-item">

                        <i class="bi bi-bell-fill"></i>

                        Suivi après connexion

                    </div>

                </div>

            </div>


            {{-- APERÇU DU PARCOURS --}}

            <div class="alert-preview">

                <div class="alert-preview-glow"></div>


                <div class="alert-preview-card">

                    <div class="preview-header">

                        <div class="preview-header-title">

                            <span class="preview-header-icon">

                                <i class="bi bi-exclamation-triangle-fill"></i>

                            </span>

                            Parcours d'une alerte

                        </div>


                        <span class="preview-private">

                            <i class="bi bi-lock-fill"></i>

                            Espace sécurisé

                        </span>

                    </div>


                    <div class="alert-journey">


                        <div
                            class="journey-item"
                            style="
                                --journey-color:#f87171;
                                --journey-bg:rgba(220,38,38,.14);
                            "
                        >

                            <div class="journey-icon">

                                <i class="bi bi-pencil-square"></i>

                            </div>

                            <div>

                                <strong>
                                    1. Décrire la situation
                                </strong>

                                <span>
                                    Indiquer ce qui se passe
                                    et répondre aux observations demandées.
                                </span>

                            </div>

                        </div>


                        <div
                            class="journey-item"
                            style="
                                --journey-color:#60a5fa;
                                --journey-bg:rgba(37,99,235,.14);
                            "
                        >

                            <div class="journey-icon">

                                <i class="bi bi-geo-alt-fill"></i>

                            </div>

                            <div>

                                <strong>
                                    2. Transmettre la localisation
                                </strong>

                                <span>
                                    La position aide le système
                                    à situer l'urgence.
                                </span>

                            </div>

                        </div>


                        <div
                            class="journey-item"
                            style="
                                --journey-color:#fbbf24;
                                --journey-bg:rgba(245,158,11,.13);
                            "
                        >

                            <div class="journey-icon">

                                <i class="bi bi-clipboard2-pulse-fill"></i>

                            </div>

                            <div>

                                <strong>
                                    3. Pré-évaluation automatique
                                </strong>

                                <span>
                                    Les observations structurées permettent
                                    une première priorisation automatique.
                                </span>

                            </div>

                        </div>


                        <div
                            class="journey-item"
                            style="
                                --journey-color:#4ade80;
                                --journey-bg:rgba(34,197,94,.12);
                            "
                        >

                            <div class="journey-icon">

                                <i class="bi bi-broadcast-pin"></i>

                            </div>

                            <div>

                                <strong>
                                    4. Suivre l'alerte
                                </strong>

                                <span>
                                    Les informations utiles apparaissent
                                    ensuite dans l'espace authentifié.
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="preview-note">

                        <i class="bi bi-info-circle-fill"></i>

                        <span>
                            Aucun détail réel d'alerte,
                            de victime, d'équipe ou de véhicule
                            n'est présenté sur cette page publique.
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     ORIENTATION RAPIDE
======================================================================== --}}

<section class="orientation-section">

    <div class="container">

        <div class="orientation-panel reveal">

            <div class="orientation-intro">

                <i class="bi bi-exclamation-diamond-fill"></i>

                <strong>
                    Vous hésitez à signaler ?
                </strong>

                <span>
                    Une alerte peut être appropriée
                    lorsqu'une situation paraît sérieuse,
                    évolue rapidement ou nécessite une évaluation.
                </span>

            </div>


            <div class="orientation-item">

                <div
                    class="orientation-item-icon"
                    style="
                        --item-color:#dc2626;
                        --item-bg:#fef2f2;
                    "
                >
                    <i class="bi bi-person-x-fill"></i>
                </div>

                <strong>
                    État de conscience
                </strong>

                <span>
                    Une personne inconsciente,
                    difficile à réveiller ou présentant
                    une conscience inhabituelle.
                </span>

            </div>


            <div class="orientation-item">

                <div
                    class="orientation-item-icon"
                    style="
                        --item-color:#2563eb;
                        --item-bg:#eff6ff;
                    "
                >
                    <i class="bi bi-lungs-fill"></i>
                </div>

                <strong>
                    Respiration
                </strong>

                <span>
                    Une respiration difficile,
                    très anormale ou qui semble absente.
                </span>

            </div>


            <div class="orientation-item">

                <div
                    class="orientation-item-icon"
                    style="
                        --item-color:#d97706;
                        --item-bg:#fffbeb;
                    "
                >
                    <i class="bi bi-bandaid-fill"></i>
                </div>

                <strong>
                    Blessure ou douleur
                </strong>

                <span>
                    Saignement important,
                    traumatisme sérieux ou douleur très intense.
                </span>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     QUAND ALERTER
======================================================================== --}}

<section
    class="home-section reasons-section"
    id="quand-alerter"
>

    <div class="container">

        <div class="reasons-intro">

            <div class="reveal">

                <div class="section-eyebrow-v2">
                    Reconnaître une situation préoccupante
                </div>


                <h2 class="section-heading-v2 left">

                    Dans quels cas
                    <span>déclencher une alerte ?</span>

                </h2>


                <p class="section-description-v2 left">

                    Il n'est pas demandé à l'étudiant
                    d'établir un diagnostic ni de choisir lui-même
                    un niveau de gravité.

                    L'objectif est de décrire ce qu'il observe
                    afin que la plateforme puisse organiser
                    une première orientation.

                </p>

            </div>


            <div class="reasons-info-note reveal">

                <i class="bi bi-info-circle-fill"></i>

                <span>
                    Ces exemples servent uniquement à orienter
                    le signalement et ne constituent pas un diagnostic médical.
                    La priorité affichée par la plateforme reste
                    une pré-évaluation automatique qui doit être validée
                    selon les procédures de prise en charge de l'établissement.
                </span>

            </div>

        </div>


        <div class="reasons-grid">


            <article
                class="reason-card reveal"
                style="
                    --reason-color:#dc2626;
                    --reason-bg:#fef2f2;
                "
            >

                <span class="reason-number">
                    01
                </span>

                <div class="reason-icon">

                    <i class="bi bi-person-x-fill"></i>

                </div>

                <h3>
                    Perte ou altération de conscience
                </h3>

                <p>
                    Une personne inconsciente,
                    difficile à réveiller, confuse
                    ou dont l'état de conscience
                    semble anormal.
                </p>

            </article>


            <article
                class="reason-card reveal"
                style="
                    --reason-color:#2563eb;
                    --reason-bg:#eff6ff;
                "
            >

                <span class="reason-number">
                    02
                </span>

                <div class="reason-icon">

                    <i class="bi bi-lungs-fill"></i>

                </div>

                <h3>
                    Difficulté à respirer
                </h3>

                <p>
                    Une respiration manifestement difficile,
                    inhabituelle, très irrégulière
                    ou qui semble absente.
                </p>

            </article>


            <article
                class="reason-card reveal"
                style="
                    --reason-color:#dc2626;
                    --reason-bg:#fef2f2;
                "
            >

                <span class="reason-number">
                    03
                </span>

                <div class="reason-icon">

                    <i class="bi bi-droplet-fill"></i>

                </div>

                <h3>
                    Saignement abondant
                </h3>

                <p>
                    Un saignement important,
                    difficile à contrôler
                    ou associé à une blessure
                    qui paraît sérieuse.
                </p>

            </article>


            <article
                class="reason-card reveal"
                style="
                    --reason-color:#7c3aed;
                    --reason-bg:#f5f3ff;
                "
            >

                <span class="reason-number">
                    04
                </span>

                <div class="reason-icon">

                    <i class="bi bi-person-fill-exclamation"></i>

                </div>

                <h3>
                    Traumatisme important
                </h3>

                <p>
                    Une chute sévère,
                    un accident, un choc important
                    ou une blessure dont les conséquences
                    paraissent préoccupantes.
                </p>

            </article>


            <article
                class="reason-card reveal"
                style="
                    --reason-color:#d97706;
                    --reason-bg:#fffbeb;
                "
            >

                <span class="reason-number">
                    05
                </span>

                <div class="reason-icon">

                    <i class="bi bi-heart-pulse-fill"></i>

                </div>

                <h3>
                    Douleur intense ou malaise important
                </h3>

                <p>
                    Une douleur très importante,
                    un malaise brutal ou une dégradation
                    notable de l'état général.
                </p>

            </article>


            <article
                class="reason-card reveal"
                style="
                    --reason-color:#0891b2;
                    --reason-bg:#ecfeff;
                "
            >

                <span class="reason-number">
                    06
                </span>

                <div class="reason-icon">

                    <i class="bi bi-question-circle-fill"></i>

                </div>

                <h3>
                    Autre situation inquiétante
                </h3>

                <p>
                    Une situation inhabituelle
                    qui vous paraît nécessiter
                    une assistance ou une évaluation
                    par le dispositif de secours.
                </p>

            </article>

        </div>

    </div>

</section>


{{-- ========================================================================
     OBSERVATIONS / PRÉ-TRIAGE
======================================================================== --}}

<section class="home-section observe-section">

    <div class="container">

        <div class="observe-grid">


            <div class="observe-visual reveal">

                <div class="observe-circle">

                    <div class="observe-heart">

                        <i class="bi bi-clipboard2-pulse-fill"></i>

                    </div>

                </div>

            </div>


            <div class="reveal">

                <div
                    class="section-eyebrow-v2"
                    style="color:#f87171;"
                >
                    Avant d'envoyer l'alerte
                </div>


                <h2 class="section-heading-v2 left">

                    Décrivez ce que vous
                    <span>observez réellement.</span>

                </h2>


                <p class="section-description-v2 left">

                    Le formulaire vous guide avec quelques observations
                    simples. Vous n'avez pas à déterminer vous-même
                    si la situation est « normale », « élevée »
                    ou « critique ».

                </p>


                <div class="observe-list">


                    <div
                        class="observe-item"
                        style="
                            --observe-color:#f87171;
                            --observe-bg:rgba(220,38,38,.13);
                        "
                    >

                        <div class="observe-item-icon">

                            <i class="bi bi-person-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Conscience
                            </strong>

                            <span>
                                La personne répond-elle normalement,
                                semble-t-elle confuse ou inconsciente ?
                            </span>

                        </div>

                    </div>


                    <div
                        class="observe-item"
                        style="
                            --observe-color:#60a5fa;
                            --observe-bg:rgba(37,99,235,.13);
                        "
                    >

                        <div class="observe-item-icon">

                            <i class="bi bi-lungs-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Respiration
                            </strong>

                            <span>
                                Paraît-elle normale,
                                difficile ou très anormale ?
                            </span>

                        </div>

                    </div>


                    <div
                        class="observe-item"
                        style="
                            --observe-color:#fb7185;
                            --observe-bg:rgba(244,63,94,.12);
                        "
                    >

                        <div class="observe-item-icon">

                            <i class="bi bi-droplet-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Saignement
                            </strong>

                            <span>
                                Y a-t-il un saignement
                                qui semble particulièrement important ?
                            </span>

                        </div>

                    </div>


                    <div
                        class="observe-item"
                        style="
                            --observe-color:#fbbf24;
                            --observe-bg:rgba(245,158,11,.12);
                        "
                    >

                        <div class="observe-item-icon">

                            <i class="bi bi-activity"></i>

                        </div>

                        <div>

                            <strong>
                                Douleur
                            </strong>

                            <span>
                                La personne signale-t-elle
                                une douleur particulièrement intense ?
                            </span>

                        </div>

                    </div>


                    <div
                        class="observe-item"
                        style="
                            --observe-color:#c084fc;
                            --observe-bg:rgba(168,85,247,.12);
                        "
                    >

                        <div class="observe-item-icon">

                            <i class="bi bi-person-fill-exclamation"></i>

                        </div>

                        <div>

                            <strong>
                                Traumatisme
                            </strong>

                            <span>
                                Y a-t-il eu une chute,
                                un accident ou un traumatisme important ?
                            </span>

                        </div>

                    </div>


                    <div
                        class="observe-item"
                        style="
                            --observe-color:#4ade80;
                            --observe-bg:rgba(34,197,94,.11);
                        "
                    >

                        <div class="observe-item-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Localisation
                            </strong>

                            <span>
                                Une position suffisamment précise
                                facilite l'orientation du secours.
                            </span>

                        </div>

                    </div>

                </div>


                <div class="triage-public-note">

                    <i class="bi bi-cpu-fill"></i>

                    <span>
                        À partir de ces observations structurées,
                        la plateforme effectue une pré-évaluation automatique
                        destinée à organiser la priorité de traitement.
                        Elle ne remplace pas une appréciation clinique professionnelle.
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- ========================================================================
     LA SOLUTION
======================================================================== --}}

<section
    class="home-section white"
    id="solution"
>

    <div class="container">

        <div class="text-center reveal">

            <div class="section-eyebrow-v2">
                La plateforme
            </div>


            <h2 class="section-heading-v2">

                Une chaîne numérique
                conçue autour du
                <span>signalement et du suivi.</span>

            </h2>


            <p class="section-description-v2">

                Les informations détaillées restent réservées
                aux personnes authentifiées et autorisées.
                La page publique présente uniquement
                le rôle général de la plateforme.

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
                    Signalement guidé
                </h3>

                <p>
                    Le formulaire recueille les informations essentielles
                    et des observations structurées sur l'état de la personne.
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

                    <i class="bi bi-clipboard2-pulse-fill"></i>

                </div>

                <h3>
                    Pré-évaluation automatique
                </h3>

                <p>
                    La priorité préliminaire est calculée
                    à partir des observations saisies,
                    plutôt que choisie arbitrairement par l'utilisateur.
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
                    Coordination des secours
                </h3>

                <p>
                    Les utilisateurs habilités disposent
                    des fonctions nécessaires pour organiser
                    le traitement opérationnel des alertes.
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

                    <i class="bi bi-geo-alt-fill"></i>

                </div>

                <h3>
                    Localisation
                </h3>

                <p>
                    Les coordonnées associées au signalement
                    permettent de situer la demande
                    dans le dispositif opérationnel.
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

                    <i class="bi bi-bell-fill"></i>

                </div>

                <h3>
                    Suivi ciblé
                </h3>

                <p>
                    Les informations de suivi sont transmises
                    aux utilisateurs concernés
                    dans leurs espaces authentifiés.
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

                    <i class="bi bi-shield-lock-fill"></i>

                </div>

                <h3>
                    Accès contrôlé
                </h3>

                <p>
                    Les données opérationnelles détaillées
                    ne sont pas exposées publiquement
                    et l'accès dépend du rôle de l'utilisateur.
                </p>

            </article>

        </div>

    </div>

</section>


{{-- ========================================================================
     FONCTIONNEMENT
======================================================================== --}}

<section
    class="home-section soft"
    id="fonctionnement"
>

    <div class="container">

        <div class="text-center reveal">

            <div class="section-eyebrow-v2">
                Fonctionnement
            </div>


            <h2 class="section-heading-v2">

                Du signalement au suivi
                en <span>quatre étapes simples.</span>

            </h2>


            <p class="section-description-v2">

                L'étudiant se concentre sur ce qu'il observe.
                La plateforme et les acteurs habilités
                prennent ensuite en charge le traitement opérationnel.

            </p>

        </div>


        <div class="workflow-grid">


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    01
                </span>

                <i
                    class="bi bi-pencil-square workflow-icon"
                ></i>

                <h3>
                    Signaler
                </h3>

                <p>
                    Décrire la situation,
                    répondre aux observations demandées
                    et transmettre une localisation utile.
                </p>

            </article>


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    02
                </span>

                <i
                    class="bi bi-clipboard2-pulse-fill workflow-icon"
                ></i>

                <h3>
                    Pré-évaluer
                </h3>

                <p>
                    Le système détermine automatiquement
                    une priorité préliminaire
                    à partir des observations structurées.
                </p>

            </article>


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    03
                </span>

                <i
                    class="bi bi-diagram-3-fill workflow-icon"
                ></i>

                <h3>
                    Coordonner
                </h3>

                <p>
                    Les acteurs habilités disposent
                    des informations nécessaires
                    pour organiser la réponse opérationnelle.
                </p>

            </article>


            <article class="workflow-step reveal">

                <span class="workflow-number">
                    04
                </span>

                <i
                    class="bi bi-broadcast-pin workflow-icon"
                ></i>

                <h3>
                    Suivre
                </h3>

                <p>
                    Une fois connecté,
                    l'utilisateur concerné peut suivre
                    les principales étapes de son alerte.
                </p>

            </article>

        </div>

    </div>

</section>


{{-- ========================================================================
     CONFIDENTIALITÉ
======================================================================== --}}

<section class="home-section white">

    <div class="container">

        <div class="trust-grid">


            <div class="trust-visual reveal">

                <div class="trust-circle-main">

                    <div class="trust-circle-inner">

                        <i class="bi bi-shield-lock-fill"></i>

                    </div>

                </div>


                <div class="floating-trust-card one">

                    <i class="bi bi-person-lock"></i>

                    <strong>
                        Accès contrôlé
                    </strong>

                    <span>
                        Les espaces et actions dépendent du rôle.
                    </span>

                </div>


                <div class="floating-trust-card two">

                    <i class="bi bi-eye-slash-fill"></i>

                    <strong>
                        Pas de données publiques
                    </strong>

                    <span>
                        Les alertes individuelles restent privées.
                    </span>

                </div>


                <div class="floating-trust-card three">

                    <i class="bi bi-bell"></i>

                    <strong>
                        Suivi ciblé
                    </strong>

                    <span>
                        Les événements vont aux utilisateurs concernés.
                    </span>

                </div>

            </div>


            <div class="reveal">

                <div class="section-eyebrow-v2">
                    Confidentialité
                </div>


                <h2 class="section-heading-v2 left">

                    L'accueil explique le service,
                    sans montrer les
                    <span>données opérationnelles.</span>

                </h2>


                <p class="section-description-v2 left">

                    Un visiteur n'a pas besoin de connaître
                    le nombre d'ambulances disponibles,
                    les équipes de garde,
                    l'activité des interventions
                    ou la situation actuelle du parc.

                    Ces informations appartiennent
                    aux espaces réservés aux utilisateurs autorisés.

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
                                disposent chacun des informations nécessaires
                                à leurs responsabilités.
                            </span>

                        </div>

                    </div>


                    <div class="trust-list-item">

                        <div class="trust-list-icon">

                            <i class="bi bi-incognito"></i>

                        </div>

                        <div>

                            <strong>
                                Aucune urgence individuelle sur l'accueil
                            </strong>

                            <span>
                                Aucun nom, position d'urgence,
                                véhicule engagé ou détail d'intervention
                                n'est présenté publiquement.
                            </span>

                        </div>

                    </div>


                    <div class="trust-list-item">

                        <div class="trust-list-icon">

                            <i class="bi bi-lock-fill"></i>

                        </div>

                        <div>

                            <strong>
                                Informations après authentification
                            </strong>

                            <span>
                                Les informations plus détaillées
                                sont accessibles uniquement
                                dans les espaces prévus pour les utilisateurs autorisés.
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
                    Accéder à Urgences UADB
                </div>


                <h2>

                    Signaler lorsque nécessaire.
                    Suivre dans un espace
                    <span>personnel et sécurisé.</span>

                </h2>


                <p>
                    Créez votre compte étudiant
                    pour accéder au formulaire d'alerte
                    et aux informations qui vous concernent.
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
                    Plateforme universitaire de signalement,
                    de coordination et de suivi
                    des situations d'urgence.
                </p>

            </div>


            <div>

                <div class="footer-title">
                    Navigation
                </div>


                <div class="footer-links">

                    <a href="#quand-alerter">
                        Quand alerter ?
                    </a>

                    <a href="#solution">
                        La plateforme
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

                        Informations détaillées protégées

                    </span>


                    <span>

                        <i class="bi bi-person-check-fill me-1"></i>

                        Accès selon le rôle utilisateur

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


        </div>

    </div>

</footer>


{{-- ========================================================================
     SCRIPTS
======================================================================== --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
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

        const elements =
            document.querySelectorAll(
                '.reveal'
            );


        if (
            !(
                'IntersectionObserver'
                in window
            )
        ) {
            elements.forEach(
                function (element) {
                    element.classList.add(
                        'visible'
                    );
                }
            );

            return;
        }


        const observer =
            new IntersectionObserver(
                function (entries) {

                    entries.forEach(
                        function (entry) {

                            if (
                                !entry.isIntersecting
                            ) {
                                return;
                            }


                            entry.target
                                .classList
                                .add(
                                    'visible'
                                );


                            observer.unobserve(
                                entry.target
                            );
                        }
                    );

                },
                {
                    threshold: .10
                }
            );


        elements.forEach(
            function (element) {

                observer.observe(
                    element
                );

            }
        );

    }
);
</script>


</body>

</html>