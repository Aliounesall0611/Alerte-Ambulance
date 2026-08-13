<!-- resources/views/dashboard/ambulancier.blade.php -->

@extends('layouts.app')

@section('title', 'Tableau de bord - Ambulancier')

@section('content')

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    /*
    |--------------------------------------------------------------------------
    | CARTES STATISTIQUES
    |--------------------------------------------------------------------------
    */

    .stat-card {
        padding: 24px;
        border-radius: var(--radius, 16px);
        color: white;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: default;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-card .stat-icon {
        position: absolute;
        right: 16px;
        top: 16px;
        font-size: 2.8rem;
        opacity: 0.2;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        opacity: 0.3;
        transform: scale(1.1) rotate(5deg);
    }

    .stat-card .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .stat-card .stat-label {
        font-size: 0.85rem;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /*
    |--------------------------------------------------------------------------
    | CARDS
    |--------------------------------------------------------------------------
    */

    .card-modern {
        background: white;
        border-radius: var(--radius, 16px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .card-modern:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .card-modern .card-header {
        background: linear-gradient(
            135deg,
            #F8FAFC 0%,
            #F1F5F9 100%
        );

        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        padding: 16px 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.05rem;
    }

    .card-modern .card-header i {
        color: #DC2626;
        font-size: 1.2rem;
    }

    .card-modern .card-body {
        padding: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | TABLEAU
    |--------------------------------------------------------------------------
    */

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
        width: 100%;
        margin-bottom: 0;
    }

    .table-modern thead th {
        border: none;

        background: linear-gradient(
            135deg,
            #F8FAFC 0%,
            #F1F5F9 100%
        );

        padding: 12px 16px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #64748B;
        white-space: nowrap;
    }

    .table-modern tbody tr {
        background: white;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .table-modern tbody tr:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transform: scale(1.005);
    }

    .table-modern tbody td {
        padding: 12px 16px;
        border: none;
        vertical-align: middle;
    }

    /*
    |--------------------------------------------------------------------------
    | BADGES V2
    |--------------------------------------------------------------------------
    */

    .badge-status {
        padding: 5px 12px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        display: inline-block;
        white-space: nowrap;
    }

    .badge-affectee {
        background: linear-gradient(
            135deg,
            #FEF3C7,
            #FDE68A
        );
        color: #92400E;
    }

    .badge-acceptee {
        background: linear-gradient(
            135deg,
            #DBEAFE,
            #BFDBFE
        );
        color: #1E40AF;
    }

    .badge-en-route {
        background: linear-gradient(
            135deg,
            #E0E7FF,
            #C7D2FE
        );
        color: #3730A3;
    }

    .badge-sur-place {
        background: linear-gradient(
            135deg,
            #D1FAE5,
            #A7F3D0
        );
        color: #065F46;
    }

    .badge-prise-en-charge {
        background: linear-gradient(
            135deg,
            #CCFBF1,
            #99F6E4
        );
        color: #115E59;
    }

    .badge-en-transport {
        background: linear-gradient(
            135deg,
            #EDE9FE,
            #DDD6FE
        );
        color: #5B21B6;
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIONS
    |--------------------------------------------------------------------------
    */

    .intervention-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
    }

    .intervention-actions .btn {
        min-width: 34px;
    }

    /*
    |--------------------------------------------------------------------------
    | CARTE LEAFLET
    |--------------------------------------------------------------------------
    */

    #map {
        height: 350px;
        width: 100%;
        border-radius:
            0 0
            var(--radius, 16px)
            var(--radius, 16px);
    }

    .ambulance-map-marker {
        background: #DC2626;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;

        border: 3px solid white;

        box-shadow:
            0 4px 10px
            rgba(0, 0, 0, 0.25);
    }

    .ambulance-map-marker i {
        color: white;
        font-size: 1rem;
    }

    /*
    |--------------------------------------------------------------------------
    | ANIMATIONS
    |--------------------------------------------------------------------------
    */

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 768px) {
        .stat-card {
            padding: 16px;
        }

        .stat-card .stat-number {
            font-size: 1.6rem;
        }

        .stat-card .stat-icon {
            font-size: 2rem;
        }

        .table-modern {
            font-size: 0.8rem;
        }

        .table-modern thead th,
        .table-modern tbody td {
            padding: 8px 12px;
        }
    }

    @media (max-width: 576px) {
        .stat-card .stat-number {
            font-size: 1.3rem;
        }

        .stat-card .stat-icon {
            font-size: 1.6rem;
            right: 10px;
            top: 10px;
        }

        .card-modern .card-header {
            padding: 12px 16px;
            font-size: 0.9rem;
        }

        #map {
            height: 260px;
        }
    }
</style>


<div class="fade-in-up">

    {{-- ========================================================= --}}
    {{-- EN-TÊTE --}}
    {{-- ========================================================= --}}

    <div
        class="
            d-flex
            justify-content-between
            align-items-center
            flex-wrap
            gap-2
            mb-4
        "
    >
        <div>
            <h2 class="fw-bold mb-0">

                <i
                    class="
                        bi
                        bi-truck
                        text-primary
                        me-2
                    "
                ></i>

                Tableau de bord
            </h2>

            <p class="text-muted mb-0">
                Suivez vos interventions en temps réel
            </p>
        </div>

        <div>

            <span
                class="
                    badge
                    bg-light
                    text-dark
                    p-2
                    me-2
                "
            >
                <i class="bi bi-calendar3 me-1"></i>

                {{ now()->format('d/m/Y H:i') }}
            </span>

            <button
                type="button"
                class="btn btn-outline-primary btn-sm"
                onclick="rafraichirDashboard()"
                title="Actualiser"
            >
                <i class="bi bi-arrow-repeat"></i>
            </button>

        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- STATISTIQUES --}}
    {{-- ========================================================= --}}

    <div class="row g-3 g-md-4 mb-4">

        <div class="col-6 col-md-3">

            <div
                class="stat-card"
                style="
                    background:
                        linear-gradient(
                            135deg,
                            #4F46E5,
                            #7C3AED
                        );
                "
            >
                <i
                    class="
                        bi
                        bi-clipboard2-pulse-fill
                        stat-icon
                    "
                ></i>

                <div
                    class="stat-number"
                    id="interventions-total"
                >
                    0
                </div>

                <div class="stat-label">
                    Interventions totales
                </div>
            </div>

        </div>


        <div class="col-6 col-md-3">

            <div
                class="stat-card"
                style="
                    background:
                        linear-gradient(
                            135deg,
                            #EF4444,
                            #DC2626
                        );
                "
            >
                <i
                    class="
                        bi
                        bi-activity
                        stat-icon
                    "
                ></i>

                <div
                    class="stat-number"
                    id="interventions-en-cours"
                >
                    0
                </div>

                <div class="stat-label">
                    En cours
                </div>
            </div>

        </div>


        <div class="col-6 col-md-3">

            <div
                class="stat-card"
                style="
                    background:
                        linear-gradient(
                            135deg,
                            #10B981,
                            #059669
                        );
                "
            >
                <i
                    class="
                        bi
                        bi-check-circle-fill
                        stat-icon
                    "
                ></i>

                <div
                    class="stat-number"
                    id="interventions-terminees"
                >
                    0
                </div>

                <div class="stat-label">
                    Terminées
                </div>
            </div>

        </div>


        <div class="col-6 col-md-3">

            <div
                class="stat-card"
                style="
                    background:
                        linear-gradient(
                            135deg,
                            #F59E0B,
                            #D97706
                        );
                "
            >
                <i
                    class="
                        bi
                        bi-clock-fill
                        stat-icon
                    "
                ></i>

                <div
                    class="stat-number"
                    id="temps-moyen"
                >
                    --
                </div>

                <div class="stat-label">
                    Temps moyen (min)
                </div>
            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- INTERVENTIONS ACTIVES --}}
    {{-- ========================================================= --}}

    <div class="card-modern mb-4">

        <div class="card-header">

            <i class="bi bi-truck"></i>

            <span>
                Interventions en cours
            </span>

            <span
                class="
                    badge
                    bg-danger
                    ms-auto
                "
                id="active-interventions-count"
            >
                0
            </span>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-modern">

                    <thead>
                        <tr>
                            <th>Intervention</th>
                            <th>Patient</th>
                            <th>Localisation</th>
                            <th>Urgence</th>
                            <th>Statut</th>

                            <th class="text-center">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody id="interventions-list">

                        <tr>
                            <td
                                colspan="6"
                                class="
                                    text-center
                                    text-muted
                                    py-4
                                "
                            >
                                <i
                                    class="
                                        bi
                                        bi-arrow-repeat
                                    "
                                    style="
                                        font-size: 2rem;
                                        display: block;
                                        margin-bottom: 8px;
                                    "
                                ></i>

                                Chargement...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- CARTE --}}
    {{-- ========================================================= --}}

    <div class="card-modern">

        <div class="card-header">

            <i class="bi bi-geo-alt-fill"></i>

            Interventions en temps réel

        </div>

        <div class="card-body p-0">

            <div id="map"></div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
