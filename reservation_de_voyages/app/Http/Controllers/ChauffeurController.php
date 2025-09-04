<?php

namespace App\Http\Controllers;

use App\Models\Chauffeur;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class ChauffeurController extends Controller
{
    public function index()
    {
        $chauffeurs = Chauffeur::with('vehicule')->get();
        return view('chauffeurs.index', compact('chauffeurs'));
    }

    public function create()
    {
        $vehicules = Vehicule::all();
        return view('chauffeurs.create', compact('vehicules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'vehicule_id' => 'nullable|exists:vehicules,id',
        ]);

        Chauffeur::create($request->all());
        return redirect()->route('chauffeurs.index')->with('success', 'Chauffeur ajouté avec succès');
    }

    public function edit(Chauffeur $chauffeur)
    {
        $vehicules = Vehicule::all();
        return view('chauffeurs.edit', compact('chauffeur', 'vehicules'));
    }

    public function update(Request $request, Chauffeur $chauffeur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'vehicule_id' => 'nullable|exists:vehicules,id',
        ]);

        $chauffeur->update($request->all());
        return redirect()->route('chauffeurs.index')->with('success', 'Chauffeur mis à jour');
    }

    public function destroy(Chauffeur $chauffeur)
    {
        $chauffeur->delete();
        return redirect()->route('chauffeurs.index')->with('success', 'Chauffeur supprimé');
    }
}
