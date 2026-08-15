<!-- resources/views/alertes/index.blade.php -->
@extends('layouts.app')

@section('title', 'Alertes — Centre d’urgence')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

:root {
    --red: #ef4444;
    --red-dark: #b91c1c;
    --red-soft: rgba(239, 68, 68, .10);

    --orange: #f59e0b;
    --green: #10b981;
    --blue: #3b82f6;
    --purple: #8b5cf6;
    --cyan: #06b6d4;

    --slate-50: #f8fafc;
    --slate-100: #f1f5f9;
    --slate-200: #e2e8f0;
    --slate-300: #cbd5e1;
    --slate-400: #94a3b8;
    --slate-500: #64748b;
    --slate-600: #475569;
    --slate-700: #334155;
    --slate-800: #1e293b;
    --slate-900: #0f172a;

    --white: #fff;

    --radius-xl: 24px;
    --radius-lg: 18px;
    --radius-md: 13px;

    --shadow-sm: 0 3px 12px rgba(15, 23, 42, .06);
    --shadow-md: 0 10px 35px rgba(15, 23, 42, .09);
    --shadow-lg: 0 20px 55px rgba(15, 23, 42, .14);
}

.alerts-v2,
.alerts-v2 * {
    font-family: 'Inter', sans-serif;
    box-sizing: border-box;
}

.alerts-v2 {
    padding-bottom: 40px;
}

/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(24px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes pulseDot {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }

    50% {
        opacity: .4;
        transform: scale(.75);
    }
}

@keyframes softPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(239, 68, 68, .25);
    }

    70% {
        box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
    }

    100% {
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
    }
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* =========================================================
   HERO
========================================================= */

.alerts-hero {
    position: relative;
    overflow: hidden;
    border-radius: var(--radius-xl);
    padding: 34px 38px;
    margin-bottom: 26px;

    background:
        linear-gradient(
            135deg,
            #ef4444 0%,
            #dc2626 45%,
            #991b1b 100%
        );

    color: white;

    box-shadow:
        0 18px 45px rgba(220, 38, 38, .28);

    animation: fadeUp .45s ease both;
}

.alerts-hero::before {
    content: '';
    position: absolute;
    width: 390px;
    height: 390px;
    border-radius: 50%;

    right: -130px;
    top: -180px;

    background:
        radial-gradient(
            circle,
            rgba(255,255,255,.14),
            transparent 70%
        );
}

.alerts-hero::after {
    content: '';
    position: absolute;

    width: 260px;
    height: 260px;

    left: 25%;
    bottom: -180px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(0,0,0,.16),
            transparent 70%
        );
}

.hero-content-v2 {
    position: relative;
    z-index: 2;

    display: flex;
    justify-content: space-between;
    align-items: center;

    gap: 20px;
    flex-wrap: wrap;
}

.hero-copy {
    max-width: 660px;
}

.hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.15);

    backdrop-filter: blur(8px);

    padding: 6px 13px;

    border-radius: 30px;

    font-size: .72rem;
    font-weight: 700;

    text-transform: uppercase;
    letter-spacing: .06em;

    margin-bottom: 12px;
}

.hero-kicker .dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #4ade80;

    animation: pulseDot 1.2s infinite;
}

.alerts-hero h1 {
    font-size: clamp(1.5rem, 3vw, 2.15rem);

    font-weight: 900;

    margin-bottom: 8px;

    line-height: 1.2;
}

.alerts-hero p {
    margin: 0;

    color: rgba(255,255,255,.82);

    font-size: .95rem;
}

.hero-actions {
    position: relative;
    z-index: 2;

    display: flex;
    gap: 10px;

    flex-wrap: wrap;
}

.btn-new-alert {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 8px;

    border: none;

    border-radius: 14px;

    padding: 12px 19px;

    font-size: .84rem;
    font-weight: 800;

    text-decoration: none;

    color: #7c2d12;

    background:
        linear-gradient(
            135deg,
            #fde047,
            #f59e0b
        );

    transition: .25s ease;

    animation: softPulse 2.2s infinite;
}

.btn-new-alert:hover {
    transform: translateY(-2px);

    color: #7c2d12;

    box-shadow:
        0 12px 28px rgba(245,158,11,.32);

    animation: none;
}

.btn-history {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    gap: 7px;

    padding: 11px 16px;

    border-radius: 14px;

    border:
        1px solid rgba(255,255,255,.25);

    color: white;

    background: rgba(255,255,255,.10);

    backdrop-filter: blur(8px);

    font-size: .82rem;
    font-weight: 700;

    text-decoration: none;

    transition: .2s ease;
}

.btn-history:hover {
    color: white;
    background: rgba(255,255,255,.18);
}

