<?php
require_once 'login.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Smart Wallet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-emerald-50 to-teal-100 p-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl sm:p-10">
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-emerald-800">
                Smart Wallet
            </h1>
            <p class="mt-2 text-gray-500">
                Connectez-vous à votre compte
            </p>
        </div>

        <form  method="POST" class="space-y-5">
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-gray-700">
                    Adresse e-mail
                </label>
                <input id="email" name="email" type="email" placeholder="exemple@email.com" required autocomplete="email" class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Mot de passe</label>
                <input id="password" name="password" type="password" placeholder="Votre mot de passe" required autocomplete="current-password" class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
            </div>

            <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-3 font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200"> Se connecter</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">Vous n'avez pas encore de compte ?
            <a href="index.php" class="font-semibold text-emerald-700 hover:underline">Créer un compte</a>
        </p>
        <?php
        if ($message !== '') {
        echo '<p class="rounded-lg bg-red-50 p-3 text-sm text-red-700">'. htmlspecialchars($message, ENT_QUOTES, 'UTF-8'). '</p>';
        }
        ?>
    </main>
</body>
</html>
 