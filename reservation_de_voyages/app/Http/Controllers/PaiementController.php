<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Reservation;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('reservation')->get();
        return view('paiements.index', compact('paiements'));
    }

    public function create()
    {
        $reservations = Reservation::all();
        return view('paiements.create', compact('reservations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,valide,annule',
        ]);

        Paiement::create($request->all());
        return redirect()->route('paiements.index')->with('success', 'Paiement ajouté avec succès');
    }

    public function edit(Paiement $paiement)
    {
        $reservations = Reservation::all();
        return view('paiements.edit', compact('paiement', 'reservations'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric|min:0',
            'statut' => 'required|in:en_attente,valide,annule',
        ]);

        $paiement->update($request->all());
        return redirect()->route('paiements.index')->with('success', 'Paiement mis à jour');
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé');
    }
}
