<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Affiche la liste des clients.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        // On exclut l'admin de la liste (is_admin = 0), ou on garde tout le monde, selon le besoin
        // Pour l'instant, disons qu'on affiche tout sauf soi-même
        $users = User::where('id', '!=', auth()->id())
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->withCount('appointments')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Supprime un utilisateur.
     */
    public function destroy(User $user)
    {
        // Empêcher l'admin de se supprimer lui-même
        if ($user->id === auth()->id()) {
            return redirect()->back()->withErrors('Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
    }
}
