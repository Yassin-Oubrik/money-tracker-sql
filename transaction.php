
<?php

require_once "connexion.php";
//acceder
require_once "check_auth.php";



$message = "";
$erreur = "";

$user_id = $_SESSION["user_id"];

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



if (!empty($_POST)){
    $montant = $_POST["montant"];
    $description = trim($_POST["description"]);
    $date = $_POST["date"];
    $type = $_POST["type"];
    $categorie = (int) $_POST["categorie"];
     
    if ($montant <= 0 || empty($description) || empty($date)) {

        $erreur = "Veuillez remplir correctement les champs.";

    } elseif (!in_array($type, ["income", "expense"])) {

        $erreur = "Type de transaction invalide.";

    } else {

        // Vérifier la catégorie
        $sql = "SELECT id
                FROM categories
                WHERE id = ?
                AND (user_id IS NULL OR user_id = ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $categorie, $user_id);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 0) {

            $erreur = "Catégorie invalide.";

        } else {

            $stmt->close();

            // Ajouter la transaction
            $sql = "INSERT INTO transactions
                    (amount, description, type, transaction_date, category_id, user_id)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "dsssii",
                $montant,
                $description,
                $type,
                $date,
                $categorie,
                $user_id
            );

            if ($stmt->execute()) {
                $message = "Transaction ajoutée avec succès !";
            } else {
                $erreur = "Erreur lors de l'ajout.";
            }

            $stmt->close();
        }
    }
}


?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FinTrack - Accueil</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->

<header class="haut">

    <nav class="navbar">

        <h2>Fin<span>Track</span></h2>

        <ul>
            <li>
                <a href="transaction.php">Accueil</a>
            </li>

            <li>
                <a href="transactions.php" class="active">
                    Transactions
                </a>
            </li>

            <li>
                <a href="incomes/index.php">Revenus</a>
            </li>

            <li>
                <a href="expenses/index.php">Dépenses</a>
            </li>

            <li>
                <a href="categories/index.php">Catégories</a>
            </li>

            <li>
                <a href="logout.php" class="logout-btn">
                    Déconnexion
                </a>
            </li>
        </ul>

    </nav>
        <h1>Gérez votre argent <span>intelligemment</span></h1>

        <p>
            Enregistrez vos revenus et vos dépenses
            et gardez le contrôle de votre budget.
        </p>

</header>


 


    <!-- FORMULAIRE -->

    <section class="bas">

        <fieldset>

            <!-- Image à gauche -->

            <div class="info">

                <img src="img/download.png" alt="Gestion des finances">

            </div>


            <!-- Formulaire à droite -->

            <form action="" method="POST">

                <h2>Nouvelle transaction</h2>

                <p class="description">
                    Remplissez les informations ci-dessous.
                </p>


                <!-- Message de confirmation -->

                <?php if (!empty($message)): ?>

                    <p style="color: green;">
                        <?= $message ?>
                    </p>

                <?php endif; ?>


                <!-- Message d'erreur -->

                <?php if (!empty($erreur)): ?>

                    <p style="color: red;">
                        <?= $erreur ?>
                    </p>

                <?php endif; ?>


                <div class="champ">

                    <label for="montant">Montant (DH)</label>

                    <input
                        type="number"
                        id="montant"
                        name="montant"
                        placeholder="Ex : 500"
                        min="0.01"
                        step="0.01"
                        required
                    >

                </div>


                <div class="champ">

                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Ex : Achat de vêtements..."
                        required
                    ></textarea>

                </div>


                <div class="champ">

                    <label for="date">Date de transaction</label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        required
                    >

                </div>


                <div class="champ">

                    <label for="type">Type de transaction</label>

                    <select id="type" name="type" required>

                        <option value="">Choisir le type</option>

                        <option value="income">Revenu</option>

                        <option value="expense">Dépense</option>

                    </select>

                </div>


                <div class="champ">

                    <label for="categorie">Catégorie</label>

                    <select id="categorie" name="categorie" required>

                        <option value="">Choisir une catégorie</option>

                        <?php foreach ($categories as $cat): ?>

                            <option value="<?= $cat['id'] ?>">
                                <?= $cat['name'] ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <button type="submit">
                    Ajouter la transaction
                </button>

            </form>

        </fieldset>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>© 2026 FinTrack — Gestion de finances personnelles</p>

    </footer>

</body>
</html>
