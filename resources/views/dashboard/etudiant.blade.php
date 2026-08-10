<!-- resources/views/dashboard/etudiant.blade.php -->
@extends('layouts.app')

@section('title', 'Mon espace — Urgences Ambulances')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

/* ═══════════════════════════════════
   VARIABLES & BASE
═══════════════════════════════════ */
:root {
    --red:       #FF3B30;
    --red-dark:  #C0392B;
    --red-glow:  rgba(255,59,48,0.25);
    --purple:    #6C63FF;
    --amber:     #F59E0B;
    --green:     #10B981;
    --slate-50:  #f8fafc;
    --slate-100: #f1f5f9;
    --slate-200: #e2e8f0;
    --slate-400: #94a3b8;
    --slate-600: #475569;
    --slate-800: #1e293b;
    --white:     #ffffff;
    --radius-xl: 22px;
    --radius-lg: 16px;
    --radius-md: 12px;
    --shadow-sm: 0 2px 12px rgba(0,0,0,0.06);
    --shadow-md: 0 6px 28px rgba(0,0,0,0.10);
    --shadow-lg: 0 16px 48px rgba(0,0,0,0.14);
}

.etd-dashboard * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

/* S'assurer que Font Awesome est visible */
.etd-dashboard .fas,
.etd-dashboard .far,
.etd-dashboard .fab,
.etd-dashboard .fa,
.etd-dashboard i[class*="fa-"] {
    display: inline-block !important;
    font-style: normal !important;
    font-variant: normal !important;
    text-rendering: auto !important;
    line-height: 1 !important;
    font-weight: 900 !important;
    -webkit-font-smoothing: antialiased !important;
    -moz-osx-font-smoothing: grayscale !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* Correction spécifique pour les icônes dans les boutons */
.etd-dashboard .btn i,
.etd-dashboard button i {
    pointer-events: none;
}

/* S'assurer que les icônes de fond sont visibles */
.etd-dashboard .bg-icon {
    font-family: "Font Awesome 6 Free" !important;
    font-weight: 900 !important;
}

/* ═══════════════════════════════════
   ANIMATIONS
═══════════════════════════════════ */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}

@keyframes countUp {
    from { opacity: 0; transform: scale(0.6); }
    to   { opacity: 1; transform: scale(1); }
}

@keyframes pulse-ring {
    0%   { transform: scale(0.95); box-shadow: 0 0 0 0 var(--red-glow); }
    70%  { transform: scale(1);    box-shadow: 0 0 0 14px transparent; }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 transparent; }
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0.35; }
}

@keyframes floatY {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-8px); }
}

@keyframes spin-slow {
    to { transform: rotate(360deg); }
}

/* ═══════════════════════════════════
   WRAPPER
═══════════════════════════════════ */
.etd-dashboard {
    animation: fadeIn 0.4s ease;
    padding-bottom: 40px;
}

/* ═══════════════════════════════════
   HERO BANNER - ROUGE COMME LA NAVBAR
═══════════════════════════════════ */
.hero-banner {
    background: linear-gradient(135deg, #FF3B30 0%, #D63031 60%, #C0392B 100%);
    border-radius: var(--radius-xl);
    padding: 36px 36px 36px 40px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    animation: fadeUp 0.5s ease both;
    box-shadow: 0 4px 20px rgba(255, 59, 48, 0.35);
}

.hero-banner::before {
    content: '';
    position: absolute;
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(255,255,255,0.10) 0%, transparent 70%);
    top: -160px; right: -100px;
    border-radius: 50%;
}

.hero-banner::after {
    content: '';
    position: absolute;
    width: 250px; height: 250px;
    background: radial-gradient(circle, rgba(0,0,0,0.12) 0%, transparent 70%);
    bottom: -100px; left: 200px;
    border-radius: 50%;
}

.hero-banner .particle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.12;
    animation: floatY 4s ease-in-out infinite;
}

