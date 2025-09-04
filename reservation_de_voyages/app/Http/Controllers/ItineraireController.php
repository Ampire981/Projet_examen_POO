<?php

namespace App\Http\Controllers;

use App\Models\Itineraire;
use Illuminate\Http\Request;

class ItineraireController extends Controller
{
     public function index()
    {
        $itineraires = Itineraire::all();
        return view('itineraires.index', compact('itineraires'));
    }

    public function create()
    {
        return view('itineraires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'depart' => 'required|string|max:255',
            'arrivee' => 'required|string|max:255',
            'distance' => 'required|integer|min:1',
            'duree' => 'required',
            'prix' => 'required|numeric|min:0',
        ]);

        Itineraire::create($request->all());
        return redirect()->route('itineraires.index')->with('success', 'Itinéraire ajouté avec succès');
    }

    public function edit(Itineraire $itineraire)
    {
        return view('itineraires.edit', compact('itineraire'));
    }

    public function update(Request $request, Itineraire $itineraire)
    {
        $request->validate([
            'depart' => 'required|string|max:255',
            'arrivee' => 'required|string|max:255',
            'distance' => 'required|integer|min:1',
            'duree' => 'required',
            'prix' => 'required|numeric|min:0',
        ]);

        $itineraire->update($request->all());
        return redirect()->route('itineraires.index')->with('success', 'Itinéraire mis à jour');
    }

    public function destroy(Itineraire $itineraire)
    {
        $itineraire->delete();
        return redirect()->route('itineraires.index')->with('success', 'Itinéraire supprimé');
    }
}
