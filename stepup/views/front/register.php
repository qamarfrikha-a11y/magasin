<?php // VUE : inscription. Variables : $titre, $erreur, $nom, $email ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription - StepUp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="<?= $base ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="page-login">
  <div class="gauche position-relative">
    <div class="logo"><span>S</span> StepUp</div>
    <h2 class="fw-bold">Rejoignez StepUp</h2>
    <p style="opacity:.85">Créez votre compte pour commander, suivre vos achats et profiter de nos promotions.</p>
    <p><i class="bi bi-truck"></i> &nbsp;Livraison rapide partout en Tunisie</p>
    <p><i class="bi bi-shield-check"></i> &nbsp;Paiement sécurisé</p>
  </div>

  <div class="droite">
    <div>
      <h3 class="fw-bold">Inscription</h3>
      <p class="text-muted">Créez votre compte client.</p>

      <?php if ($erreur != "") { ?><div class="alerte-su alerte-ko"><?= h($erreur) ?></div><?php } ?>

      <form method="post">
        <?= csrf_champ() ?>
        <label>Nom complet</label>
        <input type="text" name="nom" class="form-control mb-3" value="<?= h($nom) ?>" required>
        <label>Adresse e-mail</label>
        <input type="email" name="email" class="form-control mb-3" value="<?= h($email) ?>" required>
        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control mb-3" required>
        <label>Confirmer le mot de passe</label>
        <input type="password" name="mot_de_passe2" class="form-control mb-3" required>
        <button class="btn btn-bleu w-100 py-2">Créer mon compte</button>
      </form>

      <p class="text-center text-muted mt-3" style="font-size:12px">
        Déjà un compte ? <a href="index.php?page=login">Se connecter</a>
      </p>
    </div>
  </div>
</div>
</body>
</html>
