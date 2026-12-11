<?php
require_once __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $cnx = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NOM, (int) DB_PORT);
    mysqli_set_charset($cnx, 'utf8mb4');
} catch (mysqli_sql_exception $ex) {
    exit('Erreur : connexion à la base de données impossible.');
}