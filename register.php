<?php
require_once 'database.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']) ?? '';
    $email = trim($_POST['email']) ?? '';
    $password = trim($_POST['password']) ?? '';

    if ($fullName === '' || $email === '' || $password === '') {
        $message = 'Veuillez remplir tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Adresse e-mail invalide.';
    } else {
        $check = $conn->prepare('SELECT id_users FROM users WHERE email = ?');
        $check->execute([$email]);

        if ($check->fetch()) {
            $message = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare(
                'INSERT INTO users (full_name, email, password_, created)
                 VALUES (?, ?, ?, NOW())'
            );
            $insert->execute([$fullName, $email, $passwordHash]);
            $message = 'Votre compte a été créé avec succès !';
            $messageType = 'success';
            header('Location: affichageLogin.php');
            exit;
           
        }
    }
}
?>