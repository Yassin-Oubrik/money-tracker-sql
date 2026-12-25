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
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter une catégorie</title>

    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <div class="income-edit-page">

        <div class="income-edit-card">

            <div class="income-edit-header">
                <h1>Ajouter une catégorie</h1>
                <p>Créez une nouvelle catégorie personnelle.</p>
            </div>

            <?php if ($erreur !== ""): ?>
                <div class="income-edit-error">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="income-edit-field">

                    <label for="name">Nom de la catégorie</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        placeholder="Ex : Shopping"
                        value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
                        required
                    >

                </div>

                <button type="submit" class="category-create-submit">
                    Ajouter la catégorie
                </button>

            </form>

            <a href="index.php" class="income-edit-back">
                ← Retour aux catégories
            </a>

        </div>

    </div>

</body>
</html> 