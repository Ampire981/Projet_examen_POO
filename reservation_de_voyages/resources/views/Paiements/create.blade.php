@extends('layouts.app')
@section('content')
<h1>Ajouter un paiement</h1>
<form method="POST" action="{{ route('paiements.store') }}">
    @csrf
    <div class="mb-2"><label>Réservation</label>
        <select name="reservation_id" class="form-control">
            @foreach($reservations as $reservation)
                <option value="{{ $reservation->id }}">#{{ $reservation->id }} ({{ $reservation->client->nom }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2"><label>Montant</label><input type="number" step="0.01" name="montant" class="form-control"></div>
    <div class="mb-2"><label>Statut</label>
        <select name="statut" class="form-control">
            <option value="en_attente">En attente</option>
            <option value="valide">Validé</option>
            <option value="annule">Annulé</option>
        </select>
    </div>
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
