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

<h1>Mes catégories</h1>

<a href="create.php">Ajouter une catégorie</a>

<table border="1">

    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Type</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($categories as $category): ?>

        <tr>

            <td><?= $category["id"] ?></td>

            <td>
                <?= htmlspecialchars($category["name"]) ?>
            </td>

            <td>
                <?= $category["user_id"] === null
                    ? "Globale"
                    : "Personnelle" ?>
            </td>

            <td>

                <?php if ($category["user_id"] !== null): ?>

                    <a href="edit.php?id=<?= $category["id"] ?>">
                        Modifier
                    </a>

               <form action="delete.php" method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">

               <input type="hidden" name="id"
                 value="<?= $category["id"] ?>">

                <button type="submit">Supprimer</button>

               </form>

                <?php else: ?>

                    Catégorie commune

                <?php endif; ?>

            </td>

        </tr>

    <?php endforeach; ?>

</table>