@extends('layouts.app')
@section('content')
<h1>Modifier un paiement</h1>
<form method="POST" action="{{ route('paiements.update', $paiement) }}">
    @csrf @method('PUT')
    <div class="mb-2"><label>Réservation</label>
        <select name="reservation_id" class="form-control">
            @foreach($reservations as $reservation)
                <option value="{{ $reservation->id }}" {{ $paiement->reservation_id == $reservation->id ? 'selected' : '' }}>
                    #{{ $reservation->id }} ({{ $reservation->client->nom }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-2"><label>Montant</label><input type="number" step="0.01" name="montant" value="{{ $paiement->montant }}" class="form-control"></div>
    <div class="mb-2"><label>Statut</label>
        <select name="statut" class="form-control">
            <option value="en_attente" {{ $paiement->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
            <option value="valide" {{ $paiement->statut == 'valide' ? 'selected' : '' }}>Validé</option>
            <option value="annule" {{ $paiement->statut == 'annule' ? 'selected' : '' }}>Annulé</option>
        </select>
    </div>
    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
