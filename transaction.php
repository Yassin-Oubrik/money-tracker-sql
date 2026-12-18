
<?php

require_once "connexion.php";

$message = "";
$erreur = "";

$result = $conn->query("SELECT id, name FROM categories");
$categories = $result->fetch_all(MYSQLI_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $montant = $_POST["montant"];
    $description = $_POST["description"];
    $date = $_POST["date"];
    $type = $_POST["type"];
    $categorie = $_POST["categorie"];

    if ($montant <= 0 || empty($description) || empty($date)) {

        $erreur = "Veuillez remplir correctement les champs.";

    } else {

        $sql = "INSERT INTO transactions
        (amount, description, type, transaction_date, category_id)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("dsssi", $montant, $description, $type, $date, $categorie);

        if ($stmt->execute()) {
            $message = "Transaction ajoutée avec succès !";
        } else {
            $erreur = "Erreur lors de l'ajout.";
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
                <li><a href="transaction.php">Accueil</a></li>
                <li><a href="transactions.php">Transactions</a></li>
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
                        <?= htmlspecialchars($message) ?>
                    </p>

                <?php endif; ?>


                <!-- Message d'erreur -->

                <?php if (!empty($erreur)): ?>

                    <p style="color: red;">
                        <?= htmlspecialchars($erreur) ?>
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
                                <?= htmlspecialchars($cat['name']) ?>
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
