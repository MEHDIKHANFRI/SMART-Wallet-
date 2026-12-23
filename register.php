<?php
require_once 'database.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($fullName === '' || $email === '' || $password === '') {
        $message = 'Veuillez remplir tous les champs.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Adresse e-mail invalide.';
        $messageType = 'error';
    } else {
        $check = $conn->prepare('SELECT id_users FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = 'Cette adresse e-mail est déjà utilisée.';
            $messageType = 'error';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare(
                'INSERT INTO users (full_name, email, password_, created)
                 VALUES (?, ?, ?, NOW())'
            );
            $insert->execute([$fullName, $email, $passwordHash]);
            $message = 'Votre compte a été créé avec succès !';
            $messageType = 'success';
            header('Location: dashboard.php');
            exit;
           
        }
    }
}
?>