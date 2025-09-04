<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Réservations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Accueil</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ route('clients.index') }}" class="nav-link">Clients</a></li>
                <li class="nav-item"><a href="{{ route('vehicules.index') }}" class="nav-link">Véhicules</a></li>
                <li class="nav-item"><a href="{{ route('chauffeurs.index') }}" class="nav-link">Chauffeurs</a></li>
                <li class="nav-item"><a href="{{ route('itineraires.index') }}" class="nav-link">Itinéraires</a></li>
                <li class="nav-item"><a href="{{ route('reservations.index') }}" class="nav-link">Réservations</a></li>
                <li class="nav-item"><a href="{{ route('paiements.index') }}" class="nav-link">Paiements</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
