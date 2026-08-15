<!-- resources/views/alertes/historique.blade.php -->
@extends('layouts.app')

@section('title', 'Historique des alertes')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

:root {
    --history-red: #ef4444;
    --history-red-dark: #b91c1c;
    --history-red-soft: rgba(239, 68, 68, .10);

    --history-blue: #3b82f6;
    --history-purple: #8b5cf6;
    --history-cyan: #06b6d4;
    --history-amber: #f59e0b;
    --history-green: #10b981;

    --history-slate-50: #f8fafc;
    --history-slate-100: #f1f5f9;
    --history-slate-200: #e2e8f0;
    --history-slate-300: #cbd5e1;
    --history-slate-400: #94a3b8;
    --history-slate-500: #64748b;
    --history-slate-600: #475569;
    --history-slate-700: #334155;
    --history-slate-800: #1e293b;
    --history-slate-900: #0f172a;

    --history-radius-xl: 24px;
    --history-radius-lg: 18px;
    --history-radius-md: 12px;

    --history-shadow-sm: 0 3px 14px rgba(15, 23, 42, .06);
    --history-shadow-md: 0 12px 38px rgba(15, 23, 42, .09);
    --history-shadow-lg: 0 20px 55px rgba(15, 23, 42, .14);
}

.history-v2,
.history-v2 * {
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

.history-v2 {
    padding-bottom: 45px;
}

@keyframes historyFadeUp {
    from {
        opacity: 0;
        transform: translateY(22px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes historyPulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }

    50% {
        opacity: .4;
        transform: scale(.75);
    }
}

@keyframes historyFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-7px);
    }
}

/* =========================================================
   HERO
========================================================= */

.history-hero {
    position: relative;
    overflow: hidden;

    border-radius: var(--history-radius-xl);

    padding: 34px 38px;

    margin-bottom: 24px;

    color: white;

    background:
        linear-gradient(
            135deg,
            #1e293b 0%,
            #334155 50%,
            #0f172a 100%
        );

    box-shadow:
        0 16px 46px rgba(15, 23, 42, .24);

    animation:
        historyFadeUp .45s ease both;
}

.history-hero::before {
    content: '';

    position: absolute;

    width: 420px;
    height: 420px;

    border-radius: 50%;

    right: -130px;
    top: -190px;

    background:
        radial-gradient(
            circle,
            rgba(239, 68, 68, .30),
            transparent 70%
        );
}

.history-hero::after {
    content: '';

    position: absolute;

    width: 260px;
    height: 260px;

    left: 25%;
    bottom: -190px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(59,130,246,.20),
            transparent 70%
        );
}

.history-hero-content {
    position: relative;
    z-index: 2;

    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 20px;

    flex-wrap: wrap;
}

.history-hero-copy {
    max-width: 700px;
}

.history-kicker {
    display: inline-flex;

    align-items: center;

    gap: 8px;

    margin-bottom: 12px;

    padding: 6px 13px;

    border-radius: 30px;

    background: rgba(255,255,255,.08);

    border:
        1px solid rgba(255,255,255,.12);

    backdrop-filter: blur(8px);

    font-size: .70rem;

    font-weight: 800;

    letter-spacing: .07em;

    text-transform: uppercase;

    color: rgba(255,255,255,.82);
}

.history-kicker .dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    background: #4ade80;

    animation:
        historyPulse 1.3s infinite;
}

.history-hero h1 {
    margin-bottom: 8px;

    font-size:
        clamp(1.5rem, 3vw, 2.1rem);

    font-weight: 900;

    line-height: 1.2;
}

.history-hero p {
    margin: 0;

    color: rgba(255,255,255,.72);

    font-size: .92rem;

    line-height: 1.55;
}

.history-actions {
    display: flex;

    align-items: center;

    gap: 10px;

    flex-wrap: wrap;
}

.history-back,
.history-create {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 7px;

    padding: 11px 16px;

    border-radius: 13px;

    text-decoration: none;

    font-size: .80rem;

    font-weight: 800;

    transition: .22s ease;
}

