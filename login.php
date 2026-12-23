<?php
session_start();
require_once 'database.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if($password =='' || $email == ''){
        $message = 'Veuillez remplir tous les champ';
    
    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message= 'Adress e-mail invalide.';
    }else{
        $query = $conn->prepare('SELECT id_users, full_name, password_ from users where email = ?');
        $query-> execute([$email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password, $user['password_'])){
            $_SESSION['user_id'] = $user['id_users'];
            $_SESSION['full_name'] = $user['full_name'];

            header('Location: dashboard.php');
            exit;

        }
        $message = 'Email ou mot de passe incorrect.';
    }
}