></script>


<script>
'use strict';

/*
|--------------------------------------------------------------------------
| VARIABLES GLOBALES
|--------------------------------------------------------------------------
*/

let map = null;
let markers = [];


/*
|--------------------------------------------------------------------------
| CONSTANTES V2
|--------------------------------------------------------------------------
*/

const interventionLabels = {

    affectee:
        'Affectée',

    acceptee:
        'Acceptée',

    en_route:
        'En route',

    sur_place:
        'Sur place',

    prise_en_charge:
        'Victime prise en charge',

    en_transport:
        'En transport',

    terminee:
        'Terminée',

    refusee:
        'Refusée',

    annulee:
        'Annulée'
};


const interventionBadges = {

    affectee:
        'badge-affectee',

    acceptee:
        'badge-acceptee',

    en_route:
        'badge-en-route',

    sur_place:
        'badge-sur-place',

    prise_en_charge:
        'badge-prise-en-charge',

    en_transport:
        'badge-en-transport'
};


const urgenceLabels = {

    normale:
        'Normale',

    elevee:
        'Élevée',

    critique:
        'Critique'
};


const urgenceColors = {

    normale:
        'secondary',

    elevee:
        'warning',

    critique:
        'danger'
};


/*
|--------------------------------------------------------------------------
| INITIALISATION
|--------------------------------------------------------------------------
*/

