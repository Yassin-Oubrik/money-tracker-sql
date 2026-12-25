<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

$sql = "SELECT t.id, t.amount, t.description,
               t.transaction_date,
               c.name AS category_name
        FROM transactions t
        INNER JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        AND t.type = 'expense'
        ORDER BY t.transaction_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$expenses = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes dépenses</title>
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

    <h1>Mes <span>depense</span></h1>

    <p>Consultez vos depense.</p>

</header>
    <div class="expense-container">

        <h1>Mes dépenses</h1>

        <a href="create.php" class="expense-add">
            + Ajouter une dépense
        </a>

        <?php if (count($expenses) > 0): ?>

            <table class="expense-table">

                <thead>
                    <tr>
                        <th>Montant</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Catégorie</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($expenses as $expense): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($expense["amount"]) ?> DH
                            </td>

                            <td>
                                <?= htmlspecialchars($expense["description"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($expense["transaction_date"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($expense["category_name"]) ?>
                            </td>

                            <td>
                                <div class="expense-actions">

                                    <a
                                        href="edit.php?id=<?= $expense["id"] ?>"
                                        class="expense-edit"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette dépense ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $expense["id"] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="expense-delete"
                                        >
                                            Supprimer
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <p class="expense-empty">
                Aucune dépense trouvée.
            </p>

        <?php endif; ?>

    </div>

</body>
</html>