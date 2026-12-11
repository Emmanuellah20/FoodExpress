
<?php
require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_responsable = trim($_POST['nom_responsable'] ?? '');
    $nom_restaurant = trim($_POST['nom_restaurant'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if (
        $nom_responsable === '' ||
        $nom_restaurant === '' ||
        $email === '' ||
        $mot_de_passe === ''
    ) {
        $message = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse email invalide.";
    } elseif (strlen($mot_de_passe) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($mot_de_passe !== $confirmation) {
        $message = "Les mots de passe ne correspondent pas.";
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
                $pdo->beginTransaction();

                $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                $requete = $pdo->prepare(
                    "INSERT INTO users
                    (nom, email, telephone, mot_de_passe, role)
                    VALUES (?, ?, ?, ?, 'restaurant')"
                );

                $requete->execute([
                    $nom_responsable,
                    $email,
                    $telephone,
                    $hash
                ]);

                $user_id = $pdo->lastInsertId();

                $requete = $pdo->prepare(
                    "INSERT INTO restaurants
                    (user_id, nom, description, adresse, telephone, statut)
                    VALUES (?, ?, ?, ?, ?, 'en_attente')"
                );

                $requete->execute([
                    $user_id,
                    $nom_restaurant,
                    $description,
                    $adresse,
                    $telephone
                ]);

                $pdo->commit();

                $message = "Votre demande a été envoyée avec succès. 
                Attendez la validation de l'administrateur.";
            }
        } catch (PDOException $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $message = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription restaurant - FoodExpress</title>
</head>
<body>

    <h1>Inscrire mon restaurant sur FoodExpress</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nom du responsable :</label><br>
        <input type="text" name="nom_responsable" required>
        <br><br>

        <label>Nom du restaurant :</label><br>
        <input type="text" name="nom_restaurant" required>
        <br><br>

        <label>Adresse email :</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Téléphone :</label><br>
        <input type="text" name="telephone">
        <br><br>

        <label>Adresse du restaurant :</label><br>
        <input type="text" name="adresse">
        <br><br>

        <label>Description :</label><br>
        <textarea name="description"></textarea>
        <br><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="mot_de_passe" minlength="8" required>
        <br><br>

        <label>Confirmer le mot de passe :</label><br>
        <input type="password" name="confirmation" required>
        <br><br>

        <button type="submit">Envoyer ma demande</button>

    </form>

    <p><a href="../index.php">Retour à l'accueil</a></p>

</body>
</html>
