<!-- resources/views/alertes/historique.blade.php -->
@extends('layouts.app')

@section('title', 'Historique de mes alertes')

@section('content')
<style>
    .hist-header {
        margin-bottom: 28px;
    }

    .hist-header h2 {
        font-weight: 800;
        font-size: 1.7rem;
        color: #1a1a2e;
        margin-bottom: 4px;
    }

    .hist-header .sub {
        color: #64748b;
        font-size: 0.92rem;
    }

    /* ── FILTRE CARD ── */
    .filter-card {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.06);
        margin-bottom: 24px;
    }

    .filter-card .form-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }

    .fctl {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.88rem;
        background: #f8fafc;
        color: #1a1a2e;
        font-family: inherit;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .fctl:focus {
        border-color: #FF3B30;
        background: white;
        outline: none;
        box-shadow: 0 0 0 3px rgba(255,59,48,0.10);
    }

    select.fctl {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
        cursor: pointer;
    }

    .btn-filter {
        padding: 10px 20px;
        background: linear-gradient(135deg, #FF3B30, #D63031);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.25s ease;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-filter:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(255,59,48,0.3); }

    .btn-reset {
        padding: 10px 20px;
        background: #f1f5f9;
        color: #64748b;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-reset:hover { background: #e2e8f0; color: #374151; }

    /* ── TABLE ── */
    .table-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.07);
        overflow: hidden;
    }

    .table-card table {
        margin: 0;
        width: 100%;
        border-collapse: collapse;
    }

    .table-card thead th {
        background: #f8fafc;
        padding: 14px 18px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
    }

    .table-card tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s;
    }

    .table-card tbody tr:last-child { border-bottom: none; }
    .table-card tbody tr:hover { background: #fafbff; }

    .table-card tbody td {
        padding: 14px 18px;
        font-size: 0.88rem;
        color: #374151;
        vertical-align: middle;
    }

    /* ── STATUT BADGES ── */
    .s-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        white-space: nowrap;
    }

    .s-badge .dot { width: 6px; height: 6px; border-radius: 50%; }

    .s-envoyee   { background: rgba(59,130,246,0.12);  color: #1d4ed8; }
    .s-envoyee .dot   { background: #3b82f6; }
    .s-recue     { background: rgba(168,85,247,0.12);  color: #7c3aed; }
    .s-recue .dot     { background: #a855f7; }
    .s-en_route  { background: rgba(245,158,11,0.12);  color: #b45309; }
    .s-en_route .dot  { background: #f59e0b; }
    .s-arrivee   { background: rgba(16,185,129,0.12);  color: #065f46; }
    .s-arrivee .dot   { background: #10b981; }
    .s-terminee  { background: rgba(100,116,139,0.12); color: #475569; }
    .s-terminee .dot  { background: #64748b; }
    .s-annulee   { background: rgba(239,68,68,0.12);   color: #991b1b; }
    .s-annulee .dot   { background: #ef4444; }

    /* ── URGENCE BADGES ── */
    .u-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .u-normale  { background: rgba(100,116,139,0.12); color: #475569; }
    .u-elevee   { background: rgba(245,158,11,0.15);  color: #b45309; }
    .u-critique { background: rgba(239,68,68,0.15);   color: #991b1b; }

    /* ── VIDE ── */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state .icon {
        font-size: 3.5rem;
        margin-bottom: 16px;
        opacity: 0.4;
    }

    .empty-state h5 {
        font-weight: 700;
        color: #475569;
        margin-bottom: 8px;
    }

    .empty-state p { font-size: 0.9rem; }

    /* ── PAGINATION ── */
    .pagination { gap: 4px; }
    .page-link {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0;
        color: #374151;
        font-size: 0.85rem;
        padding: 6px 12px;
    }

    .page-item.active .page-link {
        background: linear-gradient(135deg, #FF3B30, #D63031);
        border-color: transparent;
        color: white;
    }

    /* ── BTN VIEW ── */
    .btn-view {
        padding: 6px 14px;
        background: rgba(255,59,48,0.08);
        color: #FF3B30;
        border: 1px solid rgba(255,59,48,0.2);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-view:hover {
        background: #FF3B30;
        color: white;
        border-color: #FF3B30;
    }

    /* ── BTN NOUVELLE ALERTE ── */
    .btn-new-alert {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        background: linear-gradient(135deg, #FF3B30, #D63031);
        color: white;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn-new-alert:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255,59,48,0.35);
    }

    /* ── COUNTER ── */
    .results-count {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 500;
    }

    .results-count strong { color: #FF3B30; }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .hist-header h2 {
            font-size: 1.3rem;
        }
        .filter-card {
            padding: 16px;
        }
        .btn-filter, .btn-reset {
            width: 100%;
        }
        .table-card thead th {
            font-size: 0.65rem;
            padding: 10px 12px;
        }
        .table-card tbody td {
            padding: 10px 12px;
            font-size: 0.8rem;
        }
        .btn-view {
            padding: 4px 10px;
            font-size: 0.7rem;
        }
    }
</style>

<div class="fade-in-up">

    {{-- ── HEADER ── --}}
    <div class="hist-header d-flex justify-content-between align-items-start flex-wrap gap-3">
        <div>
            <h2>
                <i class="bi bi-clock-history me-2" style="color:#FF3B30;"></i>
                @if(auth()->user()->role === 'etudiant')
                    Mes alertes
                @elseif(auth()->user()->role === 'ambulancier')
                    Mes interventions
                @else
                    Toutes les alertes
                @endif
            </h2>
            <p class="sub">
                @if(auth()->user()->role === 'etudiant')
                    Historique de vos demandes d'urgence personnelles
                @elseif(auth()->user()->role === 'ambulancier')
                    Toutes les urgences que vous avez prises en charge
                @else
                    Vue globale de toutes les alertes du système
                @endif
            </p>
        </div>
        @if(auth()->user()->role === 'etudiant')
            <a href="{{ route('alertes.create') }}" class="btn-new-alert">
                <i class="bi bi-exclamation-triangle-fill"></i> Nouvelle alerte
            </a>
        @endif
    </div>

    {{-- ── FILTRES ── --}}
    <div class="filter-card">
        <form method="GET" action="{{ route('alertes.historique') }}" id="filter-form">
            <div class="row g-3 align-items-end">
                <div class="col-sm-4">
                    <label class="form-label">Statut</label>
                    <select name="statut" class="fctl">
                        <option value="">Tous les statuts</option>
                        <option value="envoyee"  {{ request('statut') == 'envoyee'  ? 'selected' : '' }}>Envoyée</option>
                        <option value="recue"    {{ request('statut') == 'recue'    ? 'selected' : '' }}>Reçue</option>
                        <option value="en_route" {{ request('statut') == 'en_route' ? 'selected' : '' }}>En route</option>
                        <option value="arrivee"  {{ request('statut') == 'arrivee'  ? 'selected' : '' }}>Arrivée</option>
                        <option value="terminee" {{ request('statut') == 'terminee' ? 'selected' : '' }}>Terminée</option>
                        <option value="annulee"  {{ request('statut') == 'annulee'  ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
                <div class="col-sm-3">
                    <label class="form-label">Niveau d'urgence</label>
                    <select name="niveau_urgence" class="fctl">
                        <option value="">Tous</option>
                        <option value="normale"  {{ request('niveau_urgence') == 'normale'  ? 'selected' : '' }}>Normale</option>
                        <option value="elevee"   {{ request('niveau_urgence') == 'elevee'   ? 'selected' : '' }}>Élevée</option>
                        <option value="critique" {{ request('niveau_urgence') == 'critique' ? 'selected' : '' }}>Critique</option>
                    </select>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn-filter">
                        <i class="bi bi-funnel-fill me-1"></i> Filtrer
                    </button>
                </div>
                <div class="col-sm-2">
                    <a href="{{ route('alertes.historique') }}" class="btn-reset text-center d-block" style="text-decoration:none;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ── TABLE ── --}}
    <div class="table-card">
        {{-- Compteur --}}
        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
            <span class="results-count">
                <strong>{{ $alertes->total() }}</strong> alerte{{ $alertes->total() > 1 ? 's' : '' }} trouvée{{ $alertes->total() > 1 ? 's' : '' }}
            </span>
            @if(request('statut') || request('niveau_urgence'))
                <span class="badge" style="background:rgba(255,59,48,0.12);color:#FF3B30;font-size:0.75rem;padding:5px 12px;border-radius:20px;">
                    <i class="bi bi-funnel-fill me-1"></i> Filtres actifs
                </span>
            @endif
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        @if(auth()->user()->role === 'administrateur')
                            <th>Étudiant</th>
                        @endif
                        <th>Description</th>
                        <th>Localisation</th>
                        <th>Statut</th>
                        <th>Urgence</th>
                        <th>Date</th>
                        <th class="text-center">Détail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alertes as $alerte)
                        @php
                            $statusClass = match($alerte->statut) {
                                'envoyee'  => 's-envoyee',
                                'recue'    => 's-recue',
                                'en_route' => 's-en_route',
                                'arrivee'  => 's-arrivee',
                                'terminee' => 's-terminee',
                                'annulee'  => 's-annulee',
                                default    => 's-terminee',
                            };
                            $statusLabel = match($alerte->statut) {
                                'envoyee'  => 'Envoyée',
                                'recue'    => 'Reçue',
                                'en_route' => 'En route',
                                'arrivee'  => 'Arrivée',
                                'terminee' => 'Terminée',
                                'annulee'  => 'Annulée',
                                default    => $alerte->statut,
                            };
                            $urgClass = match($alerte->niveau_urgence) {
                                'normale'  => 'u-normale',
                                'elevee'   => 'u-elevee',
                                'critique' => 'u-critique',
                                default    => 'u-normale',
                            };
                            $urgLabel = match($alerte->niveau_urgence) {
                                'normale'  => 'Normale',
                                'elevee'   => 'Élevée',
                                'critique' => 'Critique',
                                default    => $alerte->niveau_urgence,
                            };
                        @endphp
                        <tr>
                            <td><strong style="color:#FF3B30;">#{{ $alerte->id }}</strong></td>

                            @if(auth()->user()->role === 'administrateur')
                                <td>
                                    <strong>{{ $alerte->etudiant?->prenom }} {{ $alerte->etudiant?->nom }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $alerte->etudiant?->code_permanent }}</small>
                                </td>
                            @endif

                            <td>
                                <span title="{{ $alerte->description_etat }}">
                                    {{ Str::limit($alerte->description_etat, 55) }}
                                </span>
                            </td>

                            <td>
                                <i class="bi bi-geo-alt-fill text-muted me-1"></i>
                                {{ Str::limit($alerte->localisation, 30) }}
                            </td>

                            <td>
                                <span class="s-badge {{ $statusClass }}">
                                    <span class="dot"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                <span class="u-badge {{ $urgClass }}">{{ $urgLabel }}</span>
                            </td>

                            <td>
                                <div style="font-size:0.83rem;font-weight:600;">
                                    {{ $alerte->date_heure?->format('d/m/Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ $alerte->date_heure?->format('H:i') }}
                                </small>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('alertes.show', $alerte->id) }}" class="btn-view">
                                    <i class="bi bi-eye-fill"></i> Voir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'administrateur' ? 8 : 7 }}">
                                <div class="empty-state">
                                    <div class="icon">
                                        <i class="bi bi-inbox-fill"></i>
                                    </div>
                                    <h5>Aucune alerte trouvée</h5>
                                    <p>
                                        @if(auth()->user()->role === 'etudiant')
                                            Vous n'avez pas encore émis d'alerte.
                                        @else
                                            Aucune alerte ne correspond aux critères sélectionnés.
                                        @endif
                                    </p>
                                    @if(auth()->user()->role === 'etudiant')
                                        <a href="{{ route('alertes.create') }}" class="btn-new-alert mt-2" style="display:inline-flex;">
                                            <i class="bi bi-exclamation-triangle-fill"></i> Déclencher une alerte
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── PAGINATION ── --}}
    @if($alertes->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $alertes->appends(request()->query())->links() }}
        </div>
    @endif

</div>
@endsection
