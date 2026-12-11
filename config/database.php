
<?php

$fichierConfig = __DIR__ . '/database.local.php';

if (!file_exists($fichierConfig)) {
    $fichierConfig = __DIR__ . '/database.example.php';
}

require_once $fichierConfig;
