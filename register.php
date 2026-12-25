
<?php

require_once "connexion.php";

$message = "";
$erreur = "";

if (!empty($_POST)) {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, pwd)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $full_name, $email, $hashed_password);

    if ($stmt->execute()) {
        $message = "Inscription réussie !";
    } else {
        $erreur = "Erreur : " . $stmt->error;
    }
    //katsd preparation de statment ila bghiti tsd db dir conn->close()
    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription - FinTrack</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #eafaff, #b8eaff);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 25px 15px;
    }

    .container {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        padding: 40px 35px;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0, 110, 160, 0.13);
        border-top: 5px solid #27b5df;
    }

    h1 {
        text-align: center;
        color: #087ca7;
        font-size: 27px;
        margin-bottom: 10px;
    }

    .subtitle {
        text-align: center;
        color: #8299a5;
        font-size: 14px;
        margin-bottom: 30px;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    input {
        display: block;
        width: 100%;
        height: 50px;
        padding: 0 16px;
        border: 1px solid #d5eaf2;
        border-radius: 10px;
        background: #f8fdff;
        color: #24404d;
        font-size: 15px;
        outline: none;
        transition: 0.25s;
    }

    input::placeholder {
        color: #9aadb7;
    }

    input:focus {
        background: white;
        border-color: #27b5df;
        box-shadow: 0 0 0 4px rgba(39, 181, 223, 0.12);
    }

    button {
        width: 100%;
        height: 50px;
        margin-top: 5px;
        border: none;
        border-radius: 10px;
        background: linear-gradient(135deg, #28b9e5, #078bbd);
        color: white;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: linear-gradient(135deg, #079acb, #06749f);
        box-shadow: 0 7px 18px rgba(8, 139, 189, 0.2);
        transform: translateY(-2px);
    }

    .message,
    .erreur {
        text-align: center;
        font-size: 14px;
        margin-top: 15px;
        overflow-wrap: anywhere;
    }

    .message {
        color: #16834a;
    }

    .erreur {
        color: #dc3545;
    }

    @media (max-width: 480px) {
        .container {
            padding: 30px 22px;
        }

        h1 {
            font-size: 24px;
        }
    }
</style>

</head>

<body>
<div class="container">

    <h1>Créer un compte</h1>
    <p class="subtitle">Créez votre compte FinTrack gratuitement</p>

<form method="POST" action="register.php">

    <input type="text" name="full_name" placeholder="Nom complet" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Mot de passe" required>

    <button type="submit">S'inscrire</button>

</form>
<p class="login-link">
    Vous avez un compte ?
    <a href="login.php" class='login'>Se connecter</a>
</p>

    <p><?= htmlspecialchars($message) ?></p>
    <p><?= htmlspecialchars($erreur) ?></p>
</div>
</body>
</html>