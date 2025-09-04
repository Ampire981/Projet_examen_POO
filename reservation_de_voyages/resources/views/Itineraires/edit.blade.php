@extends('layouts.app')
@section('content')
<h1>Modifier un itinéraire</h1>
<form method="POST" action="{{ route('itineraires.update', $itineraire) }}">
    @csrf @method('PUT')
    <div class="mb-2"><label>Départ</label><input type="text" name="depart" value="{{ $itineraire->depart }}" class="form-control"></div>
    <div class="mb-2"><label>Arrivée</label><input type="text" name="arrivee" value="{{ $itineraire->arrivee }}" class="form-control"></div>
    <div class="mb-2"><label>Distance</label><input type="number" name="distance" value="{{ $itineraire->distance }}" class="form-control"></div>
    <div class="mb-2"><label>Durée</label><input type="time" name="duree" value="{{ $itineraire->duree }}" class="form-control"></div>
    <div class="mb-2"><label>Prix</label><input type="number" step="0.01" name="prix" value="{{ $itineraire->prix }}" class="form-control"></div>
    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
