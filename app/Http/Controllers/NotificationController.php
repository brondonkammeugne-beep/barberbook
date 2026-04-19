<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    /**
     * Affiche les notifications de l'utilisateur connecté
     */
    public function index()
    {
        // Secours : Si la table notifications n'existe pas, on tente de la créer
        if (!Schema::hasTable('notifications')) {
            try {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            } catch (\Exception $e) {
                // Si l'artisan échoue, on peut tenter une création manuelle ou rapporter l'erreur
            }
        }

        $user = Auth::user();
        
        // Récupérer toutes les notifications (lues et non lues)
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Marque une notification comme lue
     */
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Marque toutes les notifications comme lues
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()
            ->where('read_at', null)
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    /**
     * Compte le nombre de notifications non lues
     */
    public function getUnreadCount()
    {
        $count = Auth::user()->notifications()
            ->where('read_at', null)
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Crée une notification personnalisée (admin only)
     */
    public function createCustom(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'type' => 'required|in:info,warning,success',
            'send_to_all' => 'boolean'
        ]);

        if (!Auth::user()->is_admin) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $users = $request->send_to_all 
            ? User::where('is_admin', false)->get()
            : User::where('is_admin', false)->where('id', '!=', Auth::id())->get();

        foreach ($users as $user) {
            $user->notify(new \App\Notifications\CustomNotification([
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
            ]));
        }

        return response()->json(['success' => true, 'sent_to' => $users->count()]);
    }

    /**
     * Supprime une notification
     */
    public function destroy($id)
    {
        $notification = Auth::user()->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Récupére les notifications récentes pour le dashboard
     */
    public function getRecentNotifications()
    {
        $notifications = Auth::user()->notifications()
            ->with('notifiable')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Notification',
                    'message' => $notification->data['message'] ?? '',
                    'type' => $notification->data['type'] ?? 'info',
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at->diffForHumans(),
                ];
            });

        return response()->json($notifications);
    }
}
