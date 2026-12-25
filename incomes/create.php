
<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

$message = "";
$erreur = "";

// Récupérer les catégories disponibles
$sql = "SELECT id, name
        FROM categories
        WHERE user_id IS NULL OR user_id = ?
        ORDER BY name ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$categories = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $amount = trim($_POST["amount"]);
    $description = trim($_POST["description"]);
    $date = $_POST["date"];
    $category_id = (int) $_POST["category_id"];

    // Validation
    if (
        $amount === "" ||
        !is_numeric($amount) ||
        $amount <= 0 ||
        $description === "" ||
        $date === "" ||
        $category_id <= 0
    ) {

        $erreur = "Veuillez remplir correctement tous les champs.";

    } else {

        // Vérifier que la catégorie appartient à l'utilisateur ou est globale
        $sql = "SELECT id
                FROM categories
                WHERE id = ?
                AND (user_id IS NULL OR user_id = ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $category_id, $user_id);
        $stmt->execute();

        $category_result = $stmt->get_result();

        if ($category_result->num_rows === 1) {

            $stmt->close();

            // Ajouter le revenu
            $sql = "INSERT INTO transactions
                    (amount, description, type, transaction_date, category_id, user_id)
                    VALUES (?, ?, 'income', ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "dssii",
                $amount,
                $description,
                $date,
                $category_id,
                $user_id
            );

            if ($stmt->execute()) {

                header("Location: index.php");
                exit;

            } else {

                $erreur = "Erreur lors de l'ajout du revenu.";
            }

            $stmt->close();

        } else {

            $stmt->close();
            $erreur = "Catégorie invalide.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un revenu</title>
</head>

<body>

    <h1>Ajouter un revenu</h1>

    <?php if ($erreur !== ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Montant :</label>
        <input type="number" name="amount" step="0.01" min="0.01" required>

        <br><br>

        <label>Description :</label>
        <input type="text" name="description" maxlength="200" required>

        <br><br>

        <label>Date :</label>
        <input type="date" name="date" required>

        <br><br>

        <label>Catégorie :</label>

        <select name="category_id" required>

            <option value="">Choisir une catégorie</option>

            <?php foreach ($categories as $category): ?>

                <option value="<?= $category["id"] ?>">
                    <?= htmlspecialchars($category["name"]) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Ajouter le revenu</button>

    </form>

    <br>

    <a href="index.php">Retour aux revenus</a>

</body>
</html>
