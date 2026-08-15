@extends('layouts.app')

@section('title', 'Mes notifications')

@section('content')

<style>
    .notifications-page {
        animation: fadeInUp .45s ease both;
    }

    .notifications-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .notifications-header h2 {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 900;
        color: var(--app-slate-900);
    }

    .notifications-header p {
        margin: 5px 0 0;
        color: var(--app-slate-500);
        font-size: .8rem;
    }

    .notifications-summary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        border-radius: 999px;
        color: var(--app-primary-dark);
        background: var(--app-primary-soft);
        font-size: .72rem;
        font-weight: 800;
    }

    .notifications-toolbar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .notification-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 13px;
        border: 1px solid var(--app-slate-200);
        border-radius: 10px;
        color: var(--app-slate-600);
        background: white;
        font-size: .73rem;
        font-weight: 800;
        transition: var(--app-transition);
    }

    .notification-action:hover {
        color: var(--app-primary-dark);
        border-color: rgba(239,68,68,.25);
        background: var(--app-primary-soft);
    }

    .notification-list {
        overflow: hidden;
        border: 1px solid var(--app-slate-100);
        border-radius: var(--app-radius-xl);
        background: white;
        box-shadow: var(--app-shadow);
    }

    .notification-item {
        position: relative;
        display: flex;
        gap: 14px;
        padding: 18px 20px;
        border-bottom: 1px solid var(--app-slate-100);
        transition: var(--app-transition);
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background: var(--app-slate-50);
    }

    .notification-item.unread {
        background:
            linear-gradient(
                90deg,
                rgba(239,68,68,.05),
                white 45%
            );
    }

    .notification-item.unread::before {
        content: '';
        position: absolute;
        top: 15px;
        bottom: 15px;
        left: 0;
        width: 3px;
        border-radius: 0 5px 5px 0;
        background: var(--app-primary);
    }

    .notification-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 1rem;
    }

    .notification-icon.success {
        color: #047857;
        background: #ecfdf5;
    }

    .notification-icon.info {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .notification-icon.warning {
        color: #b45309;
        background: #fffbeb;
    }

    .notification-icon.danger {
        color: #b91c1c;
        background: #fff1f2;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .notification-title {
        margin: 0;
        color: var(--app-slate-800);
        font-size: .82rem;
        font-weight: 900;
    }

    .notification-time {
        flex-shrink: 0;
        color: var(--app-slate-400);
        font-size: .66rem;
        font-weight: 600;
    }

    .notification-message {
        margin: 5px 0 0;
        color: var(--app-slate-500);
        font-size: .75rem;
        line-height: 1.55;
    }

    .notification-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 10px;
    }

    .notification-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border-radius: 999px;
        color: var(--app-slate-500);
        background: var(--app-slate-100);
        font-size: .62rem;
        font-weight: 700;
    }

    .notification-controls {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 11px;
        flex-wrap: wrap;
    }

    .notification-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 31px;
        padding: 6px 10px;
        border: 1px solid var(--app-slate-200);
        border-radius: 8px;
        color: var(--app-slate-600);
        background: white;
        font-size: .66rem;
        font-weight: 800;
        text-decoration: none;
        transition: var(--app-transition);
    }

    .notification-btn:hover {
        color: var(--app-primary-dark);
        background: var(--app-primary-soft);
        border-color: rgba(239,68,68,.2);
    }

    .notification-btn.danger:hover {
        color: #b91c1c;
        background: #fff1f2;
    }

    .notification-empty {
        padding: 70px 20px;
        text-align: center;
    }

    .notification-empty-icon {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        border-radius: 22px;
        color: var(--app-slate-400);
        background: var(--app-slate-100);
        font-size: 2rem;
    }

    .notification-empty h5 {
        color: var(--app-slate-700);
        font-size: .95rem;
        font-weight: 900;
    }

    .notification-empty p {
        margin-bottom: 0;
        color: var(--app-slate-400);
        font-size: .75rem;
    }

    .notifications-pagination {
        margin-top: 18px;
    }

    @media (max-width: 767.98px) {
        .notifications-header {
            flex-direction: column;
        }

        .notifications-toolbar {
            width: 100%;
        }

        .notification-action {
            flex: 1;
        }

        .notification-item {
            padding: 15px;
        }

        .notification-title-row {
            display: block;
        }

        .notification-time {
            display: block;
            margin-top: 4px;
        }
    }
</style>

