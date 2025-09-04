@extends('layouts.app')
@section('content')
<h1>Itinéraires</h1>
<a href="{{ route('itineraires.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<table class="table table-bordered">
    <tr><th>ID</th><th>Départ</th><th>Arrivée</th><th>Distance</th><th>Durée</th><th>Prix</th><th>Actions</th></tr>
    @foreach($itineraires as $itineraire)
    <tr>
        <td>{{ $itineraire->id }}</td>
        <td>{{ $itineraire->depart }}</td>
        <td>{{ $itineraire->arrivee }}</td>
        <td>{{ $itineraire->distance }} km</td>
        <td>{{ $itineraire->duree }}</td>
        <td>{{ $itineraire->prix }} Ar</td>
        <td>
            <a href="{{ route('itineraires.edit', $itineraire) }}" class="btn btn-warning btn-sm">Modifier</a>
            <form action="{{ route('itineraires.destroy', $itineraire) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
