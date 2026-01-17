<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Créer un compte - Système Humain</title>
</head>
<body>
    <div class="parent">
        <div class="wrapper-register">
            <div class="card-parent">
                <h2 class="register-title">Créer un compte</h2>
                <form action="" method="post" id="register-form">
                    @csrf
                    <div class="register-iden">
                        <label for="nom_user">Nom <span style="color: #254036;">*</span></label>
                        <input type="text" name="nom_user" id="register-input" required placeholder="Votre nom">
                    </div>
                    <div class="register-iden">
                        <label for="prenom_user">Prénoms <span style="color: #254036;">*</span></label>
                        <input type="text" name="prenom_user" id="register-input" required placeholder="Vos prénoms">
                    </div>
                    <div class="register-iden">
                        <label for="email">Email <span style="color: #254036;">*</span></label>
                        <input type="email" name="email" id="register-input" required placeholder="votre@email.com" autocomplete="email">
                    </div>
                    <div class="register-iden">
                        <label style="display: block; margin-bottom: 10px;">Genre <span style="color: #254036;">*</span></label>
                        <label for="sexe-h" style="display: inline; font-weight: 500;">
                            <input type="radio" id="sexe-h" name="sexe" value="Homme" required> Homme
                        </label>
                        <label for="sexe-f" style="display: inline; font-weight: 500; margin-left: 30px;">
                            <input type="radio" id="sexe-f" name="sexe" value="Femme" required> Femme
                        </label>
                    </div>
                    <div class="register-iden">
                        <label for="id_role">Rôle <span style="color: #254036;">*</span></label>
                        <select name="id_role" id="id_role" required>
                            <option value="">-- Sélectionner un rôle --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->nom_role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="register-iden">
                        <label for="password">Mot de passe <span style="color: #254036;">*</span></label>
                        <div class="password-info">
                            <p class="info-text">📋 Exigences du mot de passe :</p>
                            <ul class="password-requirements">
                                <li id="req-length"><span class="check-icon">○</span> Minimum 6 caractères</li>
                                <li id="req-match"><span class="check-icon">○</span> Correspond à la confirmation</li>
                            </ul>
                        </div>
                        <input type="password" name="password" id="password" required placeholder="Minimum 6 caractères" autocomplete="new-password" class="password-input">
                    </div>
                    <div class="register-iden">
                        <label for="password_confirmation">Confirmer le mot de passe <span style="color: #254036;">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Confirmer le mot de passe" autocomplete="new-password" class="password-input">
                        <p id="password-match-status" style="margin-top: 8px; font-size: 13px; font-weight: 600;"></p>
                    </div>
                    <div class="register-iden">
                        <button type="submit" class="btn-val">Créer un compte</button>
                    </div>
                </form>
                <p style="text-align: center; margin-top: 20px; color: #587369; font-size: 14px;">
                    Déjà inscrit ? <a href="/auth/login" style="color: #254036; text-decoration: none; font-weight: 600;">Se connecter</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        const reqLength = document.getElementById('req-length');
        const reqMatch = document.getElementById('req-match');
        const matchStatus = document.getElementById('password-match-status');

        function validatePassword() {
            const password = passwordInput.value;
            const passwordConfirm = passwordConfirmInput.value;

            // Vérifier la longueur minimum
            if (password.length >= 6) {
                reqLength.classList.add('valid');
                reqLength.querySelector('.check-icon').textContent = '✓';
            } else {
                reqLength.classList.remove('valid');
                reqLength.querySelector('.check-icon').textContent = '○';
            }

            // Vérifier la correspondance
            if (password && passwordConfirm && password === passwordConfirm) {
                reqMatch.classList.add('valid');
                reqMatch.querySelector('.check-icon').textContent = '✓';
                matchStatus.textContent = '✓ Les mots de passe correspondent';
                matchStatus.style.color = '#3c3';
            } else if (password && passwordConfirm && password !== passwordConfirm) {
                reqMatch.classList.remove('valid');
                reqMatch.querySelector('.check-icon').textContent = '✗';
                matchStatus.textContent = '✗ Les mots de passe ne correspondent pas';
                matchStatus.style.color = '#c33';
            } else if (password || passwordConfirm) {
                reqMatch.classList.remove('valid');
                reqMatch.querySelector('.check-icon').textContent = '○';
                matchStatus.textContent = '';
            }
        }

        passwordInput.addEventListener('input', validatePassword);
        passwordConfirmInput.addEventListener('input', validatePassword);
    </script>
</body>
</html>