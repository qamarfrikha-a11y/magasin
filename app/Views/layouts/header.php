<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Connect') ?> – connect.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="topbar">Accessoires pour téléphone &amp; PC &middot; Livraison offerte dès 100 DT</div>

<header class="site-nav" id="siteNav">
    <div class="nav-grid">
        <button class="burger" id="burger" type="button" aria-label="Menu">☰</button>
        <ul class="nav-left">
            <li><a href="<?= e(url('catalogue')) ?>">Catalogue</a></li>
            <?php if ($user && $user['role'] === 'admin'): ?>
                <li><a href="<?= e(url('admin')) ?>">Tableau de bord</a></li>
                <li><a href="<?= e(url('produit')) ?>">Produits</a></li>
                <li><a href="<?= e(url('categorie')) ?>">Catégories</a></li>
                <li><a href="<?= e(url('admin', 'commandes')) ?>">Commandes</a></li>
            <?php elseif ($user): ?>
                <li><a href="<?= e(url('commande', 'mes')) ?>">Mes commandes</a></li>
            <?php endif; ?>
        </ul>
        <a class="logo" href="<?= e(url('catalogue')) ?>">connect.</a>
        <ul class="nav-right">
            <li><a href="<?= e(url('catalogue')) ?>#recherche">Rechercher</a></li>
            <?php if ($user): ?>
                <li class="text-muted"><?= e($user['nom']) ?></li>
                <li>
                    <form method="post" action="<?= e(url('auth', 'logout')) ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="link-btn">Déconnexion</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a href="<?= e(url('auth', 'login')) ?>">Compte</a></li>
            <?php endif; ?>
            <li><a href="<?= e(url('panier')) ?>">Panier (<span id="cartCount"><?= (int) $cartCount ?></span>)</a></li>
        </ul>
    </div>
</header>

<main class="container py-4">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash[0]) ?> alert-dismissible fade show">
        <?= e($flash[1]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
