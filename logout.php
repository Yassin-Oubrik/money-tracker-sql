
<?php

session_start();

// Supprimer toutes les variables de session
session_unset();

// Détruire la session
session_destroy();

// Retourner vers la page login
header("Location: login.php");
exit;

?>