$(document).ready(function () {

    /*
     * IMPORTANT :
     * Initialiser la carte avant de charger les interventions.
     */
    initMap();

    loadStats();

    loadInterventions();


    /*
     * Actualisation automatique toutes les 30 secondes.
     */
    setInterval(function () {

        loadStats();

        loadInterventions();

    }, 30000);

});


/*
|--------------------------------------------------------------------------
| RAFRAÎCHISSEMENT MANUEL
|--------------------------------------------------------------------------
*/

function rafraichirDashboard()
{
    loadStats();

    loadInterventions();

    notifyInfo(
        'Tableau de bord actualisé.'
    );
}


/*
|--------------------------------------------------------------------------
| STATISTIQUES
|--------------------------------------------------------------------------
*/

function loadStats()
{
    $.ajax({

        url:
            '/dashboard/stats',

        method:
            'GET',

        dataType:
            'json',

        headers: {

            'Accept':
                'application/json'
        },


        success: function (response) {

            if (!response.success) {
                return;
            }

            const stats =
                response.data || {};

            const ambStats =
                stats.ambulancier || {};


            /*
             * Compatibilité avec le backend actuel.
             *
             * Les propriétés V2 sont prioritaires.
             */
            $('#interventions-total').text(
                ambStats.interventions_totales
                ?? stats.alertes?.total
                ?? 0
            );


            $('#interventions-en-cours').text(
                ambStats.interventions_en_cours
                ?? stats.alertes?.en_cours
                ?? 0
            );


            $('#interventions-terminees').text(
                ambStats.interventions_terminees
                ?? stats.alertes?.terminees
                ?? 0
            );


            $('#temps-moyen').text(
                ambStats.temps_moyen_intervention
                ?? '--'
            );
        },


        error: function (
            xhr,
            status,
            error
        ) {

            console.error(
                'Erreur loadStats:',
                status,
                error,
                xhr.responseText
            );

            $('#interventions-total')
                .text('0');

            $('#interventions-en-cours')
                .text('0');

            $('#interventions-terminees')
                .text('0');

            $('#temps-moyen')
                .text('--');
        }

    });
}


/*
|--------------------------------------------------------------------------
| CHARGEMENT DES INTERVENTIONS V2
|--------------------------------------------------------------------------
*/

