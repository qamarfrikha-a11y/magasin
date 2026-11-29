<?php // VUE : profil du client. Variables : $client, $message, $erreur ?>
<div class="container mt-4" style="max-width:900px">
  <h3 class="fw-bold">Mon profil</h3>

  <?php if ($message != "") { ?><div class="alerte-su alerte-ok mt-3"><?= h($message) ?></div><?php } ?>
  <?php if ($erreur != "") { ?><div class="alerte-su alerte-ko mt-3"><?= h($erreur) ?></div><?php } ?>

  <div class="row g-3 mt-1">
    <div class="col-md-7">
      <div class="boite">
        <h6 class="fw-bold mb-3">Informations personnelles</h6>
        <form method="post">
          <?= csrf_champ() ?>
          <input type="hidden" name="action" value="infos">
          <label>Nom complet</label>
          <input name="nom" class="form-control mb-3" value="<?= h($client["nom"]) ?>" required>
          <label>Adresse e-mail</label>
          <input class="form-control mb-3" value="<?= h($client["email"]) ?>" disabled>
          <label>Téléphone</label>
          <input name="telephone" class="form-control mb-3" value="<?= h($client["telephone"]) ?>">
          <label>Adresse de livraison</label>
          <input name="adresse" class="form-control mb-3" placeholder="Rue, ville, code postal" value="<?= h($client["adresse"]) ?>">
          <button class="btn btn-bleu">Enregistrer</button>
        </form>
      </div>
    </div>

    <div class="col-md-5">
      <div class="boite">
        <h6 class="fw-bold mb-3">Changer le mot de passe</h6>
        <form method="post">
          <?= csrf_champ() ?>
          <input type="hidden" name="action" value="mot_de_passe">
          <label>Ancien mot de passe</label>
          <input type="password" name="ancien" class="form-control mb-3" required>
          <label>Nouveau mot de passe</label>
          <input type="password" name="nouveau" class="form-control mb-3" required>
          <label>Confirmer le nouveau mot de passe</label>
          <input type="password" name="nouveau2" class="form-control mb-3" required>
          <button class="btn btn-blanc w-100">Changer le mot de passe</button>
        </form>
      </div>
    </div>
  </div>
</div>
