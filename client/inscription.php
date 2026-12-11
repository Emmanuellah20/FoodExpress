
<?php
require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($nom === '' || $email === '' || $mot_de_passe === '') {
        $message = "Veuillez remplir tous les champs obligatoires.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Veuillez saisir une adresse email valide.";

    } elseif (strlen($mot_de_passe) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";

    } elseif ($mot_de_passe !== $confirmation) {
        $message = "Les deux mots de passe ne correspondent pas.";

    } else {
        try {
            $pdo = getPDO();

            $verification = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );
            $verification->execute([$email]);

            if ($verification->fetch()) {
                $message = "Cette adresse email est déjà utilisée.";

            } else {
                $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                $sql = "INSERT INTO users
                        (nom, email, telephone, mot_de_passe, role)
                        VALUES (?, ?, ?, ?, 'client')";

                $requete = $pdo->prepare($sql);
                $requete->execute([
                    $nom,
                    $email,
                    $telephone,
                    $hash
                ]);

                header('Location: connexion.php?inscription=success');
                exit;
            }

        } catch (PDOException $e) {
            $message = "Une erreur est survenue lors de l'inscription.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - FoodExpress</title>
</head>
<body>

    <h1>Créer un compte FoodExpress</h1>

    <?php if ($message !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Nom complet :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Adresse email :</label><br>
        <input type="email" name="email" required><br><br>

        <label>Téléphone :</label><br>
        <input type="text" name="telephone"><br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" required minlength="8"><br><br>

        <label>Confirmer le mot de passe :</label><br>
        <input type="password" name="confirmation" required><br><br>

        <button type="submit">Créer mon compte</button>

    </form>

</body>
</html>