function loadInterventions()
{
    $.ajax({

        url:
            '/interventions',

        method:
            'GET',

        dataType:
            'json',

        headers: {

            'Accept':
                'application/json'
        },


        success: function (response) {

            const tbody =
                $('#interventions-list');


            /*
             * Nettoyage du tableau.
             */
            tbody.empty();


            /*
             * Nettoyage de la carte.
             */
            clearMarkers();


            if (
                !response.success
                || !Array.isArray(response.data)
            ) {

                showEmptyInterventions();

                return;
            }


            const interventions =
                response.data;


            $('#active-interventions-count')
                .text(
                    interventions.length
                );


            if (
                interventions.length === 0
            ) {

                showEmptyInterventions();

                return;
            }


            interventions.forEach(
                function (intervention) {

                    renderInterventionRow(
                        intervention
                    );


                    addInterventionMarker(
                        intervention
                    );

                }
            );


            fitMapToMarkers();
        },


        error: function (
            xhr,
            status,
            error
        ) {

            console.error(
                'Erreur loadInterventions:',
                status,
                error,
                xhr.responseText
            );


            $('#active-interventions-count')
                .text('0');


            $('#interventions-list')
                .html(`
                    <tr>
                        <td
                            colspan="6"
                            class="
                                text-center
                                text-danger
                                py-4
                            "
                        >
                            <i
                                class="
                                    bi
                                    bi-exclamation-triangle-fill
                                "
                                style="
                                    font-size: 2rem;
                                    display: block;
                                    margin-bottom: 8px;
                                "
                            ></i>

                            Impossible de charger
                            les interventions.
                        </td>
                    </tr>
                `);


            notifyError(
                xhr.responseJSON?.message
                || 'Impossible de charger les interventions.'
            );
        }

    });
}


/*
|--------------------------------------------------------------------------
| AFFICHAGE D'UNE INTERVENTION
|--------------------------------------------------------------------------
*/

function renderInterventionRow(
    intervention
) {

    const alerte =
        intervention.alerte || {};


    const victime =
        alerte.victime_etudiant || {};


    /*
     * Niveau d'urgence effectif.
     */
    const niveau =
        alerte.niveau_evalue
        || alerte.niveau_signale
        || alerte.niveau_urgence
        || 'normale';


    /*
     * Nom complet de la victime.
     */
    let victimeNom = 'Victime non renseignée';


    if (
        victime.prenom
        || victime.nom
    ) {

        victimeNom =
            `${victime.prenom || ''} ${victime.nom || ''}`
                .trim();

    }
    else if (
        alerte.victime_prenom
        || alerte.victime_nom
    ) {

        victimeNom =
            `${alerte.victime_prenom || ''} ${alerte.victime_nom || ''}`
                .trim();
    }


    const statut =
        intervention.statut || '';


    const statutLabel =
        interventionLabels[statut]
        || statut.replaceAll(
            '_',
            ' '
        );


    const statutBadge =
        interventionBadges[statut]
        || 'badge-acceptee';


    const urgenceLabel =
        urgenceLabels[niveau]
        || niveau;


    const urgenceColor =
        urgenceColors[niveau]
        || 'secondary';


    const localisation =
        alerte.localisation
        || 'Localisation non renseignée';


    const localisationCourte =
        localisation.length > 40

            ? localisation.substring(
                0,
                40
            ) + '...'

            : localisation;


    const actions =
        buildActions(
            intervention
        );


    const alerteId =
        Number(
            alerte.id || 0
        );


    $('#interventions-list')
        .append(`
            <tr>

                <td>

                    <strong>
                        #${escapeHtml(
                            intervention.id
                        )}
                    </strong>

                    <br>

                    <small class="text-muted">
                        ${escapeHtml(
                            intervention.reference
                            || ''
                        )}
                    </small>

                </td>


                <td>

                    <strong>
                        ${escapeHtml(
                            victimeNom
                        )}
                    </strong>

                    <br>

                    <small class="text-muted">
                        ${escapeHtml(
                            victime.code_permanent
                            || ''
                        )}
                    </small>

                </td>


                <td>

                    <i
                        class="
                            bi
                            bi-geo-alt-fill
                            text-danger
                            me-1
                        "
                    ></i>

                    <span
                        title="${escapeHtml(
                            localisation
                        )}"
                    >
                        ${escapeHtml(
                            localisationCourte
                        )}
                    </span>

                </td>


                <td>

                    <span
                        class="
                            badge
                            bg-${urgenceColor}
                        "
                    >
                        ${escapeHtml(
                            urgenceLabel
                        )}
                    </span>

                </td>


                <td>

                    <span
                        class="
                            badge-status
                            ${statutBadge}
                        "
                    >
                        ${escapeHtml(
                            statutLabel
                        )}
                    </span>

                </td>


                <td>

                    <div
                        class="
                            intervention-actions
                        "
                    >

                        ${
                            alerteId > 0
                                ? `
                                    <button
                                        type="button"
                                        class="
                                            btn
                                            btn-sm
                                            btn-outline-primary
                                        "
                                        onclick="
                                            voirAlerte(
                                                ${alerteId}
                                            )
                                        "
                                        title="
                                            Voir l'alerte
                                        "
                                    >
                                        <i
                                            class="
                                                bi
                                                bi-eye-fill
                                            "
                                        ></i>
                                    </button>
                                `
                                : ''
                        }

                        ${actions}

                    </div>

                </td>

            </tr>
        `);
}