.history-back {
    color: white;

    background: rgba(255,255,255,.08);

    border:
        1px solid rgba(255,255,255,.16);
}

.history-back:hover {
    color: white;
    background: rgba(255,255,255,.14);
}

.history-create {
    color: white;

    border: none;

    background:
        linear-gradient(
            135deg,
            var(--history-red),
            var(--history-red-dark)
        );

    box-shadow:
        0 8px 20px rgba(239,68,68,.22);
}

.history-create:hover {
    color: white;

    transform:
        translateY(-2px);

    box-shadow:
        0 12px 25px rgba(239,68,68,.30);
}

/* =========================================================
   FILTER
========================================================= */

.history-filter-card {
    background: white;

    border-radius:
        var(--history-radius-lg);

    border:
        1px solid var(--history-slate-100);

    box-shadow:
        var(--history-shadow-sm);

    margin-bottom: 22px;

    overflow: hidden;

    animation:
        historyFadeUp .45s .08s ease both;
}

.history-filter-head {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 10px;

    padding: 16px 20px;

    border-bottom:
        1px solid var(--history-slate-100);
}

.history-filter-title {
    display: flex;

    align-items: center;

    gap: 9px;

    color: var(--history-slate-800);

    font-size: .87rem;

    font-weight: 800;
}

.history-filter-icon {
    width: 32px;
    height: 32px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border-radius: 9px;

    background: var(--history-red-soft);

    color: var(--history-red);
}

.history-filter-active {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 10px;

    border-radius: 20px;

    color: var(--history-red-dark);

    background: var(--history-red-soft);

    font-size: .69rem;

    font-weight: 800;
}

.history-filter-body {
    padding: 18px 20px;
}

.history-label {
    display: block;

    margin-bottom: 6px;

    color: var(--history-slate-500);

    font-size: .68rem;

    font-weight: 800;

    letter-spacing: .05em;

    text-transform: uppercase;
}

.history-control {
    width: 100%;

    padding: 10px 13px;

    border:
        1.5px solid var(--history-slate-200);

    border-radius:
        var(--history-radius-md);

    background: white;

    color: var(--history-slate-700);

    font-size: .81rem;

    outline: none;

    transition: .2s ease;
}

.history-control:focus {
    border-color:
        var(--history-red);

    box-shadow:
        0 0 0 3px rgba(239,68,68,.08);
}

.history-btn-filter {
    width: 100%;

    min-height: 41px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 7px;

    border: none;

    border-radius:
        var(--history-radius-md);

    color: white;

    background:
        linear-gradient(
            135deg,
            var(--history-red),
            var(--history-red-dark)
        );

    font-size: .79rem;

    font-weight: 800;

    transition: .2s ease;
}

.history-btn-filter:hover {
    transform:
        translateY(-1px);

    box-shadow:
        0 8px 18px rgba(239,68,68,.22);
}

.history-btn-reset {
    min-height: 41px;

    width: 100%;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 6px;

    border-radius:
        var(--history-radius-md);

    border:
        1.5px solid var(--history-slate-200);

    color: var(--history-slate-600);

    background: var(--history-slate-50);

    font-size: .79rem;

    font-weight: 700;

    text-decoration: none;

    transition: .2s ease;
}

.history-btn-reset:hover {
    color: var(--history-slate-800);
    background: var(--history-slate-100);
}

/* =========================================================
   RESULTS CARD
========================================================= */

.history-results {
    overflow: hidden;

    background: white;

    border-radius:
        var(--history-radius-xl);

    border:
        1px solid var(--history-slate-100);

    box-shadow:
        var(--history-shadow-md);

    animation:
        historyFadeUp .45s .15s ease both;
}

.history-results-head {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 12px;

    padding: 19px 22px;

    border-bottom:
        1px solid var(--history-slate-100);

    flex-wrap: wrap;
}

