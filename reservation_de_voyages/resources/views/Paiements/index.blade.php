@extends('layouts.app')
@section('content')
<h1>Paiements</h1>
<a href="{{ route('paiements.create') }}" class="btn btn-primary mb-3">+ Ajouter</a>
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
<table class="table table-bordered">
    <tr><th>ID</th><th>Réservation</th><th>Montant</th><th>Statut</th><th>Actions</th></tr>
    @foreach($paiements as $paiement)
    <tr>
        <td>{{ $paiement->id }}</td>
        <td>#{{ $paiement->reservation_id }}</td>
        <td>{{ $paiement->montant }} Ar</td>
        <td>{{ ucfirst($paiement->statut) }}</td>
        <td>
            <a href="{{ route('paiements.edit', $paiement) }}" class="btn btn-warning btn-sm">Modifier</a>
            <form action="{{ route('paiements.destroy', $paiement) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
