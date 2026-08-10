<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Système de gestion des urgences et ambulances">
    <meta name="author" content="UDB">
    <title>@yield('title', 'Gestion des Urgences - UDB')</title>

    <!-- Security Headers -->
    <meta http-equiv="Content-Security-Policy" content="
    default-src 'self' https: 'unsafe-inline' 'unsafe-eval';
    img-src 'self' data: https:;
    connect-src 'self' https: wss://ws-mt1.pusher.com https://ws-mt1.pusher.com;
    script-src 'self' https: 'unsafe-inline' 'unsafe-eval' https://js.pusher.com;
    style-src 'self' https: 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com;
    font-src 'self' https: data: https://fonts.gstatic.com;
">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    <meta name="referrer" content="strict-origin-when-cross-origin">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" />

    <!-- Pusher (pour les notifications en temps réel) -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --primary: #DC2626;
            --primary-dark: #B91C1C;
            --primary-light: #EF4444;
            --secondary: #7C3AED;
            --success: #059669;
            --danger: #DC2626;
            --warning: #D97706;
            --info: #0284C7;
            --dark: #1E293B;
            --gray: #64748B;
            --light: #F1F5F9;
            --white: #FFFFFF;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            --radius: 20px;
            --radius-sm: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F8FAFC;
            color: var(--dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .navbar-custom {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(220, 38, 38, 0.35);
            position: sticky;
            top: 0;
            z-index: 1050;
        }

        .navbar-custom .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-custom .navbar-brand i {
            font-size: 1.8rem;
        }

        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 600;
            padding: 10px 18px !important;
            border-radius: var(--radius-sm);
            transition: var(--transition);
        }

        .navbar-custom .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white !important;
            transform: translateY(-2px);
        }

        .navbar-custom .nav-link i {
            margin-right: 8px;
        }

        .navbar-custom .dropdown-menu {
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-xl);
            padding: 12px;
            margin-top: 12px;
        }

        .navbar-custom .dropdown-item {
            border-radius: var(--radius-sm);
            padding: 12px 18px;
            font-weight: 600;
            transition: var(--transition);
        }

        .navbar-custom .dropdown-item:hover {
            background: var(--light);
            color: #DC2626;
        }

        .navbar-custom .dropdown-item i {
            width: 20px;
            margin-right: 12px;
            color: var(--gray);
        }

        .navbar-custom .dropdown-item:hover i {
            color: #DC2626;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            border: 2px solid rgba(255,255,255,0.3);
            transition: var(--transition);
        }

        .user-avatar:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }

        /* Responsive Navbar */
        @media (max-width: 992px) {
            .navbar-custom .navbar-brand {
                font-size: 1.3rem;
            }

            .navbar-custom .navbar-brand i {
                font-size: 1.5rem;
            }

            .navbar-custom .nav-link {
                padding: 8px 14px !important;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 768px) {
            .navbar-custom {
                padding: 8px 0;
            }

            .navbar-custom .navbar-brand {
                font-size: 1.2rem;
            }

            .navbar-custom .navbar-brand i {
                font-size: 1.4rem;
            }

            .user-avatar {
                width: 36px;
                height: 36px;
            }
        }

        @media (max-width: 576px) {
            .navbar-custom .navbar-brand {
                font-size: 1.1rem;
            }

            .navbar-custom .navbar-brand i {
                font-size: 1.3rem;
            }

            .navbar-custom .nav-link {
                padding: 6px 12px !important;
                font-size: 0.85rem;
            }
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: white;
            border-radius: var(--radius);
            padding: 24px 16px;
            box-shadow: var(--shadow);
            position: sticky;
            top: 90px;
            transition: var(--transition);
        }

        .sidebar .nav-link {
            color: var(--gray);
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            transition: var(--transition);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .nav-link i {
            width: 20px;
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .sidebar .nav-link:hover {
            background: var(--light);
            color: #DC2626;
            transform: translateX(4px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            color: white;
            box-shadow: var(--shadow);
        }

        .sidebar .nav-link.active i {
            color: white;
        }

        .sidebar .nav-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--gray);
            padding: 16px 16px 8px;
            font-weight: 700;
        }

        /* Responsive Sidebar */
        @media (max-width: 992px) {
            .sidebar {
                padding: 20px 12px;
            }

            .sidebar .nav-link {
                padding: 10px 14px;
                font-size: 0.9rem;
            }

            .sidebar .nav-link i {
                font-size: 1rem;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                padding: 16px 10px;
                top: 80px;
            }

            .sidebar .nav-link {
                padding: 8px 12px;
                font-size: 0.85rem;
            }

            .sidebar .nav-link i {
                font-size: 0.9rem;
                width: 18px;
            }

            .sidebar .nav-section {
                padding: 12px 12px 6px;
                font-size: 0.65rem;
            }
        }

        /* ===== CARDS ===== */
        .card-modern {
            background: white;
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            overflow: hidden;
        }

        .card-modern:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .card-modern .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px 24px;
            font-weight: 600;
        }

        .card-modern .card-body {
            padding: 24px;
        }

        /* ===== STATS CARDS ===== */
        .stat-card {
            padding: 24px;
            border-radius: var(--radius);
            color: white;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 16px;
            top: 16px;
            font-size: 3rem;
            opacity: 0.15;
        }

        .stat-card .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-card .stat-label {
            font-size: 0.85rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .stat-card .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: rgba(255,255,255,0.2);
            margin-top: 8px;
        }

        /* ===== BUTTONS ===== */
        .btn-gradient-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-gradient-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
        }

        .btn-gradient-danger {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-gradient-danger:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
        }

        .btn-outline-primary-custom {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-outline-primary-custom:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* ===== BADGES ===== */
        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-status.badge-envoyee { background: #FEF3C7; color: #92400E; }
        .badge-status.badge-recue { background: #DBEAFE; color: #1E40AF; }
        .badge-status.badge-en_route { background: #D1FAE5; color: #065F46; }
        .badge-status.badge-arrivee { background: #A7F3D0; color: #065F46; }
        .badge-status.badge-terminee { background: #E5E7EB; color: #374151; }
        .badge-status.badge-annulee { background: #FEE2E2; color: #991B1B; }

        /* ===== TABLES ===== */
        .table-modern {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-modern thead th {
            border: none;
            background: var(--light);
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray);
        }

        .table-modern tbody tr {
            background: white;
            border-radius: var(--radius-sm);
            transition: var(--transition);
        }

        .table-modern tbody tr:hover {
            box-shadow: var(--shadow);
            transform: scale(1.01);
        }

        .table-modern tbody td {
            padding: 16px;
            border: none;
            vertical-align: middle;
        }

        /* ===== FORMULAIRE ===== */
        .form-control-modern {
            border: 2px solid #E2E8F0;
            border-radius: var(--radius-sm);
            padding: 12px 16px;
            font-weight: 500;
            transition: var(--transition);
        }

        .form-control-modern:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.1);
        }

        .form-control-modern.is-invalid {
            border-color: var(--danger);
        }

        .form-label-modern {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: var(--dark);
        }

        /* ===== ANIMATIONS ===== */
        .fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-in-right {
            animation: slideInRight 0.5s ease forwards;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                top: 0;
                margin-bottom: 20px;
            }

            .stat-card .stat-number {
                font-size: 1.8rem;
            }

            .navbar-custom .navbar-brand {
                font-size: 1.2rem;
            }

            .table-modern {
                font-size: 0.85rem;
            }

            .table-modern tbody td {
                padding: 12px;
            }
        }

        @media (max-width: 576px) {
            .stat-card {
                padding: 16px;
            }

            .stat-card .stat-number {
                font-size: 1.5rem;
            }

            .card-modern .card-body {
                padding: 16px;
            }

            .btn-gradient-primary,
            .btn-gradient-danger {
                padding: 8px 16px;
                font-size: 0.85rem;
            }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* ===== GLASS MORPHISM ===== */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* ===== ALERTE URGENCE ===== */
        .urgence-pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            70% { box-shadow: 0 0 0 20px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* ===== MAP CONTAINER ===== */
        #map {
            height: 400px;
            border-radius: var(--radius);
            overflow: hidden;
        }

        @media (max-width: 768px) {
            #map {
                height: 300px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- ===== HEADER ===== -->
    <nav class="navbar navbar-custom navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-ambulance"></i>
                <span>Urgences Ambulances</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item d-none d-lg-block">
                            <span class="text-white-50 me-3">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ now()->format('d/m/Y H:i') }}
                            </span>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="fas fa-user"></i> Profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('notifications.index') }}">
                                        <i class="fas fa-bell"></i> Notifications
                                        <span class="badge bg-danger ms-2" id="notif-count">0</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i> Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i> Inscription
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== CONTENU PRINCIPAL ===== -->
    <main class="py-4">
        <div class="container">
            <div class="row">
                @auth
                    <!-- Sidebar -->
                    <div class="col-lg-3 mb-4">
                        <div class="sidebar">
                            <nav class="nav flex-column">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fas fa-th-large"></i> Tableau de bord
                                </a>

                                @if(auth()->user()->role === 'etudiant')
                                    <a class="nav-link {{ request()->routeIs('alertes.create') ? 'active' : '' }}" href="{{ route('alertes.create') }}">
                                        <i class="fas fa-exclamation-triangle text-danger"></i> Nouvelle alerte
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('alertes.historique') ? 'active' : '' }}" href="{{ route('alertes.historique') }}">
                                        <i class="fas fa-history"></i> Historique
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'ambulancier')
                                    <a class="nav-link {{ request()->routeIs('alertes.en-cours') ? 'active' : '' }}" href="{{ route('alertes.en-cours') }}">
                                        <i class="fas fa-truck-medical"></i> Interventions
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('ambulances.index') ? 'active' : '' }}" href="{{ route('ambulances.index') }}">
                                        <i class="fas fa-ambulance"></i> Mes ambulances
                                    </a>
                                @endif

                                @if(auth()->user()->role === 'administrateur')
                                    <div class="nav-section">Administration</div>
                                    <a class="nav-link {{ request()->routeIs('etudiants.index') ? 'active' : '' }}" href="{{ route('etudiants.index') }}">
                                        <i class="fas fa-users"></i> Étudiants
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('ambulanciers.index') ? 'active' : '' }}" href="{{ route('ambulanciers.index') }}">
                                        <i class="fas fa-user-nurse"></i> Ambulanciers
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('ambulances.index') ? 'active' : '' }}" href="{{ route('ambulances.index') }}">
                                        <i class="fas fa-truck-medical"></i> Ambulances
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('alertes.index') ? 'active' : '' }}" href="{{ route('alertes.index') }}">
                                        <i class="fas fa-list"></i> Alertes
                                    </a>
                                    <a class="nav-link {{ request()->routeIs('statistiques.index') ? 'active' : '' }}" href="{{ route('statistiques.index') }}">
                                        <i class="fas fa-chart-bar"></i> Statistiques
                                    </a>
                                @endif
                            </nav>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="col-lg-9">
                        <!-- Messages flash -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- ✅ CORRECTION ICI : Vérification que $errors existe -->
                        @if(isset($errors) && $errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                Veuillez corriger les erreurs ci-dessous
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                <ul class="mt-2 mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                @else
                    <div class="col-12">
                        @yield('content')
                    </div>
                @endauth
            </div>
        </div>
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-white border-top py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="text-muted">
                        &copy; {{ date('Y') }} Université de Bambey
                        <span class="d-none d-sm-inline">- Gestion des Urgences</span>
                    </span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="text-muted">
                        <i class="fas fa-code me-1"></i> Développé avec
                        <i class="fas fa-heart text-danger mx-1"></i>
                        par <strong>UDB Dev Team</strong>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @include('partials.notification')

    <script>
        // ===== SECURITY: Prevent back navigation after logout =====
        (function() {
            @if(!auth()->check())
            // Clear history when not authenticated
            window.history.pushState(null, "", window.location.href);
            window.onpopstate = function() {
                window.history.pushState(null, "", window.location.href);
                window.location.href = '/login';
            };
            @endif
        })();

        // ===== GLOBAL VARIABLES =====
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}',
            user: @json(auth()->user()),
            baseUrl: '{{ config('app.url') }}'
        };

        // ===== TOAST NOTIFICATION =====
        function showToast(message, type = 'success') {
            const colors = {
                success: '#10B981',
                danger: '#EF4444',
                warning: '#F59E0B',
                info: '#3B82F6'
            };

            const icons = {
                success: 'fa-check-circle',
                danger: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };

            const html = `
                <div class="toast align-items-center text-white border-0 mb-2 slide-in-right" style="background: ${colors[type]};">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${icons[type]} me-2"></i>
                            ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;

            const container = $('#toast-container');
            if (!container.length) {
                $('body').append('<div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index:9999;"></div>');
            }

            const toast = $(html);
            $('#toast-container').prepend(toast);
            const bsToast = new bootstrap.Toast(toast[0], { autohide: true, delay: 4000 });
            bsToast.show();
        }

        // ===== NOTIFICATION PERMISSION =====
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    </script>

    @stack('scripts')
</body>
</html>
