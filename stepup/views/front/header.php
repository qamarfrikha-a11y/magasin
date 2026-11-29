<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($titre ?? "StepUp") ?> - StepUp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <meta name="csrf-token" content="<?= csrf_token() ?>">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar-su">
  <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
    <a href="index.php" class="logo"><span>S</span> StepUp</a>

    <div>
      <a class="lien" href="index.php">Accueil</a>
      <a class="lien" href="index.php#produits">Catégories</a>
      <a class="lien" href="index.php?promo=1#produits">Promotions</a>
    </div>

    <form action="index.php" method="get" class="m-0">
      <input type="text" name="q" class="recherche" placeholder="Rechercher un produit"
             value="<?= h($_GET["q"] ?? "") ?>">
    </form>

    <div class="d-flex align-items-center gap-3">
      <a href="index.php?page=panier" class="panier-rond">
        <i class="bi bi-cart3"></i>
        <span class="nb" id="nb-panier"><?= nb_panier() ?></span>
      </a>
      <?php if (isset($_SESSION["client"])) { ?>
        <div class="dropdown">
          <a href="#" class="fw-medium text-dark dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i> <?= h($_SESSION["client"]["nom"]) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="index.php?page=profil"><i class="bi bi-person"></i> Mon profil</a></li>
            <li><a class="dropdown-item" href="index.php?page=mes_commandes"><i class="bi bi-bag"></i> Mes commandes</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="index.php?page=logout"><i class="bi bi-box-arrow-left"></i> Déconnexion</a></li>
          </ul>
        </div>
      <?php } else { ?>
        <a href="index.php?page=login" class="fw-medium text-dark">Connexion</a>
        <a href="index.php?page=register" class="btn btn-bleu btn-sm px-3">Inscription</a>
      <?php } ?>
    </div>
  </div>
</nav>
