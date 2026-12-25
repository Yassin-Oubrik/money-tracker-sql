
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
    <link rel="stylesheet" href="../style.css">
</head>

<body>
<body>

    <div class="income-edit-page">

        <div class="income-edit-card">

            <div class="income-edit-header">
                <h1>Ajouter un revenu</h1>
                <p>Remplissez les informations pour ajouter un nouveau revenu.</p>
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
                        placeholder="Ex : 2500"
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
                        placeholder="Ex : Salaire mensuel"
                        required
                    >
                </div>

                <div class="income-edit-field">
                    <label for="date">Date</label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        required
                    >
                </div>

                <div class="income-edit-field">
                    <label for="category_id">Catégorie</label>

                    <select name="category_id" id="category_id" required>

                        <option value="">Choisir une catégorie</option>

                        <?php foreach ($categories as $category): ?>

                            <option value="<?= $category["id"] ?>">
                                <?= htmlspecialchars($category["name"]) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="income-create-submit">
                    + Ajouter le revenu
                </button>

            </form>

            <a href="index.php" class="income-edit-back">
                ← Retour aux revenus
            </a>

        </div>

    </div>

</body>
</body>
</html>
