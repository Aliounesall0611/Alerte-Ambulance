<!-- resources/views/etudiants/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails Étudiant')

@section('content')
<style>
    :root {
        --primary: #FF3B30;
        --primary-dark: #D63031;
        --primary-light: #FF6B6B;
    }

    .card-modern {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card-modern:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FF3B30, #D63031);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 2.5rem;
        box-shadow: 0 4px 20px rgba(255, 59, 48, 0.3);
        margin: 0 auto;
        transition: all 0.3s ease;
    }

    .avatar-circle:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 30px rgba(255, 59, 48, 0.4);
    }

    .badge-status {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: inline-block;
    }

    .badge-envoyee { background: linear-gradient(135deg, #FEF3C7, #FDE68A); color: #92400E; }
    .badge-recue { background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1E40AF; }
    .badge-en_route { background: linear-gradient(135deg, #D1FAE5, #A7F3D0); color: #065F46; }
    .badge-arrivee { background: linear-gradient(135deg, #A7F3D0, #6EE7B7); color: #065F46; }
    .badge-terminee { background: linear-gradient(135deg, #E5E7EB, #D1D5DB); color: #374151; }
    .badge-annulee { background: linear-gradient(135deg, #FEE2E2, #FECACA); color: #991B1B; }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .info-item {
        display: flex;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .info-item:hover {
        background: #f8fafc;
        padding-left: 8px;
        border-radius: 8px;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item i {
        width: 20px;
        color: #94A3B8;
        font-size: 1rem;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .info-item .label {
        font-weight: 500;
        color: #1E293B;
        min-width: 100px;
    }

    .info-item .value {
        color: #475569;
    }

    .table-hover tbody tr {
        transition: all 0.2s ease;
    }

    .table-hover tbody tr:hover {
        background: #FFF5F5;
    }

    .table thead th {
        background: #F8FAFC;
        color: #64748B;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 12px 16px;
        border-bottom: 2px solid #E2E8F0;
    }

    .table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-active { background: #10B981; color: white; }
    .status-inactive { background: #EF4444; color: white; }

    @media (max-width: 768px) {
        .avatar-circle {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
        .info-item .label {
            min-width: 80px;
            font-size: 0.85rem;
        }
        .info-item .value {
            font-size: 0.85rem;
        }
        .table-responsive {
            font-size: 0.85rem;
        }
    }
</style>

<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-graduate me-2" style="color: #FF3B30;"></i>
                Détails de l'étudiant
            </h2>
            <p class="text-muted">Informations complètes de l'étudiant</p>
        </div>
        <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="row">
        <!-- Profil Card -->
        <div class="col-lg-4 mb-4">
            <div class="card-modern p-4 text-center">
                <div class="avatar-circle mx-auto">
                    {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                </div>
                <h4 class="mt-3 mb-1">{{ $etudiant->prenom }} {{ $etudiant->nom }}</h4>
                <p class="text-muted">{{ $etudiant->code_permanent }}</p>
                <span class="status-badge {{ $etudiant->user->is_active ? 'status-active' : 'status-inactive' }}">
                    {{ $etudiant->user->is_active ? 'Actif' : 'Inactif' }}
                </span>

                <hr>

                <div class="text-start">
                    <div class="info-item">
                        <i class="bi bi-envelope-fill text-muted"></i>
                        <span class="label">Email</span>
                        <span class="value">{{ $etudiant->email }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-telephone-fill text-muted"></i>
                        <span class="label">Téléphone</span>
                        <span class="value">{{ $etudiant->telephone ?? 'Non renseigné' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-mortarboard-fill text-muted"></i>
                        <span class="label">Classe</span>
                        <span class="value">{{ $etudiant->classe ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-book-fill text-muted"></i>
                        <span class="label">Filière</span>
                        <span class="value">{{ $etudiant->filiere ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-calendar3-fill text-muted"></i>
                        <span class="label">Date naiss.</span>
                        <span class="value">{{ $etudiant->date_naissance ? date('d/m/Y', strtotime($etudiant->date_naissance)) : 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-geo-alt-fill text-muted"></i>
                        <span class="label">Lieu naiss.</span>
                        <span class="value">{{ $etudiant->lieu_naissance ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-house-fill text-muted"></i>
                        <span class="label">Adresse</span>
                        <span class="value">{{ $etudiant->adresse ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-telephone-inbound-fill text-muted"></i>
                        <span class="label">Contact urgence</span>
                        <span class="value">{{ $etudiant->contact_urgence ?? 'N/A' }}</span>
                    </div>
                    <div class="info-item">
                        <i class="bi bi-clock-history text-muted"></i>
                        <span class="label">Inscrit le</span>
                        <span class="value">{{ $etudiant->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique Alertes -->
        <div class="col-lg-8">
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-clock-history me-2" style="color: #FF3B30;"></i>
                    Historique des alertes
                </h5>
                @if($etudiant->alertes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($etudiant->alertes as $alerte)
                                    <tr>
                                        <td><strong>#{{ $alerte->id }}</strong></td>
                                        <td>{{ Str::limit($alerte->description_etat, 50) }}</td>
                                        <td>
                                            <span class="badge-status badge-{{ $alerte->statut }}">
                                                {{ $alerte->statut_label ?? $alerte->statut }}
                                            </span>
                                        </td>
                                        <td>{{ $alerte->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bi bi-inbox-fill" style="font-size: 3rem; color: #94A3B8; opacity: 0.3;"></i>
                        </div>
                        <p class="text-muted">Aucune alerte pour cet étudiant</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
