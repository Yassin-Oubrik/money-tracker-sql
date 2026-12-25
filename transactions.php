
<?php

require_once "check_auth.php";
require_once "connexion.php";

$user_id = $_SESSION["user_id"];

// Récupérer le mot recherché
$search = trim($_GET["search"] ?? "");
// Récupérer les filtres
$type = $_GET["type"] ?? "";
$category_id = $_GET["category_id"] ?? "";
$date_debut = $_GET["date_debut"] ?? "";
$date_fin = $_GET["date_fin"] ?? "";

// Récupérer les catégories
$sql_categories = "SELECT id, name
                   FROM categories
                   WHERE user_id IS NULL OR user_id = ?
                   ORDER BY name ASC";

$stmt_categories = $conn->prepare($sql_categories);
$stmt_categories->bind_param("i", $user_id);
$stmt_categories->execute();

$result_categories = $stmt_categories->get_result();
$categories = $result_categories->fetch_all(MYSQLI_ASSOC);

$stmt_categories->close();

// Liste des transactions
$sql = "SELECT transactions.*, categories.name AS categorie
        FROM transactions
        INNER JOIN categories
        ON transactions.category_id = categories.id
        WHERE transactions.user_id = ?";

$params = [$user_id];
$types = "i";

// Search
if ($search !== "") {
    $sql .= " AND transactions.description LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

// Filter par type
if ($type === "income" || $type === "expense") {
    $sql .= " AND transactions.type = ?";
    $params[] = $type;
    $types .= "s";
}

// Filter par catégorie
if ($category_id !== "" && ctype_digit((string)$category_id)) {
    $sql .= " AND transactions.category_id = ?";
    $params[] = (int)$category_id;
    $types .= "i";
}

// Filter par date de début
if ($date_debut !== "") {
    $sql .= " AND transactions.transaction_date >= ?";
    $params[] = $date_debut;
    $types .= "s";
}

// Filter par date de fin
if ($date_fin !== "") {
    $sql .= " AND transactions.transaction_date <= ?";
    $params[] = $date_fin;
    $types .= "s";
}

// Sorting
$sort = $_GET["sort"] ?? "date_desc";

if ($sort === "date_asc") {
    $sql .= " ORDER BY transaction_date ASC, transactions.id ASC";
} elseif ($sort === "amount_asc") {
    $sql .= " ORDER BY amount ASC";
} elseif ($sort === "amount_desc") {
    $sql .= " ORDER BY amount DESC";
} else {
    $sql .= " ORDER BY transaction_date DESC, transactions.id DESC";
}

// Préparer et exécuter
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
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

    <h1>Mes <span>Transactions</span></h1>

    <p>Consultez vos revenus et vos dépenses.</p>

</header>


<form method="GET" action="transactions.php" class="filtres">

    <!-- Recherche -->
    <div class="filtre-champ">
        <label for="search">Recherche</label>

        <input
            type="text"
            id="search"
            name="search"
            placeholder="Rechercher une description"
            value="<?= htmlspecialchars($search) ?>"
        >
    </div>

    <!-- Type -->
    <div class="filtre-champ">
        <label for="type">Type</label>

        <select name="type" id="type">
            <option value="">Tous les types</option>

            <option value="income"
                <?= $type === "income" ? "selected" : "" ?>>
                Revenus
            </option>

            <option value="expense"
                <?= $type === "expense" ? "selected" : "" ?>>
                Dépenses
            </option>
        </select>
    </div>

    <!-- Catégorie -->
    <div class="filtre-champ">
        <label for="category_id">Catégorie</label>

        <select name="category_id" id="category_id">
            <option value="">Toutes les catégories</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category["id"] ?>"
                    <?= (string)$category_id === (string)$category["id"] ? "selected" : "" ?>>
                    <?= htmlspecialchars($category["name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Date début -->
    <div class="filtre-champ">
        <label for="date_debut">Date de début</label>

        <input
            type="date"
            id="date_debut"
            name="date_debut"
            value="<?= htmlspecialchars($date_debut) ?>"
        >
    </div>

    <!-- Date fin -->
    <div class="filtre-champ">
        <label for="date_fin">Date de fin</label>

        <input
            type="date"
            id="date_fin"
            name="date_fin"
            value="<?= htmlspecialchars($date_fin) ?>"
        >
    </div>

    <!-- Tri -->
    <div class="filtre-champ">
        <label for="sort">Tri</label>

        <select name="sort" id="sort">
            <option value="date_desc"
                <?= $sort === "date_desc" ? "selected" : "" ?>>
                Date : plus récente
            </option>

            <option value="date_asc"
                <?= $sort === "date_asc" ? "selected" : "" ?>>
                Date : plus ancienne
            </option>

            <option value="amount_asc"
                <?= $sort === "amount_asc" ? "selected" : "" ?>>
                Montant : croissant
            </option>

            <option value="amount_desc"
                <?= $sort === "amount_desc" ? "selected" : "" ?>>
                Montant : décroissant
            </option>
        </select>
    </div>

    <!-- Boutons -->
    <div class="filtre-actions">
        <button type="submit">Appliquer les filtres</button>

        <a href="transactions.php">Réinitialiser</a>
    </div>

</form>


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
