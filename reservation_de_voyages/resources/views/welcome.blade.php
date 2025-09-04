<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application de Réservations de Voyages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Styles généraux */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            color: #333;
            padding-top: 80px;
        }
        
        /* Barre de navigation */
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: #fff !important;
            padding: 0.8rem 1rem;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: #3498db !important;
            font-size: 1.5rem;
        }
        
        .nav-link {
            font-weight: 500;
            color: #555 !important;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem !important;
            border-radius: 4px;
        }
        
        .nav-link:hover {
            color: #3498db !important;
            background-color: #f8f9fa;
        }
        
        /* Section principale */
        .hero-section {
            padding: 3rem 0;
            margin-top: 2rem;
        }
        
        .hero-content {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 120px;
            height: 120px;
            background: #3498db;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }
        
        .hero-content::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 160px;
            height: 160px;
            background: #2ecc71;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }
        
        .welcome-title {
            font-size: 2.8rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 1.2rem;
            position: relative;
            z-index: 1;
        }
        
        .lead-text {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 2.2rem;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        .hero-image {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: transform 0.5s ease;
            margin-top: 1.5rem;
        }
        
        .hero-image:hover {
            transform: scale(1.02);
        }
        
        /* Boutons */
        .btn-custom {
            padding: 0.85rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            margin: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .btn-primary:hover, .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        /* Section de fonctionnalités */
        .features-section {
            padding: 4rem 0;
        }
        
        .feature-box {
            text-align: center;
            padding: 2rem 1.5rem;
            border-radius: 12px;
            background: white;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            margin-bottom: 1.5rem;
            height: 100%;
        }
        
        .feature-box:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1.2rem;
            color: #3498db;
        }
        
        .feature-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: #2c3e50;
        }
        
        /* Footer */
        .footer {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 2.5rem 0;
            margin-top: 3rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .welcome-title {
                font-size: 2.2rem;
            }
            
            .btn-custom {
                display: block;
                width: 100%;
                margin: 0.5rem 0;
            }
            
            .hero-content {
                padding: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-car me-2"></i>VoyageApp
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
        </div>
    </nav>

    <!-- Section principale -->
    <div class="container">
        <div class="hero-section">
            <div class="hero-content">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="welcome-title">Bienvenue <span class="text-primary">🚗</span></h1>
                        <p class="lead-text">Application de gestion de réservations de voyages. Réservez votre voiture en quelques clics et voyagez en toute sérénité.</p>
                        
                        <div class="mt-4">
                            <a href="{{ route('clients.index') }}" class="btn btn-primary btn-custom">
                                <i class="fas fa-users me-2"></i>Voir les Clients
                            </a>
                            <a href="{{ route('reservations.index') }}" class="btn btn-success btn-custom">
                                <i class="fas fa-ticket-alt me-2"></i>Voir les Réservations
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" 
                             alt="Réservation de voiture" class="hero-image">
                    </div>
                </div>
            </div>
        </div>

        <!-- Section fonctionnalités -->
        <div class="features-section">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Nos services</h2>
                <p class="text-muted">Découvrez pourquoi nous sommes le meilleur choix pour vos réservations</p>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="feature-title">Réservation rapide</h4>
                        <p>Réservez votre véhicule en moins de 2 minutes grâce à notre interface intuitive.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="feature-title">Paiement sécurisé</h4>
                        <p>Transactions 100% sécurisées avec chiffrement de bout en bout.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="feature-title">Support 24/7</h4>
                        <p>Notre équipe est disponible à tout moment pour vous accompagner.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h5>VoyageApp</h5>
                    <p>La solution tout-en-un pour la gestion de vos réservations de voyages.</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <p>&copy; 2025 VoyageApp. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>