.history-results-title {
    display: flex;

    align-items: center;

    gap: 10px;

    color: var(--history-slate-800);

    font-size: .90rem;

    font-weight: 800;
}

.history-results-title .icon {
    width: 34px;
    height: 34px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: rgba(59,130,246,.10);

    color: var(--history-blue);
}

.history-counter {
    padding: 5px 11px;

    border-radius: 20px;

    color: var(--history-slate-600);

    background: var(--history-slate-100);

    font-size: .70rem;

    font-weight: 800;
}

/* =========================================================
   TABLE
========================================================= */

.history-table {
    width: 100%;
    border-collapse: collapse;
}

.history-table thead th {
    padding: 11px 15px;

    border-bottom:
        1px solid var(--history-slate-200);

    background: var(--history-slate-50);

    color: var(--history-slate-400);

    white-space: nowrap;

    font-size: .66rem;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .06em;
}

.history-table tbody tr {
    border-bottom:
        1px solid var(--history-slate-100);

    transition: .17s ease;
}

.history-table tbody tr:last-child {
    border-bottom: none;
}

.history-table tbody tr:hover {
    background: #fbfcff;
}

.history-table tbody td {
    padding: 14px 15px;

    vertical-align: middle;

    color: var(--history-slate-700);

    font-size: .80rem;
}

.history-ref {
    display: flex;

    align-items: center;

    gap: 8px;
}

.history-ref-icon {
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
            var(--history-red),
            var(--history-red-dark)
        );

    font-size: .69rem;

    font-weight: 900;
}

.history-ref strong {
    display: block;

    color: var(--history-slate-800);

    font-size: .75rem;
}

.history-ref small {
    color: var(--history-slate-400);

    font-size: .66rem;
}

.history-description {
    max-width: 230px;

    color: var(--history-slate-600);

    line-height: 1.42;
}

.history-location {
    display: flex;

    gap: 5px;

    align-items: flex-start;

    max-width: 210px;

    color: var(--history-slate-500);

    line-height: 1.4;
}

.history-location i {
    color: var(--history-red);

    margin-top: 2px;
}

/* =========================================================
   STATUS V2
========================================================= */

.history-status-stack {
    display: flex;

    flex-direction: column;

    align-items: flex-start;

    gap: 5px;
}

.history-status {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 5px 10px;

    border-radius: 30px;

    font-size: .65rem;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .04em;

    white-space: nowrap;
}

.history-status .dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;
}

.hs-soumise {
    color: #1d4ed8;
    background: rgba(59,130,246,.11);
}

.hs-soumise .dot {
    background: #3b82f6;
}

.hs-validee {
    color: #0e7490;
    background: rgba(6,182,212,.12);
}

.hs-validee .dot {
    background: #06b6d4;
}

.hs-en_dispatch {
    color: #b45309;
    background: rgba(245,158,11,.13);
}

.hs-en_dispatch .dot {
    background: #f59e0b;

    animation:
        historyPulse 1s infinite;
}

.hs-affectee {
    color: #6d28d9;
    background: rgba(139,92,246,.12);
}

.hs-affectee .dot {
    background: #8b5cf6;
}

.hs-cloturee {
    color: #047857;
    background: rgba(16,185,129,.12);
}

.hs-cloturee .dot {
    background: #10b981;
}

.hs-annulee {
    color: #b91c1c;
    background: rgba(239,68,68,.11);
}

.hs-annulee .dot {
    background: #ef4444;
}

.history-intervention-state {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    font-size: .68rem;

    font-weight: 700;

    color: var(--history-slate-500);
}

.history-intervention-state i {
    color: var(--history-red);
}

.history-intervention-state.active {
    color: #b45309;
}

.history-intervention-state.success {
    color: #047857;
}

.history-intervention-state.danger {
    color: #b91c1c;
}

/* =========================================================
   URGENCY
========================================================= */

.history-urgency {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 10px;

    border-radius: 30px;

    font-size: .67rem;

    font-weight: 800;
}

