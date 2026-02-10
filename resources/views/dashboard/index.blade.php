<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard - Système de Gestion de Ressources Humaines">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/employe.css') }}">
    <title>@yield('title', 'Dashboard - Système Humain')</title>
</head>
<body>
    <div class="dashboard-container">
        {{-- HEADER --}}
        <header class="dashboard-header">
            <div class="header-content">
                <div class="header-left">
                    <h1 class="dashboard-logo">SIGRH</h1>
                </div>
                <nav class="header-nav" role="navigation" aria-label="Navigation principale">
                    <a href="{{ route('dashboard') }}" class="nav-link" title="Accueil">Tableau de bord</a>
                    <a href="{{ route('employe.liste') }}" class="nav-link" title="Gestion des employés">Employés</a>
                    <a href="{{ route('presence.scanner') }}" class="nav-link" title="Système de présence">Présence</a>
                    <a href="#" class="nav-link" title="Gestion des congés">Congés</a>
                </nav>
                <div class="header-user">
                    <span class="user-name">{{ session('utilisateur_nom', 'Utilisateur') }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="logout-btn" title="Cliquez pour vous déconnecter">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <main class="dashboard-main" role="main">
            {{-- Message de succès global --}}
            @if(session('success'))
                <div class="success-message" style="width: 100%; max-width: 100%; margin-bottom: 1.5rem;" role="status">
                    <p>✅ {{ session('success') }}</p>
                </div>
            @endif

            {{-- Contenu dynamique des pages --}}
            @yield('content')

            {{-- Contenu de bienvenue par défaut --}}
            @if(Route::current()->getName() === 'dashboard')
                <div class="welcome-box">
                    <h2>🏢 Bienvenue dans le Système RH</h2>
                    <p>Vous êtes connecté en tant que <strong>{{ session('utilisateur_nom') }}</strong></p>
                    <p style="margin-top: 1rem;">Email : <strong>{{ session('utilisateur_email') }}</strong></p>
                    <p style="color: #587369; font-size: 0.9rem; margin-top: 1.5rem;">
                        Utilisez la navigation pour accéder aux différentes sections du système.
                    </p>
                </div>
            @endif
        </main>

        {{-- FOOTER --}}
        <footer class="dashboard-footer">
            <p style="margin: 0;">&copy; 2026 Système d'Intégrité de la Gestion de Ressource Humain. Tous droits réservés.</p>
        </footer>
    </div>
</body>
</html>