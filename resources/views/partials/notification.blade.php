<!-- resources/views/partials/notifications.blade.php -->
<div id="toast-container" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

<script>
// Système de notifications en temps réel
const NotificationSystem = {
    show(message, type = 'success', duration = 4000) {
        const colors = {
            success: '#10B981',
            danger: '#EF4444',
            warning: '#F59E0B',
            info: '#3B82F6'
        };

        const icons = {
            success: 'fa-check-circle',
            danger: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        const html = `
            <div class="toast align-items-center text-white border-0 mb-2 slide-in-right" style="background: ${colors[type]};">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas ${icons[type]} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;

        const container = $('#toast-container');
        const toast = $(html);
        container.prepend(toast);

        const bsToast = new bootstrap.Toast(toast[0], { autohide: true, delay: duration });
        bsToast.show();

        // Supprimer après fermeture
        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });
    },

    success(message) {
        this.show(message, 'success');
    },

    error(message) {
        this.show(message, 'danger');
    },

    warning(message) {
        this.show(message, 'warning');
    },

    info(message) {
        this.show(message, 'info');
    },

    // Notification système (Navigateur)
    system(title, message, icon = '/icons/ambulance.png') {
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(title, {
                body: message,
                icon: icon
            });
        }
    },

    // Demander la permission de notification
    requestPermission() {
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    },

    // Initialiser le compteur de notifications
    initCounter() {
        @auth
        $.ajax({
            url: '/api/notifications/unread-count',
            headers: { 'Authorization': 'Bearer ' + localStorage.getItem('token') },
            success: function(response) {
                if (response.success) {
                    const count = response.count || 0;
                    $('#notif-count').text(count);
                    $('#notif-count-dropdown').text(count);

                    if (count > 0) {
                        $('#notif-count').show();
                        $('#notif-count-dropdown').show();
                    } else {
                        $('#notif-count').hide();
                        $('#notif-count-dropdown').hide();
                    }
                }
            }
        });
        @endauth
    }
};

// Exposer globalement
window.NotificationSystem = NotificationSystem;

// Initialiser au chargement
$(document).ready(function() {
    NotificationSystem.requestPermission();
    NotificationSystem.initCounter();

    // Rafraîchir le compteur toutes les 30 secondes
    setInterval(() => NotificationSystem.initCounter(), 30000);
});

// Écouter les événements Pusher pour les notifications
@if(env('PUSHER_APP_KEY'))
    if (typeof Pusher !== 'undefined') {
        const pusher = new Pusher('{{ env('PUSHER_APP_KEY') }}', {
            cluster: '{{ env('PUSHER_APP_CLUSTER', 'mt1') }}',
            forceTLS: true,
            encrypted: true,
            disableStats: true
        });

        const channel = pusher.subscribe('alertes');

        channel.bind('nouvelle.alerte', function(data) {
            NotificationSystem.error('🚨 Nouvelle alerte: ' + data.etudiant);
            NotificationSystem.system('Nouvelle alerte', data.etudiant + ' - ' + data.description);

            // Jouer un son
            const audio = new Audio('/sounds/alert.mp3');
            audio.play().catch(() => {});

            // Mettre à jour le compteur
            NotificationSystem.initCounter();
        });

        channel.bind('statut.change', function(data) {
            NotificationSystem.info('📊 Alerte #' + data.id + ': ' + data.statut_label);
            NotificationSystem.initCounter();
        });
    } else {
        console.warn('Pusher n\'est pas chargé. Les notifications en temps réel ne seront pas disponibles.');
    }
@endif
</script>
