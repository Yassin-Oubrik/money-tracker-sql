
<?php

session_start();

require_once "connexion.php";

$message = "";

if (!empty($_POST)) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // Chercher l'utilisateur par email
    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // Vérifier le mot de passe
        if (password_verify($password, $user["pwd"])) {

            // Créer la session
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];

            header("Location: transactions.php");
            exit;

        } else {
            $message = "Mot de passe incorrect.";
        }

    } else {
        $message = "Email introuvable.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - FinTrack</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="login-container">

        <h1>Connexion</h1>

        <?php if (!empty($message)) : ?>
            <p class="login-message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <input type="email" name="email"
                   placeholder="Adresse email" required>

            <input type="password" name="password"
                   placeholder="Mot de passe" required>

            <button type="submit">Se connecter</button>

        </form>

        <p>Vous n'avez pas de compte ?
            <a href="register.php">S'inscrire</a>
        </p>

    </div>

</body>
</html>
