<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Client;
use App\Models\Itineraire;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
     public function index()
    {
        $reservations = Reservation::with(['client', 'itineraire', 'vehicule'])->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $clients = Client::all();
        $itineraires = Itineraire::all();
        $vehicules = Vehicule::all();
        return view('reservations.create', compact('clients', 'itineraires', 'vehicules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'itineraire_id' => 'required|exists:itineraires,id',
            'vehicule_id' => 'nullable|exists:vehicules,id',
            'date' => 'required|date',
            'nb_places' => 'required|integer|min:1',
        ]);

        Reservation::create($request->all());
        return redirect()->route('reservations.index')->with('success', 'Réservation ajoutée avec succès');
    }

    public function edit(Reservation $reservation)
    {
        $clients = Client::all();
        $itineraires = Itineraire::all();
        $vehicules = Vehicule::all();
        return view('reservations.edit', compact('reservation', 'clients', 'itineraires', 'vehicules'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'itineraire_id' => 'required|exists:itineraires,id',
            'vehicule_id' => 'nullable|exists:vehicules,id',
            'date' => 'required|date',
            'nb_places' => 'required|integer|min:1',
        ]);

        $reservation->update($request->all());
        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée');
    }
}