.hero-banner .p1 { width: 80px; height: 80px; background: rgba(255,255,255,0.15); top: 10px; right: 220px; animation-delay: 0s; }
.hero-banner .p2 { width: 40px; height: 40px; background: rgba(255,255,255,0.10); top: 55%; right: 100px;  animation-delay: 1.5s; }
.hero-banner .p3 { width: 55px; height: 55px; background: rgba(0,0,0,0.10);       bottom: 10px; right: 350px; animation-delay: 0.8s; }

.hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.hero-left { max-width: 520px; }

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.15);
    color: rgba(255,255,255,0.85);
    padding: 5px 14px;
    border-radius: 30px;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 14px;
    backdrop-filter: blur(8px);
}

.hero-badge .live-dot {
    width: 7px; height: 7px;
    background: #4ADE80;
    border-radius: 50%;
    animation: blink 1.2s ease-in-out infinite;
}

.hero-left h2 {
    font-size: clamp(1.4rem, 3vw, 2rem);
    font-weight: 800;
    color: white;
    margin-bottom: 10px;
    line-height: 1.25;
}

.hero-left h2 .name { color: #FFD93D; }

.hero-left .meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
}

.hero-left .chip {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.12);
    color: rgba(255,255,255,0.85);
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
    backdrop-filter: blur(8px);
}

.hero-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}

.hero-right .time-display {
    text-align: right;
    color: rgba(255,255,255,0.55);
    font-size: 0.78rem;
}

.hero-right .time-display strong {
    display: block;
    font-size: 1.6rem;
    font-weight: 800;
    color: white;
    letter-spacing: 0.02em;
    line-height: 1;
    margin-bottom: 2px;
}

.btn-trigger-alert {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 13px 26px;
    background: linear-gradient(135deg, #FFD93D, #F59E0B);
    color: #1E293B;
    border-radius: 14px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    animation: pulse-ring 2s infinite;
    position: relative;
    z-index: 2;
    letter-spacing: 0.01em;
}

.btn-trigger-alert:hover {
    color: #1E293B;
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 14px 36px rgba(245, 158, 11, 0.4);
    animation: none;
}

.btn-trigger-alert i { font-size: 1rem; }

/* ═══════════════════════════════════
   STAT CARDS
═══════════════════════════════════ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.s-card {
    border-radius: var(--radius-xl);
    padding: 24px 22px;
    position: relative;
    overflow: hidden;
    cursor: default;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: fadeUp 0.5s ease both;
}

.s-card:nth-child(1) { animation-delay: 0.05s; }
.s-card:nth-child(2) { animation-delay: 0.10s; }
.s-card:nth-child(3) { animation-delay: 0.15s; }
.s-card:nth-child(4) { animation-delay: 0.20s; }

.s-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }

.s-card .bg-icon {
    position: absolute;
    right: -10px;
    bottom: -10px;
    font-size: 5rem;
    opacity: 0.10;
    transition: opacity 0.3s, transform 0.3s;
}

.s-card:hover .bg-icon { opacity: 0.18; transform: scale(1.1) rotate(-5deg); }

.s-card .s-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    opacity: 0.8;
    margin-bottom: 10px;
}

.s-card .s-value {
    font-size: 2.6rem;
    font-weight: 900;
    line-height: 1;
    margin-bottom: 6px;
    animation: countUp 0.6s ease both;
}

.s-card .s-sub {
    font-size: 0.75rem;
    opacity: 0.7;
    font-weight: 500;
}

.s-card.card-total {
    background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
    color: white;
    box-shadow: 0 8px 28px rgba(79,70,229,0.35);
}

.s-card.card-encours {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: white;
    box-shadow: 0 8px 28px rgba(239,68,68,0.35);
}

.s-card.card-term {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
    box-shadow: 0 8px 28px rgba(16,185,129,0.30);
}

.s-card.card-amb {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
    box-shadow: 0 8px 28px rgba(245,158,11,0.30);
}

/* ═══════════════════════════════════
   MAIN GRID (TABLE + SIDE)
═══════════════════════════════════ */
.main-grid {
    display: grid;
    grid-template-columns: 1fr 320px;
    gap: 22px;
    align-items: start;
}

/* ═══════════════════════════════════
   TABLE CARD
═══════════════════════════════════ */
.table-card {
    background: var(--white);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    overflow: hidden;
    animation: fadeUp 0.5s 0.25s ease both;
}

.card-hdr {
    padding: 20px 24px;
    border-bottom: 1px solid var(--slate-100);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-hdr .ttl {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--slate-800);
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-hdr .ttl .icon-wrap {
    width: 34px; height: 34px;
    background: rgba(255,59,48,0.1);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem;
    color: var(--red);
}

.link-all {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--red);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    background: rgba(255,59,48,0.07);
    border-radius: 20px;
    transition: all 0.2s;
}

.link-all:hover { background: var(--red); color: white; }

/* TABLE */
.etd-table { width: 100%; border-collapse: collapse; }

.etd-table thead th {
    background: var(--slate-50);
    padding: 11px 18px;
    font-size: 0.71rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--slate-400);
    border-bottom: 1px solid var(--slate-200);
    white-space: nowrap;
}

