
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $categorie_id = $_POST['categorie_id'] ?? '';

    if ($nom === '' || $prix === '' || !is_numeric($prix) || $prix <= 0) {
        $message = "Veuillez saisir un nom et un prix valide.";
    } else {
        try {
            $requete = $pdo->prepare(
                "INSERT INTO plats
                (restaurant_id, categorie_id, nom, description, prix)
                VALUES (?, ?, ?, ?, ?)"
            );

            $requete->execute([
                $_SESSION['restaurant_id'],
                $categorie_id !== '' ? $categorie_id : null,
                $nom,
                $description,
                $prix
            ]);

            $message = "Le plat a été ajouté avec succès !";

        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout du plat.";
        }
    }
}

// Récupérer les catégories
$categories = $pdo->query(
    "SELECT * FROM categories ORDER BY nom"
)->fetchAll();

// Récupérer les plats du restaurant connecté
$requete = $pdo->prepare(
    "SELECT plats.*, categories.nom AS categorie
     FROM plats
     LEFT JOIN categories ON plats.categorie_id = categories.id
     WHERE plats.restaurant_id = ?
     ORDER BY plats.id DESC"
);

$requete->execute([$_SESSION['restaurant_id']]);
$plats = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des plats - FoodExpress</title>
</head>
<body>

<h1>Gestion de mes plats</h1>

<?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<h2>Ajouter un nouveau plat</h2>

<form method="POST">

    <label>Nom du plat :</label><br>
    <input type="text" name="nom" required>
    <br><br>

    <label>Description :</label><br>
    <textarea name="description"></textarea>
    <br><br>

    <label>Prix (Ar) :</label><br>
    <input type="number" name="prix" min="1" step="0.01" required>
    <br><br>

    <label>Catégorie :</label><br>
    <select name="categorie_id">
        <option value="">Choisir une catégorie</option>
        <?php foreach ($categories as $categorie): ?>
            <option value="<?= $categorie['id'] ?>">
                <?= htmlspecialchars($categorie['nom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <button type="submit">Ajouter le plat</button>

</form>

<hr>

<h2>Mes plats enregistrés</h2>

<?php if (count($plats) > 0): ?>

<table border="1" cellpadding="10">
    <tr>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Catégorie</th>
        <th>Disponibilité</th>
    </tr>

    <?php foreach ($plats as $plat): ?>
    <tr>
        <td><?= htmlspecialchars($plat['nom']) ?></td>
        <td><?= htmlspecialchars($plat['description'] ?? '') ?></td>
        <td><?= number_format($plat['prix'], 2, ',', ' ') ?> Ar</td>
        <td><?= htmlspecialchars($plat['categorie'] ?? 'Sans catégorie') ?></td>
        <td>
            <?= $plat['disponible'] ? 'Disponible' : 'Indisponible' ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php else: ?>
    <p>Vous n'avez pas encore ajouté de plats.</p>
<?php endif; ?>

<p><a href="dashboard.php">Retour au tableau de bord</a></p>

</body>
</html>