/* =========================================================
   STATS
========================================================= */

.stats-grid-v2 {
    display: grid;

    grid-template-columns:
        repeat(4, minmax(0, 1fr));

    gap: 16px;

    margin-bottom: 24px;
}

.stat-v2 {
    position: relative;

    overflow: hidden;

    background: white;

    padding: 21px;

    border-radius: var(--radius-lg);

    box-shadow: var(--shadow-sm);

    border: 1px solid var(--slate-100);

    transition: .25s ease;

    animation:
        fadeUp .45s ease both;
}

.stat-v2:nth-child(1) {
    animation-delay: .05s;
}

.stat-v2:nth-child(2) {
    animation-delay: .10s;
}

.stat-v2:nth-child(3) {
    animation-delay: .15s;
}

.stat-v2:nth-child(4) {
    animation-delay: .20s;
}

.stat-v2:hover {
    transform: translateY(-5px);

    box-shadow: var(--shadow-md);
}

.stat-v2 .icon {
    position: absolute;

    right: 14px;
    bottom: 4px;

    font-size: 3.6rem;

    opacity: .08;
}

.stat-v2 .label {
    font-size: .70rem;

    text-transform: uppercase;

    letter-spacing: .07em;

    font-weight: 800;

    color: var(--slate-400);

    margin-bottom: 8px;
}

.stat-v2 .value {
    font-size: 2rem;

    font-weight: 900;

    line-height: 1;

    color: var(--slate-900);

    margin-bottom: 7px;
}

.stat-v2 .sub {
    font-size: .74rem;

    color: var(--slate-500);
}

.stat-v2.total {
    border-top: 3px solid var(--purple);
}

.stat-v2.active {
    border-top: 3px solid var(--orange);
}

.stat-v2.finished {
    border-top: 3px solid var(--green);
}

.stat-v2.cancelled {
    border-top: 3px solid var(--red);
}

.stat-v2.total .icon {
    color: var(--purple);
}

.stat-v2.active .icon {
    color: var(--orange);
}

.stat-v2.finished .icon {
    color: var(--green);
}

.stat-v2.cancelled .icon {
    color: var(--red);
}

/* =========================================================
   FILTER CARD
========================================================= */

.filter-card-v2 {
    background: white;

    border-radius: var(--radius-lg);

    box-shadow: var(--shadow-sm);

    border: 1px solid var(--slate-100);

    margin-bottom: 22px;

    overflow: hidden;

    animation:
        fadeUp .45s .20s ease both;
}

.filter-head {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    padding: 16px 20px;

    border-bottom:
        1px solid var(--slate-100);
}

.filter-title {
    display: flex;

    align-items: center;

    gap: 9px;

    color: var(--slate-800);

    font-size: .88rem;

    font-weight: 800;
}

.filter-title .icon-wrap {
    width: 31px;
    height: 31px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border-radius: 9px;

    color: var(--red);

    background: var(--red-soft);
}

.filter-body {
    padding: 18px 20px;
}

.filter-control {
    width: 100%;

    border:
        1.5px solid var(--slate-200);

    background: white;

    border-radius: 11px;

    padding: 10px 13px;

    color: var(--slate-700);

    font-size: .82rem;

    outline: none;

    transition: .2s ease;
}

.filter-control:focus {
    border-color: var(--red);

    box-shadow:
        0 0 0 3px rgba(239,68,68,.09);
}

.btn-filter {
    width: 100%;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    padding: 10px 14px;

    border: none;

    border-radius: 11px;

    color: white;

    background:
        linear-gradient(
            135deg,
            var(--red),
            var(--red-dark)
        );

    font-size: .80rem;

    font-weight: 800;

    transition: .2s ease;
}

.btn-filter:hover {
    transform: translateY(-1px);

    box-shadow:
        0 8px 18px rgba(239,68,68,.20);
}

.btn-reset-filter {
    width: 100%;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 6px;

    padding: 9px 13px;

    border-radius: 11px;

    border: 1.5px solid var(--slate-200);

    background: var(--slate-50);

    color: var(--slate-600);

    text-decoration: none;

    font-size: .79rem;

    font-weight: 700;

    transition: .2s ease;
}

.btn-reset-filter:hover {
    background: var(--slate-100);
    color: var(--slate-800);
}

/* =========================================================
   LIST CARD
========================================================= */

.alert-list-card {
    background: white;

    border-radius: var(--radius-xl);

    border: 1px solid var(--slate-100);

    box-shadow: var(--shadow-md);

    overflow: hidden;

    animation:
        fadeUp .45s .25s ease both;
}

.list-head {
    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;

    flex-wrap: wrap;

    padding: 20px 23px;

    border-bottom:
        1px solid var(--slate-100);
}

