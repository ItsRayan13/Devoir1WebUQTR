<?php

$DB_HOST = 'localhost';
$DB_NOM = 'tp2_activites';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

define('DB_HOST', $DB_HOST);
define('DB_NOM', $DB_NOM);
define('DB_USER', $DB_USER);
define('DB_PASS', $DB_PASS);
define('DB_PORT', $DB_PORT);

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NOM};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage());
}
