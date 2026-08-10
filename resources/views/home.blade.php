<!-- resources/views/home.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Urgences - Université de Bambey</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (remplace Font Awesome) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --primary: #FF3B30;
            --primary-dark: #D63031;
            --primary-light: #FF6B6B;
            --secondary: #E74C3C;
            --success: #10B981;
            --danger: #FF3B30;
            --dark: #1E293B;
            --gray: #94A3B8;
            --light: #FEF2F2;
            --white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F8FAFC;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* ===== PULSE ANIMATION ===== */
        @keyframes pulse-ring {
            0% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.1); opacity: 0.4; }
            100% { transform: scale(1); opacity: 0.8; }
        }

        .pulse-ring {
            animation: pulse-ring 2s ease-in-out infinite;
        }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 16px 0;
            box-shadow: 0 4px 30px rgba(255, 59, 48, 0.4);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-custom .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
        }

        .navbar-custom .navbar-brand i {
            font-size: 1.8rem;
            margin-right: 10px;
        }

        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            padding: 8px 20px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-custom .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white !important;
            transform: translateY(-2px);
        }

        .btn-login {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            color: white !important;
            border-radius: 30px;
            padding: 8px 24px !important;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: white;
            color: var(--primary) !important;
            border-color: white;
        }

        .btn-register {
            background: transparent;
            color: var(--primary) !important;
            border-radius: 30px;
            padding: 8px 24px !important;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .btn-register:hover {
            background: white;
            color: var(--primary) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-color: white;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.03);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            color: white;
            line-height: 1.2;
        }

        .hero-title .highlight {
            color: #FFD93D;
            position: relative;
        }

        .hero-title .highlight::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 4px;
            background: #FFD93D;
            border-radius: 2px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.85);
            max-width: 500px;
            line-height: 1.8;
        }

        .hero-image {
            animation: float-ambulance 4s ease-in-out infinite;
        }

        @keyframes float-ambulance {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .btn-hero {
            background: white;
            color: var(--primary) !important;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
        }

        .btn-hero:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
            color: var(--primary-dark) !important;
        }

        .btn-hero-outline {
            border: 2px solid rgba(255,255,255,0.3);
            color: white !important;
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
        }

        .btn-hero-outline:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-3px);
            border-color: white;
        }

        /* ===== STATS SECTION ===== */
        .stats-section {
            background: white;
            padding: 60px 0;
            margin-top: -40px;
            position: relative;
            z-index: 10;
            border-radius: 40px 40px 0 0;
            box-shadow: 0 -10px 40px rgba(0,0,0,0.05);
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            transition: all 0.3s ease;
            border-radius: 16px;
        }

        .stat-item:hover {
            background: var(--light);
            transform: translateY(-5px);
        }

        .stat-item .number {
            font-size: 3rem;
            font-weight: 900;
            color: var(--primary);
            display: block;
        }

        .stat-item .label {
            color: var(--gray);
            font-weight: 500;
            font-size: 0.95rem;
        }

        .stat-item .icon {
            font-size: 2.5rem;
            color: var(--primary);
            opacity: 0.3;
            margin-bottom: 10px;
            display: block;
        }

        /* ===== FEATURES ===== */
        .features-section {
            padding: 80px 0;
            background: var(--light);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-title .highlight {
            color: var(--primary);
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
            border-bottom: 4px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(255, 59, 48, 0.15);
            border-bottom-color: var(--primary);
        }

        .feature-card .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(255,59,48,0.1), rgba(214,48,49,0.1));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .feature-card:hover .icon-wrapper {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            transform: scale(1.05);
        }

        .feature-card h5 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        /* ===== HOW IT WORKS ===== */
        .how-it-works {
            padding: 80px 0;
            background: white;
        }

        .step-card {
            text-align: center;
            padding: 30px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .step-card:hover {
            background: var(--light);
            transform: translateY(-5px);
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 20px;
            box-shadow: 0 8px 25px rgba(255, 59, 48, 0.3);
        }

        /* ===== TESTIMONIALS ===== */
        .testimonials {
            padding: 80px 0;
            background: var(--light);
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.1);
        }

        .testimonial-card .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .testimonial-card .quote-icon {
            color: var(--primary);
            opacity: 0.2;
            font-size: 2rem;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '🚨';
            position: absolute;
            font-size: 20rem;
            opacity: 0.05;
            right: -50px;
            top: -50px;
        }

        .cta-section h2 {
            font-size: 3rem;
            font-weight: 900;
        }

        .cta-image {
            animation: float-ambulance 4s ease-in-out infinite;
        }

        .btn-cta {
            background: white;
            color: var(--primary) !important;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .btn-cta:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            color: var(--primary-dark) !important;
        }

        .btn-cta-outline {
            background: transparent;
            color: white !important;
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 2px solid rgba(255,255,255,0.4);
        }

        .btn-cta-outline:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-3px);
            border-color: white;
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--dark);
            color: rgba(255,255,255,0.7);
            padding: 40px 0;
        }

        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: white;
        }

        .footer .brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
        }

        .footer .brand i {
            color: var(--primary);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-section {
                padding: 60px 0;
            }

            .stat-item .number {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .stat-item {
                padding: 10px;
            }

            .stat-item .number {
                font-size: 1.8rem;
            }

            .cta-section h2 {
                font-size: 2rem;
            }

            .cta-section {
                text-align: center;
            }

            .hero-image img {
                max-width: 250px !important;
            }

            .cta-image img {
                max-width: 200px !important;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }

            .btn-hero {
                padding: 14px 30px;
                font-size: 1rem;
            }

            .navbar-custom .navbar-brand {
                font-size: 1.2rem;
            }

            .hero-image img {
                max-width: 200px !important;
            }

            .cta-image img {
                max-width: 150px !important;
            }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-custom navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-ambulance"></i>
                Urgences Ambulance
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fonctionnalités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">Comment ça marche</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-login" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-register" href="{{ route('register') }}">
                            <i class="bi bi-person-plus-fill me-1"></i> S'inscrire
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="animate__animated animate__fadeInUp">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-white text-danger px-3 py-2 rounded-pill">
                                <i class="bi bi-circle-fill text-danger me-1 pulse-ring"></i>
                                INTERVENTION 24/7
                            </span>
                        </div>
                        <h1 class="hero-title">
                            Gestion des <span class="highlight">Urgences</span><br>
                            Université de Bambey
                        </h1>
                        <p class="hero-subtitle">
                            Une plateforme moderne pour signaler et gérer les urgences
                            en temps réel. Rapide, précis et efficace.
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="{{ route('register') }}" class="btn-hero">
                                <i class="bi bi-rocket-takeoff-fill me-2"></i> Commencer
                            </a>
                            <a href="#features" class="btn-hero-outline">
                                <i class="bi bi-play-circle-fill me-2"></i> En savoir plus
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    <div class="hero-image">
                        <img src="{{ asset('medical.png') }}"
                             alt="Ambulance"
                             class="img-fluid"
                             style="max-width: 400px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.2));">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS SECTION ===== -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="stat-item animate__animated animate__fadeInUp">
                        <i class="bi bi-exclamation-triangle-fill icon"></i>
                        <span class="number counter">{{ $stats['alertes_total'] ?? 0 }}</span>
                        <span class="label">Alertes totales</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                        <i class="bi bi-clock-fill icon"></i>
                        <span class="number counter">{{ $stats['alertes_aujourdhui'] ?? 0 }}</span>
                        <span class="label">Alertes aujourd'hui</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <i class="bi bi-truck icon"></i>
                        <span class="number counter">{{ $stats['ambulances_disponibles'] ?? 0 }}</span>
                        <span class="label">Ambulances disponibles</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                        <i class="bi bi-person-graduate icon"></i>
                        <span class="number counter">{{ $stats['etudiants_total'] ?? 0 }}</span>
                        <span class="label">Étudiants inscrits</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES SECTION ===== -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">
                    Fonctionnalités <span class="highlight">essentielles</span>
                </h2>
                <p class="section-subtitle">Une solution complète pour la gestion des urgences</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card animate__animated animate__fadeInUp">
                        <div class="icon-wrapper">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h5>Signalement rapide</h5>
                        <p>Envoyez une alerte en quelques secondes depuis votre smartphone avec géolocalisation automatique.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                        <div class="icon-wrapper">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h5>Géolocalisation précise</h5>
                        <p>Localisation GPS en temps réel pour une intervention rapide et efficace.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <div class="icon-wrapper">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h5>Suivi en temps réel</h5>
                        <p>Suivez l'ambulance en direct sur la carte et recevez des notifications à chaque étape.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s;">
                        <div class="icon-wrapper">
                            <i class="bi bi-file-medical-fill"></i>
                        </div>
                        <h5>Informations médicales</h5>
                        <p>Transmettez les symptômes et l'état du patient pour une préparation optimale.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                        <div class="icon-wrapper">
                            <i class="bi bi-bar-chart-fill"></i>
                        </div>
                        <h5>Statistiques avancées</h5>
                        <p>Analysez les données, suivez les tendances et optimisez les ressources.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card animate__animated animate__fadeInUp" style="animation-delay: 0.5s;">
                        <div class="icon-wrapper">
                            <i class="bi bi-shield-fill"></i>
                        </div>
                        <h5>Sécurisé et fiable</h5>
                        <p>Authentification sécurisée, protection des données et traçabilité complète.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== HOW IT WORKS ===== -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">
                    Comment ça <span class="highlight">marche</span>
                </h2>
                <p class="section-subtitle">3 étapes simples pour sauver des vies</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card animate__animated animate__fadeInUp">
                        <div class="step-number">1</div>
                        <h5>Signalez l'urgence</h5>
                        <p>Décrivez l'état de la victime et envoyez votre position GPS en un clic.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                        <div class="step-number">2</div>
                        <h5>Prise en charge</h5>
                        <p>L'ambulance la plus proche reçoit l'alerte et se rend sur place immédiatement.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <div class="step-number">3</div>
                        <h5>Intervention</h5>
                        <p>Suivez l'intervention en temps réel et recevez une confirmation de prise en charge.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section class="testimonials">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">
                    Ils nous <span class="highlight">font confiance</span>
                </h2>
                <p class="section-subtitle">Ce que nos utilisateurs disent de nous</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card animate__animated animate__fadeInUp">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar">FD</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Fallou Diop</h6>
                                <small class="text-muted">Étudiant, M1 Informatique</small>
                            </div>
                        </div>
                        <p class="mb-0">"Une application incroyable qui a sauvé la vie d'un ami. La réactivité est impressionnante !"</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar">AS</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Aminata Sall</h6>
                                <small class="text-muted">Étudiante, L3 Mathématiques</small>
                            </div>
                        </div>
                        <p class="mb-0">"L'interface est intuitive et la géolocalisation précise. Je me sens en sécurité sur le campus."</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="avatar">MD</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Dr. Moussa Diagne</h6>
                                <small class="text-muted">Ambulancier</small>
                            </div>
                        </div>
                        <p class="mb-0">"Un outil essentiel qui nous permet d'intervenir plus rapidement et d'être mieux préparés."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA SECTION ===== -->
    <section class="cta-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="animate__animated animate__fadeInUp">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-white text-danger px-3 py-2 rounded-pill">
                                <i class="bi bi-circle-fill text-danger me-1 pulse-ring"></i>
                                URGENCE 24/7
                            </span>
                        </div>
                        <h2>Prêt à faire la <span style="color: #FFD93D;">différence</span> ?</h2>
                        <p class="mb-4" style="font-size: 1.2rem; color: rgba(255,255,255,0.85);">
                            Rejoignez-nous et contribuez à la sécurité de notre communauté universitaire.
                            <br>Chaque seconde compte.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('register') }}" class="btn-cta">
                                <i class="bi bi-person-plus-fill me-2"></i> Créer un compte
                            </a>
                            <a href="{{ route('login') }}" class="btn-cta-outline">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center d-none d-lg-block">
                    <div class="cta-image animate__animated animate__fadeInRight">
                        <img src="{{ asset('medical.png') }}"
                             alt="Ambulance"
                             class="img-fluid"
                             style="max-width: 280px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="brand">
                        <i class="bi bi-ambulance me-2"></i>Urgences UDB
                    </h5>
                    <p class="mt-2">Plateforme de gestion des urgences de l'Université de Bambey.</p>
                    <div class="mt-3">
                        <a href="#" class="me-3"><i class="bi bi-facebook fa-lg"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-twitter-x fa-lg"></i></a>
                        <a href="#" class="me-3"><i class="bi bi-linkedin fa-lg"></i></a>
                        <a href="#"><i class="bi bi-youtube fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h6 class="text-white fw-bold">Navigation</h6>
                    <ul class="list-unstyled">
                        <li><a href="#features">Fonctionnalités</a></li>
                        <li><a href="#how-it-works">Comment ça marche</a></li>
                        <li><a href="{{ route('login') }}">Connexion</a></li>
                        <li><a href="{{ route('register') }}">Inscription</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold">Contact</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-envelope-fill me-2"></i> urgence@uadb.edu.sn</li>
                        <li><i class="bi bi-telephone-fill me-2"></i> +221 33 951 00 00</li>
                        <li><i class="bi bi-geo-alt-fill me-2"></i> Université de Bambey, Sénégal</li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-white fw-bold">Liens utiles</h6>
                    <ul class="list-unstyled">
                        <li><a href="#">À propos</a></li>
                        <li><a href="#">Conditions d'utilisation</a></li>
                        <li><a href="#">Politique de confidentialité</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <div class="text-center">
                <small>&copy; {{ date('Y') }} Université de Bambey - Tous droits réservés</small>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Animation des compteurs
        $(document).ready(function() {
            $('.counter').each(function() {
                const $this = $(this);
                const countTo = parseInt($this.text());
                let current = 0;
                const increment = Math.ceil(countTo / 60);
                const duration = 2000;
                const stepTime = Math.floor(duration / 60);

                if (countTo > 0) {
                    $({ countNum: 0 }).animate({
                        countNum: countTo
                    }, {
                        duration: duration,
                        easing: 'swing',
                        step: function() {
                            $this.text(Math.floor(this.countNum));
                        },
                        complete: function() {
                            $this.text(countTo);
                        }
                    });
                }
            });

            // Navbar scroll effect
            $(window).scroll(function() {
                if ($(this).scrollTop() > 100) {
                    $('.navbar-custom').addClass('shadow-lg');
                } else {
                    $('.navbar-custom').removeClass('shadow-lg');
                }
            });
        });
    </script>
</body>
</html>
