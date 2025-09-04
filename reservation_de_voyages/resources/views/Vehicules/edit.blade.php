@extends('layouts.app')
@section('content')
<h1>Modifier un véhicule</h1>
<form method="POST" action="{{ route('vehicules.update', $vehicule) }}">
    @csrf @method('PUT')
    <div class="mb-2"><label>Marque</label><input type="text" name="marque" value="{{ $vehicule->marque }}" class="form-control"></div>
    <div class="mb-2"><label>Modèle</label><input type="text" name="modele" value="{{ $vehicule->modele }}" class="form-control"></div>
    <div class="mb-2"><label>Capacité</label><input type="number" name="capacite" value="{{ $vehicule->capacite }}" class="form-control"></div>
    <div class="mb-2"><label>Disponibilité</label>
        <select name="disponibilite" class="form-control">
            <option value="1" {{ $vehicule->disponibilite ? 'selected' : '' }}>Disponible</option>
            <option value="0" {{ !$vehicule->disponibilite ? 'selected' : '' }}>Non disponible</option>
        </select>
    </div>
    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
