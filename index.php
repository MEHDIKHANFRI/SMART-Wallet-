<?php
require_once 'database.php';
require_once 'register.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte | Smart Wallet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex min-h-screen items-center justify-center bg-emerald-50 p-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">
        <h1 class="text-center text-3xl font-bold text-emerald-800">Smart Wallet</h1>
        <p class="mb-7 mt-2 text-center text-gray-500">Créer votre compte</p>

        <form method="POST" class="space-y-4">
            <div>
                <label for="full_name" class="mb-1 block text-sm font-medium">Nom complet</label>
                <input id="full_name" name="full_name" type="text" required class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-emerald-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium">Mot de passe</label>
                <input id="password" name="password" type="password" required minlength="8" class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-emerald-500 focus:outline-none">
            </div>

            <?php
                if ($message !== '') { $messageClasses = $messageType === 'success' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700';
                    echo '<p class="rounded-lg p-3 text-sm ' . $messageClasses . '">' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>';
                }
            ?>

            <button
                type="submit"
                class="w-full rounded-lg bg-emerald-600 px-4 py-3 font-semibold text-white hover:bg-emerald-700"
            >
                Créer un compte
            </button>
        </form>
    </main>
</body>
</html>