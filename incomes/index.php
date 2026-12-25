
<?php

require_once "../check_auth.php";
require_once "../connexion.php";

// ID de l'utilisateur connecté
$user_id = $_SESSION["user_id"];

// Récupérer les revenus de l'utilisateur
$sql = "SELECT
            t.id,
            t.amount,
            t.description,
            t.transaction_date,
            c.name AS category_name
        FROM transactions t
        INNER JOIN categories c ON t.category_id = c.id
        WHERE t.user_id = ?
        AND t.type = 'income'
        ORDER BY t.transaction_date DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$incomes = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes revenus</title>
</head>
<body>

    <h1>Mes revenus</h1>

    <a href="create.php">Ajouter un revenu</a>

    <?php if (count($incomes) > 0): ?>

        <table border="1" cellpadding="10">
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

                <?php foreach ($incomes as $income): ?>

                    <tr>
                        <td><?= htmlspecialchars($income["amount"]) ?></td>

                        <td><?= htmlspecialchars($income["description"]) ?></td>

                        <td><?= htmlspecialchars($income["transaction_date"]) ?></td>

                        <td><?= htmlspecialchars($income["category_name"]) ?></td>

                        <td>
                            <a href="edit.php?id=<?= $income["id"] ?>">Modifier</a>

                           <form action="delete.php" method="POST"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer ce revenu ?');">
                               <input type="hidden" name="id" value="<?= $income["id"] ?>">
                                <button type="submit">Supprimer</button>

                           </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php else: ?>

        <p>Aucun revenu trouvé.</p>

    <?php endif; ?>

</body>
</html>
