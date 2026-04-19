<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    // Affiche la liste des services
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    // Affiche le formulaire de création
    public function create()
    {
        return view('services.create');
    }

    // Enregistre le nouveau service avec gestion d'image
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration_minutes' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // 2Mo max
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Stocke dans storage/app/public/services
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        Service::create($data);

        return redirect()->route('services.index')->with('success', 'Service ajouté avec succès !');
    }

    // Affiche le formulaire de modification
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    // Met à jour le service et remplace l'image si nécessaire
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'duration_minutes' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // On supprime l'ancienne image du disque si elle existe
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            // On enregistre la nouvelle
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect()->route('services.index')->with('success', 'Service mis à jour avec succès !');
    }

    // Supprime un service et son image associée
    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé avec succès.');
    }
}