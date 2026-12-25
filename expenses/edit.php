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

// 2. Récupérer le dépense
$sql = "SELECT *
        FROM transactions
        WHERE id = ?
        AND user_id = ?
        AND type = 'expense'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$expense = $result->fetch_assoc();

$stmt->close();

if (!$expense) {
    header("Location: index.php");
    exit;
}

// 3. Récupérer les catégories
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

$erreur = "";

// 4. Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $amount = $_POST["amount"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $date = $_POST["date"] ?? "";
    $category_id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);

    if (!is_numeric($amount) || $amount <= 0) {

        $erreur = "Montant invalide.";

    } elseif ($description === "" || strlen($description) > 200) {

        $erreur = "Description invalide.";

    } elseif ($date === "") {

        $erreur = "Veuillez choisir une date.";

    } elseif (!$category_id || $category_id <= 0) {

        $erreur = "Catégorie invalide.";

    } else {

        // Vérifier la catégorie
        $sql = "SELECT id FROM categories
                WHERE id = ?
                AND (user_id IS NULL OR user_id = ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $category_id, $user_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {

            $erreur = "Catégorie invalide.";

        } else {

            // Modifier le dépense
            $sql = "UPDATE transactions
                    SET amount = ?,
                        description = ?,
                        transaction_date = ?,
                        category_id = ?
                    WHERE id = ?
                    AND user_id = ?
                    AND type = 'expense'";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "dssiii",
                $amount,
                $description,
                $date,
                $category_id,
                $id,
                $user_id
            );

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
}

?><!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une dépense</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <div class="income-edit-page">

        <div class="income-edit-card">

            <div class="income-edit-header">
                <h1>Modifier une dépense</h1>
                <p>Modifiez les informations de votre dépense.</p>
            </div>

            <?php if ($erreur !== ""): ?>
                <div class="income-edit-error">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="income-edit-field">
                    <label for="amount">Montant (DH)</label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        step="0.01"
                        min="0.01"
                        value="<?= htmlspecialchars($expense["amount"]) ?>"
                        required
                    >
                </div>

                <div class="income-edit-field">
                    <label for="description">Description</label>

                    <input
                        type="text"
                        id="description"
                        name="description"
                        maxlength="200"
                        value="<?= htmlspecialchars($expense["description"]) ?>"
                        required
                    >
                </div>

                <div class="income-edit-field">
                    <label for="date">Date</label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="<?= htmlspecialchars($expense["transaction_date"]) ?>"
                        required
                    >
                </div>

                <div class="income-edit-field">
                    <label for="category_id">Catégorie</label>

                    <select name="category_id" id="category_id" required>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= $category["id"] ?>"
                                <?= $category["id"] == $expense["category_id"] ? "selected" : "" ?>
                            >
                                <?= htmlspecialchars($category["name"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="expense-edit-submit">
                    Enregistrer les modifications
                </button>

            </form>

            <a href="index.php" class="income-edit-back">
                ← Retour aux dépenses
            </a>

        </div>

    </div>

</body>
</html>