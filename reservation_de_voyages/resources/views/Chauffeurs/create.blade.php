@extends('layouts.app')
@section('content')
<h1>Ajouter un chauffeur</h1>
<form method="POST" action="{{ route('chauffeurs.store') }}">
    @csrf
    <div class="mb-2"><label>Nom</label><input type="text" name="nom" class="form-control"></div>
    <div class="mb-2"><label>Contact</label><input type="text" name="contact" class="form-control"></div>
    <div class="mb-2"><label>Véhicule</label>
        <select name="vehicule_id" class="form-control">
            <option value="">-- Aucun --</option>
            @foreach($vehicules as $vehicule)
                <option value="{{ $vehicule->id }}">{{ $vehicule->marque }} {{ $vehicule->modele }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
