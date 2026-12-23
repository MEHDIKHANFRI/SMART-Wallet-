<?php
$host = 'mysql';
$db = 'smartWallet';
$user = 'root';
$pass = getenv('MYSQL_ROOT_PASSWORD');
$port = 3306;

try {
    $conn = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4",$user,$pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    exit('Erreur de connexion à la base de données.');
}