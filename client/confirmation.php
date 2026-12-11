
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header('Location: connexion.php');
    exit;
}

$pdo = getPDO();

$commande_id = (int) ($_GET['id'] ?? 0);

$requete = $pdo->prepare(
    "SELECT commandes.*, restaurants.nom AS restaurant_nom,
            paiements.mode_paiement, paiements.statut AS paiement_statut
     FROM commandes
     JOIN restaurants ON commandes.restaurant_id = restaurants.id
     LEFT JOIN paiements ON commandes.id = paiements.commande_id
     WHERE commandes.id = ? AND commandes.client_id = ?"
);

$requete->execute([$commande_id, $_SESSION['user_id']]);
$commande = $requete->fetch();

if (!$commande) {
    exit("Commande introuvable.");
}

$requete_details = $pdo->prepare(
    "SELECT details_commande.*, plats.nom
     FROM details_commande
     JOIN plats ON details_commande.plat_id = plats.id
     WHERE details_commande.commande_id = ?"
);

$requete_details->execute([$commande_id]);
$details = $requete_details->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation - FoodExpress</title>
</head>
<body>

    <h1>Commande confirmée !</h1>

    <p>Merci pour votre commande sur FoodExpress.</p>

    <h2>Informations de la commande</h2>

    <p><strong>Numéro :</strong> <?= $commande['id'] ?></p>

    <p><strong>Restaurant :</strong>
        <?= htmlspecialchars($commande['restaurant_nom']) ?>
    </p>

    <p><strong>Adresse de livraison :</strong>
        <?= htmlspecialchars($commande['adresse_livraison']) ?>
    </p>

    <p><strong>Statut :</strong>
        <?= htmlspecialchars($commande['statut']) ?>
    </p>

    <p><strong>Mode de paiement :</strong>
        <?= $commande['mode_paiement'] === 'especes'
            ? 'Espèces à la livraison'
            : 'Mobile Money' ?>
    </p>

    <h2>Détails des plats</h2>

    <ul>
        <?php foreach ($details as $detail): ?>
            <li>
                <?= htmlspecialchars($detail['nom']) ?>
                - Quantité : <?= $detail['quantite'] ?>
                - <?= number_format($detail['prix_unitaire'] * $detail['quantite'], 2, ',', ' ') ?> Ar
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>
        Total : <?= number_format($commande['montant_total'], 2, ',', ' ') ?> Ar
    </h2>

    <p>Votre commande est enregistrée. Vous pourrez suivre son évolution.</p>

    <p><a href="restaurants.php">Retour aux restaurants</a></p>

</body>
</html>