.list-title {
    display: flex;

    align-items: center;

    gap: 10px;

    font-size: .92rem;

    color: var(--slate-800);

    font-weight: 800;
}

.list-title .head-icon {
    width: 34px;
    height: 34px;

    border-radius: 10px;

    background: var(--red-soft);

    color: var(--red);

    display: inline-flex;

    align-items: center;
    justify-content: center;
}

.count-chip {
    padding: 4px 10px;

    border-radius: 20px;

    background: var(--slate-100);

    color: var(--slate-600);

    font-size: .71rem;

    font-weight: 700;
}

/* =========================================================
   TABLE
========================================================= */

.alert-table {
    width: 100%;

    border-collapse: collapse;
}

.alert-table thead th {
    padding: 11px 16px;

    background: var(--slate-50);

    color: var(--slate-400);

    font-size: .68rem;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .07em;

    white-space: nowrap;

    border-bottom:
        1px solid var(--slate-200);
}

.alert-table tbody tr {
    border-bottom:
        1px solid var(--slate-100);

    transition: .18s ease;
}

.alert-table tbody tr:hover {
    background: #fffafa;
}

.alert-table tbody tr:last-child {
    border-bottom: none;
}

.alert-table tbody td {
    padding: 14px 16px;

    vertical-align: middle;

    font-size: .82rem;

    color: var(--slate-700);
}

.alert-ref {
    display: inline-flex;

    align-items: center;

    gap: 7px;
}

.alert-id {
    width: 35px;
    height: 35px;

    border-radius: 10px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    background:
        linear-gradient(
            135deg,
            var(--red),
            var(--red-dark)
        );

    color: white;

    font-size: .72rem;

    font-weight: 900;

    flex-shrink: 0;
}

.alert-ref-text strong {
    display: block;

    color: var(--slate-800);

    font-size: .77rem;
}

.alert-ref-text small {
    color: var(--slate-400);

    font-size: .67rem;
}

.patient-name {
    font-weight: 750;

    color: var(--slate-800);
}

.patient-code {
    font-size: .7rem;

    color: var(--slate-400);

    margin-top: 2px;
}

.description-cell {
    max-width: 240px;

    line-height: 1.4;

    color: var(--slate-600);
}

/* =========================================================
   STATUS
========================================================= */

.status-stack {
    display: flex;

    flex-direction: column;

    align-items: flex-start;

    gap: 5px;
}

.status-pill {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: .66rem;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .04em;

    white-space: nowrap;
}

.status-pill .dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;
}

/* Alerte V2 */

.status-soumise {
    background: rgba(59,130,246,.10);
    color: #1d4ed8;
}

.status-soumise .dot {
    background: #3b82f6;
}

.status-validee {
    background: rgba(6,182,212,.11);
    color: #0e7490;
}

.status-validee .dot {
    background: #06b6d4;
}

.status-en_dispatch {
    background: rgba(245,158,11,.12);
    color: #b45309;
}

.status-en_dispatch .dot {
    background: #f59e0b;
    animation: pulseDot .9s infinite;
}

.status-affectee {
    background: rgba(139,92,246,.12);
    color: #6d28d9;
}

.status-affectee .dot {
    background: #8b5cf6;
}

.status-cloturee {
    background: rgba(16,185,129,.12);
    color: #047857;
}

.status-cloturee .dot {
    background: #10b981;
}

.status-annulee {
    background: rgba(239,68,68,.11);
    color: #b91c1c;
}

.status-annulee .dot {
    background: #ef4444;
}

/* Intervention */

.intervention-pill {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    font-size: .70rem;

    font-weight: 700;

    color: var(--slate-500);
}

.intervention-pill i {
    color: var(--red);
}

.intervention-active {
    color: #b45309;
}

.intervention-success {
    color: #047857;
}

.intervention-danger {
    color: #b91c1c;
}

/* =========================================================
   URGENCY
========================================================= */

.urgency-pill {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: .68rem;

    font-weight: 800;

    white-space: nowrap;
}

.urgency-normal {
    color: #475569;
    background: #f1f5f9;
}

.urgency-high {
    color: #92400e;
    background: #fef3c7;
}

.urgency-critical {
    color: #991b1b;
    background: #fee2e2;
}

.urgency-pill .urg-dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;
}

.urgency-normal .urg-dot {
    background: #94a3b8;
}

.urgency-high .urg-dot {
    background: #f59e0b;
}

.urgency-critical .urg-dot {
    background: #ef4444;
    animation: pulseDot 1s infinite;
}

/* =========================================================
   BUTTON
========================================================= */

