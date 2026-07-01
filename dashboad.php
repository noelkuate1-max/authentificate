<?php
session_start();

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: connexion.php');
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: connexion.php');
    exit();
}

$username = htmlspecialchars($_SESSION['user_username'] ?? 'utilisateur', ENT_QUOTES, 'UTF-8');
$nom = htmlspecialchars($_SESSION['user_nom'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Captif - Tableau de bord</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #0f172a, #4338ca);
            color: #f8fafc;
            min-height: 100vh;
        }

        .wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .topbar {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .topbar a {
            color: #f8fafc;
            text-decoration: none;
            background: #ef4444;
            padding: 10px 14px;
            border-radius: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .card {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 16px;
            padding: 20px;
            backdrop-filter: blur(8px);
        }

        .card h3 {
            margin-top: 0;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.2);
            color: #bbf7d0;
            font-size: 12px;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="topbar">
            <div>
                <h2 style="margin:0;">Portal Captif</h2>
                <p style="margin:4px 0 0; color:#cbd5e1;">Bienvenue, <?= $nom ?> (@<?= $username ?>)</p>
            </div>
            <a href="dashboad.php?logout=1">Se déconnecter</a>
        </div>

        <div class="grid">
            <div class="card">
                <span class="badge">Connexion active</span>
                <h3>Session utilisateur</h3>
                <p>Votre accès est bien établi. Les services du portail captif sont disponibles.</p>
                <a href="connexion.php" class="btn">Recharger la session</a>
            </div>
            <div class="card">
                <h3>Mot de passe</h3>
                <p>Vous pouvez réinitialiser votre mot de passe à tout moment depuis la page de récupération.</p>
                <a href="forgot_password.php" class="btn">Mot de passe oublié</a>
            </div>
            <div class="card">
                <h3>État du réseau</h3>
                <p>Connexion sécurisée et trafic autorisé selon la politique du portail.</p>
                <a href="#" class="btn">Voir les politiques</a>
            </div>
        </div>
    </div>
</body>

</html>