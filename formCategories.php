<?php

require_once 'database.php';

$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    header('Location: affichageLogin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nom'], $_POST['description'])) {
    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $insert = $conn->prepare('INSERT INTO categories (nom, descriptions, id_users) VALUES (?, ?, ?)');
    $insert->execute([$nom, $description, $userId]);

    header('Location: dashboard.php');
    exit;
    }
    if (isset($_POST['delete_category_id'])) {
        $categoryId = (int) $_POST['delete_category_id'];

        $delete = $conn->prepare('DELETE FROM categories WHERE id_categories = ? AND id_users = ?');
        $delete->execute([$categoryId, $userId]);

        header('Location: dashboard.php');
        exit;
    }
}
?>
