<!-- resources/views/etudiants/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails Étudiant')

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-0">
                <i class="fas fa-user-graduate me-2" style="color: #FF3B30;"></i>
                Détails de l'étudiant
            </h2>
            <p class="text-muted">Informations complètes de l'étudiant</p>
        </div>
        <a href="{{ route('etudiants.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card-modern p-4 text-center">
                <div class="avatar-circle mx-auto" style="width: 100px; height: 100px; font-size: 2.5rem;">
                    {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                </div>
                <h4 class="mt-3 mb-1">{{ $etudiant->prenom }} {{ $etudiant->nom }}</h4>
                <p class="text-muted">{{ $etudiant->code_permanent }}</p>
                <span class="badge bg-{{ $etudiant->user->is_active ? 'success' : 'danger' }}">
                    {{ $etudiant->user->is_active ? 'Actif' : 'Inactif' }}
                </span>
                <hr>
                <div class="text-start">
                    <p><i class="fas fa-envelope text-muted me-2"></i>{{ $etudiant->email }}</p>
                    <p><i class="fas fa-phone text-muted me-2"></i>{{ $etudiant->telephone ?? 'Non renseigné' }}</p>
                    <p><i class="fas fa-graduation-cap text-muted me-2"></i>{{ $etudiant->classe ?? 'N/A' }}</p>
                    <p><i class="fas fa-book-open text-muted me-2"></i>{{ $etudiant->filiere ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-modern p-4">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-history me-2" style="color: #FF3B30;"></i>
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
                                        <td>#{{ $alerte->id }}</td>
                                        <td>{{ substr($alerte->description_etat, 0, 50) }}...</td>
                                        <td>
                                            <span class="badge badge-status badge-{{ $alerte->statut }}">
                                                {{ $alerte->statut_label }}
                                            </span>
                                        </td>
                                        <td>{{ $alerte->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">
                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                        Aucune alerte pour cet étudiant
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