/*
|--------------------------------------------------------------------------
| ACTIONS DISPONIBLES SELON LE STATUT V2
|--------------------------------------------------------------------------
*/

function buildActions(
    intervention
) {

    const id =
        Number(
            intervention.id
        );


    switch (
        intervention.statut
    ) {

        /*
         * Affectation reçue :
         * accepter ou refuser.
         */
        case 'affectee':

            return `

                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-success
                    "
                    onclick="
                        accepterIntervention(
                            ${id}
                        )
                    "
                    title="
                        Accepter
                    "
                >
                    <i
                        class="
                            bi
                            bi-check-lg
                        "
                    ></i>
                </button>


                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-danger
                    "
                    onclick="
                        refuserIntervention(
                            ${id}
                        )
                    "
                    title="
                        Refuser
                    "
                >
                    <i
                        class="
                            bi
                            bi-x-lg
                        "
                    ></i>
                </button>
            `;


        /*
         * Intervention acceptée :
         * départ possible.
         */
        case 'acceptee':

            return `

                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-primary
                    "
                    onclick="
                        demarrerIntervention(
                            ${id}
                        )
                    "
                    title="
                        Démarrer
                    "
                >
                    <i
                        class="
                            bi
                            bi-play-fill
                        "
                    ></i>
                </button>


                ${buildCancelButton(id)}
            `;


        /*
         * En déplacement.
         */
        case 'en_route':

            return `

                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-info
                    "
                    onclick="
                        arriverSurPlace(
                            ${id}
                        )
                    "
                    title="
                        Arrivée sur place
                    "
                >
                    <i
                        class="
                            bi
                            bi-flag-fill
                        "
                    ></i>
                </button>


                ${buildCancelButton(id)}
            `;


        /*
         * Ambulance sur les lieux.
         */
        case 'sur_place':

            return `

                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-success
                    "
                    onclick="
                        prendreEnCharge(
                            ${id}
                        )
                    "
                    title="
                        Prendre en charge
                    "
                >
                    <i
                        class="
                            bi
                            bi-person-heart
                        "
                    ></i>
                </button>


                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-outline-success
                    "
                    onclick="
                        terminerIntervention(
                            ${id}
                        )
                    "
                    title="
                        Terminer sur place
                    "
                >
                    <i
                        class="
                            bi
                            bi-check-circle
                        "
                    ></i>
                </button>


                ${buildCancelButton(id)}
            `;


        /*
         * Victime prise en charge.
         */
        case 'prise_en_charge':

            return `

                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-primary
                    "
                    onclick="
                        commencerTransport(
                            ${id}
                        )
                    "
                    title="
                        Commencer le transport
                    "
                >
                    <i
                        class="
                            bi
                            bi-truck
                        "
                    ></i>
                </button>


                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-success
                    "
                    onclick="
                        terminerIntervention(
                            ${id}
                        )
                    "
                    title="
                        Terminer sans transport
                    "
                >
                    <i
                        class="
                            bi
                            bi-check-circle-fill
                        "
                    ></i>
                </button>


                ${buildCancelButton(id)}
            `;


        /*
         * Transport en cours.
         */
        case 'en_transport':

            return `

                <button
                    type="button"
                    class="
                        btn
                        btn-sm
                        btn-success
                    "
                    onclick="
                        terminerIntervention(
                            ${id}
                        )
                    "
                    title="
                        Terminer l'intervention
                    "
                >
                    <i
                        class="
                            bi
                            bi-check-circle-fill
                        "
                    ></i>
                </button>


                ${buildCancelButton(id)}
            `;


        default:

            return '';
    }
}


/*
|--------------------------------------------------------------------------
| BOUTON ANNULER
|--------------------------------------------------------------------------
*/

function buildCancelButton(id)
{
    return `

        <button
            type="button"
            class="
                btn
                btn-sm
                btn-outline-danger
            "
            onclick="
                annulerIntervention(
                    ${id}
                )
            "
            title="
                Annuler l'intervention
            "
        >
            <i
                class="
                    bi
                    bi-slash-circle
                "
            ></i>
        </button>
    `;
}


/*
|--------------------------------------------------------------------------
| ÉTAT VIDE
|--------------------------------------------------------------------------
*/

