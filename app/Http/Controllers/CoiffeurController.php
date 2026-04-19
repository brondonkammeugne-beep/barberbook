<?php

namespace App\Http\Controllers;

use App\Models\Coiffeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoiffeurController extends Controller
{
    /**
     * Affiche la liste des experts (Admin)
     */
    public function index()
    {
        $coiffeurs = Coiffeur::orderBy('name', 'asc')->get();
        return view('admin.coiffeurs.index', compact('coiffeurs'));
    }

    /**
     * Formulaire d'ajout
     */
    public function create()
    {
        return view('admin.coiffeurs.create');
    }

    /**
     * Enregistre un nouvel expert
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            $data['photo_url'] = $request->file('photo')->store('coiffeurs', 'public');
        }

        Coiffeur::create($data);

        return redirect()->route('admin.coiffeurs.index')->with('success', 'Nouveau talent ajouté avec succès !');
    }

    /**
     * Formulaire de modification
     */
    public function edit(Coiffeur $coiffeur)
    {
        return view('admin.coiffeurs.edit', compact('coiffeur'));
    }

    /**
     * Met à jour les informations de l'expert
     */
    public function update(Request $request, Coiffeur $coiffeur)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            // Suppression de l'ancienne photo si elle existe
            if ($coiffeur->photo_url) {
                Storage::disk('public')->delete($coiffeur->photo_url);
            }
            $data['photo_url'] = $request->file('photo')->store('coiffeurs', 'public');
        }

        $coiffeur->update($data);

        return redirect()->route('admin.coiffeurs.index')->with('success', 'Expert mis à jour avec succès !');
    }

    /**
     * Supprime un expert
     */
    public function destroy(Coiffeur $coiffeur)
    {
        // On supprime la photo du stockage avant de supprimer le record
        if ($coiffeur->photo_url) {
            Storage::disk('public')->delete($coiffeur->photo_url);
        }

        $coiffeur->delete();

        return redirect()->route('admin.coiffeurs.index')->with('success', 'L\'expert a été retiré de l\'équipe.');
    }
}