.etd-table tbody tr {
    border-bottom: 1px solid var(--slate-100);
    transition: background 0.15s;
    animation: fadeUp 0.35s ease both;
}

.etd-table tbody tr:nth-child(1) { animation-delay: 0.30s; }
.etd-table tbody tr:nth-child(2) { animation-delay: 0.36s; }
.etd-table tbody tr:nth-child(3) { animation-delay: 0.42s; }
.etd-table tbody tr:nth-child(4) { animation-delay: 0.48s; }
.etd-table tbody tr:nth-child(5) { animation-delay: 0.54s; }

.etd-table tbody tr:last-child { border-bottom: none; }
.etd-table tbody tr:hover { background: #fafbff; }

.etd-table tbody td {
    padding: 14px 18px;
    font-size: 0.85rem;
    color: var(--slate-800);
    vertical-align: middle;
}

.id-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px; height: 36px;
    background: linear-gradient(135deg, var(--red), var(--red-dark));
    color: white;
    border-radius: 10px;
    font-weight: 800;
    font-size: 0.78rem;
}

.desc-text {
    font-weight: 500;
    color: var(--slate-800);
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-width: 200px;
}

.loc-text {
    color: var(--slate-600);
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* STATUS PILLS */
.pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.71rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    white-space: nowrap;
}

.pill .dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}

