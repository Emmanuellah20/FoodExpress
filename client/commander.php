
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header('Location: connexion.php');
    exit;
}

$pdo = getPDO();
$message = '';

if (empty($_SESSION['panier']['plats'])) {
    header('Location: panier.php');
    exit;
}

$restaurant_id = (int) $_SESSION['panier']['restaurant_id'];

// Vérifier le restaurant
$requete = $pdo->prepare(
    "SELECT * FROM restaurants
     WHERE id = ? AND statut = 'accepte'"
);
$requete->execute([$restaurant_id]);
$restaurant = $requete->fetch();

if (!$restaurant) {
    $_SESSION['panier'] = [];
    exit("Ce restaurant n'est plus disponible.");
}

// Récupérer les plats du panier depuis la base de données
$ids = array_keys($_SESSION['panier']['plats']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$requete = $pdo->prepare(
    "SELECT * FROM plats
     WHERE id IN ($placeholders)
     AND restaurant_id = ?
     AND disponible = 1"
);
$requete->execute(array_merge($ids, [$restaurant_id]));
$plats = $requete->fetchAll();

if (count($plats) !== count($ids)) {
    exit("Un ou plusieurs plats ne sont plus disponibles. Veuillez vérifier votre panier.");
}

$total = 0;

foreach ($plats as $plat) {
    $quantite = (int) $_SESSION['panier']['plats'][$plat['id']];
    $total += $plat['prix'] * $quantite;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adresse = trim($_POST['adresse_livraison'] ?? '');
    $mode_paiement = $_POST['mode_paiement'] ?? '';

    if ($adresse === '') {
        $message = "Veuillez saisir votre adresse de livraison.";
    } elseif (!in_array($mode_paiement, ['especes', 'mobile_money'], true)) {
        $message = "Veuillez choisir un mode de paiement valide.";
    } else {
        try {
            $pdo->beginTransaction();

            // Créer la commande
            $requete = $pdo->prepare(
                "INSERT INTO commandes
                (client_id, restaurant_id, adresse_livraison, montant_total)
                VALUES (?, ?, ?, ?)"
            );

            $requete->execute([
                $_SESSION['user_id'],
                $restaurant_id,
                $adresse,
                $total
            ]);

            $commande_id = $pdo->lastInsertId();

            // Enregistrer les détails de la commande
            $requete_detail = $pdo->prepare(
                "INSERT INTO details_commande
                (commande_id, plat_id, quantite, prix_unitaire)
                VALUES (?, ?, ?, ?)"
            );

            foreach ($plats as $plat) {
                $quantite = (int) $_SESSION['panier']['plats'][$plat['id']];

                $requete_detail->execute([
                    $commande_id,
                    $plat['id'],
                    $quantite,
                    $plat['prix']
                ]);
            }

            // Enregistrer le paiement
            $requete_paiement = $pdo->prepare(
                "INSERT INTO paiements
                (commande_id, mode_paiement, montant, statut)
                VALUES (?, ?, ?, 'en_attente')"
            );

            $requete_paiement->execute([
                $commande_id,
                $mode_paiement,
                $total
            ]);

            // Ajouter le premier statut dans l'historique
            $historique = $pdo->prepare(
                "INSERT INTO suivi_commandes
                (commande_id, statut, commentaire)
                VALUES (?, 'en_attente', 'Commande créée par le client')"
            );

            $historique->execute([$commande_id]);

            $pdo->commit();

            $_SESSION['panier'] = [];

            header('Location: confirmation.php?id=' . $commande_id);
            exit;

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $message = "Une erreur est survenue lors de la commande. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valider ma commande - FoodExpress</title>
</head>
<body>

<h1>Valider ma commande</h1>

<h2>Restaurant : <?= htmlspecialchars($restaurant['nom']) ?></h2>

<h2>Résumé de la commande</h2>

<ul>
    <?php foreach ($plats as $plat): ?>
        <?php
        $quantite = (int) $_SESSION['panier']['plats'][$plat['id']];
        $sous_total = $plat['prix'] * $quantite;
        ?>
        <li>
            <?= htmlspecialchars($plat['nom']) ?>
            - Quantité : <?= $quantite ?>
            - <?= number_format($sous_total, 2, ',', ' ') ?> Ar
        </li>
    <?php endforeach; ?>
</ul>

<h2>Total : <?= number_format($total, 2, ',', ' ') ?> Ar</h2>

<?php if ($message !== ''): ?>
    <p style="color:red;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">

    <label>Adresse de livraison :</label><br>
    <textarea name="adresse_livraison" required></textarea>
    <br><br>

    <label>Mode de paiement :</label><br>

    <select name="mode_paiement" required>
        <option value="">Choisir un paiement</option>
        <option value="especes">Espèces à la livraison</option>
        <option value="mobile_money">Mobile Money</option>
    </select>

    <br><br>

    <button type="submit">Confirmer ma commande</button>

</form>

<p><a href="panier.php">Retour au panier</a></p>

</body>
</html>
