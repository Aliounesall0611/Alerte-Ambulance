{{-- resources/views/partials/sidebar.blade.php --}}

@auth

@php
    $sidebarUser = auth()->user();
@endphp


<style>
    /*
    |--------------------------------------------------------------------------
    | SIDEBAR V2
    |--------------------------------------------------------------------------
    */

    .app-sidebar-v2 {
        --sidebar-red: #dc2626;
        --sidebar-red-dark: #991b1b;
        --sidebar-red-soft: #fef2f2;

        --sidebar-green: #059669;
        --sidebar-green-soft: #ecfdf5;

        --sidebar-blue: #2563eb;
        --sidebar-blue-soft: #eff6ff;

        --sidebar-purple: #7c3aed;
        --sidebar-purple-soft: #f5f3ff;

        --sidebar-orange: #d97706;

        --sidebar-slate-950: #020617;
        --sidebar-slate-900: #0f172a;
        --sidebar-slate-800: #1e293b;
        --sidebar-slate-700: #334155;
        --sidebar-slate-600: #475569;
        --sidebar-slate-500: #64748b;
        --sidebar-slate-400: #94a3b8;
        --sidebar-slate-300: #cbd5e1;
        --sidebar-slate-200: #e2e8f0;
        --sidebar-slate-100: #f1f5f9;
        --sidebar-slate-50: #f8fafc;

        --sidebar-white: #ffffff;

        display: flex;
        flex-direction: column;

        min-height: 100%;

        padding: 14px 11px;

        border-right:
            1px solid
            #e2e8f0;

        background:
            #ffffff;
    }


    /*
    |--------------------------------------------------------------------------
    | IDENTITÉ
    |--------------------------------------------------------------------------
    */

    .sidebar-user-card {
        display: flex;
        align-items: center;

        gap: 9px;

        margin-bottom: 15px;

        padding: 10px;

        border:
            1px solid
            #e2e8f0;

        border-radius: 13px;

        background:
            linear-gradient(
                135deg,
                #f8fafc,
                #ffffff
            );
    }


    .sidebar-user-avatar {
        width: 35px;
        height: 35px;

        display: grid;
        place-items: center;

        flex-shrink: 0;

        border-radius: 10px;

        color: white;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            );

        font-size: .55rem;
        font-weight: 900;

        box-shadow:
            0 7px 18px
            rgba(220, 38, 38, .18);
    }


    .sidebar-user-content {
        min-width: 0;
    }


    .sidebar-user-name {
        display: block;

        overflow: hidden;

        color: #0f172a;

        font-size: .59rem;
        font-weight: 900;

        text-overflow: ellipsis;
        white-space: nowrap;
    }


    .sidebar-user-role {
        display: flex;
        align-items: center;

        gap: 5px;

        margin-top: 2px;

        color: #94a3b8;

        font-size: .45rem;
        font-weight: 700;
    }


    .sidebar-role-dot {
        width: 5px;
        height: 5px;

        border-radius: 50%;

        background: #22c55e;
    }


    /*
    |--------------------------------------------------------------------------
    | SECTION
    |--------------------------------------------------------------------------
    */

    .sidebar-section-v2 {
        margin:
            15px 10px 6px;

        color: #94a3b8;

        font-size: .43rem;
        font-weight: 900;

        letter-spacing: .09em;

        text-transform: uppercase;
    }


    /*
    |--------------------------------------------------------------------------
    | LIEN
    |--------------------------------------------------------------------------
    */

    .app-sidebar-v2 .sidebar-link-v2 {
        position: relative;

        display: flex;
        align-items: center;

        gap: 10px;

        min-height: 43px;

        margin: 2px 0;

        padding: 8px 10px;

        border:
            1px solid
            transparent;

        border-radius: 11px;

        color: #64748b;

        text-decoration: none;

        font-size: .56rem;
        font-weight: 800;

        transition:
            all .22s ease;
    }


    .app-sidebar-v2 .sidebar-link-v2:hover {
        color: #0f172a;

        background: #f8fafc;

        transform:
            translateX(2px);
    }


    .app-sidebar-v2
    .sidebar-link-v2.active {
        color: #b91c1c;

        border-color: #fee2e2;

        background:
            linear-gradient(
                135deg,
                #fef2f2,
                #fff
            );
    }


    .app-sidebar-v2
    .sidebar-link-v2.active::before {
        content: '';

        position: absolute;

        left: -11px;
        top: 9px;

        width: 3px;
        height: 25px;

        border-radius:
            0 4px 4px 0;

        background: #dc2626;
    }


    /*
    |--------------------------------------------------------------------------
    | ICÔNE
    |--------------------------------------------------------------------------
    */

    .sidebar-icon-v2 {
        width: 29px;
        height: 29px;

        display: grid;
        place-items: center;

        flex: 0 0 29px;

        border-radius: 9px;

        color: #64748b;

        background: #f8fafc;

        transition:
            all .22s ease;
    }


    .sidebar-link-v2:hover
    .sidebar-icon-v2 {
        color: #dc2626;

        background: #fef2f2;
    }


    .sidebar-link-v2.active
    .sidebar-icon-v2 {
        color: #dc2626;

        background: #fee2e2;
    }


    .sidebar-icon-v2.emergency {
        color: #dc2626;

        background: #fef2f2;
    }


    /*
    |--------------------------------------------------------------------------
    | BADGE
    |--------------------------------------------------------------------------
    */

    .sidebar-link-badge {
        margin-left: auto;

        padding: 3px 6px;

        border-radius: 999px;

        color: #991b1b;

        background: #fee2e2;

        font-size: .41rem;
        font-weight: 900;
    }


    /*
    |--------------------------------------------------------------------------
    | URGENCE ÉTUDIANT
    |--------------------------------------------------------------------------
    */

    .sidebar-emergency-link {
        color:
            white !important;

        border-color:
            transparent !important;

        background:
            linear-gradient(
                135deg,
                #ef4444,
                #b91c1c
            ) !important;

        box-shadow:
            0 8px 22px
            rgba(220, 38, 38, .16);
    }


    .sidebar-emergency-link
    .sidebar-icon-v2 {
        color:
            white !important;

        background:
            rgba(255, 255, 255, .12)
            !important;
    }


    .sidebar-emergency-link:hover {
        color:
            white !important;

        transform:
            translateY(-1px)
            !important;
    }


    /*
    |--------------------------------------------------------------------------
    | FOOTER SIDEBAR
    |--------------------------------------------------------------------------
    */

    .sidebar-bottom-v2 {
        margin-top: auto;

        padding-top: 16px;
    }


    .sidebar-help-v2 {
        padding: 11px;

        border:
            1px solid
            #e2e8f0;

        border-radius: 12px;

        background: #f8fafc;
    }


    .sidebar-help-v2 strong {
        display: flex;
        align-items: center;

        gap: 6px;

        color: #334155;

        font-size: .52rem;
    }


    .sidebar-help-v2 strong i {
        color: #dc2626;
    }


    .sidebar-help-v2 span {
        display: block;

        margin-top: 4px;

        color: #94a3b8;

        font-size: .43rem;

        line-height: 1.5;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 991.98px) {

        .app-sidebar-v2 {
            border-right: 0;

            border-bottom:
                1px solid
                #e2e8f0;
        }


        .app-sidebar-v2
        .sidebar-link-v2.active::before {
            left: 5px;
        }

    }
