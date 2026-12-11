
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'client'
) {
    header('Location: connexion.php?redirect=mes_commandes.php');
    exit;
}

$pdo = getPDO();

$requete = $pdo->prepare(
    "SELECT commandes.*, restaurants.nom AS restaurant_nom
     FROM commandes
     JOIN restaurants ON commandes.restaurant_id = restaurants.id
     WHERE commandes.client_id = ?
     ORDER BY commandes.date_commande DESC"
);

$requete->execute([$_SESSION['user_id']]);
$commandes = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes commandes - FoodExpress</title>
</head>

<body>

    <h1>Mes commandes</h1>

    <p>
        <a href="../index.php">Accueil général</a> |
        <a href="accueil.php">Mon compte</a> |
        <a href="restaurants.php">Restaurants</a> |
        <a href="panier.php">Mon panier</a> |
        <a href="deconnexion.php">Déconnexion</a>
    </p>

    <?php if (empty($commandes)): ?>

        <p>Vous n'avez pas encore passé de commande.</p>

        <a href="restaurants.php">Découvrir les restaurants</a>

    <?php else: ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Restaurant</th>
                    <th>Date</th>
                    <th>Adresse</th>
                    <th>Montant</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($commandes as $commande): ?>

                    <tr>
                        <td><?= $commande['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($commande['restaurant_nom']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($commande['date_commande']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($commande['adresse_livraison']) ?>
                        </td>

                        <td>
                            <?= number_format($commande['montant_total'], 2, ',', ' ') ?> Ar
                        </td>

                        <td>
                            <?= htmlspecialchars($commande['statut']) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>
</html>
