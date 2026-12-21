<?php
$host = 'mysql';
$db   = getenv('MYSQL_DATABASE');
$user = 'root';
$pass = getenv('MYSQL_ROOT_PASSWORD');
$port = 3306;

try {
    $conn = new mysqli($host, $user, $pass, $db, $port);
    $conn->set_charset('utf8mb4');
    echo '<h1>Mehdi</h1>';

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    exit('Erreur de connexion à la base de données.');
}