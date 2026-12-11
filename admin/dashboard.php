
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: connexion.php');
    exit;
}

$pdo = getPDO();

// Traitement de l'acceptation ou du refus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $restaurant_id = (int) ($_POST['restaurant_id'] ?? 0);
    $nouveau_statut = $_POST['statut'] ?? '';

    if ($restaurant_id > 0 && in_array($nouveau_statut, ['accepte', 'refuse'], true)) {
        $requete = $pdo->prepare(
            "UPDATE restaurants SET statut = ? WHERE id = ?"
        );
        $requete->execute([$nouveau_statut, $restaurant_id]);
    }

    header('Location: dashboard.php');
    exit;
}

// Statistiques
$total = $pdo->query("SELECT COUNT(*) FROM restaurants")->fetchColumn();

$en_attente = $pdo->query(
    "SELECT COUNT(*) FROM restaurants WHERE statut = 'en_attente'"
)->fetchColumn();

// Liste des restaurants
$requete = $pdo->query(
    "SELECT * FROM restaurants ORDER BY date_creation DESC"
);
$restaurants = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - FoodExpress</title>
</head>
<body>

<h1>Tableau de bord FoodExpress</h1>

<p>Bienvenue, <?= htmlspecialchars($_SESSION['nom']) ?> !</p>

<h2>Statistiques</h2>
<p>Nombre total de restaurants : <?= $total ?></p>
<p>Restaurants en attente : <?= $en_attente ?></p>

<h2>Liste des restaurants</h2>

<?php if (count($restaurants) > 0): ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Téléphone</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($restaurants as $restaurant): ?>
    <tr>
        <td><?= $restaurant['id'] ?></td>
        <td><?= htmlspecialchars($restaurant['nom']) ?></td>
        <td><?= htmlspecialchars($restaurant['adresse'] ?? '') ?></td>
        <td><?= htmlspecialchars($restaurant['telephone'] ?? '') ?></td>
        <td><?= htmlspecialchars($restaurant['statut']) ?></td>
        <td>
            <?php if ($restaurant['statut'] === 'en_attente'): ?>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="restaurant_id"
                           value="<?= $restaurant['id'] ?>">
                    <input type="hidden" name="statut" value="accepte">
                    <button type="submit">Accepter</button>
                </form>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="restaurant_id"
                           value="<?= $restaurant['id'] ?>">
                    <input type="hidden" name="statut" value="refuse">
                    <button type="submit">Refuser</button>
                </form>

            <?php else: ?>
                Aucune action nécessaire
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php else: ?>
    <p>Aucun restaurant inscrit pour le moment.</p>
<?php endif; ?>

<p><a href="deconnexion.php">Se déconnecter</a></p>

</body>
</html>
