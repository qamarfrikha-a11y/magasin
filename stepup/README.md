# StepUp - Boutique en ligne (Projet TLI2, GI2 ENIS)

Site en HTML / CSS / Bootstrap / JavaScript (fetch) / PHP simple (mysqli) + MySQL, avec une architecture MVC.

## Installation (XAMPP / WAMP)
1. Copier le dossier `stepup` dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Lancer Apache et MySQL.
3. Dans phpMyAdmin : importer `database.sql`.
4. Si besoin, modifier la connexion dans `config.php` (par défaut : root, sans mot de passe).
5. Ouvrir :
   - Front Office : http://localhost/stepup/
   - Back Office  : http://localhost/stepup/admin/

Compte admin : **admin@stepup.tn** / **admin123**
Les clients s'inscrivent eux-mêmes depuis le site.

## Architecture MVC

```
stepup/
├── index.php            <- point d'entrée Front Office (routeur)
├── admin/index.php      <- point d'entrée Back Office (routeur)
├── config.php           <- connexion BD, session, fonctions utiles
├── models/              <- MODÈLE : le SQL uniquement (produit, categorie, commande, client, stats)
├── controllers/
│   ├── front/           <- CONTRÔLEUR : logique (lit l'URL/formulaire, appelle le modèle, choisit la vue)
│   └── admin/
├── views/
│   ├── front/           <- VUE : HTML uniquement (pas de SQL)
│   └── admin/
├── api/produits.php     <- API REST (JSON)
├── assets/              <- css, js (AJAX/fetch), uploads (photos)
└── database.sql
```

Comment une page est servie, par exemple `index.php?page=produit&id=3` :
1. `index.php` (routeur) lit `page=produit` et charge `controllers/front/produit.php`.
2. Le contrôleur appelle le modèle (`un_produit(3)`), puis appelle `vue("front/produit", [...])`.
3. La vue `views/front/produit.php` affiche les données, entourée de `header.php` et `footer.php`.

Règles : un modèle ne contient pas de HTML, un contrôleur ne contient pas de HTML, une vue ne contient pas de SQL.

## Base de données (pour le diagramme UML)
- categories (1) ---- (N) produits
- clients (1) ---- (N) commandes (1) ---- (N) lignes_commande (N) ---- (1) produits
- admins (table séparée)

## API REST (JSON)
- `api/produits.php` : tous les produits
- `api/produits.php?id=3` : un produit
- `api/produits.php?promo=1` ou `?cat=2&q=run` : filtres

Le panier utilise `fetch` vers `index.php?page=panier_action` (réponse JSON).

## E-mail de validation
`mail()` n'envoie rien sans serveur mail configuré. Pour tester en local, configurer
`sendmail_path` dans php.ini (ou utiliser Mailtrap / MailHog). Le site fonctionne même si l'e-mail échoue.

## Photos des produits
Elles sont enregistrées dans `assets/uploads/`.

## Fonctionnalités supplémentaires
- **Mes commandes** (client) : historique avec les produits, le statut et la date de livraison.
- **Mon profil** (client) : modifier nom / téléphone / adresse (l'adresse est reprise à la commande) et changer son mot de passe.
- **Pagination du catalogue** : 8 produits par page, en gardant les filtres (catégorie, promo, recherche, tri).
- **Tableau de bord admin** : chiffre d'affaires, nombre de commandes/clients/produits, graphiques (Chart.js),
  dernières commandes et produits à stock faible.
- **Images d'exemple** : 8 illustrations SVG dans `assets/uploads/` (remplaçables par de vraies photos depuis l'admin).

## Sécurité
- **Requêtes préparées** : le SQL contient des `?` et les valeurs sont envoyées séparément
  (`lire("SELECT * FROM produits WHERE id = ?", [$id])`) -> protection contre l'injection SQL.
- **Protection CSRF** : un jeton secret (`csrf_champ()`) est ajouté dans chaque formulaire et dans chaque appel `fetch`.
  Les routeurs (`index.php`, `admin/index.php`) vérifient le jeton pour toute requête POST ;
  les liens de suppression/annulation de l'admin contiennent aussi le jeton.
- Mots de passe hachés (`password_hash`), jamais gardés en session ; `session_regenerate_id` à la connexion.
- Affichage protégé contre le XSS avec `h()` (htmlspecialchars).
- Upload de photo : extension + vérification que le fichier est une vraie image, nom généré par le serveur.

## Mise à jour d'une ancienne version
Ré-importer `database.sql` (il recrée les produits avec leurs images). Le fichier contient
`CREATE DATABASE IF NOT EXISTS` : supprimez d'abord l'ancienne base `stepup` dans phpMyAdmin.
