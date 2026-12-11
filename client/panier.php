
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$pdo = getPDO();

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (!isset($_SESSION['panier']['plats'])) {
    $_SESSION['panier'] = [
        'restaurant_id' => null,
        'plats' => []
    ];
}

$message = '';

// Ajouter un plat
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter') {

        $restaurant_id = (int) ($_POST['restaurant_id'] ?? 0);
        $plat_id = (int) ($_POST['plat_id'] ?? 0);

        $requete = $pdo->prepare(
            "SELECT * FROM plats
             WHERE id = ? AND restaurant_id = ? AND disponible = 1"
        );

        $requete->execute([$plat_id, $restaurant_id]);
        $plat = $requete->fetch();

        if (!$plat) {
            $message = "Ce plat n'est pas disponible.";
        } elseif (
            !empty($_SESSION['panier']['plats']) &&
            $_SESSION['panier']['restaurant_id'] !== $restaurant_id
        ) {
            $message = "Vous ne pouvez commander que dans un seul restaurant à la fois.";
        } else {

            $_SESSION['panier']['restaurant_id'] = $restaurant_id;

            if (!isset($_SESSION['panier']['plats'][$plat_id])) {
                $_SESSION['panier']['plats'][$plat_id] = 1;
            } else {
                $_SESSION['panier']['plats'][$plat_id]++;
            }

            $message = "Le plat a été ajouté au panier.";
        }
    }

    // Modifier la quantité
    elseif ($action === 'modifier') {

        $plat_id = (int) ($_POST['plat_id'] ?? 0);
        $quantite = (int) ($_POST['quantite'] ?? 1);

        if (isset($_SESSION['panier']['plats'][$plat_id])) {

            if ($quantite > 0) {
                $_SESSION['panier']['plats'][$plat_id] = $quantite;
            } else {
                unset($_SESSION['panier']['plats'][$plat_id]);
            }

            if (empty($_SESSION['panier']['plats'])) {
                $_SESSION['panier'] = [];
            }

            $message = "Panier mis à jour.";
        }
    }

    // Supprimer un plat
    elseif ($action === 'supprimer') {

        $plat_id = (int) ($_POST['plat_id'] ?? 0);

        unset($_SESSION['panier']['plats'][$plat_id]);

        if (empty($_SESSION['panier']['plats'])) {
            $_SESSION['panier'] = [];
        }

        $message = "Le plat a été supprimé.";
    }

    // Vider le panier
    elseif ($action === 'vider') {

        $_SESSION['panier'] = [];

        $message = "Votre panier est vide.";
    }
}

// Récupérer les plats du panier
$plats = [];
$total = 0;
$restaurant = null;

if (!empty($_SESSION['panier']['plats'])) {

    $restaurant_id = (int) $_SESSION['panier']['restaurant_id'];

    $requete = $pdo->prepare(
        "SELECT * FROM restaurants WHERE id = ? AND statut = 'accepte'"
    );

    $requete->execute([$restaurant_id]);
    $restaurant = $requete->fetch();

    $ids = array_keys($_SESSION['panier']['plats']);

    if (!empty($ids)) {

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $requete = $pdo->prepare(
            "SELECT * FROM plats
             WHERE id IN ($placeholders)
             AND restaurant_id = ?
             AND disponible = 1"
        );

        $requete->execute(array_merge($ids, [$restaurant_id]));
        $plats = $requete->fetchAll();

        foreach ($plats as $plat) {
            $quantite = (int) $_SESSION['panier']['plats'][$plat['id']];
            $total += $plat['prix'] * $quantite;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon panier - FoodExpress</title>
</head>

<body>

    <h1>Mon panier FoodExpress</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (empty($plats)): ?>

        <p>Votre panier est vide.</p>

        <a href="restaurants.php">Voir les restaurants</a>

    <?php else: ?>

        <?php if ($restaurant): ?>

            <h2>
                Restaurant :
                <?= htmlspecialchars($restaurant['nom']) ?>
            </h2>

        <?php endif; ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>Plat</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($plats as $plat): ?>

                    <?php
                    $quantite = (int) $_SESSION['panier']['plats'][$plat['id']];
                    $sous_total = $plat['prix'] * $quantite;
                    ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($plat['nom']) ?>
                        </td>

                        <td>
                            <?= number_format($plat['prix'], 2, ',', ' ') ?> Ar
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden" name="action" value="modifier">

                                <input type="hidden" name="plat_id"
                                       value="<?= $plat['id'] ?>">

                                <input type="number" name="quantite"
                                       value="<?= $quantite ?>" min="0">

                                <button type="submit">Modifier</button>

                            </form>

                        </td>

                        <td>
                            <?= number_format($sous_total, 2, ',', ' ') ?> Ar
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden" name="action" value="supprimer">

                                <input type="hidden" name="plat_id"
                                       value="<?= $plat['id'] ?>">

                                <button type="submit">Supprimer</button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

        <h2>
            Total :
            <?= number_format($total, 2, ',', ' ') ?> Ar
        </h2>

        <p>
            <a href="commander.php">
                <button type="button">Passer la commande</button>
            </a>
        </p>

        <form method="POST">

            <input type="hidden" name="action" value="vider">

            <button type="submit">Vider le panier</button>

        </form>

    <?php endif; ?>

    <p>
        <a href="restaurants.php">Retour aux restaurants</a>
    </p>

</body>
</html>
