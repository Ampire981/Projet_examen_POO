@extends('layouts.app')
@section('content')
<h1>Modifier une réservation</h1>
<form method="POST" action="{{ route('reservations.update', $reservation) }}">
    @csrf @method('PUT')
    <div class="mb-2"><label>Client</label>
        <select name="client_id" class="form-control">
            @foreach($clients as $client)
                <option value="{{ $client->id }}" {{ $reservation->client_id == $client->id ? 'selected' : '' }}>
                    {{ $client->nom }} {{ $client->prenom }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-2"><label>Itinéraire</label>
        <select name="itineraire_id" class="form-control">
            @foreach($itineraires as $itineraire)
                <option value="{{ $itineraire->id }}" {{ $reservation->itineraire_id == $itineraire->id ? 'selected' : '' }}>
                    {{ $itineraire->depart }} - {{ $itineraire->arrivee }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-2"><label>Véhicule</label>
        <select name="vehicule_id" class="form-control">
            <option value="">-- Aucun --</option>
            @foreach($vehicules as $vehicule)
                <option value="{{ $vehicule->id }}" {{ $reservation->vehicule_id == $vehicule->id ? 'selected' : '' }}>
                    {{ $vehicule->marque }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-2"><label>Date</label><input type="date" name="date" value="{{ $reservation->date }}" class="form-control"></div>
    <div class="mb-2"><label>Places</label><input type="number" name="nb_places" value="{{ $reservation->nb_places }}" class="form-control"></div>
    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
