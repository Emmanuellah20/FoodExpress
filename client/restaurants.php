
<?php
require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

// Récupérer uniquement les restaurants acceptés
$requete = $pdo->query(
    "SELECT * FROM restaurants
     WHERE statut = 'accepte'
     ORDER BY nom ASC"
);

$restaurants = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurants - FoodExpress</title>
</head>
<body>

<h1>Découvrez nos restaurants</h1>

<?php if (count($restaurants) > 0): ?>

    <?php foreach ($restaurants as $restaurant): ?>

        <div>
            <h2><?= htmlspecialchars($restaurant['nom']) ?></h2>

            <p>
                <?= htmlspecialchars($restaurant['description'] ?? '') ?>
            </p>

            <p>
                Adresse :
                <?= htmlspecialchars($restaurant['adresse'] ?? '') ?>
            </p>

            <p>
                Téléphone :
                <?= htmlspecialchars($restaurant['telephone'] ?? '') ?>
            </p>

            <a href="menu.php?id=<?= $restaurant['id'] ?>">
                Voir les plats
            </a>
        </div>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>Aucun restaurant disponible pour le moment.</p>

<?php endif; ?>

<p><a href="../index.php">Retour à l'accueil</a></p>

</body>
</html>
