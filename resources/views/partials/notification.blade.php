{{-- resources/views/partials/notification.blade.php --}}

<div
    id="toast-container"
    class="position-fixed bottom-0 end-0 p-3"
    style="z-index: 9999;"
    aria-live="polite"
    aria-atomic="true"
></div>

<script>
(function () {

    'use strict';

    /*
    |--------------------------------------------------------------------------
    | CONTEXTE UTILISATEUR
    |--------------------------------------------------------------------------
    */

    const currentUser =
        @json(auth()->user());

    const isAuthenticated =
        Boolean(currentUser);

    const isAdmin =
        currentUser?.role
        === 'administrateur';

    const isAmbulancier =
        currentUser?.role
        === 'ambulancier';

    const isEtudiant =
        currentUser?.role
        === 'etudiant';


    /*
    |--------------------------------------------------------------------------
    | ROUTES LARAVEL
    |--------------------------------------------------------------------------
    */

    const notificationsUnreadUrl =
        @json(
            auth()->check()
                ? route(
                    'notifications.unread-count'
                )
                : null
        );

    const notificationsIndexUrl =
        @json(
            auth()->check()
                ? route(
                    'notifications.index'
                )
                : null
        );

    const broadcastingAuthUrl =
        @json(
            url('/broadcasting/auth')
        );


    /*
    |--------------------------------------------------------------------------
    | CSRF
    |--------------------------------------------------------------------------
    */

    function getCsrfToken() {

        return document
            .querySelector(
                'meta[name="csrf-token"]'
            )
            ?.content
            || '';
    }


    /*
    |--------------------------------------------------------------------------
    | ANTI-DOUBLON TEMPS RÉEL
    |--------------------------------------------------------------------------
    |
    | Exemple :
    |
    | un administrateur peut recevoir le même événement via :
    |
    | - private-administrateurs
    | - private-users.{id}
    |
    | lorsqu'il est lui-même le demandeur.
    |
    */

    const recentRealtimeEvents =
        new Map();


    function cleanupRealtimeEvents(
        ttl = 6000
    ) {

        const now =
            Date.now();

        recentRealtimeEvents.forEach(
            function (
                timestamp,
                key
            ) {

                if (
                    now - timestamp
                    > ttl
                ) {
                    recentRealtimeEvents
                        .delete(
                            key
                        );
                }
            }
        );
    }


    function isDuplicateRealtimeEvent(
        key,
        ttl = 6000
    ) {

        cleanupRealtimeEvents(
            ttl
        );

        if (
            recentRealtimeEvents
                .has(key)
        ) {
            return true;
        }

        recentRealtimeEvents
            .set(
                key,
                Date.now()
            );

        return false;
    }


    function buildRealtimeKey(
        type,
        data = {}
    ) {

        return [
            type,

            data?.id
                ?? '',

            data?.reference
                ?? '',

            data?.statut_v2
                ?? '',

            data
                ?.intervention
                ?.id
                ?? '',

            data
                ?.intervention
                ?.statut
                ?? '',

            data?.updated_at
                ?? ''

        ].join(':');
    }


    /*
    |--------------------------------------------------------------------------
    | LABELS
    |--------------------------------------------------------------------------
    */

    function getAlerteStatusLabel(
        statut
    ) {

        const labels = {

            soumise:
                'Soumise',

            validee:
                'Validée',

            en_dispatch:
                'Recherche d’une ambulance',

            en_attente_ressource:
                'En attente d’une ambulance',

            affectee:
                'Ambulance affectée',

            en_intervention:
                'Intervention en cours',

            cloturee:
                'Clôturée',

            annulee:
                'Annulée'

        };

        return labels[statut]
            || statut
            || 'Mise à jour';
    }


    function getInterventionStatusLabel(
        statut
    ) {

        const labels = {

            affectee:
                'Affectée',

            acceptee:
                'Acceptée',

            refusee:
                'Refusée',

            en_route:
                'En route',

            sur_place:
                'Arrivée sur place',

            prise_en_charge:
                'Prise en charge',

            en_transport:
                'En transport',

            terminee:
                'Terminée',

            annulee:
                'Annulée'

        };

        return labels[statut]
            || statut
            || null;
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFICATION SYSTEM
    |--------------------------------------------------------------------------
    */

    const NotificationSystem = {

        /*
        |--------------------------------------------------------------------------
        | TOAST
        |--------------------------------------------------------------------------
        */

        show(
            message,
            type = 'success',
            duration = 4000
        ) {

            const config = {

                success: {
                    background:
                        '#059669',

                    icon:
                        'bi-check-circle-fill'
                },

                danger: {
                    background:
                        '#dc2626',

                    icon:
                        'bi-exclamation-circle-fill'
                },

                warning: {
                    background:
                        '#d97706',

                    icon:
                        'bi-exclamation-triangle-fill'
                },

                info: {
                    background:
                        '#0284c7',

                    icon:
                        'bi-info-circle-fill'
                }

            };


            const selected =
                config[type]
                || config.info;


            const container =
                document.getElementById(
                    'toast-container'
                );


            if (!container) {

                console.warn(
                    '[Notification] Container introuvable.'
                );

                return;
            }


            const toastElement =
                document.createElement(
                    'div'
                );


            toastElement.className =
                'toast align-items-center text-white border-0 mb-2 slide-in-right';


            toastElement.style.background =
                selected.background;


            toastElement.setAttribute(
                'role',
                'alert'
            );


            toastElement.setAttribute(
                'aria-live',
                'assertive'
            );


            toastElement.setAttribute(
                'aria-atomic',
                'true'
            );


            const wrapper =
                document.createElement(
                    'div'
                );

            wrapper.className =
                'd-flex';


            const body =
                document.createElement(
                    'div'
                );

            body.className =
                'toast-body d-flex align-items-center gap-2';


            const icon =
                document.createElement(
                    'i'
                );

            icon.className =
                `bi ${selected.icon}`;


            /*
             * Sécurité XSS :
             *
             * aucune donnée serveur n'est injectée
             * avec innerHTML.
             */
            const text =
                document.createElement(
                    'span'
                );

            text.textContent =
                String(
                    message ?? ''
                );


            const closeButton =
                document.createElement(
                    'button'
                );

            closeButton.type =
                'button';

            closeButton.className =
                'btn-close btn-close-white me-2 m-auto';

            closeButton.setAttribute(
                'data-bs-dismiss',
                'toast'
            );

            closeButton.setAttribute(
                'aria-label',
                'Fermer'
            );


            body.appendChild(
                icon
            );

            body.appendChild(
                text
            );

            wrapper.appendChild(
                body
            );

            wrapper.appendChild(
                closeButton
            );

            toastElement.appendChild(
                wrapper
            );

            container.prepend(
                toastElement
            );


            try {

                const toast =
                    new bootstrap.Toast(
                        toastElement,
                        {
                            autohide:
                                true,

                            delay:
                                duration
                        }
                    );


                toast.show();


                toastElement
                    .addEventListener(
                        'hidden.bs.toast',
                        function () {
                            toastElement
                                .remove();
                        }
                    );

            } catch (error) {

                console.error(
                    '[Notification] Toast impossible :',
                    error
                );

                toastElement.remove();
            }
        },


        success(
            message,
            duration = 4000
        ) {

            this.show(
                message,
                'success',
                duration
            );
        },


        error(
            message,
            duration = 5000
        ) {

            this.show(
                message,
                'danger',
                duration
            );
        },


        warning(
            message,
            duration = 5000
        ) {

            this.show(
                message,
                'warning',
                duration
            );
        },


        info(
            message,
            duration = 4000
        ) {

            this.show(
                message,
                'info',
                duration
            );
        },


        /*
        |--------------------------------------------------------------------------
        | NOTIFICATION NAVIGATEUR
        |--------------------------------------------------------------------------
        */

        system(
            title,
            message,
            icon = '/icons/ambulance.png'
        ) {

            if (
                !(
                    'Notification'
                    in window
                )
            ) {
                return false;
            }


            if (
                Notification.permission
                !== 'granted'
            ) {
                return false;
            }


            try {

                const notification =
                    new Notification(
                        String(
                            title ?? ''
                        ),
                        {
                            body:
                                String(
                                    message ?? ''
                                ),

                            icon:
                                icon,

                            /*
                             * Regroupe les alertes proches
                             * au lieu d'inonder le système.
                             */
                            tag:
                                'ambulance-emergency'
                        }
                    );


                notification.onclick =
                    function () {

                        try {
                            window.focus();
                        } catch (_) {
                            //
                        }


                        notification.close();
                    };


                return true;

            } catch (error) {

                console.warn(
                    '[Notification] Notification navigateur impossible :',
                    error
                );

                return false;
            }
        },


        /*
        |--------------------------------------------------------------------------
        | PERMISSION NAVIGATEUR
        |--------------------------------------------------------------------------
        |
        | Ne jamais appeler automatiquement.
        |
        */

        async requestPermission() {

            if (
                !(
                    'Notification'
                    in window
                )
            ) {

                this.warning(
                    'Ce navigateur ne prend pas en charge les notifications système.'
                );

                return 'unsupported';
            }


            if (
                Notification.permission
                === 'granted'
            ) {

                this.success(
                    'Les notifications sont déjà activées.'
                );

                return 'granted';
            }


            if (
                Notification.permission
                === 'denied'
            ) {

                this.warning(
                    'Les notifications sont bloquées. Autorisez-les depuis les paramètres du navigateur.'
                );

                return 'denied';
            }


            try {

                const permission =
                    await Notification
                        .requestPermission();


                if (
                    permission
                    === 'granted'
                ) {

                    this.success(
                        'Notifications activées.'
                    );

                } else {

                    this.info(
                        'Les notifications navigateur restent désactivées.'
                    );
                }


                return permission;

            } catch (error) {

                console.error(
                    '[Notification] Permission impossible :',
                    error
                );

                return 'error';
            }
        },


        /*
        |--------------------------------------------------------------------------
        | COMPTEUR
        |--------------------------------------------------------------------------
        */

        updateCounter(
            count
        ) {

            const value =
                Math.max(
                    0,
                    Number(count)
                    || 0
                );


            const elements = [

                document.getElementById(
                    'notif-count'
                ),

                document.getElementById(
                    'notif-count-dropdown'
                )

            ];


            elements.forEach(
                function (element) {

                    if (!element) {
                        return;
                    }


                    element.textContent =
                        value > 99
                            ? '99+'
                            : String(
                                value
                            );


                    if (value > 0) {

                        element
                            .classList
                            .remove(
                                'd-none'
                            );

                        element.style.display =
                            '';

                    } else {

                        element
                            .classList
                            .add(
                                'd-none'
                            );

                        element.style.display =
                            'none';
                    }
                }
            );
        },


        async initCounter() {

            if (
                !isAuthenticated
                || !notificationsUnreadUrl
            ) {
                return;
            }


            try {

                /*
                 * Authentification par session Laravel.
                 *
                 * Aucun token localStorage nécessaire.
                 */
                const response =
                    await fetch(
                        notificationsUnreadUrl,
                        {
                            method:
                                'GET',

                            credentials:
                                'same-origin',

                            headers: {

                                'Accept':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest'
                            }
                        }
                    );


                if (
                    response.status
                        === 401
                    ||
                    response.status
                        === 419
                ) {

                    console.warn(
                        '[Notification] Session expirée.'
                    );

                    return;
                }


                if (!response.ok) {

                    console.warn(
                        '[Notification] Compteur HTTP :',
                        response.status
                    );

                    return;
                }


                const data =
                    await response.json();


                if (data?.success) {

                    this.updateCounter(
                        data.count ?? 0
                    );
                }

            } catch (error) {

                console.warn(
                    '[Notification] Compteur indisponible :',
                    error
                );
            }
        },


        /*
        |--------------------------------------------------------------------------
        | SON D'URGENCE
        |--------------------------------------------------------------------------
        */

        playEmergencySound() {

            try {

                const audio =
                    new Audio(
                        '/sounds/alert.mp3'
                    );


                audio.volume =
                    0.75;


                const promise =
                    audio.play();


                if (
                    promise
                    &&
                    typeof promise.catch
                        === 'function'
                ) {

                    promise.catch(
                        function () {
                            /*
                             * Un navigateur peut refuser
                             * l'autoplay sans interaction.
                             */
                        }
                    );
                }

            } catch (error) {

                console.warn(
                    '[Notification] Son indisponible :',
                    error
                );
            }
        },


        /*
        |--------------------------------------------------------------------------
        | PAGE NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        openNotifications() {

            if (
                notificationsIndexUrl
            ) {

                window.location.href =
                    notificationsIndexUrl;
            }
        }
    };


    /*
    |--------------------------------------------------------------------------
    | EXPOSITION GLOBALE
    |--------------------------------------------------------------------------
    */

    window.NotificationSystem =
        NotificationSystem;


    /*
     * Compatibilité avec les vues existantes.
     */
    if (
        typeof window.showToast
        !== 'function'
    ) {

        window.showToast =
            function (
                message,
                type = 'success'
            ) {

                NotificationSystem.show(
                    message,
                    type
                );
            };
    }


    /*
    |--------------------------------------------------------------------------
    | BUS D'ÉVÉNEMENTS FRONTEND
    |--------------------------------------------------------------------------
    */

    function dispatchFrontendRealtimeEvent(
        type,
        data
    ) {

        try {

            window.dispatchEvent(
                new CustomEvent(
                    'ambulance:realtime',
                    {
                        detail: {
                            type:
                                type,

                            data:
                                data
                        }
                    }
                )
            );

        } catch (error) {

            console.warn(
                '[Realtime] Événement frontend impossible :',
                error
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | INITIALISATION GÉNÉRALE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            if (!isAuthenticated) {
                return;
            }


            /*
             * Premier chargement.
             */
            NotificationSystem
                .initCounter();


            /*
             * Fallback toutes les 30 secondes.
             *
             * Le polling n'est exécuté que lorsque
             * l'onglet est visible.
             */
            window.setInterval(
                function () {

                    if (
                        document.visibilityState
                        === 'visible'
                    ) {

                        NotificationSystem
                            .initCounter();
                    }
                },
                30000
            );


            /*
             * Retour sur l'application.
             */
            document.addEventListener(
                'visibilitychange',
                function () {

                    if (
                        document.visibilityState
                        === 'visible'
                    ) {

                        NotificationSystem
                            .initCounter();
                    }
                }
            );
        }
    );


    /*
    |--------------------------------------------------------------------------
    | PUSHER V2
    |--------------------------------------------------------------------------
    |
    | Architecture :
    |
    | private-users.{id}
    |     Canal personnel.
    |
    | private-administrateurs
    |     Canal de supervision.
    |
    | Aucun abonnement public "alertes".
    |
    */

    @if(
        config('broadcasting.connections.pusher.key')
        && auth()->check()
    )

        if (
            typeof Pusher !== 'undefined'
            && isAuthenticated
        ) {

            try {

                /*
                |--------------------------------------------------------------------------
                | CONNEXION
                |--------------------------------------------------------------------------
                */

                const pusher =
                    new Pusher(
                        @json(
                            config(
                                'broadcasting.connections.pusher.key'
                            )
                        ),
                        {
                            cluster:
                                @json(
                                    config(
                                        'broadcasting.connections.pusher.options.cluster',
                                        'mt1'
                                    )
                                ),

                            forceTLS:
                                true,

                            disableStats:
                                true,

                            /*
                             * Autorisation Laravel
                             * pour PrivateChannel.
                             */
                            channelAuthorization: {

                                endpoint:
                                    broadcastingAuthUrl,

                                transport:
                                    'ajax',

                                params:
                                    {},

                                headers: {

                                    'X-CSRF-TOKEN':
                                        getCsrfToken(),

                                    'Accept':
                                        'application/json',

                                    'X-Requested-With':
                                        'XMLHttpRequest'
                                }
                            }
                        }
                    );


                /*
                |--------------------------------------------------------------------------
                | CANAL PERSONNEL
                |--------------------------------------------------------------------------
                */

                const personalChannelName =
                    `private-users.${currentUser.id}`;


                const personalChannel =
                    pusher.subscribe(
                        personalChannelName
                    );


                /*
                |--------------------------------------------------------------------------
                | NOUVELLE ALERTE — PERSONNEL
                |--------------------------------------------------------------------------
                */

                personalChannel.bind(
                    'nouvelle.alerte',
                    function (data) {

                        const key =
                            buildRealtimeKey(
                                'nouvelle.alerte',
                                data
                            );


                        if (
                            isDuplicateRealtimeEvent(
                                key
                            )
                        ) {
                            return;
                        }


                        const reference =
                            data?.reference
                            || (
                                data?.id
                                    ? `#${data.id}`
                                    : ''
                            );


                        /*
                         * Le canal personnel reçoit cet événement
                         * lorsque l'utilisateur est le demandeur.
                         */
                        NotificationSystem.success(
                            reference
                                ? `Alerte ${reference} enregistrée.`
                                : 'Votre alerte a été enregistrée.',
                            5000
                        );


                        NotificationSystem
                            .initCounter();


                        dispatchFrontendRealtimeEvent(
                            'nouvelle.alerte',
                            data
                        );
                    }
                );


                /*
                |--------------------------------------------------------------------------
                | CHANGEMENT DE STATUT — PERSONNEL
                |--------------------------------------------------------------------------
                */

                personalChannel.bind(
                    'statut.change',
                    function (data) {

                        const key =
                            buildRealtimeKey(
                                'statut.change',
                                data
                            );


                        if (
                            isDuplicateRealtimeEvent(
                                key
                            )
                        ) {
                            return;
                        }


                        const reference =
                            data?.reference
                            || (
                                data?.id
                                    ? `#${data.id}`
                                    : ''
                            );


                        const interventionStatus =
                            data
                                ?.intervention
                                ?.statut;


                        const interventionLabel =
                            data
                                ?.intervention
                                ?.statut_label
                            ||
                            getInterventionStatusLabel(
                                interventionStatus
                            );


                        const alerteLabel =
                            data?.statut_v2_label
                            ||
                            getAlerteStatusLabel(
                                data?.statut_v2
                                || data?.statut
                            );


                        const status =
                            interventionLabel
                            || alerteLabel
                            || 'Mise à jour';


                        /*
                        |--------------------------------------------------------------------------
                        | AMBULANCIER CONCERNÉ
                        |--------------------------------------------------------------------------
                        */

                        if (
                            isAmbulancier
                            &&
                            Number(
                                data
                                    ?.ambulancier
                                    ?.id
                            )
                            ===
                            Number(
                                currentUser.id
                            )
                        ) {

                            /*
                             * Nouvelle affectation.
                             */
                            if (
                                interventionStatus
                                === 'affectee'
                            ) {

                                NotificationSystem.error(
                                    reference
                                        ? `Nouvelle intervention — ${reference}`
                                        : 'Nouvelle intervention affectée.',
                                    8000
                                );


                                const immatriculation =
                                    data
                                        ?.ambulance
                                        ?.immatriculation;


                                NotificationSystem.system(
                                    'Nouvelle intervention',
                                    immatriculation
                                        ? (
                                            reference
                                                ? `Ambulance ${immatriculation} — Alerte ${reference}`
                                                : `Ambulance ${immatriculation}`
                                        )
                                        : (
                                            reference
                                                ? `Alerte ${reference}`
                                                : 'Une nouvelle intervention vous a été affectée.'
                                        )
                                );


                                NotificationSystem
                                    .playEmergencySound();

                            } else {

                                NotificationSystem.info(
                                    reference
                                        ? `Intervention ${reference} : ${status}`
                                        : `Intervention : ${status}`,
                                    5000
                                );
                            }


                        /*
                        |--------------------------------------------------------------------------
                        | ÉTUDIANT
                        |--------------------------------------------------------------------------
                        */

                        } else if (
                            isEtudiant
                        ) {

                            /*
                             * Affectation d'une ambulance.
                             */
                            if (
                                interventionStatus
                                    === 'affectee'
                                &&
                                data
                                    ?.ambulance
                                    ?.immatriculation
                            ) {

                                NotificationSystem.success(
                                    `Ambulance ${data.ambulance.immatriculation} affectée à votre alerte.`,
                                    6500
                                );

                            /*
                             * Aucune ambulance actuellement.
                             */
                            } else if (
                                data?.statut_v2
                                === 'en_attente_ressource'
                            ) {

                                NotificationSystem.warning(
                                    reference
                                        ? `Alerte ${reference} : aucune ambulance disponible actuellement.`
                                        : 'Aucune ambulance disponible actuellement.',
                                    6500
                                );

                            } else {

                                NotificationSystem.info(
                                    reference
                                        ? `Alerte ${reference} : ${status}`
                                        : `Votre alerte : ${status}`,
                                    5500
                                );
                            }


                        /*
                        |--------------------------------------------------------------------------
                        | AUTRE
                        |--------------------------------------------------------------------------
                        */

                        } else {

                            NotificationSystem.info(
                                reference
                                    ? `Alerte ${reference} : ${status}`
                                    : status,
                                5000
                            );
                        }


                        NotificationSystem
                            .initCounter();


                        dispatchFrontendRealtimeEvent(
                            'statut.change',
                            data
                        );
                    }
                );


                /*
                |--------------------------------------------------------------------------
                | ADMINISTRATEURS
                |--------------------------------------------------------------------------
                */

                let adminChannel =
                    null;


                if (isAdmin) {

                    adminChannel =
                        pusher.subscribe(
                            'private-administrateurs'
                        );


                    /*
                    |--------------------------------------------------------------------------
                    | NOUVELLE ALERTE ADMIN
                    |--------------------------------------------------------------------------
                    */

                    adminChannel.bind(
                        'nouvelle.alerte',
                        function (data) {

                            const key =
                                buildRealtimeKey(
                                    'nouvelle.alerte',
                                    data
                                );


                            if (
                                isDuplicateRealtimeEvent(
                                    key
                                )
                            ) {
                                return;
                            }


                            const reference =
                                data?.reference
                                || (
                                    data?.id
                                        ? `#${data.id}`
                                        : ''
                                );


                            /*
                             * CORRECTION IMPORTANTE :
                             *
                             * NouvelleAlerteEvent envoie :
                             *
                             * 'victime' => 'Prénom NOM'
                             *
                             * victime est donc une STRING.
                             */
                            const victime =
                                String(
                                    data?.victime
                                    || 'Victime'
                                );


                            NotificationSystem.error(
                                reference
                                    ? `Nouvelle alerte ${reference} — ${victime}`
                                    : `Nouvelle alerte — ${victime}`,
                                8000
                            );


                            NotificationSystem.system(
                                'Nouvelle alerte',
                                data?.description
                                    ? `${victime} — ${data.description}`
                                    : victime
                            );


                            NotificationSystem
                                .playEmergencySound();


                            NotificationSystem
                                .initCounter();


                            dispatchFrontendRealtimeEvent(
                                'nouvelle.alerte',
                                data
                            );
                        }
                    );


                    /*
                    |--------------------------------------------------------------------------
                    | STATUT ADMIN
                    |--------------------------------------------------------------------------
                    */

                    adminChannel.bind(
                        'statut.change',
                        function (data) {

                            const key =
                                buildRealtimeKey(
                                    'statut.change',
                                    data
                                );


                            if (
                                isDuplicateRealtimeEvent(
                                    key
                                )
                            ) {
                                return;
                            }


                            const reference =
                                data?.reference
                                || (
                                    data?.id
                                        ? `#${data.id}`
                                        : ''
                                );


                            const interventionStatus =
                                data
                                    ?.intervention
                                    ?.statut;


                            const status =
                                data
                                    ?.intervention
                                    ?.statut_label

                                ||

                                getInterventionStatusLabel(
                                    interventionStatus
                                )

                                ||

                                data?.statut_v2_label

                                ||

                                getAlerteStatusLabel(
                                    data?.statut_v2
                                    || data?.statut
                                );


                            NotificationSystem.info(
                                reference
                                    ? `Alerte ${reference} : ${status}`
                                    : status,
                                5000
                            );


                            NotificationSystem
                                .initCounter();


                            dispatchFrontendRealtimeEvent(
                                'statut.change',
                                data
                            );
                        }
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | DEBUG CANAL PERSONNEL
                |--------------------------------------------------------------------------
                */

                personalChannel.bind(
                    'pusher:subscription_succeeded',
                    function () {

                        console.debug(
                            '[Realtime] Canal personnel connecté :',
                            personalChannelName
                        );
                    }
                );


                personalChannel.bind(
                    'pusher:subscription_error',
                    function (status) {

                        console.warn(
                            '[Realtime] Échec abonnement canal personnel :',
                            status
                        );
                    }
                );


                /*
                |--------------------------------------------------------------------------
                | DEBUG ADMIN
                |--------------------------------------------------------------------------
                */

                if (adminChannel) {

                    adminChannel.bind(
                        'pusher:subscription_succeeded',
                        function () {

                            console.debug(
                                '[Realtime] Canal administrateurs connecté.'
                            );
                        }
                    );


                    adminChannel.bind(
                        'pusher:subscription_error',
                        function (status) {

                            console.warn(
                                '[Realtime] Échec abonnement administrateurs :',
                                status
                            );
                        }
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | CONNEXION PUSHER
                |--------------------------------------------------------------------------
                */

                pusher.connection.bind(
                    'connected',
                    function () {

                        console.debug(
                            '[Realtime] Pusher connecté.'
                        );
                    }
                );


                pusher.connection.bind(
                    'disconnected',
                    function () {

                        console.debug(
                            '[Realtime] Pusher déconnecté.'
                        );
                    }
                );


                pusher.connection.bind(
                    'error',
                    function (error) {

                        console.warn(
                            '[Realtime] Erreur Pusher :',
                            error
                        );
                    }
                );


                /*
                |--------------------------------------------------------------------------
                | EXPOSITION DEBUG
                |--------------------------------------------------------------------------
                |
                | Console navigateur :
                |
                | AmbulanceRealtime.pusher
                | AmbulanceRealtime.personalChannel
                | AmbulanceRealtime.adminChannel
                |
                */

                window.AmbulanceRealtime = {

                    pusher:
                        pusher,

                    personalChannel:
                        personalChannel,

                    adminChannel:
                        adminChannel,

                    personalChannelName:
                        personalChannelName
                };


            } catch (error) {

                console.error(
                    '[Realtime] Initialisation Pusher impossible :',
                    error
                );
            }
        }

    @endif

})();
</script>
