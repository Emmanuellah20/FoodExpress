
<?php

session_start();

// Vérifier que la session est celle d'un administrateur
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {

    $_SESSION = [];
    session_destroy();
}

// Retourner à la connexion administrateur
header('Location: connexion.php');
exit;

?>
