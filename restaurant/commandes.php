
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['restaurant_id']) ||
    $_SESSION['role'] !== 'restaurant'
) {
    header('Location: connexion.php');
    exit;
}

$pdo = getPDO();
$message = '';

$statuts_autorises = [
    'confirmee',
    'en_preparation',
    'prete',
    'en_livraison',
    'livree',
    'annulee'
];

// Modifier le statut d'une commande
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commande_id = (int) ($_POST['commande_id'] ?? 0);
    $nouveau_statut = $_POST['statut'] ?? '';

    if ($commande_id > 0 && in_array($nouveau_statut, $statuts_autorises, true)) {
        $requete = $pdo->prepare(
            "UPDATE commandes
             SET statut = ?
             WHERE id = ? AND restaurant_id = ?"
        );

        $requete->execute([
            $nouveau_statut,
            $commande_id,
            $_SESSION['restaurant_id']
        ]);

        if ($requete->rowCount() > 0) {
            // Enregistrer le changement dans l'historique
            $historique = $pdo->prepare(
                "INSERT INTO suivi_commandes
                 (commande_id, statut, commentaire)
                 VALUES (?, ?, ?)"
            );

            $historique->execute([
                $commande_id,
                $nouveau_statut,
                'Statut modifié par le restaurant'
            ]);

            $message = "Le statut de la commande a été modifié.";
        } else {
            $message = "Commande introuvable ou statut inchangé.";
        }
    } else {
        $message = "Informations de commande invalides.";
    }
}

// Récupérer les commandes du restaurant
$requete = $pdo->prepare(
    "SELECT commandes.*, users.nom AS nom_client,
            users.telephone AS telephone_client
     FROM commandes
     INNER JOIN users ON commandes.client_id = users.id
     WHERE commandes.restaurant_id = ?
     ORDER BY commandes.date_commande DESC"
);

$requete->execute([$_SESSION['restaurant_id']]);
$commandes = $requete->fetchAll();

// Préparer la récupération des détails
$details_requete = $pdo->prepare(
    "SELECT details_commande.*, plats.nom AS nom_plat
     FROM details_commande
     INNER JOIN plats ON details_commande.plat_id = plats.id
     WHERE details_commande.commande_id = ?"
);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - FoodExpress</title>
</head>
<body>

<h1>Gestion des commandes</h1>

<?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<?php if (count($commandes) > 0): ?>

    <?php foreach ($commandes as $commande): ?>

        <h2>Commande numéro <?= $commande['id'] ?></h2>

        <p>
            Client : <?= htmlspecialchars($commande['nom_client']) ?>
        </p>

        <p>
            Téléphone : <?= htmlspecialchars($commande['telephone_client'] ?? '') ?>
        </p>

        <p>
            Adresse de livraison :
            <?= htmlspecialchars($commande['adresse_livraison']) ?>
        </p>

        <p>
            Montant total :
            <?= number_format($commande['montant_total'], 2, ',', ' ') ?> Ar
        </p>

        <p>
            Date :
            <?= htmlspecialchars($commande['date_commande']) ?>
        </p>

        <p>
            Statut :
            <strong><?= htmlspecialchars($commande['statut']) ?></strong>
        </p>

        <h3>Plats commandés</h3>

        <?php
        $details_requete->execute([$commande['id']]);
        $details = $details_requete->fetchAll();
        ?>

        <ul>
            <?php foreach ($details as $detail): ?>
                <li>
                    <?= htmlspecialchars($detail['nom_plat']) ?>
                    — Quantité : <?= $detail['quantite'] ?>
                    — Prix : <?= number_format($detail['prix_unitaire'], 2, ',', ' ') ?> Ar
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if ($commande['statut'] !== 'livree' && $commande['statut'] !== 'annulee'): ?>

            <form method="POST">
                <input type="hidden" name="commande_id"
                       value="<?= $commande['id'] ?>">

                <label>Modifier le statut :</label>

                <select name="statut" required>
                    <?php foreach ($statuts_autorises as $statut): ?>
                        <option value="<?= $statut ?>"
                            <?= $commande['statut'] === $statut ? 'selected' : '' ?>>
                            <?= htmlspecialchars($statut) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Mettre à jour</button>
            </form>

        <?php endif; ?>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>Aucune commande reçue pour le moment.</p>

<?php endif; ?>

<p><a href="dashboard.php">Retour au tableau de bord</a></p>

</body>
</html>
