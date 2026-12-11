
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$message = '';

if (isset($_GET['inscription']) && $_GET['inscription'] === 'success') {
    $message = "Votre compte a été créé. Vous pouvez vous connecter.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $mot_de_passe === '') {
        $message = "Veuillez remplir tous les champs.";

    } else {
        try {
            $pdo = getPDO();

            $requete = $pdo->prepare(
                "SELECT * FROM users WHERE email = ? AND role = 'client'"
            );

            $requete->execute([$email]);
            $utilisateur = $requete->fetch();

            if ($utilisateur && password_verify(
                $mot_de_passe,
                $utilisateur['mot_de_passe']
            )) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $utilisateur['id'];
                $_SESSION['nom'] = $utilisateur['nom'];
                $_SESSION['role'] = $utilisateur['role'];

                // Redirection vers la page demandée
                $destination = $_GET['redirect'] ?? '';

                if ($destination === 'mes_commandes.php') {
                    header('Location: mes_commandes.php');
                } else {
                    header('Location: accueil.php');
                }

                exit;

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
    <title>Connexion - FoodExpress</title>
</head>
<body>

    <h1>Connexion à FoodExpress</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Adresse email :</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" required><br><br>

        <button type="submit">Se connecter</button>

    </form>

    <p>
        Vous n'avez pas de compte ?
        <a href="inscription.php">Créer un compte</a>
    </p>

</body>
</html>
