
<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

$erreur = "";

// Récupérer l'ID du revenu
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID invalide.");
}

// Récupérer le revenu de l'utilisateur connecté
$sql = "SELECT *
        FROM transactions
        WHERE id = ?
        AND user_id = ?
        AND type = 'income'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$income = $result->fetch_assoc();

$stmt->close();

if (!$income) {
    die("Revenu introuvable.");
}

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

    if (
        $amount === "" ||
        !is_numeric($amount) ||
        $amount <= 0 ||
        $description === "" ||
        strlen($description) > 200 ||
        $category_id <= 0
    ) {

        $erreur = "Veuillez remplir correctement les champs.";

    } else {

        // Vérifier la catégorie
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

            // Modifier le revenu
            $sql = "UPDATE transactions
                    SET amount = ?,
                        description = ?,
                        transaction_date = ?,
                        category_id = ?
                    WHERE id = ?
                    AND user_id = ?
                    AND type = 'income'";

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
    <title>Modifier un revenu</title>
</head>

<body>

    <h1>Modifier un revenu</h1>

    <?php if ($erreur !== ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Montant :</label>

        <input
            type="number"
            name="amount"
            step="0.01"
            min="0.01"
            value="<?= htmlspecialchars($income["amount"]) ?>"
            required
        >

        <br><br>

        <label>Description :</label>

        <input
            type="text"
            name="description"
            maxlength="200"
            value="<?= htmlspecialchars($income["description"]) ?>"
            required
        >

        <br><br>

        <label>Date :</label>

        <input
            type="date"
            name="date"
            value="<?= htmlspecialchars($income["transaction_date"]) ?>"
            required
        >

        <br><br>

        <label>Catégorie :</label>

        <select name="category_id" required>

            <?php foreach ($categories as $category): ?>

                <option
                    value="<?= $category["id"] ?>"
                    <?= $category["id"] == $income["category_id"] ? "selected" : "" ?>
                >
                    <?= htmlspecialchars($category["name"]) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <br>

    <a href="index.php">Retour aux revenus</a>

</body>
</html>