.pill-envoyee  { background: rgba(59,130,246,0.12);  color: #1d4ed8; }
.pill-envoyee .dot  { background: #3b82f6; animation: blink 1.3s ease-in-out infinite; }
.pill-recue    { background: rgba(168,85,247,0.12);  color: #7c3aed; }
.pill-recue .dot    { background: #a855f7; }
.pill-en_route { background: rgba(245,158,11,0.12);  color: #b45309; }
.pill-en_route .dot { background: #f59e0b; animation: blink 0.9s ease-in-out infinite; }
.pill-arrivee  { background: rgba(16,185,129,0.12);  color: #065f46; }
.pill-arrivee .dot  { background: #10b981; }
.pill-terminee { background: rgba(100,116,139,0.1);  color: #475569; }
.pill-terminee .dot { background: #94a3b8; }
.pill-annulee  { background: rgba(239,68,68,0.10);   color: #991b1b; }
.pill-annulee .dot  { background: #ef4444; }

.date-cell { font-size: 0.78rem; }
.date-cell .d-main { font-weight: 700; color: var(--slate-800); }
.date-cell .d-time { color: var(--slate-400); margin-top: 2px; }

.btn-detail {
    padding: 7px 14px;
    background: rgba(255,59,48,0.08);
    color: var(--red);
    border: 1px solid rgba(255,59,48,0.18);
    border-radius: 10px;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-detail:hover { background: var(--red); color: white; border-color: var(--red); }

/* EMPTY STATE */
.empty-state {
    padding: 60px 24px;
    text-align: center;
}

.empty-state .anim-icon {
    width: 90px; height: 90px;
    background: linear-gradient(135deg, var(--slate-100), var(--slate-50));
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    font-size: 2.2rem;
    color: var(--slate-400);
    animation: floatY 3s ease-in-out infinite;
}

.empty-state h6 { font-weight: 700; color: var(--slate-800); margin-bottom: 6px; }
.empty-state p  { color: var(--slate-400); font-size: 0.85rem; margin-bottom: 20px; }

/* ═══════════════════════════════════
   SIDE WIDGETS
═══════════════════════════════════ */
.side-stack {
    display: flex;
    flex-direction: column;
    gap: 20px;
    animation: fadeUp 0.5s 0.30s ease both;
}

/* PROFIL WIDGET */
.widget-card {
    background: var(--white);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.profile-widget {
    padding: 24px;
    text-align: center;
    position: relative;
}

.profile-widget .avatar {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, #FF3B30, #D63031);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem;
    font-weight: 800;
    color: white;
    margin: 0 auto 14px;
    box-shadow: 0 6px 20px rgba(255,59,48,0.35);
    transition: transform 0.3s;
}

.profile-widget:hover .avatar { transform: scale(1.05); }

.profile-widget .pname {
    font-size: 1.02rem;
    font-weight: 800;
    color: var(--slate-800);
    margin-bottom: 4px;
}

.profile-widget .prole {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,59,48,0.1);
    color: var(--red);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 18px;
}

.profile-widget .info-list {
    list-style: none;
    padding: 0; margin: 0;
    text-align: left;
    border-top: 1px solid var(--slate-100);
    padding-top: 14px;
}

.profile-widget .info-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 0;
    font-size: 0.8rem;
    color: var(--slate-600);
    border-bottom: 1px solid var(--slate-100);
}

.profile-widget .info-list li:last-child { border-bottom: none; }

.profile-widget .info-list li i {
    width: 28px; height: 28px;
    background: var(--slate-50);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: var(--red);
    font-size: 0.75rem;
    flex-shrink: 0;
}

.profile-widget .info-list li span { font-weight: 600; color: var(--slate-800); }

/* GUIDE WIDGET */
.guide-widget { padding: 20px; }

.guide-widget .gw-title {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--slate-800);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.guide-widget .gw-title i { color: var(--red); }

.step-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid var(--slate-100);
    transition: all 0.2s;
}

.step-item:last-child { border-bottom: none; }
.step-item:hover { transform: translateX(4px); }

.step-item .step-num {
    width: 28px; height: 28px;
    border-radius: 8px;
    background: linear-gradient(135deg, var(--red), var(--red-dark));
    color: white;
    font-size: 0.72rem;
    font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.step-item .step-txt .s-title {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--slate-800);
    margin-bottom: 1px;
}

.step-item .step-txt .s-desc {
    font-size: 0.73rem;
    color: var(--slate-400);
    line-height: 1.4;
}

/* AMBULANCE STATUS WIDGET */
.amb-widget { padding: 20px; }

.amb-widget .gw-title {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--slate-800);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.amb-widget .gw-title span:first-child { display: flex; align-items: center; gap: 8px; }
.amb-widget .gw-title i { color: #F59E0B; }

.amb-counter {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
}

.amb-donut {
    position: relative;
    width: 90px; height: 90px;
    margin: 0 auto 14px;
}

.amb-donut svg { transform: rotate(-90deg); }

.amb-donut .donut-bg { fill: none; stroke: var(--slate-100); stroke-width: 10; }
.amb-donut .donut-fill {
    fill: none;
    stroke: #10B981;
    stroke-width: 10;
    stroke-linecap: round;
    stroke-dasharray: 220;
    stroke-dashoffset: 60;
    transition: stroke-dashoffset 1s ease;
}

.amb-donut .donut-label {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.amb-donut .donut-label .num {
    font-size: 1.4rem;
    font-weight: 900;
    color: var(--slate-800);
    line-height: 1;
}

.amb-donut .donut-label .lbl {
    font-size: 0.62rem;
    font-weight: 600;
    color: var(--slate-400);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.amb-legend {
    display: flex;
    justify-content: center;
    gap: 16px;
}

.amb-legend .leg {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--slate-600);
}

.amb-legend .leg .dot {
    width: 8px; height: 8px;
    border-radius: 50%;
}

/* ═══════════════════════════════════
   RESPONSIVE
═══════════════════════════════════ */
@media (max-width: 1100px) {
    .main-grid { grid-template-columns: 1fr; }
    .side-stack { display: grid; grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 900px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 700px) {
    .side-stack { grid-template-columns: 1fr; }
    .hero-banner { padding: 24px 20px; }
    .hero-right .time-display { display: none; }
    .hero-right { align-items: flex-start; }
}

@media (max-width: 576px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .s-card { padding: 18px 16px; }
    .s-card .s-value { font-size: 2rem; }
    .etd-table thead { display: none; }
    .etd-table tbody tr {
        display: block;
        padding: 12px 16px;
        border-bottom: 2px solid var(--slate-100);
    }
    .etd-table tbody td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 0;
        font-size: 0.82rem;
        border: none;
    }
    .etd-table tbody td::before {
        content: attr(data-label);
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--slate-400);
        min-width: 90px;
    }
}

@media (max-width: 400px) {
    .stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
    .hero-badge { font-size: 0.65rem; }
}
</style>

<div class="etd-dashboard">

    {{-- ══════════════════════════════════════════
         HERO BANNER - ROUGE COMME LA NAVBAR
    ══════════════════════════════════════════ --}}
    <div class="hero-banner">
        <div class="particle p1"></div>
        <div class="particle p2"></div>
        <div class="particle p3"></div>

        <div class="hero-content">
            <div class="hero-left">
                <div class="hero-badge">
                    <span class="live-dot"></span>
                    Plateforme d'urgences · En ligne
                </div>

                <h2>
                    Bonjour, <span class="name">{{ auth()->user()->etudiant?->prenom ?? explode(' ', auth()->user()->name)[0] }} </span>
                </h2>

                @if(auth()->user()->etudiant)
                    <div class="meta">
                        <span class="chip">
                        {{--     <i class="fas fa-graduation-cap me-1"></i>  --}}
                            {{ auth()->user()->etudiant->classe ?? 'Non définie' }}
                        </span>
                        <span class="chip">
                        {{-  <i class="fas fa-book-open me-1"></i>  --}}
                            {{ auth()->user()->etudiant->filiere ?? 'Non définie' }}
                        </span>
                        <span class="chip">
                          {{--  <i class="fas fa-fingerprint me-1"></i>  --}}
                            {{ auth()->user()->etudiant->code_permanent ?? 'N/A' }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="hero-right">
                <div class="time-display">
                    <strong id="live-time">{{ now()->format('H:i') }}</strong>
                    {{ now()->translatedFormat('l d F Y') }}
                </div>
                <a href="{{ route('alertes.create') }}" class="btn-trigger-alert">
                 {{--  <i class="fas fa-triangle-exclamation"></i>  --}}
                    Déclencher une alerte
                </a>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         STAT CARDS
    ══════════════════════════════════════════ --}}
    <div class="stats-grid">
        <div class="s-card card-total">
            <i class="fas fa-bell bg-icon"></i>
            <div class="s-label">Total alertes</div>
            <div class="s-value" data-count="{{ $statsEtudiant['total'] }}">0</div>
            <div class="s-sub">Depuis la création du compte</div>
        </div>

        <div class="s-card card-encours">
            <i class="fas fa-spinner bg-icon" style="animation: spin-slow 2s linear infinite;"></i>
            <div class="s-label">En cours</div>
            <div class="s-value" data-count="{{ $statsEtudiant['en_cours'] }}">0</div>
            <div class="s-sub">
                @if($statsEtudiant['en_cours'] > 0) Intervention active @else Aucune active @endif
            </div>
        </div>

        <div class="s-card card-term">
            <i class="fas fa-circle-check bg-icon"></i>
            <div class="s-label">Terminées</div>
            <div class="s-value" data-count="{{ $statsEtudiant['terminees'] }}">0</div>
            <div class="s-sub">Interventions résolues</div>
        </div>

        <div class="s-card card-amb">
            <i class="fas fa-truck-medical bg-icon"></i>
            <div class="s-label">Ambulances dispo</div>
            <div class="s-value" data-count="{{ $stats['ambulances_disponibles'] }}">0</div>
            <div class="s-sub">Prêtes à intervenir</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         MAIN GRID
    ══════════════════════════════════════════ --}}
    <div class="main-grid">

        {{-- TABLE MES ALERTES --}}
        <div class="table-card">
            <div class="card-hdr">
                <div class="ttl">
                    <div class="icon-wrap"><i class="fas fa-clock-rotate-left"></i></div>
                    Mes alertes récentes
                </div>
                <a href="{{ route('alertes.historique') }}" class="link-all">
                    Tout voir <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="etd-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Description</th>
                            <th>Localisation</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alertesRecentes as $alerte)
                            @php
                                $sc = match($alerte->statut) {
                                    'envoyee'  => 'pill-envoyee',
                                    'recue'    => 'pill-recue',
                                    'en_route' => 'pill-en_route',
                                    'arrivee'  => 'pill-arrivee',
                                    'terminee' => 'pill-terminee',
                                    'annulee'  => 'pill-annulee',
                                    default    => 'pill-terminee',
                                };
                                $sl = match($alerte->statut) {
                                    'envoyee'  => 'Envoyée',
                                    'recue'    => 'Reçue',
                                    'en_route' => 'En route',
                                    'arrivee'  => 'Arrivée',
                                    'terminee' => 'Terminée',
                                    'annulee'  => 'Annulée',
                                    default    => $alerte->statut,
                                };
                            @endphp
                            <tr>
                                <td data-label="ID">
                                    <div class="id-badge">#{{ $alerte->id }}</div>
                                </td>
                                <td data-label="Description">
                                    <div class="desc-text">{{ $alerte->description_etat }}</div>
                                </td>
                                <td data-label="Localisation">
                                    <div class="loc-text">
                                      {{-- <iclass="fasfa-location-dot"style="color:var(red);font-size:0.75rem;"></i> --}}
                                        {{ Str::limit($alerte->localisation, 25) }}
                                    </div>
                                </td>
                                <td data-label="Statut">
                                    <span class="pill {{ $sc }}">
                                        <span class="dot"></span>{{ $sl }}
                                    </span>
                                </td>
                                <td data-label="Date">
                                    <div class="date-cell">
                                        <div class="d-main">{{ $alerte->date_heure?->format('d/m/Y') }}</div>
                                        <div class="d-time">{{ $alerte->date_heure?->format('H:i') }}</div>
                                    </div>
                                </td>
                                <td data-label="Action" class="text-center">
                                    <a href="{{ route('alertes.show', $alerte->id) }}" class="btn-detail">
                                       {{--  <i class="fas fa-eye"></i>  --}} Voir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:0;">
                                    <div class="empty-state">
                                        <div class="anim-icon">
                                            <i class="fas fa-inbox"></i>
                                        </div>
                                        <h6>Aucune alerte pour le moment</h6>
                                        <p>Vos demandes d'urgence apparaîtront ici</p>
                                        <a href="{{ route('alertes.create') }}" class="btn-trigger-alert" style="display:inline-flex; animation:none;">
                                    {{-- <iclass="fasfa-plus"></i> --}} Première alerte
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SIDE WIDGETS --}}
        <div class="side-stack">

            {{-- PROFIL --}}
            <div class="widget-card">
                <div class="profile-widget">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->etudiant?->prenom ?? auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(auth()->user()->etudiant?->nom ?? '', 0, 1)) }}
                    </div>
                    <div class="pname">
                        {{ auth()->user()->etudiant?->prenom ?? '' }}
                        {{ auth()->user()->etudiant?->nom ?? auth()->user()->name }}
                    </div>
                    <div class="prole">
                    {{--    <i class="fas fa-user-graduate" style="font-size:0.75rem;"></i>  --}}
                        Étudiant
                    </div>

                    @if(auth()->user()->etudiant)
                        <ul class="info-list">
                            <li>
                                {{-- <iclass="fasfa-id-card"></i> --}}
                                <span>{{ auth()->user()->etudiant->code_permanent }}</span>
                            </li>
                            <li>
                                {{--  <i class="fas fa-graduation-cap"></i> --}}
                                <span>{{ auth()->user()->etudiant->classe ?? '—' }}</span>
                            </li>
                            <li>
                                {{-- <iclass="fasfa-university"></i> --}}
                                <span>{{ Str::limit(auth()->user()->etudiant->filiere ?? '—', 22) }}</span>
                            </li>
                            <li>
                                {{--  <i class="fas fa-phone"></i> --}}
                                <span>{{ auth()->user()->etudiant->telephone ?? '—' }}</span>
                            </li>
                        </ul>
                    @endif
                </div>
            </div>

            {{-- AMBULANCES --}}
            <div class="widget-card">
                <div class="amb-widget">
                    <div class="gw-title">
                        <span>{{--  <i class="fas fa-ambulance"></i> --}} Disponibilité</span>
                        <span style="font-size:0.72rem; color:var(--slate-400); font-weight:500;">Temps réel</span>
                    </div>

                    <div class="amb-donut">
                        <svg width="90" height="90" viewBox="0 0 90 90">
                            <circle class="donut-bg" cx="45" cy="45" r="35"/>
                            <circle class="donut-fill" cx="45" cy="45" r="35"
                                style="stroke-dashoffset: {{ $stats['ambulances_total'] > 0
                                    ? 220 - (220 * $stats['ambulances_disponibles'] / $stats['ambulances_total'])
                                    : 220 }};"/>
                        </svg>
                        <div class="donut-label">
                            <span class="num">{{ $stats['ambulances_disponibles'] }}</span>
                            <span class="lbl">dispo</span>
                        </div>
                    </div>

                    <div class="amb-legend">
                        <div class="leg">
                            <div class="dot" style="background:#10B981;"></div>
                            {{ $stats['ambulances_disponibles'] }} dispo
                        </div>
                        <div class="leg">
                            <div class="dot" style="background:#e2e8f0;"></div>
                            {{ $stats['ambulances_total'] }} total
                        </div>
                    </div>
                </div>
            </div>

            {{-- GUIDE --}}
            <div class="widget-card">
                <div class="guide-widget">
                    <div class="gw-title">
                        <i class="fas fa-circle-info"></i>
                        Comment ça marche ?
                    </div>

                    <div class="step-item">
                        <div class="step-num">1</div>
                        <div class="step-txt">
                            <div class="s-title">Déclenchez une alerte</div>
                            <div class="s-desc">Décrivez l'urgence et votre localisation</div>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">2</div>
                        <div class="step-txt">
                            <div class="s-title">Assignation automatique</div>
                            <div class="s-desc">Une ambulance disponible vous est assignée</div>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">3</div>
                        <div class="step-txt">
                            <div class="s-title">Suivi en temps réel</div>
                            <div class="s-desc">Suivez le statut de l'intervention ici</div>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-num">4</div>
                        <div class="step-txt">
                            <div class="s-title">Intervention terminée</div>
                            <div class="s-desc">L'alerte est archivée dans votre historique</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- /side-stack --}}
    </div>{{-- /main-grid --}}

</div>{{-- /etd-dashboard --}}

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── COUNT-UP ANIMATION ── */
    document.querySelectorAll('.s-value[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count, 10) || 0;
        if (target === 0) { el.textContent = '0'; return; }

        let start = 0;
        const duration = 900;
        const step = Math.ceil(target / (duration / 16));
        const timer = setInterval(() => {
            start += step;
            if (start >= target) {
                el.textContent = target;
                clearInterval(timer);
            } else {
                el.textContent = start;
            }
        }, 16);
    });

    /* ── LIVE CLOCK ── */
    function updateClock() {
        const el = document.getElementById('live-time');
        if (!el) return;
        const now = new Date();
        el.textContent = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
    }
    setInterval(updateClock, 1000);

    /* ── DONUT ANIMATION ── */
    const fill = document.querySelector('.donut-fill');
    if (fill) {
        const target = parseFloat(fill.style.strokeDashoffset) || 0;
        fill.style.strokeDashoffset = '220';
        setTimeout(() => { fill.style.strokeDashoffset = target; }, 200);
    }
});
</script>
@endpush
@endsection
