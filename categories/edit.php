<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

// 1. Récupérer l'ID
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}

// 2. Récupérer la catégorie personnelle
$sql = "SELECT id, name
        FROM categories
        WHERE id = ?
        AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$category = $result->fetch_assoc();

$stmt->close();

if (!$category) {
    header("Location: index.php");
    exit;
}

$erreur = "";

// 3. Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");

    if ($name === "") {

        $erreur = "Le nom est obligatoire.";

    } elseif (strlen($name) > 100) {

        $erreur = "Le nom ne doit pas dépasser 100 caractères.";

    } else {

        // 4. Vérifier si le nom existe déjà
        $sql = "SELECT id
                FROM categories
                WHERE name = ?
                AND id != ?
                AND (user_id IS NULL OR user_id = ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $name, $id, $user_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $erreur = "Cette catégorie existe déjà.";

        } else {

            // 5. Modifier la catégorie
            $sql = "UPDATE categories
                    SET name = ?
                    WHERE id = ?
                    AND user_id = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sii", $name, $id, $user_id);

            if ($stmt->execute()) {

                header("Location: index.php");
                exit;

            } else {

                $erreur = "Erreur lors de la modification.";
            }

            $stmt->close();
        }

        $stmt->close();
    }

    // Garder le nouveau nom dans le formulaire
    $category["name"] = $name;
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une catégorie</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <div class="income-edit-page">

        <div class="income-edit-card">

            <div class="income-edit-header">
                <h1>Modifier une catégorie</h1>
                <p>Modifiez le nom de votre catégorie personnelle.</p>
            </div>

            <?php if ($erreur !== ""): ?>

                <div class="income-edit-error">
                    <?= htmlspecialchars($erreur) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <div class="income-edit-field">

                    <label for="name">
                        Nom de la catégorie
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        value="<?= htmlspecialchars($category["name"]) ?>"
                        placeholder="Ex : Shopping"
                        required
                    >

                </div>

                <button type="submit" class="category-edit-submit">
                    Enregistrer les modifications
                </button>

            </form>

            <a href="index.php" class="income-edit-back">
                ← Retour aux catégories
            </a>

        </div>

    </div>

</body>
</html>