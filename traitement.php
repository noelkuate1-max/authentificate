<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Configuration de la base de données
$host = 'localhost';
$dbname = 'gestion';
$db_user = 'Admin';
$db_password = 'AdminPass123!';
$charset = 'utf8mb4';

try {
    // Connexion sécurisée
    $conn = new mysqli($host, $db_user, $db_password, $dbname);
    $conn->set_charset($charset);

    // Récupération et nettoyage des données POST
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $passwordInput = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $conditions = $_POST['conditions'] ?? '';

    // 1. Vérification des champs vides
    if ($nom === '' || $email === '' || $passwordInput === '') {
        throw new Exception('Tous les champs obligatoires doivent être remplis.');
    }

    // 2. Sécurité : Vérification du format de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('L\'adresse email n\'est pas valide.');
    }

    // 3. Vérification de la correspondance des mots de passe
    if ($confirmPassword !== '' && $passwordInput !== $confirmPassword) {
        throw new Exception('Les mots de passe ne correspondent pas.');
    }

    // 4. Vérification de la case à cocher (Checkbox)
    if (empty($conditions)) {
        throw new Exception('Vous devez accepter les conditions d\'utilisation.');
    }

    // Création automatique de la table si elle n'existe pas
    $conn->query("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            username VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL,
            reset_token VARCHAR(64) NULL,
            reset_expires_at DATETIME NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

    // Garantir la présence des colonnes de reset si la table existait déjà
    $columnsResult = $conn->query("SHOW COLUMNS FROM users");
    $existingColumns = [];
    while ($column = $columnsResult->fetch_assoc()) {
        $existingColumns[$column['Field']] = true;
    }

    if (!isset($existingColumns['reset_token'])) {
        $conn->query("ALTER TABLE users ADD COLUMN reset_token VARCHAR(64) NULL");
    }

    if (!isset($existingColumns['reset_expires_at'])) {
        $conn->query("ALTER TABLE users ADD COLUMN reset_expires_at DATETIME NULL");
    }

    // Génération automatique du nom d'utilisateur (Pseudo)
    $user_part = explode('@', $email)[0];
    $username_generated = strtolower($user_part);

    // Hachage sécurisé du mot de passe
    $hashedPassword = password_hash($passwordInput, PASSWORD_DEFAULT);

    // Préparation de la requête pour éviter les injections SQL
    $stmt = $conn->prepare("INSERT INTO users (nom, email, username, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $nom, $email, $username_generated, $hashedPassword);

    // Exécution
    $stmt->execute();

    // CORRECTION : Plus de echo avant le header pour éviter le bug "Headers already sent"
    header('Location: connexion.php');
    exit(); // Toujours mettre un exit() après une redirection pour bloquer la suite du script

} catch (mysqli_sql_exception $e) {
    // CORRECTION : Ajout d'un else pour capturer TOUTES les erreurs SQL, pas uniquement le doublon 1062
    if ($e->getCode() == 1062) {
        echo 'Erreur lors de l\'inscription : Cet email est déjà utilisé.';
    } else {
        echo 'Erreur de base de données : ' . $e->getMessage();
    }
} catch (Exception $e) {
    echo 'Erreur lors de l\'inscription : ' . $e->getMessage();
} finally {
    // Fermeture propre de la connexion
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }
}
?>