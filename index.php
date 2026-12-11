
<?php
session_start();

require_once __DIR__ . '/config/database.php';

$pdo = getPDO();

// Récupérer uniquement les restaurants acceptés
$requete = $pdo->query(
    "SELECT id, nom, description, adresse, image
     FROM restaurants
     WHERE statut = 'accepte'
     ORDER BY date_creation DESC"
);

$restaurants = $requete->fetchAll();

// Adapter le bouton de connexion si le client est déjà connecté
$connecte = isset($_SESSION['user_id']) &&
            ($_SESSION['role'] ?? '') === 'client';

$lienConnexion = $connecte
    ? 'client/accueil.php'
    : 'client/connexion.php';

$texteConnexion = $connecte
    ? 'Mon compte'
    : 'Se connecter';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodExpress - Livraison de repas</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #292929;
            background: #ffffff;
        }

        /* NAVIGATION */

        nav {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #e85d04;
            text-decoration: none;
        }

        .logo span {
            color: #333;
        }

        .liens {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .liens a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
        }

        .liens a:hover {
            color: #e85d04;
        }

        .connexion {
            background: #e85d04;
            color: white !important;
            padding: 12px 22px;
            border-radius: 25px;
        }

        /* BANNIÈRE PRINCIPALE */

        .hero {
            min-height: 490px;
            display: flex;
            align-items: center;
            padding: 60px 8%;
            background:
              linear-gradient(90deg, rgba(30,20,10,0.65), rgba(30,20,10,0.15)),
              url('assets/image/accueil.png') center/cover;
        }

        .hero-contenu {
            max-width: 600px;
        }

        .hero h1 {
            font-size: 52px;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .bouton-principal {
            display: inline-block;
            background: #e85d04;
            color: white;
            text-decoration: none;
            padding: 16px 28px;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .bouton-principal:hover {
            background: #c94e00;
            transform: translateY(-2px);
        }

        /* AVANTAGES */

        .avantages {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            padding: 35px 20px;
            background: #fff7f0;
        }

        .avantage {
            text-align: center;
            font-weight: bold;
        }

        .avantage span {
            display: block;
            font-size: 30px;
            margin-bottom: 8px;
        }

        /* RESTAURANTS */

        .restaurants {
            padding: 65px 8%;
            background: #ffffff;
        }

        .titre-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .titre-section h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .titre-section p {
            color: #777;
        }

        .liste-restaurants {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .carte {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            transition: 0.3s;
        }

        .carte:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.13);
        }

        .image-restaurant {
            height: 180px;
            background: #fff0e5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 65px;
            overflow: hidden;
        }

        .image-restaurant img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carte-contenu {
            padding: 20px;
        }

        .carte-contenu h3 {
            margin-top: 0;
            font-size: 21px;
        }

        .carte-contenu p {
            color: #777;
            line-height: 1.5;
            min-height: 45px;
        }

        .voir-menu {
            display: inline-block;
            margin-top: 10px;
            color: #e85d04;
            text-decoration: none;
            font-weight: bold;
        }

        .voir-menu:hover {
            text-decoration: underline;
        }

        .aucun-restaurant {
            text-align: center;
            color: #777;
            padding: 30px;
            grid-column: 1 / -1;
        }

        /* RESTAURATEURS */

        .partenaire {
            background: #fff7f0;
            padding: 55px 20px;
            text-align: center;
        }

        .partenaire h2 {
            font-size: 28px;
        }

        .partenaire p {
            color: #666;
            margin-bottom: 25px;
        }

        /* PIED DE PAGE */

        footer {
            background: #242424;
            color: white;
            text-align: center;
            padding: 30px 15px;
        }

        footer p {
            margin: 8px;
            color: #ddd;
        }

        footer a {
            color: #ffba80;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            nav {
                height: auto;
                padding: 20px;
                flex-direction: column;
                gap: 18px;
            }

            .liens {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                min-height: 400px;
                padding: 45px 7%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- MENU DE NAVIGATION -->

    <nav>
        <a href="index.php" class="logo">
            Food<span>Express</span>
        </a>

        <div class="liens">
            <a href="index.php">Accueil</a>
            <a href="client/restaurants.php">Restaurants</a>
            <a href="#restaurants">Découvrir</a>
            <a href="<?= htmlspecialchars($lienConnexion) ?>"
               class="connexion">
                <?= htmlspecialchars($texteConnexion) ?>
            </a>
        </div>
    </nav>

    <!-- GRANDE BANNIÈRE -->

    <main>

        <section class="hero">
            <div class="hero-contenu">

                <h1>Vos envies, nos restaurants, votre livraison !</h1>

                <p>
                    Découvrez les meilleurs restaurants près de chez vous.
                    Choisissez vos plats préférés et profitez d'une livraison
                    simple et rapide avec FoodExpress.
                </p>

                <a href="client/restaurants.php" class="bouton-principal">
                    Découvrir les restaurants
                </a>

            </div>
        </section>

        <!-- AVANTAGES -->

        <section class="avantages">

            <div class="avantage">
                <span>🍽️</span>
                Plusieurs restaurants
            </div>

            <div class="avantage">
                <span>🛵</span>
                Livraison à domicile
            </div>

            <div class="avantage">
                <span>💳</span>
                Paiement flexible
            </div>

        </section>

        <!-- LISTE DES RESTAURANTS -->

        <section class="restaurants" id="restaurants">

            <div class="titre-section">

                <h2>Découvrez nos restaurants</h2>

                <p>
                    Choisissez votre restaurant et trouvez votre prochain repas préféré.
                </p>

            </div>

            <div class="liste-restaurants">

                <?php if (empty($restaurants)): ?>

                    <div class="aucun-restaurant">
                        <h3>Aucun restaurant disponible pour le moment.</h3>
                        <p>Revenez bientôt découvrir nos restaurants !</p>
                    </div>

                <?php else: ?>

                    <?php foreach ($restaurants as $restaurant): ?>

                        <article class="carte">

                            <div class="image-restaurant">

                                <?php if (!empty($restaurant['image'])): ?>

                                    <img
                                        src="<?= htmlspecialchars($restaurant['image']) ?>"
                                        alt="<?= htmlspecialchars($restaurant['nom']) ?>"
                                    >

                                <?php else: ?>

                                    🍽️

                                <?php endif; ?>

                            </div>

                            <div class="carte-contenu">

                                <h3>
                                    <?= htmlspecialchars($restaurant['nom']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars(
                                        $restaurant['description'] ?? 'Découvrez les spécialités de ce restaurant.'
                                    ) ?>
                                </p>

                                <a
                                    class="voir-menu"
                                    href="client/menu.php?id=<?= (int)$restaurant['id'] ?>"
                                >
                                    Découvrir le menu →
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

        <!-- ESPACE RESTAURATEUR -->

        <section class="partenaire">

            <h2>Vous êtes restaurateur ?</h2>

            <p>
                Rejoignez FoodExpress et faites découvrir vos plats à de nouveaux clients.
            </p>

            <a href="restaurant/inscription.php" class="bouton-principal">
                Devenir partenaire
            </a>

        </section>

    </main>

    <!-- PIED DE PAGE -->

    <footer>

        <p><strong>FoodExpress</strong></p>

        <p>Vos repas préférés livrés chez vous !</p>

        <p>&copy; 2026 FoodExpress - Tous droits réservés.</p>

    </footer>

</body>
</html>
