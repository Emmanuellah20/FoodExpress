
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Vérifier la connexion du restaurant
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['restaurant_id']) ||
    $_SESSION['role'] !== 'restaurant'
) {
    header('Location: connexion.php');
    exit;
}

$pdo = getPDO();

// Récupérer les informations du restaurant
$requete = $pdo->prepare(
    "SELECT * FROM restaurants WHERE id = ? AND user_id = ?"
);

$requete->execute([
    $_SESSION['restaurant_id'],
    $_SESSION['user_id']
]);

$restaurant = $requete->fetch();

if (!$restaurant || $restaurant['statut'] !== 'accepte') {
    $_SESSION = [];
    session_destroy();
    header('Location: connexion.php');
    exit;
}

// Compter les plats du restaurant
$requete = $pdo->prepare(
    "SELECT COUNT(*) FROM plats WHERE restaurant_id = ?"
);
$requete->execute([$restaurant['id']]);
$total_plats = $requete->fetchColumn();

// Compter les commandes du restaurant
$requete = $pdo->prepare(
    "SELECT COUNT(*) FROM commandes WHERE restaurant_id = ?"
);
$requete->execute([$restaurant['id']]);
$total_commandes = $requete->fetchColumn();

// Compter les commandes en attente
$requete = $pdo->prepare(
    "SELECT COUNT(*) FROM commandes
     WHERE restaurant_id = ? AND statut = 'en_attente'"
);
$requete->execute([$restaurant['id']]);
$commandes_attente = $requete->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - FoodExpress</title>
</head>
<body>

    <h1>Espace restaurant FoodExpress</h1>

    <h2>
        Bienvenue,
        <?= htmlspecialchars($restaurant['nom']) ?> !
    </h2>

    <p>
        Statut :
        <?= htmlspecialchars($restaurant['statut']) ?>
    </p>

    <h2>Statistiques</h2>

    <p>Nombre de plats : <?= $total_plats ?></p>

    <p>Nombre total de commandes : <?= $total_commandes ?></p>

    <p>Commandes en attente : <?= $commandes_attente ?></p>

    <h2>Gestion du restaurant</h2>

    <ul>
        <li><a href="plats.php">Gérer mes plats</a></li>
        <li><a href="commandes.php">Voir mes commandes</a></li>
    </ul>

    <p>
        <a href="deconnexion.php">Se déconnecter</a>
    </p>

</body>
</html>
