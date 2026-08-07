<!-- resources/views/partials/sidebar.blade.php -->
@auth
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
            <a class="nav-link {{ request()->routeIs('ambulances.index') ? 'active' : '' }}" href="{{ route('ambulances.index') }}">
                <i class="fas fa-truck-medical"></i> Ambulances
            </a>
            <a class="nav-link {{ request()->routeIs('alertes.index') ? 'active' : '' }}" href="{{ route('alertes.index') }}">
                <i class="fas fa-list"></i> Alertes
            </a>
            <a class="nav-link {{ request()->routeIs('statistiques.*') ? 'active' : '' }}" href="{{ route('statistiques.index') }}">
                <i class="fas fa-chart-bar"></i> Statistiques
            </a>
        @endif
    </nav>
</div>
@endauth
