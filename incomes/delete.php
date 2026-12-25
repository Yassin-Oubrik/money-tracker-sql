
<?php

require_once "../check_auth.php";
require_once "../connexion.php";

$user_id = $_SESSION["user_id"];

// Vérifier la méthode HTTP
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Récupérer l'ID
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}

// Supprimer uniquement le revenu de l'utilisateur connecté
$sql = "DELETE FROM transactions
        WHERE id = ?
        AND user_id = ?
        AND type = 'income'";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ii", $id, $user_id);

$stmt->execute();

$stmt->close();

header("Location: index.php");
exit;

?>