.history-urgency .dot {
    width: 6px;
    height: 6px;

    border-radius: 50%;
}

.hu-normal {
    color: #475569;
    background: #f1f5f9;
}

.hu-normal .dot {
    background: #94a3b8;
}

.hu-high {
    color: #92400e;
    background: #fef3c7;
}

.hu-high .dot {
    background: #f59e0b;
}

.hu-critical {
    color: #991b1b;
    background: #fee2e2;
}

.hu-critical .dot {
    background: #ef4444;

    animation:
        historyPulse 1s infinite;
}

/* =========================================================
   VIEW BUTTON
========================================================= */

.history-view-btn {
    width: 35px;
    height: 35px;

    display: inline-flex;

    align-items: center;
    justify-content: center;

    border-radius: 10px;

    border:
        1.5px solid rgba(239,68,68,.20);

    color: var(--history-red);

    background: rgba(239,68,68,.05);

    text-decoration: none;

    transition: .2s ease;
}

.history-view-btn:hover {
    transform:
        translateY(-2px);

    color: white;

    background: var(--history-red);

    box-shadow:
        0 7px 16px rgba(239,68,68,.20);
}

/* =========================================================
   EMPTY
========================================================= */

.history-empty {
    padding: 65px 20px;

    text-align: center;
}

.history-empty-icon {
    width: 92px;
    height: 92px;

    margin: 0 auto 19px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background:
        linear-gradient(
            135deg,
            var(--history-slate-100),
            var(--history-slate-50)
        );

    color: var(--history-slate-400);

    font-size: 2.2rem;

    animation:
        historyFloat 3s ease-in-out infinite;
}

.history-empty h5 {
    margin-bottom: 6px;

    color: var(--history-slate-800);

    font-weight: 800;
}

.history-empty p {
    color: var(--history-slate-400);

    font-size: .82rem;
}

/* =========================================================
   PAGINATION
========================================================= */

.history-pagination {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 15px;

    flex-wrap: wrap;

    padding: 15px 20px;

    background: var(--history-slate-50);

    border-top:
        1px solid var(--history-slate-100);
}

.history-page-info {
    color: var(--history-slate-500);

    font-size: .73rem;
}

.pagination .page-link {
    color: var(--history-slate-700);

    border-color: var(--history-slate-200);

    font-size: .78rem;
}

.pagination .page-item.active .page-link {
    color: white;

    border-color:
        var(--history-red);

    background:
        var(--history-red);
}

/* =========================================================
   MOBILE
========================================================= */

.history-mobile-list {
    display: none;
}

.history-mobile-card {
    padding: 17px;

    border-bottom:
        1px solid var(--history-slate-100);
}

.history-mobile-card:last-child {
    border-bottom: none;
}

.history-mobile-top {
    display: flex;

    justify-content: space-between;
    align-items: flex-start;

    gap: 10px;

    margin-bottom: 10px;
}

.history-mobile-ref {
    color: var(--history-slate-800);

    font-size: .78rem;

    font-weight: 800;
}

.history-mobile-date {
    margin-top: 3px;

    color: var(--history-slate-400);

    font-size: .67rem;
}

.history-mobile-description {
    margin-bottom: 10px;

    color: var(--history-slate-600);

    font-size: .78rem;

    line-height: 1.5;
}

.history-mobile-location {
    margin-bottom: 12px;

    display: flex;

    gap: 6px;

    color: var(--history-slate-500);

    font-size: .72rem;

    line-height: 1.4;
}

.history-mobile-location i {
    color: var(--history-red);
}

.history-mobile-meta {
    display: flex;

    flex-wrap: wrap;

    gap: 7px;

    margin-bottom: 10px;
}

