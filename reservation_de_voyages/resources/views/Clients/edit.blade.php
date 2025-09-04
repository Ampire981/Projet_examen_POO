@extends('layouts.app')
@section('content')
<h1>Modifier un client</h1>
<form method="POST" action="{{ route('clients.update', $client) }}">
    @csrf @method('PUT')
    <div class="mb-2"><label>Nom</label><input type="text" name="nom" value="{{ $client->nom }}" class="form-control"></div>
    <div class="mb-2"><label>Prénom</label><input type="text" name="prenom" value="{{ $client->prenom }}" class="form-control"></div>
    <div class="mb-2"><label>Contact</label><input type="text" name="contact" value="{{ $client->contact }}" class="form-control"></div>
    <button class="btn btn-success">Mettre à jour</button>
</form>
@endsection
