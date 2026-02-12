<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard - Système de Gestion de Ressources Humaines">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-model.css') }}">
    <link rel="stylesheet" href="{{ asset('css/employe.css') }}">
    <title>@yield('title', 'Dashboard - Système Humain')</title>
</head>
<body>
    {{-- HEADER (MENU VERTICAL À GAUCHE) --}}
    <header class="dashboard-header">
        <h1 class="dashboard-logo">SIGRH</h1>
        <nav class="header-nav" role="navigation" aria-label="Navigation principale">
            <a href="{{ route('dashboard') }}" class="nav-link" title="Accueil">Tableau de bord</a>
            <a href="{{ route('employe.liste') }}" class="nav-link" title="Gestion des employés">Employés</a>
            <a href="" class="nav-link" title="Système de présence">Présence</a>
            <a href="#" class="nav-link" title="Gestion des congés">Congés</a>
        </nav>
        <div class="header-user">
            <span class="user-name">{{ session('utilisateur_nom', 'Utilisateur') }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn" title="Cliquez pour vous déconnecter">
                    Déconnexion
                </button>
            </form>
        </div>
    </header>
    <div class="dashboard-container">
        <main class="dashboard-main" role="main">
            @if(session('success'))
                <div class="success-message" role="status">
                    <p>✅ {{ session('success') }}</p>
                </div>
            @endif

            @yield('content')

            @if(Route::current()->getName() === 'dashboard')
                <div class="welcome-box">
                    <h2>🏢 Bienvenue dans le Système RH</h2>
                    <p>Vous êtes connecté en tant que <strong>{{ session('utilisateur_nom') }}</strong></p>
                    <p style="margin-top: 1rem;">Email : <strong>{{ session('utilisateur_email') }}</strong></p>
                    <p style="color: #1a2238; font-size: 0.95rem; margin-top: 1.5rem;">
                        Utilisez la navigation pour accéder aux différentes sections du système.
                    </p>
                </div>
            @endif
        </main>
        <footer class="dashboard-footer">
            <p>&copy; 2026 Système d'Intégrité de la Gestion de Ressource Humain. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>