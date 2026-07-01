<?php
// 1. DÉMARRER LA SESSION (Obligatoirement tout en haut, avant le moindre code HTML)
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Configuration de la base de données
$host = 'localhost';
$dbname = 'gestion';
$db_user = 'Admin';
$db_password = 'AdminPass123!'; // Mettez votre vrai mot de passe ici
$charset = 'utf8mb4';

$erreur = "";

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $passwordInput = $_POST['password'] ?? '';

    try {
        if ($email === '' || $passwordInput === '') {
            throw new Exception('Veuillez remplir tous les champs.');
        }

        // Connexion à la base de données
        $conn = new mysqli($host, $db_user, $db_password, $dbname);
        $conn->set_charset($charset);

        // Récupérer l'utilisateur par son email
        $stmt = $conn->prepare("SELECT id, nom, username, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // 2. VÉRIFICATION DU MOT DE PASSE
        // password_verify compare le texte saisi avec le hash bcrypt stocké en BDD
        if ($user && password_verify($passwordInput, $user['password'])) {

            // REGÉNÉRATION DE L'ID DE SESSION (Sécurité cruciale contre la fixation de session)
            session_regenerate_id(true);

            // 3. STOCKAGE DES DONNÉES DE L'UTILISATEUR DANS LA SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['is_logged_in'] = true;

            // Redirection vers la page d'accueil sécurisée (ex: dashboard.php)
            header('Location: dashboad.php');
            exit();

        } else {
            // Message générique pour ne pas donner d'indices aux pirates
            throw new Exception('Identifiants incorrects.');
        }

    } catch (Exception $e) {
        $erreur = $e->getMessage();
    } finally {
        if (isset($conn) && $conn instanceof mysqli) {
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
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
            background: linear-gradient(135deg, #0f172a, #4338ca);
            padding: 20px;
        }

        .card {
            background: #fff;
            width: 100%;
            max-width: 400px;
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
            color: #4f46e5;
        }

        .toggle-password:active {
            background-color: rgba(79, 70, 229, 0.15);
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            margin: 12px 0 20px;
            color: #4b5563;
        }

        .options a {
            color: #4f46e5;
            text-decoration: none;
        }

        button {
            width: 100%;
            background: linear-gradient(135deg, #4338ca, #6366f1);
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

        .register-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: #6b7280;
        }

        .register-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Connexion</h1>
        <p class="subtitle">Bienvenue de retour, connectez-vous à votre compte.</p>

        <form action="connexion.php" method="post">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="exemple@email.com" required
                    autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" placeholder="Votre mot de passe" required
                        autocomplete="current-password">
                    <button type="button" class="toggle-password" data-target="password"
                        aria-label="Afficher ou masquer le mot de passe">👁</button>
                </div>
            </div>

            <div class="options">
                <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
                <a href="forgot_password.php">Mot de passe oublié ?</a>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p class="register-link">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
    </div>

    <script>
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