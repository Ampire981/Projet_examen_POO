@extends('layouts.app')
@section('content')
<h1>Modifier un chauffeur</h1>
<form method="POST" action="{{ route('chauffeurs.update', $chauffeur) }}">
    @csrf @method('PUT')
    <div class="mb-2"><label>Nom</label><input type="text" name="nom" value="{{ $chauffeur->nom }}" class="form-control"></div>
    <div class="mb-2"><label>Contact</label><input type="text" name="contact" value="{{ $chauffeur->contact }}" class="form-control"></div>
    <div class="mb-2"><label>Véhicule</label>
        <select name="vehicule_id" class="form-control">
            <option value="">-- Aucun --</option>
            @foreach($vehicules as $vehicule)
                <option value="{{ $vehicule->id }}" {{ $chauffeur->vehicule_id == $vehicule->id ? 'selected' : '' }}>
                    {{ $vehicule->marque }} {{ $vehicule->modele }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
