<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <title>Back Office - StepUp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="admin-layout">

  <div class="sidebar">
    <div class="logo"><span>S</span> StepUp</div>
    <small class="text-muted" style="margin-left:38px;margin-top:-2px">Back Office</small>

    <small class="titre">GESTION</small>
    <a class="menu <?= $page_active == 'dashboard' ? 'actif' : '' ?>" href="index.php?page=dashboard"><i class="bi bi-speedometer2"></i> &nbsp;Tableau de bord</a>
    <a class="menu <?= $page_active == 'produits' ? 'actif' : '' ?>" href="index.php?page=produits"><i class="bi bi-box-seam"></i> &nbsp;Produits</a>
    <a class="menu <?= $page_active == 'categories' ? 'actif' : '' ?>" href="index.php?page=categories"><i class="bi bi-tag"></i> &nbsp;Catégories</a>
    <a class="menu <?= $page_active == 'commandes' ? 'actif' : '' ?>" href="index.php?page=commandes"><i class="bi bi-bag"></i> &nbsp;Commandes</a>

    <div class="admin-box">
      <b><?= h($_SESSION["admin"]["nom"]) ?></b><br>
      <span class="text-muted"><?= h($_SESSION["admin"]["email"]) ?></span>
    </div>
    <a class="menu" href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> &nbsp;Déconnexion</a>
  </div>

  <div class="admin-contenu">
