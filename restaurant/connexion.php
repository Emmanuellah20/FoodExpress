
<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $mot_de_passe === '') {
        $message = "Veuillez remplir tous les champs.";
    } else {
        try {
            $pdo = getPDO();

            $requete = $pdo->prepare(
                "SELECT
                    users.id AS user_id,
                    users.nom AS nom_utilisateur,
                    users.email,
                    users.mot_de_passe,
                    restaurants.id AS restaurant_id,
                    restaurants.nom AS nom_restaurant,
                    restaurants.statut
                 FROM users
                 INNER JOIN restaurants
                    ON users.id = restaurants.user_id
                 WHERE users.email = ?
                   AND users.role = 'restaurant'
                 LIMIT 1"
            );

            $requete->execute([$email]);
            $restaurant = $requete->fetch(PDO::FETCH_ASSOC);

            if (
                $restaurant &&
                password_verify(
                    $mot_de_passe,
                    $restaurant['mot_de_passe']
                )
            ) {
                if ($restaurant['statut'] !== 'accepte') {
                    $message = "Votre restaurant n'a pas encore été accepté par l'administrateur.";
                } else {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $restaurant['user_id'];
                    $_SESSION['nom'] = $restaurant['nom_restaurant'];
                    $_SESSION['role'] = 'restaurant';
                    $_SESSION['restaurant_id'] = $restaurant['restaurant_id'];

                    header('Location: dashboard.php');
                    exit;
                }
            } else {
                $message = "Email ou mot de passe incorrect.";
            }

        } catch (PDOException $e) {
            $message = "Une erreur est survenue lors de la connexion.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion restaurant - FoodExpress</title>
</head>
<body>

    <h1>Connexion Restaurant FoodExpress</h1>

    <?php if ($message !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Adresse email :</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" required>
        <br><br>

        <button type="submit">Se connecter</button>
    </form>

    <p>
        Vous n'avez pas encore de compte ?
        <a href="inscription.php">Inscrire votre restaurant</a>
    </p>

    <p><a href="../index.php">Retour à l'accueil</a></p>

</body>
</html>
