@extends('layouts.app')
@section('content')
<h1>Clients</h1>
<a href="{{ route('clients.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<table class="table table-bordered">
    <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Contact</th><th>Actions</th></tr>
    @foreach($clients as $client)
    <tr>
        <td>{{ $client->id }}</td>
        <td>{{ $client->nom }}</td>
        <td>{{ $client->prenom }}</td>
        <td>{{ $client->contact }}</td>
        <td>
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning btn-sm">Modifier</a>
            <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
