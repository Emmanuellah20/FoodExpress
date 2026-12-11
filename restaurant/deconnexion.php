
<?php
session_start();

// Supprimer toutes les données de connexion
$_SESSION = array();

// Détruire la session
session_destroy();

// Retourner à la connexion restaurant
header('Location: connexion.php');
exit;
?>