.history-mobile-bottom {
    display: flex;

    justify-content: space-between;
    align-items: center;

    gap: 10px;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {
    .history-hero {
        padding: 28px 24px;
    }
}

@media (max-width: 768px) {
    .history-desktop-table {
        display: none;
    }

    .history-mobile-list {
        display: block;
    }

    .history-pagination {
        justify-content: center;
        text-align: center;
    }

    .history-actions {
        width: 100%;
    }

    .history-back,
    .history-create {
        flex: 1;
    }
}

@media (max-width: 480px) {
    .history-hero {
        padding: 24px 19px;
    }

    .history-actions {
        flex-direction: column;
    }

    .history-back,
    .history-create {
        width: 100%;
    }

    .history-filter-body {
        padding: 15px;
    }
}
</style>

@php
    $user = auth()->user();

    $isStudent = $user->isEtudiant();
    $isAmbulancier = $user->isAmbulancier();
    $isAdmin = $user->isAdmin();

    $filtersActifs =
        request()->filled('statut_v2')
        || request()->filled('niveau_urgence')
        || request()->filled('date_debut')
        || request()->filled('date_fin');
@endphp

<div class="history-v2">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <section class="history-hero">

        <div class="history-hero-content">

            <div class="history-hero-copy">

                <div class="history-kicker">
                    <span class="dot"></span>

                    Historique sécurisé
                </div>

                <h1>
                    @if($isStudent)
                        Historique de mes alertes
                    @elseif($isAmbulancier)
                        Historique de mes interventions
                    @else
                        Historique global
                    @endif
                </h1>

                <p>
                    @if($isStudent)
                        Retrouvez uniquement vos propres demandes
                        d'urgence, leur niveau de priorité et
                        l'évolution des interventions associées.
                    @elseif($isAmbulancier)
                        Consultez les alertes sur lesquelles vous
                        avez été affecté, y compris les interventions
                        terminées ou refusées.
                    @else
                        Consultez et analysez l'historique complet
                        des alertes enregistrées dans le système.
                    @endif
                </p>

            </div>

            <div class="history-actions">

                <a
                    href="{{ route('alertes.index') }}"
                    class="history-back"
                >
                    <i class="bi bi-arrow-left"></i>
                    Alertes
                </a>

                @if($isStudent || $isAdmin)

                    <a
                        href="{{ route('alertes.create') }}"
                        class="history-create"
                    >
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Nouvelle alerte
                    </a>

                @endif

            </div>

        </div>

    </section>

    {{-- =====================================================
         FILTRES V2
    ====================================================== --}}
    <section class="history-filter-card">

        <div class="history-filter-head">

            <div class="history-filter-title">

                <span class="history-filter-icon">
                    <i class="bi bi-sliders"></i>
                </span>

                Rechercher dans l'historique

            </div>

            @if($filtersActifs)

                <span class="history-filter-active">

                    <i class="bi bi-funnel-fill"></i>

                    Filtres actifs

                </span>

            @endif

        </div>

        <div class="history-filter-body">

            <form
                method="GET"
                action="{{ route('alertes.historique') }}"
            >

                <div class="row g-3 align-items-end">

                    {{-- STATUT V2 --}}
                    <div class="col-lg-3 col-md-6">

                        <label
                            for="statut_v2"
                            class="history-label"
                        >
                            État de l'alerte
                        </label>

                        <select
                            id="statut_v2"
                            name="statut_v2"
                            class="history-control"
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

                    {{-- URGENCE --}}
                    <div class="col-lg-2 col-md-6">

                        <label
                            for="niveau_urgence"
                            class="history-label"
                        >
                            Urgence
                        </label>

                        <select
                            id="niveau_urgence"
                            name="niveau_urgence"
                            class="history-control"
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

                    {{-- DATE DEBUT --}}
                    <div class="col-lg-2 col-md-6">

                        <label
                            for="date_debut"
                            class="history-label"
                        >
                            Date début
                        </label>

                        <input
                            type="date"
                            id="date_debut"
                            name="date_debut"
                            value="{{ request('date_debut') }}"
                            class="history-control"
                        >

                    </div>

                    {{-- DATE FIN --}}
                    <div class="col-lg-2 col-md-6">

                        <label
                            for="date_fin"
                            class="history-label"
                        >
                            Date fin
                        </label>

                        <input
                            type="date"
                            id="date_fin"
                            name="date_fin"
                            value="{{ request('date_fin') }}"
                            class="history-control"
                        >

                    </div>

                    {{-- ACTIONS --}}
                    <div class="col-lg-3">

                        <div class="row g-2">

                            <div class="col-7">

                                <button
                                    type="submit"
                                    class="history-btn-filter"
                                >
                                    <i class="bi bi-search"></i>

                                    Rechercher
                                </button>

                            </div>

                            <div class="col-5">

                                <a
                                    href="{{ route('alertes.historique') }}"
                                    class="history-btn-reset"
                                >
                                    <i class="bi bi-arrow-counterclockwise"></i>

                                    Reset
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </section>

    {{-- =====================================================
         HISTORIQUE
    ====================================================== --}}
    <section class="history-results">

        <div class="history-results-head">

            <div class="history-results-title">

                <span class="icon">
                    <i class="bi bi-clock-history"></i>
                </span>

                @if($isStudent)
                    Mes demandes
                @elseif($isAmbulancier)
                    Mes interventions passées
                @else
                    Toutes les alertes
                @endif

            </div>

            <span class="history-counter">

                {{ $alertes->total() }}

                résultat{{ $alertes->total() > 1 ? 's' : '' }}

            </span>

        </div>

        @if($alertes->count() > 0)

            {{-- =================================================
                 DESKTOP
            ================================================== --}}
            <div class="history-desktop-table table-responsive">

                <table
                    class="history-table"
                    style="min-width: 1050px;"
                >

                    <thead>

                        <tr>

                            <th>Alerte</th>

                            @if($isAdmin)
                                <th>Victime</th>
                            @endif

                            <th>Description</th>

                            <th>Localisation</th>

                            <th>État</th>

                            <th>Urgence</th>

                            <th>Date</th>

                            <th class="text-center">
                                Détail
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    @foreach($alertes as $alerte)

                        @php
                            /*
                             * -----------------------------------------
                             * Dernière intervention / intervention active
                             * -----------------------------------------
                             */

                            $interventionActive =
                                $alerte->interventions
                                    ->first(
                                        fn ($intervention) =>
                                            $intervention->estActive()
                                    );

                            $derniereIntervention =
                                $alerte->interventions->first();

                            $intervention =
                                $interventionActive
                                ?? $derniereIntervention;

                            /*
                             * -----------------------------------------
                             * Statut alerte V2
                             * -----------------------------------------
                             */

                            $statutV2 =
                                $alerte->statut_v2
                                ?? 'soumise';

                            $statutLabel =
                                match($statutV2) {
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
                             * -----------------------------------------
                             * Statut intervention
                             * -----------------------------------------
                             */

                            $interventionLabel = null;
                            $interventionCss = '';

                            if ($intervention) {

                                $interventionLabel =
                                    $intervention->statut_label;

                                $interventionCss =
                                    match($intervention->statut) {

                                        'affectee',
                                        'acceptee',
                                        'en_route',
                                        'sur_place',
                                        'prise_en_charge',
                                        'en_transport'
                                            => 'active',

                                        'terminee'
                                            => 'success',

                                        'refusee',
                                        'annulee'
                                            => 'danger',

                                        default
                                            => '',
                                    };
                            }

                            /*
                             * -----------------------------------------
                             * Urgence
                             * -----------------------------------------
                             */

                            $niveau =
                                $alerte->niveau_evalue
                                ?? $alerte->niveau_signale
                                ?? $alerte->niveau_urgence
                                ?? 'normale';

                            $urgenceCss =
                                match($niveau) {
                                    'critique' =>
                                        'hu-critical',

                                    'elevee' =>
                                        'hu-high',

                                    default =>
                                        'hu-normal',
                                };

                            $urgenceLabel =
                                match($niveau) {
                                    'critique' =>
                                        'Critique',

                                    'elevee' =>
                                        'Élevée',

                                    default =>
                                        'Normale',
                                };

                            /*
                             * -----------------------------------------
                             * Victime
                             * -----------------------------------------
                             */

                            $victime =
                                $alerte->victimeEtudiant
                                ?? $alerte->etudiant;

                            $victimeNom =
                                trim(
                                    (
                                        $alerte->victime_prenom
                                        ?? $victime?->prenom
                                        ?? ''
                                    )
                                    . ' '
                                    . (
                                        $alerte->victime_nom
                                        ?? $victime?->nom
                                        ?? ''
                                    )
                                );
                        @endphp

                        <tr>

                            {{-- ALERTE --}}
                            <td>

                                <div class="history-ref">

                                    <div class="history-ref-icon">
                                        #{{ $alerte->id }}
                                    </div>

                                    <div>

                                        <strong>
                                            {{
                                                $alerte->reference
                                                ?? 'ALT-' . $alerte->id
                                            }}
                                        </strong>

                                        <small>
                                            {{
                                                optional(
                                                    $alerte->date_heure
                                                )->format('H:i')
                                            }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            {{-- VICTIME ADMIN --}}
                            @if($isAdmin)

                                <td>

                                    <strong
                                        style="
                                            color:
                                                var(--history-slate-800);
                                            font-size: .78rem;
                                        "
                                    >
                                        {{
                                            $victimeNom
                                            ?: 'Non renseignée'
                                        }}
                                    </strong>

                                    @if($victime?->code_permanent)

                                        <div
                                            style="
                                                color:
                                                    var(--history-slate-400);
                                                font-size: .67rem;
                                                margin-top: 2px;
                                            "
                                        >
                                            {{
                                                $victime->code_permanent
                                            }}
                                        </div>

                                    @endif

                                </td>

                            @endif

                            {{-- DESCRIPTION --}}
                            <td>

                                <div class="history-description">

                                    {{
                                        \Illuminate\Support\Str::limit(
                                            $alerte->description_etat,
                                            65
                                        )
                                    }}

                                </div>

                            </td>

                            {{-- LOCALISATION --}}
                            <td>

                                <div class="history-location">

                                    <i class="bi bi-geo-alt-fill"></i>

                                    <span>
                                        {{
                                            \Illuminate\Support\Str::limit(
                                                $alerte->localisation,
                                                38
                                            )
                                        }}
                                    </span>

                                </div>

                            </td>

                            {{-- ETAT --}}
                            <td>

                                <div class="history-status-stack">

                                    <span
                                        class="
                                            history-status
                                            hs-{{ $statutV2 }}
                                        "
                                    >

                                        <span class="dot"></span>

                                        {{ $statutLabel }}

                                    </span>

                                    @if($intervention)

                                        <span
                                            class="
                                                history-intervention-state
                                                {{ $interventionCss }}
                                            "
                                        >

                                            <i class="bi bi-truck"></i>

                                            {{ $interventionLabel }}

                                        </span>

                                    @elseif(
                                        in_array(
                                            $statutV2,
                                            [
                                                'validee',
                                                'en_dispatch',
                                            ],
                                            true
                                        )
                                    )

                                        <span
                                            class="
                                                history-intervention-state
                                                active
                                            "
                                        >

                                            <i class="bi bi-search"></i>

                                            Dispatch

                                        </span>

                                    @endif

                                </div>

                            </td>

                            {{-- URGENCE --}}
                            <td>

                                <span
                                    class="
                                        history-urgency
                                        {{ $urgenceCss }}
                                    "
                                >

                                    <span class="dot"></span>

                                    {{ $urgenceLabel }}

                                </span>

                            </td>

                            {{-- DATE --}}
                            <td>

                                <div
                                    style="
                                        font-size: .76rem;
                                        font-weight: 700;
                                        color:
                                            var(--history-slate-700);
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
                                        font-size: .67rem;
                                        color:
                                            var(--history-slate-400);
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
                                    class="history-view-btn"
                                    title="Voir l'alerte"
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
            <div class="history-mobile-list">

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

                        $intervention =
                            $interventionActive
                            ?? $derniereIntervention;

                        $statutV2 =
                            $alerte->statut_v2
                            ?? 'soumise';

                        $statutLabel =
                            match($statutV2) {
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

                        $urgenceCss =
                            match($niveau) {
                                'critique' =>
                                    'hu-critical',

                                'elevee' =>
                                    'hu-high',

                                default =>
                                    'hu-normal',
                            };

                        $urgenceLabel =
                            match($niveau) {
                                'critique' =>
                                    'Critique',

                                'elevee' =>
                                    'Élevée',

                                default =>
                                    'Normale',
                            };
                    @endphp

                    <article class="history-mobile-card">

                        <div class="history-mobile-top">

                            <div>

                                <div class="history-mobile-ref">

                                    {{
                                        $alerte->reference
                                        ?? '#'
                                            . $alerte->id
                                    }}

                                </div>

                                <div class="history-mobile-date">

                                    {{
                                        optional(
                                            $alerte->date_heure
                                        )->format(
                                            'd/m/Y H:i'
                                        )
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
                                class="history-view-btn"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </a>

                        </div>

                        <div class="history-mobile-description">

                            {{
                                \Illuminate\Support\Str::limit(
                                    $alerte->description_etat,
                                    110
                                )
                            }}

                        </div>

                        <div class="history-mobile-location">

                            <i class="bi bi-geo-alt-fill"></i>

                            <span>
                                {{
                                    \Illuminate\Support\Str::limit(
                                        $alerte->localisation,
                                        65
                                    )
                                }}
                            </span>

                        </div>

                        <div class="history-mobile-meta">

                            <span
                                class="
                                    history-status
                                    hs-{{ $statutV2 }}
                                "
                            >

                                <span class="dot"></span>

                                {{ $statutLabel }}

                            </span>

                            <span
                                class="
                                    history-urgency
                                    {{ $urgenceCss }}
                                "
                            >

                                <span class="dot"></span>

                                {{ $urgenceLabel }}

                            </span>

                        </div>

                        <div class="history-mobile-bottom">

                            <div>

                                @if($intervention)

                                    <span
                                        class="
                                            history-intervention-state
                                        "
                                    >

                                        <i class="bi bi-truck"></i>

                                        {{
                                            $intervention
                                                ->statut_label
                                        }}

                                    </span>

                                @elseif(
                                    in_array(
                                        $statutV2,
                                        [
                                            'validee',
                                            'en_dispatch',
                                        ],
                                        true
                                    )
                                )

                                    <span
                                        class="
                                            history-intervention-state
                                            active
                                        "
                                    >
                                        <i class="bi bi-search"></i>

                                        Dispatch en cours
                                    </span>

                                @endif

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

            {{-- =================================================
                 PAGINATION
            ================================================== --}}
            <div class="history-pagination">

                <div class="history-page-info">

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

                    résultat(s)

                </div>

                <div>
                    {{
                        $alertes
                            ->appends(
                                request()->query()
                            )
                            ->links(
                                'pagination::bootstrap-5'
                            )
                    }}
                </div>

            </div>

        @else

            {{-- =================================================
                 VIDE
            ================================================== --}}
            <div class="history-empty">

                <div class="history-empty-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <h5>
                    Aucun historique trouvé
                </h5>

                <p>
                    @if($isStudent)

                        Aucune de vos alertes ne correspond
                        actuellement aux critères sélectionnés.

                    @elseif($isAmbulancier)

                        Aucune intervention passée ne correspond
                        aux critères sélectionnés.

                    @else

                        Aucun résultat ne correspond aux filtres.

                    @endif
                </p>

                @if($isStudent)

                    <a
                        href="{{ route('alertes.create') }}"
                        class="history-create mt-2"
                    >
                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Déclencher une alerte
                    </a>

                @endif

            </div>

        @endif

    </section>

</div>
@endsection
