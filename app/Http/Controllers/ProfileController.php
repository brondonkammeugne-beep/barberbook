<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
// NE PAS OUBLIER CES DEUX IMPORTS :
use Illuminate\Support\Facades\Storage; 
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // 1. Validation de l'avatar (Image, types autorisés, max 2Mo)
        $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // 2. Gestion du téléchargement de l'image
        if ($request->hasFile('avatar')) {
            // Supprimer l'ancienne photo si elle existe pour gagner de la place
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Stocker la nouvelle photo dans le dossier 'avatars' (disque public)
            $path = $request->file('avatar')->store('avatars', 'public');
            
            // Enregistrer le chemin dans la base de données
            $user->avatar = $path;
        }

        // 3. Mise à jour des autres informations (Nom, Email)
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Optionnel : Supprimer la photo si le compte est supprimé
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}