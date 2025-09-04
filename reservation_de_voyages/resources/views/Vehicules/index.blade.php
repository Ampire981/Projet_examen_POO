@extends('layouts.app')
@section('content')
<h1>Véhicules</h1>
<a href="{{ route('vehicules.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<table class="table table-bordered">
    <tr><th>ID</th><th>Marque</th><th>Modèle</th><th>Capacité</th><th>Disponibilité</th><th>Actions</th></tr>
    @foreach($vehicules as $vehicule)
    <tr>
        <td>{{ $vehicule->id }}</td>
        <td>{{ $vehicule->marque }}</td>
        <td>{{ $vehicule->modele }}</td>
        <td>{{ $vehicule->capacite }}</td>
        <td>{{ $vehicule->disponibilite ? 'Oui' : 'Non' }}</td>
        <td>
            <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn btn-warning btn-sm">Modifier</a>
            <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
