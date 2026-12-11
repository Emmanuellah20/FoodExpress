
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
                "SELECT * FROM users WHERE email = ? AND role = 'admin'"
            );

            $requete->execute([$email]);
            $admin = $requete->fetch();

            if ($admin && password_verify(
                $mot_de_passe,
                $admin['mot_de_passe']
            )) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['nom'] = $admin['nom'];
                $_SESSION['role'] = 'admin';

                header('Location: dashboard.php');
                exit;

            } else {
                $message = "Email ou mot de passe incorrect.";
            }

        } catch (PDOException $e) {
            $message = "Erreur lors de la connexion.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion administrateur - FoodExpress</title>
</head>
<body>

    <h1>Espace administrateur FoodExpress</h1>

    <?php if ($message !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Adresse email :</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" required><br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>
