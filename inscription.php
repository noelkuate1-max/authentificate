<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            padding: 20px;
        }

        .card {
            background: #fff;
            width: 100%;
            max-width: 430px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
            color: #111827;
        }

        .subtitle {
            margin: 0 0 25px;
            color: #6b7280;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #374151;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            font-size: 15px;
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            padding-right: 44px;
            flex: 1;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
            color: #9ca3af;
            padding: 6px 8px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            line-height: 1;
            min-width: 32px;
            min-height: 32px;
        }

        .toggle-password:hover {
            background-color: rgba(79, 70, 229, 0.1);
            color: #7c3aed;
        }

        .toggle-password:active {
            background-color: rgba(79, 70, 229, 0.15);
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 16px 0 20px;
            color: #4b5563;
            font-size: 14px;
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        button:hover {
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #6b7280;
        }

        .login-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            font-family: sans-serif;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Créer un compte</h1>
        <p class="subtitle">Rejoignez-nous et commencez votre aventure.</p>

        <form action="traitement.php" method="post">
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" required>
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Créer un mot de passe" required
                        autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="password"
                        aria-label="Afficher ou masquer le mot de passe">👁</button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" id="confirm_password" name="confirm_password"
                        placeholder="Confirmez le mot de passe" required autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="confirm_password"
                        aria-label="Afficher ou masquer le mot de passe">👁</button>
                </div>
            </div>



            <div class="checkbox">
                <input type="checkbox" id="conditions" name="conditions" required>
                <label for="conditions">J'accepte les conditions d'utilisation</label>
            </div>

            <button type="submit">S'inscrire</button>
        </form>

        <p class="login-link">Vous avez déjà un compte ? <a href="connexion.php">Se connecter</a></p>
    </div>

    <script>
        const form = document.querySelector('form');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        const checkbox = document.getElementById('conditions');

        form.addEventListener('submit', function (event) {
            let isValid = true;

            if (password.value !== confirmPassword.value) {
                event.preventDefault();
                alert("Les mots de passe ne correspondent pas !");
                isValid = false;
            }

            if (!checkbox.checked) {
                event.preventDefault();
                alert("Erreur : vous devez accepter les conditions pour continuer.");
                isValid = false;
            }

            if (isValid) {
                console.log("Formulaire valide, envoi des données...");
            }
        });

        document.querySelectorAll('.toggle-password').forEach(function (button) {
            button.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                this.textContent = isPassword ? '🙈' : '👁';
                this.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            });
        });
    </script>
</body>

</html>