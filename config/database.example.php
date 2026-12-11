<?php
/**
 * Connexion PDO à MySQL/MariaDB.
 * Vérifie le port réel de WAMP : 3308 est une valeur proposée dans le guide.
 */
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306'); // Modifier si le port MariaDB/MySQL de WAMP est différent.
define('DB_NAME', 'foodexpress');
define('DB_USER', 'root');
define('DB_PASS', ''); // Ajouter le mot de passe si ton compte root en possède un.

function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT .
           ';dbname=' . DB_NAME . ';charset=utf8mb4';

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
}
