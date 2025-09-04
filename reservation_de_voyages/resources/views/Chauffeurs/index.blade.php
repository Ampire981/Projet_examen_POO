@extends('layouts.app')
@section('content')
<h1>Chauffeurs</h1>
<a href="{{ route('chauffeurs.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<table class="table table-bordered">
    <tr><th>ID</th><th>Nom</th><th>Contact</th><th>Véhicule</th><th>Actions</th></tr>
    @foreach($chauffeurs as $chauffeur)
    <tr>
        <td>{{ $chauffeur->id }}</td>
        <td>{{ $chauffeur->nom }}</td>
        <td>{{ $chauffeur->contact }}</td>
        <td>{{ $chauffeur->vehicule?->marque }} {{ $chauffeur->vehicule?->modele }}</td>
        <td>
            <a href="{{ route('chauffeurs.edit', $chauffeur) }}" class="btn btn-warning btn-sm">Modifier</a>
            <form action="{{ route('chauffeurs.destroy', $chauffeur) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
