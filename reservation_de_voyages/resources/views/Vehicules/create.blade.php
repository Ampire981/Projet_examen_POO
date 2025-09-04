@extends('layouts.app')
@section('content')
<h1>Ajouter un véhicule</h1>
<form method="POST" action="{{ route('vehicules.store') }}">
    @csrf
    <div class="mb-2"><label>Marque</label><input type="text" name="marque" class="form-control"></div>
    <div class="mb-2"><label>Modèle</label><input type="text" name="modele" class="form-control"></div>
    <div class="mb-2"><label>Capacité</label><input type="number" name="capacite" class="form-control"></div>
    <div class="mb-2"><label>Disponibilité</label>
        <select name="disponibilite" class="form-control">
            <option value="1">Disponible</option>
            <option value="0">Non disponible</option>
        </select>
    </div>
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