.btn-view {
    width: 35px;
    height: 35px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    border:
        1.5px solid rgba(239,68,68,.22);

    background: rgba(239,68,68,.06);

    color: var(--red);

    text-decoration: none;

    transition: .2s ease;
}

.btn-view:hover {
    background: var(--red);
    color: white;

    transform: translateY(-2px);

    box-shadow:
        0 7px 16px rgba(239,68,68,.22);
}

/* =========================================================
   EMPTY
========================================================= */

.empty-v2 {
    padding: 65px 25px;

    text-align: center;
}

.empty-v2 .empty-icon {
    width: 90px;
    height: 90px;

    display: flex;

    align-items: center;
    justify-content: center;

    margin: 0 auto 20px;

    border-radius: 50%;

    background:
        linear-gradient(
            135deg,
            var(--slate-100),
            var(--slate-50)
        );

    color: var(--slate-400);

    font-size: 2rem;
}

.empty-v2 h5 {
    font-weight: 800;

    color: var(--slate-800);

    margin-bottom: 7px;
}

.empty-v2 p {
    font-size: .84rem;

    color: var(--slate-400);
}

/* =========================================================
   PAGINATION
========================================================= */

.pagination-wrapper {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    flex-wrap: wrap;

    padding: 16px 20px;

    border-top:
        1px solid var(--slate-100);

    background: var(--slate-50);
}

.pagination-info {
    font-size: .75rem;

    color: var(--slate-500);
}

.pagination .page-link {
    color: var(--slate-700);

    border-color: var(--slate-200);

    font-size: .78rem;
}

.pagination .page-item.active .page-link {
    background: var(--red);
    border-color: var(--red);
}

/* =========================================================
   MOBILE CARDS
========================================================= */

.mobile-alerts {
    display: none;
}

.mobile-alert-card {
    padding: 17px;

    border-bottom:
        1px solid var(--slate-100);
}

.mobile-alert-card:last-child {
    border-bottom: none;
}

.mobile-top {
    display: flex;

    justify-content: space-between;

    align-items: flex-start;

    gap: 10px;

    margin-bottom: 12px;
}

.mobile-patient {
    font-size: .88rem;

    color: var(--slate-800);

    font-weight: 800;
}

.mobile-ref {
    font-size: .68rem;

    color: var(--slate-400);

    margin-top: 3px;
}

.mobile-description {
    font-size: .79rem;

    color: var(--slate-600);

    margin-bottom: 12px;

    line-height: 1.45;
}

.mobile-meta {
    display: flex;

    flex-wrap: wrap;

    gap: 7px;

    margin-bottom: 13px;
}

.mobile-bottom {
    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 10px;
}

