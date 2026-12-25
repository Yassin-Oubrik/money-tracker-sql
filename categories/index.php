<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

// Récupérer les catégories globales et personnelles
$sql = "SELECT id, name, user_id
        FROM categories
        WHERE user_id IS NULL OR user_id = ?
        ORDER BY name ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$categories = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes catégories</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
  <header class="haut">

    <nav class="navbar">

        <h2>Fin<span>Track</span></h2>

        <ul>
            <li>
                <a href="../transaction.php">Accueil</a>
            </li>

            <li>
                <a href="../transactions.php">Transactions</a>
            </li>

            <li>
                <a href="../incomes/index.php" class="active">Revenus</a>
            </li>

            <li>
                <a href="../expenses/index.php">Dépenses</a>
            </li>

            <li>
                <a href="../categories/index.php">Catégories</a>
            </li>

            <li>
                <a href="../logout.php" class="logout-btn">
                    Déconnexion
                </a>
            </li>
        </ul>

    </nav>

    <h1>Mes <span>categoeies</span></h1>

    <p>Consultez vos categories.</p>

</header>
    <div class="category-container">

        <h1>Mes catégories</h1>

        <a href="create.php" class="category-add">
            + Ajouter une catégorie
        </a>

        <table class="category-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($categories as $category): ?>

                    <tr>

                        <td>
                            <?= $category["id"] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($category["name"]) ?>
                        </td>

                        <td>

                            <?php if ($category["user_id"] === null): ?>

                                <span class="category-type category-global">
                                    Globale
                                </span>

                            <?php else: ?>

                                <span class="category-type category-personal">
                                    Personnelle
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($category["user_id"] !== null): ?>

                                <div class="category-actions">

                                    <a
                                        href="edit.php?id=<?= $category["id"] ?>"
                                        class="category-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $category["id"] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="category-delete"
                                        >
                                            Supprimer
                                        </button>

                                    </form>

                                </div>

                            <?php else: ?>

                                <span class="category-common">
                                    Catégorie commune
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>
</html>