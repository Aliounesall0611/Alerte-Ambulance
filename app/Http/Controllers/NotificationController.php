<?php
// app/Http/Controllers/Web/NotificationController.php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Afficher toutes les notifications
     */
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Compter les non lues
        $unreadCount = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return view('partials.notification', compact('notifications', 'unreadCount'));
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())
            ->findOrFail($id);

        $notification->marquerCommeLue();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue'
            ]);
        }

        return back()->with('success', 'Notification marquée comme lue');
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Toutes les notifications ont été marquées comme lues'
            ]);
        }

        return back()->with('success', 'Toutes les notifications ont été marquées comme lues');
    }

    /**
     * Obtenir le nombre de notifications non lues (API)
     */
    public function unreadCount()
    {
        $count = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Supprimer une notification
     */
    public function destroy($id)
    {
        $notification = Notification::where('user_id', auth()->id())
            ->findOrFail($id);

        $notification->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification supprimée'
            ]);
        }

        return back()->with('success', 'Notification supprimée');
    }

    /**
     * Supprimer toutes les notifications lues
     */
    public function clearRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', true)
            ->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notifications lues supprimées'
            ]);
        }

        return back()->with('success', 'Notifications lues supprimées');
    }

    /**
     * Créer une notification (pour les administrateurs)
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'titre' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,warning,danger,success',
            'lien' => 'nullable|string|max:255'
        ]);

        $notification = Notification::create([
            'user_id' => $request->user_id,
            'alerte_id' => $request->alerte_id,
            'titre' => $request->titre,
            'message' => $request->message,
            'type' => $request->type,
            'lien' => $request->lien,
            'is_read' => false
        ]);

        return redirect()->route('notifications.index')
            ->with('success', 'Notification envoyée');
    }
}