function showEmptyInterventions()
{
    $('#active-interventions-count')
        .text('0');


    $('#interventions-list')
        .html(`
            <tr>

                <td
                    colspan="6"
                    class="
                        text-center
                        text-muted
                        py-5
                    "
                >

                    <i
                        class="
                            bi
                            bi-check-circle-fill
                            text-success
                        "
                        style="
                            font-size: 2.2rem;
                            display: block;
                            margin-bottom: 10px;
                        "
                    ></i>

                    <strong>
                        Aucune intervention active
                    </strong>

                    <br>

                    <small>
                        Vous serez averti lorsqu'une
                        intervention vous sera affectée.
                    </small>

                </td>

            </tr>
        `);
}


/*
|--------------------------------------------------------------------------
| CARTE
|--------------------------------------------------------------------------
*/

function initMap()
{
    /*
     * Position par défaut.
     * Elle sera automatiquement recalée
     * lorsqu'une intervention sera présente.
     */
    map = L.map(
        'map'
    ).setView(
        [
            14.7167,
            -17.4677
        ],
        13
    );


    L.tileLayer(

        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

        {

            attribution:
                '&copy; OpenStreetMap contributors',

            maxZoom:
                19

        }

    ).addTo(
        map
    );
}


/*
|--------------------------------------------------------------------------
| AJOUT D'UN MARQUEUR
|--------------------------------------------------------------------------
*/

function addInterventionMarker(
    intervention
) {

    const alerte =
        intervention.alerte;


    if (
        !alerte
        || !alerte.latitude
        || !alerte.longitude
    ) {

        return;
    }


    const latitude =
        parseFloat(
            alerte.latitude
        );


    const longitude =
        parseFloat(
            alerte.longitude
        );


    if (
        Number.isNaN(latitude)
        || Number.isNaN(longitude)
    ) {

        return;
    }


    const markerIcon =
        getMarkerIcon(
            intervention.statut
        );


    const icon =
        L.divIcon({

            className:
                '',

            html:
                `
                    <div
                        class="
                            ambulance-map-marker
                        "
                    >
                        <i
                            class="
                                bi
                                ${markerIcon}
                            "
                        ></i>
                    </div>
                `,

            iconSize:
                [34, 34],

            iconAnchor:
                [17, 17],

            popupAnchor:
                [0, -18]

        });


    const marker =
        L.marker(
            [
                latitude,
                longitude
            ],
            {
                icon: icon
            }
        )
        .addTo(
            map
        );


    const statutLabel =
        interventionLabels[
            intervention.statut
        ]
        || intervention.statut;


    marker.bindPopup(`
        <div
            style="
                min-width: 220px;
            "
        >

            <h6
                class="
                    fw-bold
                    mb-2
                "
            >
                ${escapeHtml(
                    intervention.reference
                    || 'Intervention'
                )}
            </h6>


            <p class="mb-1">

                <strong>
                    Alerte :
                </strong>

                ${escapeHtml(
                    alerte.reference
                    || '#' + alerte.id
                )}

            </p>


            <p class="mb-1">

                <strong>
                    Statut :
                </strong>

                ${escapeHtml(
                    statutLabel
                )}

            </p>


            <p class="mb-2">

                <strong>
                    Localisation :
                </strong>

                ${escapeHtml(
                    alerte.localisation
                    || ''
                )}

            </p>


            <button
                type="button"
                class="
                    btn
                    btn-sm
                    btn-primary
                    w-100
                "
                onclick="
                    voirAlerte(
                        ${Number(
                            alerte.id
                        )}
                    )
                "
            >
                <i
                    class="
                        bi
                        bi-eye-fill
                        me-1
                    "
                ></i>

                Voir l'alerte
            </button>

        </div>
    `);


    markers.push(
        marker
    );
}


/*
|--------------------------------------------------------------------------
| ICÔNE SELON LE STATUT
|--------------------------------------------------------------------------
*/

function getMarkerIcon(statut)
{
    const icons = {

        affectee:
            'bi-exclamation-triangle-fill',

        acceptee:
            'bi-check-circle-fill',

        en_route:
            'bi-truck',

        sur_place:
            'bi-flag-fill',

        prise_en_charge:
            'bi-person-heart',

        en_transport:
            'bi-truck-front-fill'

    };


    return icons[statut]
        || 'bi-geo-alt-fill';
}


/*
|--------------------------------------------------------------------------
| NETTOYAGE DES MARQUEURS
|--------------------------------------------------------------------------
*/

