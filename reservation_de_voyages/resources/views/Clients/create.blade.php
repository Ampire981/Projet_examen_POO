@extends('layouts.app')
@section('content')
<h1>Ajouter un client</h1>
<form method="POST" action="{{ route('clients.store') }}">
    @csrf
    <div class="mb-2"><label>Nom</label><input type="text" name="nom" class="form-control"></div>
    <div class="mb-2"><label>Prénom</label><input type="text" name="prenom" class="form-control"></div>
    <div class="mb-2"><label>Contact</label><input type="text" name="contact" class="form-control"></div>
    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection
