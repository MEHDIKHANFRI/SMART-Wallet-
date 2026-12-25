<?php
session_start();
require_once 'database.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: affichageLogin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['typee'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $description = $_POST['description'] ?? '';
    $date = $_POST['date_transaction'] ?? '';
    $categoryId = $_POST['id_categories'] ?? '';

    $insert = $conn->prepare('INSERT INTO transactions(typee, amount, descriptions, date_transaction, id_users, id_categories)VALUES (?, ?, ?, ?, ?, ?)');
    $insert->execute([$type,$amount,$description,$date,$userId,$categoryId]);
    header('Location: dashboard.php');
    exit;
}

$queryCategories = $conn->prepare('SELECT * FROM categories WHERE id_users = ?');
$queryCategories->execute([$userId]);
$categories = $queryCategories->fetchAll(PDO::FETCH_ASSOC);

$queryTransactions = $conn->prepare('SELECT * FROM transactions WHERE id_users = ?');
$queryTransactions->execute([$userId]);
$transactions = $queryTransactions->fetchAll(PDO::FETCH_ASSOC);