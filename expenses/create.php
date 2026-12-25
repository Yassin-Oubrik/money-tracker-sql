<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

$message = "";
$erreur = "";

// 1. Récupérer les catégories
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


// 2. Vérifier si le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $amount = $_POST["amount"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $date = $_POST["date"] ?? "";
    $category_id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);

    // 3. Validation
    if (!is_numeric($amount) || $amount <= 0) {

        $erreur = "Montant invalide.";

    } elseif ($description === "" || strlen($description) > 200) {

        $erreur = "Description invalide (maximum 200 caractères).";

    } elseif ($date === "") {

        $erreur = "Veuillez choisir une date.";

    } elseif (!$category_id || $category_id <= 0) {

        $erreur = "Veuillez choisir une catégorie.";

    } else {

        // 4. Vérifier que la catégorie appartient à l'utilisateur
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

            // 5. Ajouter le dépense dans la base de données
            $sql = "INSERT INTO transactions
                    (amount, description, type, transaction_date, category_id, user_id)
                    VALUES (?, ?, 'expense', ?, ?, ?)";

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

                $erreur = "Erreur lors de l'ajout du dépense.";
            }
        }

        $stmt->close();
    }
}

?>

<h1>Ajouter une dépense</h1>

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

    <button type="submit">Ajouter</button>

</form>

<br>

<a href="index.php">Retour aux dépenses</a>