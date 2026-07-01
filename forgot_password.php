<?php
// 1. INCLURE LES FICHIERS DE PHPMAILER (Grâce à l'autoloader de Composer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim($_POST['email'] ?? '');
    $email = filter_var($emailInput, FILTER_VALIDATE_EMAIL);

    if (!$email) {
        $error = 'Veuillez entrer une adresse e-mail valide.';
    } else {
        $conn = new mysqli('localhost', 'Admin', 'AdminPass123!', 'gestion');
        $conn->set_charset('utf8mb4');

        if ($conn->connect_error) {
            $error = 'Erreur de connexion à la base de données.';
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

                $update = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires_at = ? WHERE email = ?");
                $update->bind_param('sss', $token, $expires, $email);
                $update->execute();

                $link = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/reset_password.php?token=' . $token;

                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'noelkuate1@gmail.com';
                    $mail->Password = 'zwyd vguo zkxo mrvx';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->CharSet = 'UTF-8';

                    $mail->setFrom('noelkuate1@gmail.com', 'Author Wifi');
                    $mail->addReplyTo('noelkuate1@gmail.com', 'Support');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'Réinitialisation de votre mot de passe';
                    $mail->Body = "Bonjour,<br><br>Vous avez demandé la réinitialisation de votre mot de passe.<br>" .
                        "Cliquez sur le lien ci-dessous pour le modifier (valide 15 minutes) :<br><br>" .
                        "<a href='" . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . "' " .
                        "style='background:#4f46e5;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;'>" .
                        "Réinitialiser mon mot de passe</a><br><br>" .
                        "Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail.";
                    $mail->AltBody = 'Cliquez sur ce lien pour réinitialiser votre mot de passe : ' . $link;

                    $mail->send();
                } catch (Exception $e) {
                    error_log('Erreur PHPMailer : ' . $mail->ErrorInfo);
                }
            }

            $message = 'Si cet e-mail existe dans notre système, un lien de réinitialisation vous a été envoyé.';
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
    <title>Mot de passe oublié</title>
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

        input[type="email"] {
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
        <h1>Mot de passe oublié</h1>
        <p>Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>

        <?php if ($message): ?>
            <div class="message success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="forgot_password.php" method="post">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" placeholder="votre@email.com" required>
            <button type="submit">Envoyer le lien</button>
        </form>

        <a class="link" href="connexion.php">Retour à la connexion</a>
    </div>
</body>

</html>