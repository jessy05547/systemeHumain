<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Connexion - Système Humain</title>
</head>
<body>
    <div class="parent">
        <div class="wrapper">
            <div class="card-parent">
                <h2 class="login-title">Connexion</h2>
                
                @if($errors->any())
                    <div class="error-message">
                        @foreach($errors->all() as $error)
                            <p>❌ {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="success-message">
                        <p>✓ {{ session('success') }}</p>
                    </div>
                @endif

                <form action="{{ route('auth.login') }}" method="post" id="login-form">
                    @csrf
                    <div class="login-iden">
                        <input type="email" name="email" placeholder="Votre adresse email" id="login-input" required autocomplete="email" value="{{ old('email') }}">
                    </div>
                    <div class="login-iden">
                        <input type="password" name="password" id="login-input" required placeholder="Mot de passe" autocomplete="current-password">
                    </div>
                    <div class="login-iden-val">
                        <button type="submit" class="btn-val">Se connecter</button>
                        <a href="/auth/register" class="btn-login-nouveau">Créer un compte</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        try{
            history.pushState(null,null,location.href);
            window.addEventListener('popstate', function (){
                location.replace("{{ route('auth.login') }}")
            });
        }catch (e) {

        }
    </script>
</body>
</html>