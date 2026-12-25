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

<h1>Mes dépenses</h1>

<a href="create.php">Ajouter une dépense</a>

<table border="1">
    <tr>
        <th>Montant</th>
        <th>Description</th>
        <th>Date</th>
        <th>Catégorie</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($expenses as $expense): ?>

        <tr>
            <td><?= htmlspecialchars($expense["amount"]) ?></td>

            <td><?= htmlspecialchars($expense["description"]) ?></td>

            <td><?= htmlspecialchars($expense["transaction_date"]) ?></td>

            <td><?= htmlspecialchars($expense["category_name"]) ?></td>

            <td>
                <a href="edit.php?id=<?= $expense["id"] ?>">Modifier</a>

                <form action="delete.php" method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette dépense ?');">

                    <input type="hidden" name="id"
                           value="<?= $expense["id"] ?>">

                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>

    <?php endforeach; ?>

</table>