<div class="notifications-page">

    <div class="notifications-header">

        <div>
            <h2>
                <i class="bi bi-bell-fill me-2 text-danger"></i>
                Mes notifications
            </h2>

            <p>
                Retrouvez les événements liés à vos alertes et interventions.
            </p>
        </div>

        <div class="d-flex flex-column align-items-md-end gap-2">

            <div class="notifications-summary">
                <i class="bi bi-envelope-fill"></i>
                {{ $unreadCount }} non lue{{ $unreadCount > 1 ? 's' : '' }}
            </div>

            <div class="notifications-toolbar">

                @if($unreadCount > 0)
                    <button
                        type="button"
                        class="notification-action"
                        onclick="markAllNotificationsAsRead()"
                    >
                        <i class="bi bi-check2-all"></i>
                        Tout marquer comme lu
                    </button>
                @endif

                <button
                    type="button"
                    class="notification-action"
                    onclick="clearReadNotifications()"
                >
                    <i class="bi bi-trash3"></i>
                    Nettoyer les lues
                </button>

            </div>

        </div>

    </div>


    <div class="notification-list">

        @forelse($notifications as $notification)

            @php
                $icon = match($notification->type) {
                    'success' => 'bi-check-circle-fill',
                    'warning' => 'bi-exclamation-triangle-fill',
                    'danger'  => 'bi-exclamation-octagon-fill',
                    default   => 'bi-info-circle-fill',
                };

                $typeClass = in_array(
                    $notification->type,
                    ['success', 'warning', 'danger', 'info']
                )
                    ? $notification->type
                    : 'info';
            @endphp


            <article
                class="
                    notification-item
                    {{ !$notification->is_read ? 'unread' : '' }}
                "
                id="notification-{{ $notification->id }}"
            >

                <div class="notification-icon {{ $typeClass }}">
                    <i class="bi {{ $icon }}"></i>
                </div>


                <div class="notification-content">

                    <div class="notification-title-row">

                        <h3 class="notification-title">
                            {{ $notification->titre }}
                        </h3>

                        <span class="notification-time">
                            {{ $notification->created_at?->diffForHumans() }}
                        </span>

                    </div>


                    <p class="notification-message">
                        {{ $notification->message }}
                    </p>


                    <div class="notification-meta">

                        @if($notification->alerte_id)
                            <span class="notification-pill">
                                <i class="bi bi-exclamation-triangle"></i>
                                Alerte #{{ $notification->alerte_id }}
                            </span>
                        @endif

                        @if($notification->intervention_id)
                            <span class="notification-pill">
                                <i class="bi bi-truck-front"></i>
                                Intervention #{{ $notification->intervention_id }}
                            </span>
                        @endif

                        @if(!$notification->is_read)
                            <span class="notification-pill">
                                <i class="bi bi-circle-fill text-danger"></i>
                                Non lue
                            </span>
                        @endif

                    </div>


                    <div class="notification-controls">

                        @if(!$notification->is_read)
                            <button
                                type="button"
                                class="notification-btn"
                                onclick="markNotificationAsRead({{ $notification->id }})"
                            >
                                <i class="bi bi-check-lg"></i>
                                Marquer comme lue
                            </button>
                        @endif


                        @if($notification->lien)
                            <a
                                href="{{ $notification->lien }}"
                                class="notification-btn"
                            >
                                <i class="bi bi-box-arrow-up-right"></i>
                                Ouvrir
                            </a>
                        @endif


                        <button
                            type="button"
                            class="notification-btn danger"
                            onclick="deleteNotification({{ $notification->id }})"
                        >
                            <i class="bi bi-trash3"></i>
                            Supprimer
                        </button>

                    </div>

                </div>

            </article>

        @empty

            <div class="notification-empty">

                <div class="notification-empty-icon">
                    <i class="bi bi-bell-slash-fill"></i>
                </div>

                <h5>Aucune notification</h5>

                <p>
                    Les mises à jour concernant vos urgences apparaîtront ici.
                </p>

            </div>

        @endforelse

    </div>


    @if($notifications->hasPages())
        <div class="notifications-pagination">
            {{ $notifications->links('pagination::bootstrap-5') }}
        </div>
    @endif

</div>

@endsection


@push('scripts')

<script>

const csrfToken =
    document
        .querySelector(
            'meta[name="csrf-token"]'
        )
        ?.content
        || '';


async function notificationRequest(
    url,
    method
) {

    const response =
        await fetch(
            url,
            {
                method,

                credentials:
                    'same-origin',

                headers: {
                    'Accept':
                        'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest',

                    'X-CSRF-TOKEN':
                        csrfToken
                }
            }
        );


    let data = {};

    try {
        data =
            await response.json();
    } catch (_) {}


    if (!response.ok) {

        throw new Error(
            data?.message
            || 'Une erreur est survenue.'
        );
    }


    return data;
}


async function markNotificationAsRead(id) {

    try {

        const data =
            await notificationRequest(
                `/notifications/${id}/read`,
                'PUT'
            );


        const element =
            document.getElementById(
                `notification-${id}`
            );


        if (element) {

            element.classList
                .remove('unread');

            const button =
                element.querySelector(
                    '[onclick^="markNotificationAsRead"]'
                );

            button?.remove();
        }


        NotificationSystem.success(
            data.message
            || 'Notification marquée comme lue.'
        );


        await NotificationSystem
            .initCounter();


        window.setTimeout(
            function () {
                window.location.reload();
            },
            450
        );

    } catch (error) {

        NotificationSystem.error(
            error.message
        );
    }
}


async function markAllNotificationsAsRead() {

    try {

        const data =
            await notificationRequest(
                @json(route('notifications.read-all')),
                'PUT'
            );


        NotificationSystem.success(
            data.message
            || 'Toutes les notifications ont été marquées comme lues.'
        );


        await NotificationSystem
            .initCounter();


        window.setTimeout(
            function () {
                window.location.reload();
            },
            450
        );

    } catch (error) {

        NotificationSystem.error(
            error.message
        );
    }
}


async function deleteNotification(id) {

    if (
        !confirm(
            'Supprimer cette notification ?'
        )
    ) {
        return;
    }


    try {

        const data =
            await notificationRequest(
                `/notifications/${id}`,
                'DELETE'
            );


        document
            .getElementById(
                `notification-${id}`
            )
            ?.remove();


        NotificationSystem.success(
            data.message
            || 'Notification supprimée.'
        );


        await NotificationSystem
            .initCounter();

    } catch (error) {

        NotificationSystem.error(
            error.message
        );
    }
}


async function clearReadNotifications() {

    if (
        !confirm(
            'Supprimer toutes les notifications déjà lues ?'
        )
    ) {
        return;
    }


    try {

        const data =
            await notificationRequest(
                @json(route('notifications.clear-read')),
                'DELETE'
            );


        NotificationSystem.success(
            data.message
            || 'Notifications lues supprimées.'
        );


        window.setTimeout(
            function () {
                window.location.reload();
            },
            450
        );

    } catch (error) {

        NotificationSystem.error(
            error.message
        );
    }
}

</script>

@endpush
