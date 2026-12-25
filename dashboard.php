<?php
require_once 'formTransaction.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions | Smart Wallet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="dashboard.php" class="text-xl font-bold text-emerald-700">
                Smart Wallet
            </a>

            <a href="logout.php"
               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">
                Déconnexion
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-8 px-5 py-8">
        <h1 class="text-3xl font-bold">Mes transactions</h1>

        <!-- Formulaire d'ajout -->
        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-5 text-xl font-semibold">Ajouter une transaction</h2>

            <form method="POST" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <select name="typee" required class="rounded-lg border border-slate-300 px-3 py-3">
                    <option value="income">Revenu</option>
                    <option value="expense">Dépense</option>
                </select>

                <input name="amount" type="number" min="0.01" step="0.01"
                       placeholder="Montant" required
                       class="rounded-lg border border-slate-300 px-3 py-3">

                <input name="description" type="text" placeholder="Description" required
                       class="rounded-lg border border-slate-300 px-3 py-3">

                <input name="date_transaction" type="date" required
                       class="rounded-lg border border-slate-300 px-3 py-3">

                <select name="id_categories" required
                        class="rounded-lg border border-slate-300 bg-white px-3 py-3">
                    <option value="">Choisir une catégorie</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id_categories'] ?>">
                            <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit"
                        class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700">
                    Ajouter
                </button>
            </form>
        </section>

        <!-- Catégories dyal user connecté -->
        <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <h2 class="px-6 py-5 text-xl font-semibold">Mes catégories</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Nom</th>
                            <th class="px-6 py-3">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="px-6 py-3 font-medium">
                                    <?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-3">
                                    <?= htmlspecialchars($category['descriptions'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="2" class="px-6 py-8 text-center text-slate-500">
                                    Aucune catégorie trouvée.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Transactions dyal user connecté -->
        <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <h2 class="px-6 py-5 text-xl font-semibold">Historique des transactions</h2>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Montant</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td class="px-6 py-3">
                                    <?= htmlspecialchars($transaction['typee'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-3 font-semibold">
                                    <?= number_format((float) $transaction['amount'], 2, ',', ' ') ?> DH
                                </td>
                                <td class="px-6 py-3">
                                    <?= htmlspecialchars($transaction['descriptions'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-6 py-3">
                                    <?= htmlspecialchars($transaction['date_transaction'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                    Aucune transaction enregistrée.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>