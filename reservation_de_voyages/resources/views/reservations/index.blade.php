@extends('layouts.app')
@section('content')
<h1>Réservations</h1>
<a href="{{ route('reservations.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<table class="table table-bordered">
    <tr><th>ID</th><th>Client</th><th>Itinéraire</th><th>Véhicule</th><th>Date</th><th>Places</th><th>Actions</th></tr>
    @foreach($reservations as $reservation)
    <tr>
        <td>{{ $reservation->id }}</td>
        <td>{{ $reservation->client->nom }} {{ $reservation->client->prenom }}</td>
        <td>{{ $reservation->itineraire->depart }} - {{ $reservation->itineraire->arrivee }}</td>
        <td>{{ $reservation->vehicule?->marque }}</td>
        <td>{{ $reservation->date }}</td>
        <td>{{ $reservation->nb_places }}</td>
        <td>
            <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning btn-sm">Modifier</a>
            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