</style>


<aside class="app-sidebar-v2">


    {{-- =========================================================
         UTILISATEUR
    ========================================================== --}}

    <div class="sidebar-user-card">

        <div class="sidebar-user-avatar">

            {{ strtoupper(
                mb_substr(
                    preg_replace(
                        '/\s+/',
                        '',
                        $sidebarUser->name
                    ),
                    0,
                    2
                )
            ) }}

        </div>


        <div class="sidebar-user-content">

            <span class="sidebar-user-name">

                {{ $sidebarUser->name }}

            </span>


            <span class="sidebar-user-role">

                <span class="sidebar-role-dot"></span>

                @if($sidebarUser->isAdmin())

                    Administrateur

                @elseif($sidebarUser->isAmbulancier())

                    Ambulancier

                @elseif($sidebarUser->isEtudiant())

                    Étudiant

                @else

                    Utilisateur

                @endif

            </span>

        </div>

    </div>


    {{-- =========================================================
         PRINCIPAL
    ========================================================== --}}

    <nav class="nav flex-column">

        <div class="sidebar-section-v2">
            Principal
        </div>


        <a
            class="
                sidebar-link-v2
                {{
                    request()->routeIs('dashboard')
                        ? 'active'
                        : ''
                }}
            "
            href="{{ route('dashboard') }}"
        >

            <span class="sidebar-icon-v2">

                <i class="bi bi-grid-fill"></i>

            </span>

            Tableau de bord

        </a>


        {{-- =====================================================
             ÉTUDIANT
        ====================================================== --}}

        @if($sidebarUser->isEtudiant())

            <div class="sidebar-section-v2">
                Mes urgences
            </div>


            <a
                class="
                    sidebar-link-v2
                    sidebar-emergency-link
                    {{
                        request()->routeIs(
                            'alertes.create'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('alertes.create') }}"
            >

                <span class="sidebar-icon-v2 emergency">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                </span>

                Signaler une urgence

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'alertes.historique'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('alertes.historique') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-clock-history"></i>

                </span>

                Mes alertes

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'notifications.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('notifications.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-bell-fill"></i>

                </span>

                Notifications

            </a>


            <div class="sidebar-section-v2">
                Mon compte
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'profile'
                        )
                        ||
                        request()->routeIs(
                            'profile.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('profile') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-person-fill"></i>

                </span>

                Mon profil

            </a>

        @endif


        {{-- =====================================================
             AMBULANCIER
        ====================================================== --}}

        @if($sidebarUser->isAmbulancier())

            <div class="sidebar-section-v2">
                Opérations
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'interventions.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('interventions.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-activity"></i>

                </span>

                Mes interventions

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'alertes.en-cours'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('alertes.en-cours') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-heart-pulse-fill"></i>

                </span>

                Alertes en cours

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'ambulances.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('ambulances.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-truck-front-fill"></i>

                </span>

                Mon ambulance

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'alertes.historique'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('alertes.historique') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-clock-history"></i>

                </span>

                Historique

            </a>


            <div class="sidebar-section-v2">
                Mon compte
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'notifications.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('notifications.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-bell-fill"></i>

                </span>

                Notifications

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'profile'
                        )
                        ||
                        request()->routeIs(
                            'profile.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('profile') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-person-fill"></i>

                </span>

                Mon profil

            </a>

        @endif


        {{-- =====================================================
             ADMINISTRATEUR
        ====================================================== --}}

        @if($sidebarUser->isAdmin())

            <div class="sidebar-section-v2">
                Centre de commandement
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'alertes.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('alertes.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-bell-fill"></i>

                </span>

                Alertes

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'interventions.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('interventions.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-activity"></i>

                </span>

                Interventions

            </a>


            <div class="sidebar-section-v2">
                Ressources
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'ambulances.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('ambulances.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-truck-front-fill"></i>

                </span>

                Ambulances

            </a>

            <a
    class="
        sidebar-link-v2
        {{
            request()->routeIs(
                'maintenances.*'
            )
                ? 'active'
                : ''
        }}
    "
    href="{{ route('maintenances.index') }}"
>

    <span class="sidebar-icon-v2">

        <i class="bi bi-tools"></i>

    </span>

    Maintenance

</a>

<a
    class="
        sidebar-link-v2
        {{
            request()->routeIs(
                'equipements.*'
            )
                ? 'active'
                : ''
        }}
    "
    href="{{ route('equipements.index') }}"
>

    <span class="sidebar-icon-v2">
        <i class="bi bi-box-seam-fill"></i>
    </span>

    Équipements

</a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'ambulanciers.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('ambulanciers.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-person-heart"></i>

                </span>

                Ambulanciers

            </a>


            {{-- =================================================
                 GARDES & SERVICES
            ================================================== --}}

            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'affectations-service.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('affectations-service.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-calendar2-week-fill"></i>

                </span>

                Gardes & services

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'etudiants.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('etudiants.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-people-fill"></i>

                </span>

                Étudiants

            </a>


            <div class="sidebar-section-v2">
                Analyse
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'statistiques.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('statistiques.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-bar-chart-fill"></i>

                </span>

                Statistiques

            </a>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'notifications.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('notifications.index') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-bell-fill"></i>

                </span>

                Notifications

            </a>


            <div class="sidebar-section-v2">
                Compte
            </div>


            <a
                class="
                    sidebar-link-v2
                    {{
                        request()->routeIs(
                            'profile'
                        )
                        ||
                        request()->routeIs(
                            'profile.*'
                        )
                            ? 'active'
                            : ''
                    }}
                "
                href="{{ route('profile') }}"
            >

                <span class="sidebar-icon-v2">

                    <i class="bi bi-person-fill"></i>

                </span>

                Mon profil

            </a>

        @endif

    </nav>


    {{-- =========================================================
         FOOTER SIDEBAR
    ========================================================== --}}

    <div class="sidebar-bottom-v2">

        <div class="sidebar-help-v2">

            <strong>

                <i class="bi bi-shield-check"></i>

                Urgences UADB

            </strong>

            <span>

                Plateforme de gestion et de suivi
                des urgences universitaires.

            </span>

        </div>

    </div>

</aside>

@endauth