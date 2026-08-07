<!-- resources/views/auth/register.blade.php -->
@extends('layouts.app')

@section('title', 'Inscription Étudiant - Gestion des Urgences')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
    }

    .register-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 20px;
        background: linear-gradient(135deg, #1a0a0a 0%, #2d0b0b 35%, #1a0a0a 100%);
        position: relative;
        overflow: hidden;
    }

    .register-wrapper::before {
        content: '';
        position: absolute;
        width: 700px; height: 700px;
        background: radial-gradient(circle, rgba(255,59,48,0.12) 0%, transparent 70%);
        top: -250px; right: -250px;
        border-radius: 50%;
        animation: float-bg 10s ease-in-out infinite;
    }

    .register-wrapper::after {
        content: '';
        position: absolute;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(255,59,48,0.08) 0%, transparent 70%);
        bottom: -200px; left: -200px;
        border-radius: 50%;
        animation: float-bg 12s ease-in-out infinite reverse;
    }

    @keyframes float-bg {
        0%, 100% { transform: translate(0,0) scale(1); }
        50%       { transform: translate(40px,-40px) scale(1.1); }
    }

    /* CARD */
    .register-card {
        background: rgba(255,255,255,0.97);
        border-radius: 28px;
        padding: 48px 48px 40px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.5);
        position: relative; z-index: 10;
        max-width: 800px; width: 100%;
        animation: slideUp 0.55s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* HEADER */
    .reg-header {
        text-align: center;
        margin-bottom: 36px;
    }

    .reg-header .icon-wrap {
        width: 88px; height: 88px;
        background: linear-gradient(135deg, rgba(255,59,48,0.15), rgba(214,48,49,0.06));
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        position: relative;
    }

    .reg-header .icon-wrap i {
        font-size: 2.5rem; color: var(--primary); position: relative; z-index: 2;
    }

    .reg-header .icon-wrap .ring {
        position: absolute; inset: -8px;
        border: 2px solid rgba(255,59,48,0.22);
        border-radius: 50%;
        animation: pring 2s ease-in-out infinite;
    }

    .reg-header .icon-wrap .ring:nth-child(2) {
        inset: -20px;
        border-color: rgba(255,59,48,0.10);
        animation-delay: 0.5s;
    }

    @keyframes pring {
        0%, 100% { transform: scale(1); opacity: 1; }
        50%       { transform: scale(1.06); opacity: 0.4; }
    }

    .reg-header h2 {
        font-weight: 800; font-size: 1.9rem;
        color: #1a1a2e; margin-bottom: 6px;
    }

    .reg-header h2 span { color: var(--primary); }
    .reg-header .sub { color: #64748b; font-size: 0.92rem; }

    /* BADGE */
    .badge-urg {
        display: inline-flex; align-items: center; gap: 8px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white; padding: 6px 18px; border-radius: 20px;
        font-size: 0.68rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.08em;
        margin-bottom: 18px;
    }

    .badge-urg .dot {
        width: 8px; height: 8px; background: #FFD93D;
        border-radius: 50%;
        animation: blink 1.5s ease-in-out infinite;
    }

    @keyframes blink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.3; transform: scale(0.7); }
    }

    /* SECTION DIVIDER */
    .sec-div {
        display: flex; align-items: center; gap: 12px;
        margin: 22px 0 14px;
    }

    .sec-div .line {
        flex: 1; height: 1px;
        background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
    }

    .sec-div .lbl {
        font-size: 0.7rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.1em;
        color: #94a3b8; white-space: nowrap;
        display: flex; align-items: center; gap: 6px;
    }

    .sec-div .lbl i { color: var(--primary); font-size: 0.78rem; }

    /* FORM CONTROLS */
    .fgroup { margin-bottom: 16px; }

    .fgroup label {
        display: block; font-weight: 600;
        font-size: 0.81rem; color: #374151; margin-bottom: 6px;
    }

    .fgroup label .req { color: var(--primary); margin-left: 2px; }
    .fgroup label i { color: var(--primary); margin-right: 7px; width: 14px; font-size: 0.84rem; }

    .fctl {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.91rem;
        transition: all 0.25s ease;
        background: #f8fafc; color: #1a1a2e;
        font-family: inherit;
    }

    .fctl:focus {
        border-color: var(--primary); background: white;
        outline: none; box-shadow: 0 0 0 4px rgba(255,59,48,0.10);
    }

    .fctl.is-invalid {
        border-color: #EF4444; background: #fff5f5;
        box-shadow: 0 0 0 4px rgba(239,68,68,0.08);
    }

    .fctl::placeholder { color: #cbd5e1; }

    select.fctl {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 42px; cursor: pointer;
    }

    /* PASSWORD GROUP */
    .pw-wrap { position: relative; }
    .pw-wrap .fctl { padding-right: 46px; }

    .pw-toggle {
        position: absolute; right: 12px; top: 50%;
        transform: translateY(-50%);
        background: none; border: none;
        color: #94a3b8; cursor: pointer; padding: 4px;
        transition: color 0.2s;
    }

    .pw-toggle:hover { color: var(--primary); }

    /* STRENGTH */
    .pw-bars { display: flex; gap: 4px; margin-top: 6px; }
    .pw-bars .b {
        flex: 1; height: 3px; border-radius: 2px;
        background: #e2e8f0; transition: background 0.3s;
    }

    .pw-lbl { font-size: 0.7rem; color: #94a3b8; margin-top: 4px; }

    /* BUTTON */
    .btn-reg {
        width: 100%; padding: 15px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white; border: none; border-radius: 14px;
        font-weight: 700; font-size: 1rem; letter-spacing: 0.02em;
        cursor: pointer; transition: all 0.3s ease;
        position: relative; overflow: hidden;
        margin-top: 10px;
    }

    .btn-reg::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
        opacity: 0; transition: opacity 0.3s;
    }

    .btn-reg:hover { transform: translateY(-2px); box-shadow: 0 14px 35px rgba(255,59,48,0.38); }
    .btn-reg:hover::before { opacity: 1; }
    .btn-reg:active { transform: scale(0.98); }
    .btn-reg i { margin-right: 10px; }

    .btn-reg .spin-icon {
        display: none; width: 20px; height: 20px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: white; border-radius: 50%;
        animation: spin 0.8s linear infinite; margin: 0 auto;
    }

    .btn-reg.loading .spin-icon { display: block; }
    .btn-reg.loading .lbl-txt { display: none; }

    @keyframes spin { to { transform: rotate(360deg); } }

    /* ALERTS */
    .alert-r {
        padding: 12px 16px; border-radius: 12px;
        font-size: 0.87rem; margin-bottom: 20px;
        display: flex; align-items: flex-start; gap: 10px; line-height: 1.5;
    }

    .alert-r.ok  { background: rgba(16,185,129,0.10); color: #065F46; border: 1px solid rgba(16,185,129,0.20); }
    .alert-r.err { background: rgba(239,68,68,0.10);  color: #991B1B; border: 1px solid rgba(239,68,68,0.20); }
    .alert-r i   { margin-top: 1px; flex-shrink: 0; }

    /* LOGIN LINK */
    .go-login {
        text-align: center; margin-top: 26px;
        padding-top: 18px; border-top: 1px solid #e2e8f0;
        color: #64748b; font-size: 0.88rem;
    }

    .go-login a {
        color: var(--primary); font-weight: 700;
        text-decoration: none; transition: color 0.2s;
    }

    .go-login a:hover { color: var(--primary-dark); text-decoration: underline; }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .register-card { padding: 30px 20px; }
        .reg-header h2 { font-size: 1.5rem; }
    }

    @media (max-width: 576px) {
        .register-card { padding: 22px 14px; border-radius: 20px; }
        .reg-header h2 { font-size: 1.25rem; }
    }
</style>

<div class="register-wrapper">
    <div class="register-card">

        <!-- Badge -->
        <div class="text-center">
            <div class="badge-urg">
                <span class="dot"></span>
                Plateforme d'urgences universitaires
            </div>
        </div>

        <!-- Header -->
        <div class="reg-header">
            <div class="icon-wrap">
                <div class="ring"></div>
                <div class="ring"></div>
                <i class="fas fa-user-graduate"></i>
            </div>
            <h2>Inscription <span>Étudiant</span></h2>
            <p class="sub">Créez votre compte pour accéder au service d'urgences</p>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert-r ok">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert-r err">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('register') }}" id="register-form" novalidate>
            @csrf

            {{-- ─── IDENTITÉ ─── --}}
            <div class="sec-div">
                <div class="line"></div>
                <div class="lbl"><i class="fas fa-id-card"></i> Identité</div>
                <div class="line"></div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="fgroup">
                        <label for="prenom">
                            <i class="fas fa-user"></i>Prénom <span class="req">*</span>
                        </label>
                        <input id="prenom" type="text" name="prenom"
                               class="fctl @error('prenom') is-invalid @enderror"
                               value="{{ old('prenom') }}"
                               placeholder="Ex : Marie" required autocomplete="given-name">
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="fgroup">
                        <label for="nom">
                            <i class="fas fa-user"></i>Nom de famille <span class="req">*</span>
                        </label>
                        <input id="nom" type="text" name="nom"
                               class="fctl @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}"
                               placeholder="Ex : DUPONT" required autocomplete="family-name">
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="fgroup">
                        <label for="code_permanent">
                            <i class="fas fa-fingerprint"></i>Code permanent <span class="req">*</span>
                        </label>
                        <input id="code_permanent" type="text" name="code_permanent"
                               class="fctl @error('code_permanent') is-invalid @enderror"
                               value="{{ old('code_permanent') }}"
                               placeholder="Ex : DUPX12345678"
                               maxlength="20" required autocomplete="off"
                               style="text-transform:uppercase;">
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="fgroup">
                        <label for="telephone">
                            <i class="fas fa-phone"></i>Téléphone <span class="req">*</span>
                        </label>
                        <input id="telephone" type="tel" name="telephone"
                               class="fctl @error('telephone') is-invalid @enderror"
                               value="{{ old('telephone') }}"
                               placeholder="Ex : +221 77 123 45 67"
                               maxlength="20" required>
                    </div>
                </div>
            </div>

            {{-- ─── SCOLARITÉ ─── --}}
            <div class="sec-div">
                <div class="line"></div>
                <div class="lbl"><i class="fas fa-graduation-cap"></i> Scolarité</div>
                <div class="line"></div>
            </div>

            <div class="row g-3">
                <div class="col-sm-4">
                    <div class="fgroup">
                        <label for="classe">
                            <i class="fas fa-layer-group"></i>Niveau <span class="req">*</span>
                        </label>
                        <select id="classe" name="classe"
                                class="fctl @error('classe') is-invalid @enderror"
                                required>
                            <option value="" disabled {{ old('classe') ? '' : 'selected' }}>Choisir…</option>
                            <option value="L1" {{ old('classe') == 'L1' ? 'selected' : '' }}>L1 — Licence 1</option>
                            <option value="L2" {{ old('classe') == 'L2' ? 'selected' : '' }}>L2 — Licence 2</option>
                            <option value="L3" {{ old('classe') == 'L3' ? 'selected' : '' }}>L3 — Licence 3</option>
                            <option value="M1" {{ old('classe') == 'M1' ? 'selected' : '' }}>M1 — Master 1</option>
                            <option value="M2" {{ old('classe') == 'M2' ? 'selected' : '' }}>M2 — Master 2</option>
                        </select>
                    </div>
                </div>

                <div class="col-sm-8">
                    <div class="fgroup">
                        <label for="filiere">
                            <i class="fas fa-book-open"></i>Filière <span class="req">*</span>
                        </label>
                        <input id="filiere" type="text" name="filiere"
                               class="fctl @error('filiere') is-invalid @enderror"
                               value="{{ old('filiere') }}"
                               placeholder="Ex : Informatique, Médecine, Droit…" required>
                    </div>
                </div>
            </div>

            {{-- ─── ACCÈS ─── --}}
            <div class="sec-div">
                <div class="line"></div>
                <div class="lbl"><i class="fas fa-lock"></i> Accès au compte</div>
                <div class="line"></div>
            </div>

            <div class="fgroup">
                <label for="email">
                    <i class="fas fa-envelope"></i>Adresse e-mail <span class="req">*</span>
                </label>
                <input id="email" type="email" name="email"
                       class="fctl @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="Ex : marie.dupont@universite.edu"
                       required autocomplete="email">
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="fgroup">
                        <label for="password">
                            <i class="fas fa-lock"></i>Mot de passe <span class="req">*</span>
                        </label>
                        <div class="pw-wrap">
                            <input id="password" type="password" name="password"
                                   class="fctl @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 caractères" required>
                            <button type="button" class="pw-toggle" id="togglePw">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="pw-bars">
                            <div class="b" id="b1"></div>
                            <div class="b" id="b2"></div>
                            <div class="b" id="b3"></div>
                            <div class="b" id="b4"></div>
                        </div>
                        <div class="pw-lbl" id="pwLbl"></div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="fgroup">
                        <label for="password_confirmation">
                            <i class="fas fa-check-double"></i>Confirmation <span class="req">*</span>
                        </label>
                        <div class="pw-wrap">
                            <input id="password_confirmation" type="password"
                                   name="password_confirmation" class="fctl"
                                   placeholder="Répétez le mot de passe" required>
                            <button type="button" class="pw-toggle" id="togglePwC">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-reg" id="submit-btn">
                <span class="lbl-txt">
                    <i class="fas fa-user-graduate"></i>Créer mon compte étudiant
                </span>
                <span class="spin-icon"></span>
            </button>

            <div class="go-login">
                Déjà inscrit ?
                <a href="{{ route('login') }}">Se connecter <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </form>

    </div>
</div>

@push('scripts')
<script>
$(document).ready(function () {

    // Toggle password visibility
    function makePwToggle(btnId, inputId) {
        $('#' + btnId).on('click', function () {
            const input = $('#' + inputId);
            const icon  = $(this).find('i');
            const show  = input.attr('type') === 'password';
            input.attr('type', show ? 'text' : 'password');
            icon.toggleClass('fa-eye', !show).toggleClass('fa-eye-slash', show);
        });
    }
    makePwToggle('togglePw',  'password');
    makePwToggle('togglePwC', 'password_confirmation');

    // Auto-uppercase code permanent
    $('#code_permanent').on('input', function () {
        const pos  = this.selectionStart;
        this.value = this.value.toUpperCase();
        this.setSelectionRange(pos, pos);
    });

    // Password strength indicator
    $('#password').on('input', function () {
        const v       = $(this).val();
        const len     = v.length;
        const hasUp   = /[A-Z]/.test(v);
        const hasNum  = /[0-9]/.test(v);
        const hasSym  = /[^A-Za-z0-9]/.test(v);

        let score = 0;
        if (len >= 8)  score++;
        if (len >= 12) score++;
        if (hasUp || hasNum) score++;
        if (hasSym) score++;

        const colors = ['#EF4444','#F97316','#EAB308','#22C55E'];
        const labels = ['Trop court','Faible','Moyen','Fort'];

        for (let i = 1; i <= 4; i++) {
            $('#b' + i).css('background', i <= score ? colors[score - 1] : '#e2e8f0');
        }

        if (len === 0) {
            $('#pwLbl').text('');
        } else {
            const idx = Math.max(0, score - 1);
            $('#pwLbl').text(labels[idx]).css('color', colors[idx]);
        }
    });

    // Loading state on submit
    $('#register-form').on('submit', function () {
        const btn = $('#submit-btn');
        btn.addClass('loading').prop('disabled', true);
    });
});
</script>
@endpush
@endsection
