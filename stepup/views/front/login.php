<?php // VUE : connexion client. Variables : $titre, $erreur ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - StepUp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="page-login">
  <div class="gauche position-relative">
    <div class="logo"><span>S</span> StepUp</div>
    <h2 class="fw-bold">Bienvenue chez StepUp</h2>
    <p style="opacity:.85">Retrouvez vos meilleurs produits, suivez vos commandes et profitez de promotions exclusives.</p>
    <p><i class="bi bi-truck"></i> &nbsp;Livraison rapide partout en Tunisie</p>
    <p><i class="bi bi-shield-check"></i> &nbsp;Paiement sécurisé</p>
    <p><i class="bi bi-tag"></i> &nbsp;Promotions exclusives</p>
  </div>

  <div class="droite">
    <div>
      <h3 class="fw-bold">Connexion</h3>
      <p class="text-muted">Entrez vos identifiants pour accéder à votre compte.</p>

      <?php if ($erreur != "") { ?><div class="alerte-su alerte-ko"><?= h($erreur) ?></div><?php } ?>

      <form method="post">
        <?= csrf_champ() ?>
        <label>Adresse e-mail</label>
        <input type="email" name="email" class="form-control mb-3" placeholder="exemple@mail.com" required>
        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control mb-3" placeholder="••••••••" required>
        <button class="btn btn-bleu w-100 py-2">Se connecter</button>
      </form>

      <a href="index.php" class="btn btn-blanc w-100 mt-2">Continuer en tant que visiteur</a>
      <p class="text-center text-muted mt-3" style="font-size:12px">
        Pas encore de compte ? <a href="index.php?page=register">Créer un compte</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
