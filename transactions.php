
<?php

require_once "connexion.php";

// Liste des transactions
$sql = "SELECT transactions.*, categories.name AS categorie
        FROM transactions
        INNER JOIN categories
        ON transactions.category_id = categories.id
        ORDER BY transaction_date DESC, transactions.id DESC";

$liste = $conn->query($sql);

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
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td><?= htmlspecialchars($row['categorie']) ?></td>
        <td><?= htmlspecialchars($row['type']) ?></td>
        <td><?= number_format($row['amount'], 2) ?> DH</td>
        <td><?= htmlspecialchars($row['transaction_date']) ?></td>
    </tr>

    <?php endwhile; ?>

</table>

<footer>
    <p>© 2026 FinTrack — Gestion de finances personnelles</p>
</footer>

</body>
</html>