.mobile-date {
    color: var(--slate-400);

    font-size: .70rem;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {
    .stats-grid-v2 {
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .alerts-hero {
        padding: 27px 22px;
    }

    .hero-actions {
        width: 100%;
    }

    .btn-new-alert,
    .btn-history {
        flex: 1;
    }

    .desktop-alert-table {
        display: none;
    }

    .mobile-alerts {
        display: block;
    }

    .pagination-wrapper {
        justify-content: center;

        text-align: center;
    }
}

@media (max-width: 480px) {
    .stats-grid-v2 {
        gap: 10px;
    }

    .stat-v2 {
        padding: 17px 14px;
    }

    .stat-v2 .value {
        font-size: 1.65rem;
    }

    .hero-actions {
        flex-direction: column;
    }

    .filter-body {
        padding: 15px;
    }

    .list-head {
        padding: 17px;
    }
}
</style>

@php
    $currentUser = auth()->user();

    $isStudent = $currentUser->isEtudiant();
    $isAmbulancier = $currentUser->isAmbulancier();
    $isAdmin = $currentUser->isAdmin();
@endphp

<div class="alerts-v2">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <section class="alerts-hero">
        <div class="hero-content-v2">

            <div class="hero-copy">
                <div class="hero-kicker">
                    <span class="dot"></span>

                    @if($isStudent)
                        Mon espace urgence
                    @elseif($isAmbulancier)
                        Mes interventions
                    @else
                        Centre de supervision
                    @endif
                </div>

                <h1>
                    @if($isStudent)
                        Mes alertes
                    @elseif($isAmbulancier)
                        Alertes qui me sont affectées
                    @else
                        Gestion des alertes
                    @endif
                </h1>

                <p>
                    @if($isStudent)
                        Consultez vos demandes d'urgence et suivez
                        l'évolution de leur prise en charge.
                    @elseif($isAmbulancier)
                        Retrouvez les alertes associées à vos
                        interventions.
                    @else
                        Supervisez l'ensemble des alertes et leur
                        progression dans le workflow d'urgence.
                    @endif
                </p>
            </div>

            <div class="hero-actions">

                <a
                    href="{{ route('alertes.historique') }}"
                    class="btn-history"
                >
                    <i class="bi bi-clock-history"></i>
                    Historique
                </a>

                @if($isStudent || $isAdmin)
                    <a
                        href="{{ route('alertes.create') }}"
                        class="btn-new-alert"
                    >
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Nouvelle alerte
                    </a>
                @endif

            </div>
        </div>
    </section>

    {{-- =====================================================
         STATISTIQUES
    ====================================================== --}}
    <section class="stats-grid-v2">

        <article class="stat-v2 total">
            <i class="bi bi-bell-fill icon"></i>

            <div class="label">
                Total
            </div>

            <div class="value">
                {{ $stats['total'] ?? 0 }}
            </div>

            <div class="sub">
                Alertes accessibles
            </div>
        </article>

        <article class="stat-v2 active">
            <i
                class="bi bi-arrow-repeat icon"
                style="
                    animation:
                        spin 4s linear infinite;
                "
            ></i>

            <div class="label">
                En cours
            </div>

            <div class="value">
                {{ $stats['en_cours'] ?? 0 }}
            </div>

            <div class="sub">
                Workflow actif
            </div>
        </article>

        <article class="stat-v2 finished">
            <i class="bi bi-check-circle-fill icon"></i>

            <div class="label">
                Clôturées
            </div>

            <div class="value">
                {{ $stats['terminees'] ?? 0 }}
            </div>

            <div class="sub">
                Interventions terminées
            </div>
        </article>

        <article class="stat-v2 cancelled">
            <i class="bi bi-x-circle-fill icon"></i>

            <div class="label">
                Annulées
            </div>

            <div class="value">
                {{ $stats['annulees'] ?? 0 }}
            </div>

            <div class="sub">
                Demandes annulées
            </div>
        </article>

    </section>

    {{-- =====================================================
         FILTRES V2
    ====================================================== --}}
    <section class="filter-card-v2">

        <div class="filter-head">

            <div class="filter-title">

                <div class="icon-wrap">
                    <i class="bi bi-funnel-fill"></i>
                </div>

                Filtrer les alertes

            </div>

            @if(
                request()->filled('statut_v2')
                || request()->filled('niveau_urgence')
                || request()->filled('date_debut')
                || request()->filled('date_fin')
            )
                <span class="count-chip">
                    Filtres actifs
                </span>
            @endif

        </div>

        <div class="filter-body">

            <form
                action="{{ route('alertes.index') }}"
                method="GET"
                class="row g-3"
            >

                <div class="col-lg-3 col-md-6">

                    <label
                        for="statut_v2"
                        class="form-label small fw-bold text-muted"
                    >
                        État de l'alerte
                    </label>

                    <select
                        name="statut_v2"
                        id="statut_v2"
                        class="filter-control"
                    >

                        <option value="">
                            Tous les états
                        </option>

                        <option
                            value="soumise"
                            @selected(
                                request('statut_v2')
                                === 'soumise'
                            )
                        >
                            Soumise
                        </option>

                        <option
                            value="validee"
                            @selected(
                                request('statut_v2')
                                === 'validee'
                            )
                        >
                            Validée
                        </option>

                        <option
                            value="en_dispatch"
                            @selected(
                                request('statut_v2')
                                === 'en_dispatch'
                            )
                        >
                            Recherche d'ambulance
                        </option>

                        <option
                            value="affectee"
                            @selected(
                                request('statut_v2')
                                === 'affectee'
                            )
                        >
                            Ambulance affectée
                        </option>

                        <option
                            value="cloturee"
                            @selected(
                                request('statut_v2')
                                === 'cloturee'
                            )
                        >
                            Clôturée
                        </option>

                        <option
                            value="annulee"
                            @selected(
                                request('statut_v2')
                                === 'annulee'
                            )
                        >
                            Annulée
                        </option>

                    </select>

                </div>

                <div class="col-lg-2 col-md-6">

                    <label
                        for="niveau_urgence"
                        class="form-label small fw-bold text-muted"
                    >
                        Urgence
                    </label>

                    <select
                        name="niveau_urgence"
                        id="niveau_urgence"
                        class="filter-control"
                    >

                        <option value="">
                            Tous
                        </option>

                        <option
                            value="normale"
                            @selected(
                                request('niveau_urgence')
                                === 'normale'
                            )
                        >
                            Normale
                        </option>

                        <option
                            value="elevee"
                            @selected(
                                request('niveau_urgence')
                                === 'elevee'
                            )
                        >
                            Élevée
                        </option>

                        <option
                            value="critique"
                            @selected(
                                request('niveau_urgence')
                                === 'critique'
                            )
                        >
                            Critique
                        </option>

                    </select>

                </div>

                <div class="col-lg-2 col-md-6">

                    <label
                        for="date_debut"
                        class="form-label small fw-bold text-muted"
                    >
                        Du
                    </label>

                    <input
                        type="date"
                        id="date_debut"
                        name="date_debut"
                        class="filter-control"
                        value="{{ request('date_debut') }}"
                    >

                </div>

                <div class="col-lg-2 col-md-6">

                    <label
                        for="date_fin"
                        class="form-label small fw-bold text-muted"
                    >
                        Au
                    </label>

                    <input
                        type="date"
                        id="date_fin"
                        name="date_fin"
                        class="filter-control"
                        value="{{ request('date_fin') }}"
                    >

                </div>

                <div class="col-lg-3">

                    <label
                        class="form-label small fw-bold text-muted d-none d-lg-block"
                    >
                        Actions
                    </label>

                    <div class="row g-2">

                        <div class="col-7">

                            <button
                                type="submit"
                                class="btn-filter"
                            >
                                <i class="bi bi-search"></i>
                                Appliquer
                            </button>

                        </div>

                        <div class="col-5">

                            <a
                                href="{{ route('alertes.index') }}"
                                class="btn-reset-filter"
                            >
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset
                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>
    </section>

    {{-- =====================================================
         LISTE
    ====================================================== --}}
    <section class="alert-list-card">

        <div class="list-head">

            <div class="list-title">

                <div class="head-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <span>
                    @if($isStudent)
                        Mes alertes
                    @elseif($isAmbulancier)
                        Alertes associées à mes interventions
                    @else
                        Toutes les alertes
                    @endif
                </span>

                <span class="count-chip">
                    {{ $alertes->total() }}
                </span>

            </div>

        </div>

        @if($alertes->count())

            {{-- =================================================
                 DESKTOP
            ================================================== --}}
            <div class="desktop-alert-table table-responsive">

                <table
                    class="alert-table"
                    style="min-width: 980px;"
                >

                    <thead>
                        <tr>
                            <th>Alerte</th>
                            <th>Victime</th>
                            <th>Description</th>
                            <th>État</th>
                            <th>Urgence</th>
                            <th>Date</th>
                            <th class="text-center">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($alertes as $alerte)

                        @php
                            /*
                             * =================================================
                             * INTERVENTION V2
                             * =================================================
                             */

                            $interventionActive =
                                $alerte->interventions
                                    ->first(
                                        fn ($intervention) =>
                                            $intervention->estActive()
                                    );

                            $derniereIntervention =
                                $alerte->interventions->first();

                            $interventionAffichee =
                                $interventionActive
                                ?? $derniereIntervention;

                            /*
                             * =================================================
                             * STATUT ALERTE
                             * =================================================
                             */

                            $statutV2 =
                                $alerte->statut_v2
                                ?? 'soumise';

                            $statutLabel = match($statutV2) {
                                'soumise' =>
                                    'Soumise',

                                'validee' =>
                                    'Validée',

                                'en_dispatch' =>
                                    'Recherche ambulance',

                                'affectee' =>
                                    'Ambulance affectée',

                                'cloturee' =>
                                    'Clôturée',

                                'annulee' =>
                                    'Annulée',

                                default =>
                                    ucfirst(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $statutV2
                                        )
                                    ),
                            };

                            /*
                             * =================================================
                             * INTERVENTION
                             * =================================================
                             */

                            $interventionLabel = null;
                            $interventionClass = '';

                            if ($interventionAffichee) {
                                $interventionLabel =
                                    $interventionAffichee
                                        ->statut_label;

                                $interventionClass = match(
                                    $interventionAffichee->statut
                                ) {
                                    'affectee',
                                    'acceptee',
                                    'en_route',
                                    'sur_place',
                                    'prise_en_charge',
                                    'en_transport'
                                        => 'intervention-active',

                                    'terminee'
                                        => 'intervention-success',

                                    'refusee',
                                    'annulee'
                                        => 'intervention-danger',

                                    default
                                        => '',
                                };
                            }

                            /*
                             * =================================================
                             * URGENCE
                             * =================================================
                             */

                            $niveau =
                                $alerte->niveau_evalue
                                ?? $alerte->niveau_signale
                                ?? $alerte->niveau_urgence
                                ?? 'normale';

                            $urgenceClass = match($niveau) {
                                'critique' =>
                                    'urgency-critical',

                                'elevee' =>
                                    'urgency-high',

                                default =>
                                    'urgency-normal',
                            };

                            $urgenceLabel = match($niveau) {
                                'critique' =>
                                    'Critique',

                                'elevee' =>
                                    'Élevée',

                                default =>
                                    'Normale',
                            };

                            /*
                             * =================================================
                             * VICTIME
                             * =================================================
                             */

                            $victime =
                                $alerte->victimeEtudiant
                                ?? $alerte->etudiant;

                            $victimeNom =
                                trim(
                                    ($alerte->victime_prenom
                                        ?? $victime?->prenom
                                        ?? '')
                                    . ' '
                                    . ($alerte->victime_nom
                                        ?? $victime?->nom
                                        ?? '')
                                );
                        @endphp

                        <tr>

                            {{-- ALERTE --}}
                            <td>

                                <div class="alert-ref">

                                    <div class="alert-id">
                                        #{{ $alerte->id }}
                                    </div>

                                    <div class="alert-ref-text">

                                        <strong>
                                            {{ $alerte->reference
                                                ?? 'ALT-' . $alerte->id }}
                                        </strong>

                                        <small>
                                            {{ $alerte->localisation
                                                ? \Illuminate\Support\Str::limit(
                                                    $alerte->localisation,
                                                    28
                                                )
                                                : 'Localisation non précisée'
                                            }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            {{-- VICTIME --}}
                            <td>

                                <div class="patient-name">
                                    {{ $victimeNom
                                        ?: 'Victime non renseignée'
                                    }}
                                </div>

                                @if($victime?->code_permanent)
                                    <div class="patient-code">
                                        {{ $victime->code_permanent }}
                                    </div>
                                @endif

                            </td>

                            {{-- DESCRIPTION --}}
                            <td>

                                <div class="description-cell">

                                    {{
                                        \Illuminate\Support\Str::limit(
                                            $alerte->description_etat,
                                            65
                                        )
                                    }}

                                </div>

                            </td>

                            {{-- STATUT --}}
                            <td>

                                <div class="status-stack">

                                    <span
                                        class="
                                            status-pill
                                            status-{{ $statutV2 }}
                                        "
                                    >
                                        <span class="dot"></span>

                                        {{ $statutLabel }}
                                    </span>

                                    @if($interventionLabel)

                                        <span
                                            class="
                                                intervention-pill
                                                {{ $interventionClass }}
                                            "
                                        >
                                            <i class="bi bi-truck"></i>

                                            {{ $interventionLabel }}
                                        </span>

                                    @elseif(
                                        $statutV2 === 'validee'
                                        || $statutV2 === 'en_dispatch'
                                    )

                                        <span
                                            class="
                                                intervention-pill
                                                intervention-active
                                            "
                                        >
                                            <i class="bi bi-search"></i>

                                            Dispatch en cours
                                        </span>

                                    @endif

                                </div>

                            </td>

                            {{-- URGENCE --}}
                            <td>

                                <span
                                    class="
                                        urgency-pill
                                        {{ $urgenceClass }}
                                    "
                                >
                                    <span class="urg-dot"></span>

                                    {{ $urgenceLabel }}
                                </span>

                            </td>

                            {{-- DATE --}}
                            <td>

                                <div
                                    class="fw-bold"
                                    style="
                                        font-size: .77rem;
                                        color: var(--slate-700);
                                    "
                                >
                                    {{
                                        optional(
                                            $alerte->date_heure
                                        )->format('d/m/Y')
                                    }}
                                </div>

                                <div
                                    style="
                                        font-size: .68rem;
                                        color: var(--slate-400);
                                    "
                                >
                                    {{
                                        optional(
                                            $alerte->date_heure
                                        )->format('H:i')
                                    }}
                                </div>

                            </td>

                            {{-- ACTION --}}
                            <td class="text-center">

                                <a
                                    href="{{
                                        route(
                                            'alertes.show',
                                            $alerte->id
                                        )
                                    }}"
                                    class="btn-view"
                                    title="Voir les détails"
                                >
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

            {{-- =================================================
                 MOBILE
            ================================================== --}}
            <div class="mobile-alerts">

                @foreach($alertes as $alerte)

                    @php
                        $interventionActive =
                            $alerte->interventions
                                ->first(
                                    fn ($intervention) =>
                                        $intervention->estActive()
                                );

                        $derniereIntervention =
                            $alerte->interventions->first();

                        $interventionAffichee =
                            $interventionActive
                            ?? $derniereIntervention;

                        $statutV2 =
                            $alerte->statut_v2
                            ?? 'soumise';

                        $statutLabel = match($statutV2) {
                            'soumise' =>
                                'Soumise',

                            'validee' =>
                                'Validée',

                            'en_dispatch' =>
                                'Recherche ambulance',

                            'affectee' =>
                                'Ambulance affectée',

                            'cloturee' =>
                                'Clôturée',

                            'annulee' =>
                                'Annulée',

                            default =>
                                ucfirst(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $statutV2
                                    )
                                ),
                        };

                        $niveau =
                            $alerte->niveau_evalue
                            ?? $alerte->niveau_signale
                            ?? $alerte->niveau_urgence
                            ?? 'normale';

                        $urgenceClass = match($niveau) {
                            'critique' =>
                                'urgency-critical',

                            'elevee' =>
                                'urgency-high',

                            default =>
                                'urgency-normal',
                        };

                        $urgenceLabel = match($niveau) {
                            'critique' =>
                                'Critique',

                            'elevee' =>
                                'Élevée',

                            default =>
                                'Normale',
                        };

                        $victime =
                            $alerte->victimeEtudiant
                            ?? $alerte->etudiant;

                        $victimeNom =
                            trim(
                                ($alerte->victime_prenom
                                    ?? $victime?->prenom
                                    ?? '')
                                . ' '
                                . ($alerte->victime_nom
                                    ?? $victime?->nom
                                    ?? '')
                            );
                    @endphp

                    <article class="mobile-alert-card">

                        <div class="mobile-top">

                            <div>

                                <div class="mobile-patient">
                                    {{
                                        $victimeNom
                                        ?: 'Victime non renseignée'
                                    }}
                                </div>

                                <div class="mobile-ref">
                                    {{
                                        $alerte->reference
                                        ?? '#'
                                            . $alerte->id
                                    }}
                                </div>

                            </div>

                            <a
                                href="{{
                                    route(
                                        'alertes.show',
                                        $alerte->id
                                    )
                                }}"
                                class="btn-view"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </a>

                        </div>

                        <div class="mobile-description">

                            {{
                                \Illuminate\Support\Str::limit(
                                    $alerte->description_etat,
                                    100
                                )
                            }}

                        </div>

                        <div class="mobile-meta">

                            <span
                                class="
                                    status-pill
                                    status-{{ $statutV2 }}
                                "
                            >
                                <span class="dot"></span>

                                {{ $statutLabel }}
                            </span>

                            <span
                                class="
                                    urgency-pill
                                    {{ $urgenceClass }}
                                "
                            >
                                <span class="urg-dot"></span>

                                {{ $urgenceLabel }}
                            </span>

                        </div>

                        <div class="mobile-bottom">

                            <div>

                                @if($interventionAffichee)

                                    <span
                                        class="intervention-pill"
                                    >
                                        <i class="bi bi-truck"></i>

                                        {{
                                            $interventionAffichee
                                                ->statut_label
                                        }}
                                    </span>

                                @elseif(
                                    $statutV2 === 'validee'
                                    || $statutV2 === 'en_dispatch'
                                )

                                    <span
                                        class="
                                            intervention-pill
                                            intervention-active
                                        "
                                    >
                                        <i class="bi bi-search"></i>

                                        Dispatch en cours
                                    </span>

                                @endif

                            </div>

                            <div class="mobile-date">

                                {{
                                    optional(
                                        $alerte->date_heure
                                    )->format(
                                        'd/m/Y H:i'
                                    )
                                }}

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- =================================================
                 PAGINATION
            ================================================== --}}
            <div class="pagination-wrapper">

                <div class="pagination-info">

                    Affichage de

                    <strong>
                        {{ $alertes->firstItem() ?? 0 }}
                    </strong>

                    à

                    <strong>
                        {{ $alertes->lastItem() ?? 0 }}
                    </strong>

                    sur

                    <strong>
                        {{ $alertes->total() }}
                    </strong>

                    alerte(s)

                </div>

                <div>

                    {{
                        $alertes->links(
                            'pagination::bootstrap-5'
                        )
                    }}

                </div>

            </div>

        @else

            <div class="empty-v2">

                <div class="empty-icon">
                    <i class="bi bi-inbox-fill"></i>
                </div>

                <h5>
                    Aucune alerte trouvée
                </h5>

                <p>
                    @if($isStudent)
                        Vous n'avez aucune alerte correspondant
                        aux critères sélectionnés.
                    @elseif($isAmbulancier)
                        Aucune alerte ne correspond actuellement
                        à vos interventions.
                    @else
                        Aucune alerte ne correspond aux critères.
                    @endif
                </p>

                @if($isStudent || $isAdmin)

                    <a
                        href="{{ route('alertes.create') }}"
                        class="btn-new-alert mt-2"
                        style="
                            animation: none;
                        "
                    >
                        <i class="bi bi-plus-circle-fill"></i>

                        Créer une alerte
                    </a>

                @endif

            </div>

        @endif

    </section>

</div>
@endsection
