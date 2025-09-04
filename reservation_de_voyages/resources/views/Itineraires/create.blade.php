@extends('layouts.app')
@section('content')
<h1>Ajouter un itinéraire</h1>
<form method="POST" action="{{ route('itineraires.store') }}">
    @csrf
    <div class="mb-2"><label>Départ</label><input type="text" name="depart" class="form-control"></div>
    <div class="mb-2"><label>Arrivée</label><input type="text" name="arrivee" class="form-control"></div>
    <div class="mb-2"><label>Distance (km)</label><input type="number" name="distance" class="form-control"></div>
    <div class="mb-2"><label>Durée</label><input type="time" name="duree" class="form-control"></div>
    <div class="mb-2"><label>Prix</label><input type="number" step="0.01" name="prix" class="form-control"></div>
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
