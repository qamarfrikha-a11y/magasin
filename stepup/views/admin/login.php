<?php // VUE : connexion administrateur. Variable : $erreur ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Espace administrateur - StepUp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body style="background:#eef1e6">
<div class="d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="boite" style="width:360px">
    <div class="logo mb-3"><span>S</span> StepUp</div>
    <h5 class="fw-bold">Espace administrateur</h5>
    <p class="text-muted">Connectez-vous pour gérer la boutique.</p>

    <?php if ($erreur != "") { ?><div class="alerte-su alerte-ko"><?= h($erreur) ?></div><?php } ?>

    <form method="post">
        <?= csrf_champ() ?>
      <label>Adresse e-mail</label>
      <input type="email" name="email" class="form-control mb-3" placeholder="admin@stepup.tn" required>
      <label>Mot de passe</label>
      <input type="password" name="mot_de_passe" class="form-control mb-3" placeholder="••••••••" required>
      <button class="btn btn-bleu w-100 py-2">Se connecter</button>
    </form>
  </div>
</div>
</body>
</html>
