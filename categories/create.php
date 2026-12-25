<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

$erreur = "";

// Vérifier si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");

    // Validation
    if ($name === "") {

        $erreur = "Le nom est obligatoire.";

    } elseif (strlen($name) > 100) {

        $erreur = "Le nom ne doit pas dépasser 100 caractères.";

    } else {

        // Vérifier si la catégorie existe déjà pour cet utilisateur
        $sql = "SELECT id
                FROM categories
                WHERE name = ?
                AND (user_id IS NULL OR user_id = ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $user_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $erreur = "Cette catégorie existe déjà.";

        } else {

            // Ajouter la catégorie
            $sql = "INSERT INTO categories (name, user_id)
                    VALUES (?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $name, $user_id);

            if ($stmt->execute()) {

                header("Location: index.php");
                exit;

            } else {

                $erreur = "Erreur lors de l'ajout.";
            }
        }

        $stmt->close();
    }
}

?>

<h1>Ajouter une catégorie</h1>

<?php if ($erreur !== ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nom de la catégorie :</label>

    <input
        type="text"
        name="name"
        maxlength="100"
        required
    >

    <br><br>

    <button type="submit">Ajouter</button>

</form>

<br>

<a href="index.php">Retour aux catégories</a>