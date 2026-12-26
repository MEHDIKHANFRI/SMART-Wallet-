# Smart Wallet

Application web de gestion financière personnelle. Elle permet aux utilisateurs de suivre leurs revenus et leurs dépenses, de gérer leurs catégories et de consulter leur solde.

## Fonctionnalités

### Authentification

- Création d’un compte avec nom complet, adresse e-mail et mot de passe.
- Connexion avec e-mail et mot de passe.
- Déconnexion et suppression de la session utilisateur.
- Accès aux données financières de l’utilisateur connecté.

### Revenus et dépenses

- Consulter les transactions dans un tableau.
- Ajouter un revenu ou une dépense avec montant, description, date et catégorie.
- Modifier ou supprimer une transaction.

### Catégories

- Consulter les catégories.
- Ajouter, modifier ou supprimer ses catégories.

### Dashboard et statistiques

- Consulter le total des revenus et des dépenses.
- Voir le solde actuel : revenus moins dépenses.
- Suivre les revenus et dépenses du mois en cours.

### Recherche et organisation

- Filtrer les transactions par catégorie ou par période.
- Trier les transactions par montant ou par date.

## Technologies utilisées

- PHP
- MySQL
- PDO
- HTML
- Tailwind CSS
- Docker Compose

## Installation et lancement

1. Cloner ou télécharger le projet.
2. Vérifier que Docker Desktop est lancé.
3. Ouvrir un terminal dans le dossier du projet.
4. Lancer les conteneurs avec le nom du fichier Compose :

```bash
docker compose -f dockerCompose.yaml up -d
```

5. Ouvrir l’application dans le navigateur à l’adresse configurée dans `dockerCompose.yaml`.

Pour arrêter les conteneurs :

```bash
docker compose -f dockerCompose.yaml down
```

## Base de données

La base de données contient les tables principales suivantes :

- `users` : comptes utilisateurs.
- `categories` : catégories personnelles.
- `transactions` : revenus et dépenses.

Les transactions sont associées à un utilisateur et peuvent être liées à une catégorie.

## Configuration de la connexion

La connexion PDO se trouve dans `database.php`. Les valeurs de l’hôte, du nom de la base, de l’utilisateur et du mot de passe doivent correspondre à la configuration Docker du projet.

## Structure indicative

```text
.
├── database.php
├── index.php
├── register.php
├── login.php
├── affichageLogin.php
├── dashboard.php
├── formTransaction.php
├── formCategories.php
├── logout.php
├── dockerCompose.yaml
└── README.md
```

## Sécurité

- Les mots de passe sont enregistrés sous forme de hash.
- Les requêtes SQL utilisent PDO et des requêtes préparées.
- Les pages privées vérifient la session utilisateur.
- Les données affichées sont échappées avec `htmlspecialchars()`.
