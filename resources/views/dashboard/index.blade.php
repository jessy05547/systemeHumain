<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/employe.css') }}">
    <title>@yield('title', 'Dashboard - Système Humain')</title>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-content">
                <div class="header-left">
                    <h1 class="dashboard-logo">SIGRH</h1>
                </div>
                <div class="header-right">
                    <nav class="header-nav">
                        <a href="{{ route('dashboard') }}" class="nav-link">Accueil</a>
                        <a href="{{ route('employe.liste') }}" class="nav-link">Employés</a>
                        <a href="#" class="nav-link">Présence</a>
                        <a href="#" class="nav-link">Congés</a>
                    </nav>
                    <div class="header-user">
                        <span class="user-name">{{ session('utilisateur_nom', 'Utilisateur') }}</span>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="logout-btn">Déconnexion</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="dashboard-main">
            @if(session('success'))
                <div class="success-message">
                    <p>✓ {{ session('success') }}</p>
                </div>
            @endif

            @yield('content')

            <!-- Default Welcome Content -->
            @if(Route::current()->getName() === 'dashboard')
                <div class="welcome-box">
                    <h2>Bienvenue dans le Système Humain</h2>
                    <p>Vous êtes connecté en tant que <strong>{{ session('utilisateur_nom') }}</strong></p>
                    <p>Email : <strong>{{ session('utilisateur_email') }}</strong></p>
                </div>
            @endif
        </main>

        <!-- Footer -->
        <footer class="dashboard-footer">
            <p>&copy; 2026 Système d'Intégrité de la Gestion de Ressource Humain. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>