function clearMarkers()
{
    if (!map) {
        markers = [];
        return;
    }


    markers.forEach(
        function (marker) {

            map.removeLayer(
                marker
            );

        }
    );


    markers = [];
}


/*
|--------------------------------------------------------------------------
| RECENTRAGE DE LA CARTE
|--------------------------------------------------------------------------
*/

function fitMapToMarkers()
{
    if (
        !map
        || markers.length === 0
    ) {

        return;
    }


    if (
        markers.length === 1
    ) {

        map.setView(
            markers[0]
                .getLatLng(),
            15
        );

        return;
    }


    const group =
        L.featureGroup(
            markers
        );


    map.fitBounds(
        group
            .getBounds()
            .pad(0.2)
    );
}


/*
|--------------------------------------------------------------------------
| ACCEPTER
|--------------------------------------------------------------------------
*/

function accepterIntervention(id)
{
    postInterventionAction(

        `/interventions/${id}/accepter`,

        {},

        function (response) {

            notifySuccess(
                response.message
                || 'Intervention acceptée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| REFUSER
|--------------------------------------------------------------------------
*/

function refuserIntervention(id)
{
    const motif =
        prompt(
            'Indiquez le motif du refus :'
        );


    if (
        motif === null
        || !motif.trim()
    ) {

        return;
    }


    postInterventionAction(

        `/interventions/${id}/refuser`,

        {
            motif:
                motif.trim()
        },

        function (response) {

            notifyWarning(
                response.message
                || 'Intervention refusée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| DÉMARRER
|--------------------------------------------------------------------------
*/

function demarrerIntervention(id)
{
    postInterventionAction(

        `/interventions/${id}/demarrer`,

        {},

        function (response) {

            notifyInfo(
                response.message
                || 'Intervention démarrée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| ARRIVÉE SUR PLACE
|--------------------------------------------------------------------------
*/

function arriverSurPlace(id)
{
    postInterventionAction(

        `/interventions/${id}/arriver`,

        {},

        function (response) {

            notifySuccess(
                response.message
                || 'Arrivée sur place enregistrée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| PRISE EN CHARGE
|--------------------------------------------------------------------------
*/

function prendreEnCharge(id)
{
    postInterventionAction(

        `/interventions/${id}/prise-en-charge`,

        {},

        function (response) {

            notifySuccess(
                response.message
                || 'Prise en charge enregistrée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| COMMENCER LE TRANSPORT
|--------------------------------------------------------------------------
*/

function commencerTransport(id)
{
    const destination =
        prompt(
            'Destination du transport :',
            'Centre hospitalier de Bambey'
        );


    if (
        destination === null
    ) {

        return;
    }


    postInterventionAction(

        `/interventions/${id}/transport`,

        {
            destination:
                destination.trim()
                || null
        },

        function (response) {

            notifyInfo(
                response.message
                || 'Transport commencé.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| TERMINER
|--------------------------------------------------------------------------
*/

function terminerIntervention(id)
{
    const confirmation =
        confirm(
            'Confirmer la fin de cette intervention ?'
        );


    if (!confirmation) {
        return;
    }


    postInterventionAction(

        `/interventions/${id}/terminer`,

        {},

        function (response) {

            notifySuccess(
                response.message
                || 'Intervention terminée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| ANNULER
|--------------------------------------------------------------------------
*/

function annulerIntervention(id)
{
    const motif =
        prompt(
            'Indiquez le motif de l’annulation :'
        );


    if (
        motif === null
        || !motif.trim()
    ) {

        return;
    }


    const confirmation =
        confirm(
            'Confirmer l’annulation de cette intervention ?'
        );


    if (!confirmation) {
        return;
    }


    postInterventionAction(

        `/interventions/${id}/annuler`,

        {
            motif:
                motif.trim()
        },

        function (response) {

            notifyWarning(
                response.message
                || 'Intervention annulée.'
            );

        }
    );
}


/*
|--------------------------------------------------------------------------
| REQUÊTE POST GÉNÉRIQUE
|--------------------------------------------------------------------------
|
| Toutes les actions métier passent ici.
|
| Cela évite de répéter le même $.ajax() sept fois.
|
*/

function postInterventionAction(
    url,
    data,
    onSuccess
) {

    $.ajax({

        url:
            url,

        method:
            'POST',

        data:
            data || {},

        headers: {

            'X-CSRF-TOKEN':
                $(
                    'meta[name="csrf-token"]'
                )
                .attr(
                    'content'
                ),

            'Accept':
                'application/json'

        },


        success: function (
            response
        ) {

            if (
                typeof onSuccess
                === 'function'
            ) {

                onSuccess(
                    response
                );
            }


            /*
             * Recharger immédiatement
             * après chaque transition.
             */
            loadInterventions();

            loadStats();
        },


        error: function (
            xhr,
            status,
            error
        ) {

            console.error(
                'Erreur action intervention:',
                status,
                error,
                xhr.responseText
            );


            const message =
                xhr.responseJSON?.message
                || 'Impossible d’effectuer cette action.';


            notifyError(
                message
            );


            /*
             * Recharge quand même l'état réel.
             */
            loadInterventions();

            loadStats();
        }

    });
}


/*
|--------------------------------------------------------------------------
| VOIR L'ALERTE
|--------------------------------------------------------------------------
*/

function voirAlerte(id)
{
    window.location.href =
        `/alertes/${id}`;
}


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

function notifySuccess(message)
{
    if (
        window.NotificationSystem
        && typeof window.NotificationSystem.success
            === 'function'
    ) {

        window.NotificationSystem.success(
            message
        );

        return;
    }


    showToast(
        message,
        'success'
    );
}


function notifyError(message)
{
    if (
        window.NotificationSystem
        && typeof window.NotificationSystem.error
            === 'function'
    ) {

        window.NotificationSystem.error(
            message
        );

        return;
    }


    showToast(
        message,
        'danger'
    );
}


function notifyWarning(message)
{
    if (
        window.NotificationSystem
        && typeof window.NotificationSystem.warning
            === 'function'
    ) {

        window.NotificationSystem.warning(
            message
        );

        return;
    }


    showToast(
        message,
        'warning'
    );
}


function notifyInfo(message)
{
    if (
        window.NotificationSystem
        && typeof window.NotificationSystem.info
            === 'function'
    ) {

        window.NotificationSystem.info(
            message
        );

        return;
    }


    showToast(
        message,
        'info'
    );
}


/*
|--------------------------------------------------------------------------
| FALLBACK TOAST
|--------------------------------------------------------------------------
*/

function showToast(
    message,
    type = 'success'
) {

    const colors = {

        success:
            '#10B981',

        danger:
            '#EF4444',

        warning:
            '#F59E0B',

        info:
            '#3B82F6'
    };


    const icons = {

        success:
            'bi-check-circle-fill',

        danger:
            'bi-exclamation-circle-fill',

        warning:
            'bi-exclamation-triangle-fill',

        info:
            'bi-info-circle-fill'
    };


    const html = `

        <div
            class="
                toast
                align-items-center
                text-white
                border-0
                mb-2
            "
            style="
                background:
                    ${colors[type] || colors.info};
            "
        >

            <div class="d-flex">

                <div class="toast-body">

                    <i
                        class="
                            bi
                            ${icons[type] || icons.info}
                            me-2
                        "
                    ></i>

                    ${escapeHtml(
                        message
                    )}

                </div>


                <button
                    type="button"
                    class="
                        btn-close
                        btn-close-white
                        me-2
                        m-auto
                    "
                    data-bs-dismiss="toast"
                ></button>

            </div>

        </div>
    `;


    let container =
        $('#toast-container');


    if (
        !container.length
    ) {

        $('body').append(`
            <div
                id="toast-container"
                class="
                    position-fixed
                    bottom-0
                    end-0
                    p-3
                "
                style="
                    z-index: 9999;
                "
            ></div>
        `);


        container =
            $('#toast-container');
    }


    const toast =
        $(html);


    container.prepend(
        toast
    );


    const bsToast =
        new bootstrap.Toast(
            toast[0],
            {
                autohide: true,
                delay: 4000
            }
        );


    bsToast.show();


    toast.on(
        'hidden.bs.toast',
        function () {

            $(this).remove();

        }
    );
}


/*
|--------------------------------------------------------------------------
| PROTECTION AFFICHAGE HTML
|--------------------------------------------------------------------------
|
| Les données comme localisation, nom ou référence proviennent
| de la base. On les échappe avant de les injecter dans le HTML.
|
*/

function escapeHtml(value)
{
    if (
        value === null
        || value === undefined
    ) {

        return '';
    }


    return String(value)
        .replaceAll(
            '&',
            '&amp;'
        )
        .replaceAll(
            '<',
            '&lt;'
        )
        .replaceAll(
            '>',
            '&gt;'
        )
        .replaceAll(
            '"',
            '&quot;'
        )
        .replaceAll(
            "'",
            '&#039;'
        );
}

</script>

@endpush