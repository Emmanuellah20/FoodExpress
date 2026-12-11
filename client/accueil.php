
<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'client'
) {
    header('Location: connexion.php');
    exit;
}

$nom = $_SESSION['nom'] ?? 'Client';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace client - FoodExpress</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        header {
            background: #e85d04;
            color: white;
            text-align: center;
            padding: 25px;
        }

        nav {
            background: #333;
            padding: 15px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 12px;
        }

        nav a:hover {
            color: orange;
        }

        main {
            text-align: center;
            padding: 60px 15px;
            min-height: 300px;
        }

        .bouton {
            display: inline-block;
            background: #e85d04;
            color: white;
            padding: 13px 22px;
            margin: 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

<header>
    <h1>FoodExpress</h1>
    <p>Espace client</p>
</header>

<nav>
    <a href="../index.php">Accueil général</a>
    <a href="accueil.php">Mon compte</a>
    <a href="restaurants.php">Restaurants</a>
    <a href="panier.php">Mon panier</a>
    <a href="deconnexion.php">Déconnexion</a>
</nav>

<main>
    <h1>Bienvenue, <?= htmlspecialchars($nom) ?> !</h1>

    <p>Découvrez nos restaurants et commandez vos plats préférés.</p>

    <a class="bouton" href="restaurants.php">
        Voir les restaurants
    </a>

    <a class="bouton" href="panier.php">
        Consulter mon panier
    </a>
</main>

<footer>
    <p>&copy; 2026 FoodExpress - Tous droits réservés.</p>
</footer>

</body>
</html>
