<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTE DES NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $user = $request->user();

        $notifications = Notification::query()
            ->where(
                'user_id',
                $user->id
            )
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $unreadCount = Notification::query()
            ->where(
                'user_id',
                $user->id
            )
            ->nonLues()
            ->count();

        return view(
            'notifications.index',
            compact(
                'notifications',
                'unreadCount'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MARQUER UNE NOTIFICATION COMME LUE
    |--------------------------------------------------------------------------
    */

    public function markAsRead(
        Request $request,
        int $id
    ): JsonResponse|RedirectResponse {
        $notification = Notification::query()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->findOrFail($id);

        $notification->marquerCommeLue();

        if (
            $request->expectsJson()
            || $request->ajax()
        ) {
            return response()->json([
                'success' => true,

                'message' =>
                    'Notification marquée comme lue.',

                'data' => [
                    'id' =>
                        $notification->id,

                    'is_read' =>
                        true,

                    'read_at' =>
                        $notification
                            ->read_at
                            ?->toISOString(),
                ],
            ]);
        }

        return back()->with(
            'success',
            'Notification marquée comme lue.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | MARQUER TOUTES COMME LUES
    |--------------------------------------------------------------------------
    */

    public function markAllAsRead(
        Request $request
    ): JsonResponse|RedirectResponse {
        $now = now();

        $updated = Notification::query()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->nonLues()
            ->update([
                'is_read' =>
                    true,

                'read_at' =>
                    $now,
            ]);

        if (
            $request->expectsJson()
            || $request->ajax()
        ) {
            return response()->json([
                'success' =>
                    true,

                'message' =>
                    $updated > 0
                        ? 'Toutes les notifications ont été marquées comme lues.'
                        : 'Aucune notification non lue.',

                'updated' =>
                    $updated,

                'count' =>
                    0,
            ]);
        }

        return back()->with(
            'success',
            $updated > 0
                ? 'Toutes les notifications ont été marquées comme lues.'
                : 'Aucune notification non lue.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | COMPTEUR NON LUES
    |--------------------------------------------------------------------------
    */

    public function unreadCount(
        Request $request
    ): JsonResponse {
        $count = Notification::query()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->nonLues()
            ->count();

        return response()->json([
            'success' =>
                true,

            'count' =>
                $count,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UNE NOTIFICATION
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        int $id
    ): JsonResponse|RedirectResponse {
        $notification = Notification::query()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->findOrFail($id);

        $notification->delete();

        $unreadCount = Notification::query()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->nonLues()
            ->count();

        if (
            $request->expectsJson()
            || $request->ajax()
        ) {
            return response()->json([
                'success' =>
                    true,

                'message' =>
                    'Notification supprimée.',

                'count' =>
                    $unreadCount,
            ]);
        }

        return back()->with(
            'success',
            'Notification supprimée.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER LES NOTIFICATIONS LUES
    |--------------------------------------------------------------------------
    */

    public function clearRead(
        Request $request
    ): JsonResponse|RedirectResponse {
        $deleted = Notification::query()
            ->where(
                'user_id',
                $request->user()->id
            )
            ->lues()
            ->delete();

        if (
            $request->expectsJson()
            || $request->ajax()
        ) {
            return response()->json([
                'success' =>
                    true,

                'message' =>
                    $deleted > 0
                        ? 'Notifications lues supprimées.'
                        : 'Aucune notification lue à supprimer.',

                'deleted' =>
                    $deleted,
            ]);
        }

        return back()->with(
            'success',
            $deleted > 0
                ? 'Notifications lues supprimées.'
                : 'Aucune notification lue à supprimer.'
        );
    }
}
