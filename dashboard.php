<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes revenus | Smart Wallet</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="dashboard.php" class="text-xl font-bold text-emerald-700">Smart Wallet</a>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-600 sm:inline">Bonjour, utilisateur</span>
                <a href="logout.php"class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Déconnexion</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Mes revenus</h1>
            <p class="mt-2 text-slate-500">
                Consultez et gérez toutes vos entrées d'argent.
            </p>
        </div>

        <section class="mb-8 grid gap-4 sm:grid-cols-2">
            <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Total des revenus</p>
                <p class="mt-2 text-3xl font-bold text-emerald-700">0,00 €</p>
                <p class="mt-1 text-sm text-slate-500">Somme de vos revenus enregistrés</p>
            </article>

            <article class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm font-medium text-slate-500">Nombre de revenus</p>
                <p class="mt-2 text-3xl font-bold">0</p>
                <p class="mt-1 text-sm text-slate-500">Entrées enregistrées</p>
            </article>
        </section>

        <section class="mb-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="mb-5 text-xl font-semibold">Ajouter un revenu</h2>

            <form action="ajouter_revenu.php" method="POST"
                  class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="amount" class="mb-1 block text-sm font-medium">Montant</label>
                    <input id="amount" name="amount" type="number" min="0.01" step="0.01" placeholder="Ex. 2500" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium">Description</label>
                    <input id="description" name="description" type="text" placeholder="Ex. Salaire mensuel" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="date" class="mb-1 block text-sm font-medium">Date</label>
                    <input id="date" name="date" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                </div>

                <div>
                    <label for="category" class="mb-1 block text-sm font-medium">Catégorie</label>
                    <select id="category" name="category" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        <option value="">Choisir une catégorie</option>
                        <option value="Salaire">Salaire</option>
                        <option value="Freelance">Freelance</option>
                        <option value="Investissement">Investissement</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-700">Ajouter le revenu</button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold">Historique des revenus</h2>
                    <p class="mt-1 text-sm text-slate-500">La liste de vos entrées d’argent</p>
                </div>

                <input type="search" placeholder="Rechercher..." class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-emerald-500">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-6 py-3 font-medium">Description</th>
                            <th class="px-6 py-3 font-medium">Catégorie</th>
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 text-right font-medium">Montant</th>
                            <th class="px-6 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                            <td class="px-6 py-4 font-medium">Salaire mensuel</td>
                            <td class="px-6 py-4"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">Salaire</span></td>
                            <td class="px-6 py-4 text-slate-600">01/12/2026</td>
                            <td class="px-6 py-4 text-right font-semibold text-emerald-700">2 500,00 €</td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="modifier_revenu.php?id=1" class="rounded-lg border border-slate-300 px-3 py-1.5 font-medium hover:bg-slate-50">Modifier</a>

                                    <form action="supprimer_revenu.php" method="POST" onsubmit="return confirm('Supprimer ce revenu ?');">
                                        <input type="hidden" name="id" value="1">
                                        <button type="submit"class="rounded-lg border border-red-200 px-3 py-1.5 font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- État vide à afficher si aucun revenu n’existe -->
                        <!--
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                Aucun revenu enregistré pour le moment.
                            </td>
                        </tr>
                        -->
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>