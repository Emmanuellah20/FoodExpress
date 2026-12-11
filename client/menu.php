
<?php
require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

$restaurant_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$restaurant_id) {
    header('Location: restaurants.php');
    exit;
}

// Vérifier que le restaurant existe et est accepté
$requete = $pdo->prepare(
    "SELECT * FROM restaurants
     WHERE id = ? AND statut = 'accepte'"
);
$requete->execute([$restaurant_id]);
$restaurant = $requete->fetch();

if (!$restaurant) {
    echo "Restaurant introuvable ou non disponible.";
    exit;
}

// Récupérer les plats disponibles
$requete = $pdo->prepare(
    "SELECT plats.*, categories.nom AS categorie
     FROM plats
     LEFT JOIN categories ON plats.categorie_id = categories.id
     WHERE plats.restaurant_id = ?
     AND plats.disponible = 1
     ORDER BY plats.nom ASC"
);

$requete->execute([$restaurant_id]);
$plats = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - <?= htmlspecialchars($restaurant['nom']) ?></title>
</head>
<body>

<h1>Menu de <?= htmlspecialchars($restaurant['nom']) ?></h1>

<p>
    Adresse :
    <?= htmlspecialchars($restaurant['adresse'] ?? '') ?>
</p>

<hr>

<h2>Nos plats</h2>

<?php if (count($plats) > 0): ?>

    <?php foreach ($plats as $plat): ?>

        <div>
            <h3><?= htmlspecialchars($plat['nom']) ?></h3>

            <p>
                <?= htmlspecialchars($plat['description'] ?? '') ?>
            </p>

            <p>
                Catégorie :
                <?= htmlspecialchars($plat['categorie'] ?? 'Sans catégorie') ?>
            </p>

            <p>
                Prix :
                <?= number_format($plat['prix'], 2, ',', ' ') ?> Ar
            </p>

            <form method="POST" action="panier.php">
    <input type="hidden" name="action" value="ajouter">

    <input type="hidden" name="restaurant_id"
           value="<?= $restaurant['id'] ?>">

    <input type="hidden" name="plat_id"
           value="<?= $plat['id'] ?>">

    <button type="submit">Ajouter au panier</button>
</form>
        </div>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>Aucun plat disponible dans ce restaurant pour le moment.</p>

<?php endif; ?>

<p><a href="restaurants.php">Retour aux restaurants</a></p>

</body>
</html>
