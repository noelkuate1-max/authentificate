<?php
// reset_password.php
$message = '';
$error = '';
$showForm = true;

$conn = new mysqli('localhost', 'Admin', 'AdminPass123!', 'gestion');
$conn->set_charset('utf8mb4');

$token = trim($_GET['token'] ?? '');

if ($token === '') {
    $error = 'Jeton manquant.';
    $showForm = false;
} else {
    $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires_at > NOW()");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        $error = 'Ce lien est invalide ou a expiré.';
        $showForm = false;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $showForm) {
    $password = trim($_POST['password'] ?? '');
    $confirmPassword = trim($_POST['confirm_password'] ?? '');

    if ($password === '' || $confirmPassword === '') {
        $error = 'Veuillez saisir et confirmer votre nouveau mot de passe.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 8) {
        $error = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($error === '') {
        $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_expires_at > NOW()");
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            $error = 'Ce lien est invalide ou a expiré.';
            $showForm = false;
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?");
            $update->bind_param('si', $hashedPassword, $user['id']);
            $update->execute();

            $message = 'Votre mot de passe a été modifié avec succès !';
            $showForm = false;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 420px;
        }

        h1 {
            margin-top: 0;
            color: #111827;
        }

        .message {
            margin-bottom: 20px;
            padding: 14px 18px;
            border-radius: 10px;
        }

        .success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #d1fae5;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #374151;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            margin-bottom: 18px;
        }

        button {
            width: 100%;
            background: #4f46e5;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }

        .link {
            margin-top: 16px;
            display: block;
            text-align: center;
            color: #4f46e5;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Réinitialisation du mot de passe</h1>

        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <a class="link" href="connexion.php">Retour à la connexion</a>
        <?php else: ?>
            <?php if ($error): ?>
                <div class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if ($showForm): ?>
                <form method="POST" action="reset_password.php?token=<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                    <label for="password">Nouveau mot de passe</label>
                    <input type="password" id="password" name="password" required>

                    <label for="confirm_password">Confirmer le mot de passe</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>

                    <button type="submit">Mettre à jour</button>
                </form>
            <?php else: ?>
                <a class="link" href="forgot_password.php">Recommencer la demande</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>

</html>