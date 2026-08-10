<!-- resources/views/auth/login.blade.php -->
@extends('layouts.app')

@section('title', 'Connexion - Gestion des Urgences')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
        --secondary: #E74C3C;
    }

    .login-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: linear-gradient(135deg, #bc3f3f 0%, #bc3f3f 50%, #bc3f3f 100%);
        position: relative;
        overflow: hidden;
    }

    /* ===== ANIMATION DE FOND ===== */
    .login-wrapper::before {
        content: '';
        position: absolute;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255, 59, 48, 0.1) 0%, transparent 70%);
        top: -200px;
        right: -200px;
        border-radius: 50%;
        animation: float-bg 8s ease-in-out infinite;
    }

    .login-wrapper::after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 59, 48, 0.08) 0%, transparent 70%);
        bottom: -150px;
        left: -150px;
        border-radius: 50%;
        animation: float-bg 10s ease-in-out infinite reverse;
    }

    @keyframes float-bg {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, -30px) scale(1.1); }
    }

    /* ===== AMBULANCE ANIMÉE ===== */
    .ambulance-icon-wrapper {
        position: relative;
        display: inline-block;
        animation: float-ambulance 3s ease-in-out infinite;
    }

    @keyframes float-ambulance {
        0%, 100% { transform: translateY(0px) rotate(-2deg); }
        50% { transform: translateY(-10px) rotate(2deg); }
    }

    .ambulance-icon-wrapper .pulse-ring {
        position: absolute;
        width: 80px;
        height: 80px;
        border: 2px solid rgba(255, 59, 48, 0.3);
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation: pulse-ring 2s ease-in-out infinite;
    }

    .ambulance-icon-wrapper .pulse-ring:nth-child(2) {
        animation-delay: 0.5s;
        width: 100px;
        height: 100px;
        border-color: rgba(255, 59, 48, 0.15);
    }

    @keyframes pulse-ring {
        0% { transform: translate(-50%, -50%) scale(0.8); opacity: 1; }
        100% { transform: translate(-50%, -50%) scale(1.5); opacity: 0; }
    }

    /* ===== CARTE DE CONNEXION ===== */
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 48px 40px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.05);
        position: relative;
        z-index: 10;
        max-width: 440px;
        width: 100%;
        transition: all 0.3s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.08);
    }

    /* ===== EN-TÊTE ===== */
    .login-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .login-header .icon-container {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(255, 59, 48, 0.15), rgba(214, 48, 49, 0.08));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        position: relative;
    }

    .login-header .icon-container i {
        font-size: 2.5rem;
        color: var(--primary);
        z-index: 2;
    }

    .login-header .icon-container .pulse-ring {
        position: absolute;
        width: 80px;
        height: 80px;
        border: 2px solid rgba(255, 59, 48, 0.3);
        border-radius: 50%;
        animation: pulse-ring 2s ease-in-out infinite;
    }

    .login-header .icon-container .pulse-ring:nth-child(2) {
        animation-delay: 0.5s;
        width: 100px;
        height: 100px;
        border-color: rgba(255, 59, 48, 0.15);
    }

    .login-header h2 {
        font-weight: 800;
        font-size: 1.8rem;
        color: #1a1a2e;
        margin-bottom: 4px;
    }

    .login-header h2 span {
        color: var(--primary);
    }

    .login-header p {
        color: #94a3b8;
        font-size: 0.95rem;
        margin-bottom: 0;
    }

    /* ===== BADGE URGENCE ===== */
    .urgence-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 6px 16px 6px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 16px;
    }

    .urgence-badge .dot {
        width: 8px;
        height: 8px;
        background: #FFD93D;
        border-radius: 50%;
        animation: pulse-dot 1.5s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
    }

    /* ===== FORMULAIRE ===== */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 0.85rem;
        color: #1a1a2e;
        margin-bottom: 6px;
    }

    .form-group label i {
        color: var(--primary);
        margin-right: 8px;
        width: 16px;
    }

    .form-control-login {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
        color: #1a1a2e;
    }

    .form-control-login:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.1);
    }

    .form-control-login.is-invalid {
        border-color: #EF4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    .form-control-login::placeholder {
        color: #94a3b8;
    }

    .input-group-login {
        position: relative;
    }

    .input-group-login .btn-toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px 8px;
        transition: all 0.3s ease;
    }

    .input-group-login .btn-toggle-password:hover {
        color: var(--primary);
    }

    /* ===== OPTIONS ===== */
    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .login-options .form-check {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .login-options .form-check input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--primary);
        cursor: pointer;
    }

    .login-options .form-check label {
        font-size: 0.85rem;
        color: #64748b;
        cursor: pointer;
        margin-bottom: 0;
    }

    .login-options .forgot-link {
        color: var(--primary);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .login-options .forgot-link:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    /* ===== BOUTON ===== */
    .btn-login-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn-login-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(255, 59, 48, 0.35);
    }

    .btn-login-submit:active {
        transform: scale(0.98);
    }

    .btn-login-submit i {
        margin-right: 10px;
    }

    .btn-login-submit .loading-spinner {
        display: none;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        margin: 0 auto;
    }

    .btn-login-submit.loading .loading-spinner {
        display: block;
    }

    .btn-login-submit.loading .btn-text {
        display: none;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* ===== INSCRIPTION LINK ===== */
    .register-link {
        text-align: center;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .register-link p {
        color: #64748b;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    .register-link a {
        color: var(--primary);
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .register-link a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

    /* ===== SEPARATEUR ===== */
    .divider {
        display: flex;
        align-items: center;
        gap: 16px;
        margin: 20px 0;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .divider span {
        color: #94a3b8;
        font-size: 0.8rem;
        font-weight: 500;
        white-space: nowrap;
    }

    /* ===== ALERTES ===== */
    .alert-custom {
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 0.9rem;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-custom.alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #065F46;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .alert-custom.alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #991B1B;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .alert-custom i {
        font-size: 1.1rem;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 576px) {
        .login-card {
            padding: 32px 20px;
            border-radius: 20px;
        }

        .login-header h2 {
            font-size: 1.5rem;
        }

        .login-header .icon-container {
            width: 60px;
            height: 60px;
        }

        .login-header .icon-container i {
            font-size: 2rem;
        }

        .login-options {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .btn-login-submit {
            padding: 12px;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 400px) {
        .login-card {
            padding: 24px 16px;
        }

        .urgence-badge {
            font-size: 0.6rem;
            padding: 4px 12px;
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-card animate__animated animate__fadeInUp">
        <!-- Badge Urgence -->
        <div class="text-center">
            <div class="urgence-badge">
                <span class="dot"></span>
                Service d'urgence 24/7
            </div>
        </div>

        <!-- En-tête -->
        <div class="login-header">
            <div class="icon-container">
                <div class="pulse-ring"></div>
                <div class="pulse-ring"></div>
                <i class="fas fa-ambulance"></i>
            </div>
            <h2>Bienvenue sur <span>Urgences UADB</span></h2>
            <p>Connectez-vous pour accéder à votre espace</p>
        </div>

        <!-- Messages -->
        @if(session('success'))
            <div class="alert-custom alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-custom alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <!-- Formulaire -->
        <form method="POST" action="{{ route('login.submit') }}" id="login-form">
            @csrf

            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i>Adresse email
                </label>
                <input id="email" type="email"
                       class="form-control-login @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}"
                       placeholder="exemple@udb.edu.sn"
                       required autofocus
                       autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i>Mot de passe
                </label>
                <div class="input-group-login">
                    <input id="password" type="password"
                           class="form-control-login @error('password') is-invalid @enderror"
                           name="password" placeholder="••••••••"
                           required
                           autocomplete="current-password">
                    <button type="button" class="btn-toggle-password" id="togglePassword" tabindex="-1">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="login-options">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label for="remember">Se souvenir de moi</label>
                </div>
                <a href="#" class="forgot-link">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="btn-login-submit" id="login-btn">
                <span class="btn-text">
                    <i class="fas fa-sign-in-alt"></i>Se connecter
                </span>
                <span class="loading-spinner"></span>
            </button>

            <div class="divider">
                <span>OU</span>
            </div>

            <div class="register-link">
                <p>
                    Pas encore de compte ?
                    <a href="{{ route('register') }}">
                        Créer un compte <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.getElementById('togglePassword');
        if (toggle) {
            toggle.addEventListener('click', function () {
                var input = document.getElementById('password');
                var icon = toggle.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        }

        var form = document.getElementById('login-form');
        if (form) {
            form.addEventListener('submit', function () {
                var btn = document.getElementById('login-btn');
                if (btn) {
                    btn.classList.add('loading');
                    // Ne pas désactiver le bouton : certains navigateurs
                    // n'envoient alors plus correctement le formulaire.
                }
            });
        }
    });
</script>
@endpush
@endsection
