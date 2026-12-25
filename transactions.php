
<?php

require_once "connexion.php";

//acceder
require_once "check_auth.php";


// Liste des transactions
$user_id = $_SESSION["user_id"];

$sql = "SELECT transactions.*, categories.name AS categorie
        FROM transactions
        INNER JOIN categories
        ON transactions.category_id = categories.id
        WHERE transactions.user_id = ?
        ORDER BY transaction_date DESC, transactions.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$liste = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Transactions</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>


<header class="haut">

<nav class="navbar">
    <h2>Fin<span>Track</span></h2>

    <ul>
        <li><a href="transaction.php">Accueil</a></li>
        <li><a href="transactions.php">Transactions</a></li>
        <li><a href="logout.php" class="logout-btn">Déconnexion</a></li>

    </ul>
</nav>

    <h1>Mes <span>Transactions</span></h1>

    <p>Consultez vos revenus et vos dépenses.</p>

</header>



<h2 class="titre-section">Liste des transactions</h2>

<table class="tableau">

    <tr>
        <th>Description</th>
        <th>Catégorie</th>
        <th>Type</th>
        <th>Montant</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $liste->fetch_assoc()): ?>

    <tr>
        <td><?= $row['description'] ?></td>
        <td><?= $row['categorie'] ?></td>
        <td><?= $row['type'] ?></td>
        <td><?= number_format($row['amount'], 2) ?> DH</td>
        <td><?= $row['transaction_date'] ?></td>
    </tr>

    <?php endwhile; ?>

</table>

<footer>
    <p>© 2026 FinTrack — Gestion de finances personnelles</p>
</footer>

</body>
</html>
