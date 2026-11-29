<?php // VUE : finaliser la commande. Variables : $lignes, $total, $livraison, $erreur, $numero_commande, $adresse, $nom_client ?>
<div class="container mt-4" style="max-width:900px">

  <?php if ($numero_commande > 0) { ?>
    <div class="boite text-center py-5">
      <div style="font-size:50px;color:#16a34a"><i class="bi bi-check-circle"></i></div>
      <h4 class="fw-bold">Merci pour votre commande !</h4>
      <p class="text-muted">Votre commande n° <?= $numero_commande ?> a bien été enregistrée. Vous recevrez un e-mail dès sa validation.</p>
      <a href="index.php" class="btn btn-bleu">Retour au catalogue</a>
    </div>

  <?php } else { ?>

  <h3 class="fw-bold mb-3">Finaliser la commande</h3>
  <?php if ($erreur != "") { ?><div class="alerte-su alerte-ko"><?= h($erreur) ?></div><?php } ?>

  <form method="post" class="row g-4">
        <?= csrf_champ() ?>
    <div class="col-md-7">
      <div class="boite mb-3">
        <h6 class="fw-bold">Mode de paiement</h6>
        <div class="form-check border rounded p-2 ps-5 mb-2">
          <input class="form-check-input" type="radio" name="mode_paiement" value="Paiement à la livraison" id="m1" checked>
          <label for="m1" class="mb-0">Paiement à la livraison</label>
        </div>
        <div class="form-check border rounded p-2 ps-5">
          <input class="form-check-input" type="radio" name="mode_paiement" value="Carte bancaire" id="m2">
          <label for="m2" class="mb-0">Carte bancaire</label>
        </div>
      </div>

      <div class="boite">
        <h6 class="fw-bold">Adresse de livraison</h6>
        <label>Nom</label>
        <input class="form-control mb-2" value="<?= h($nom_client) ?>" disabled>
        <label>Adresse complète</label>
        <input class="form-control" name="adresse" placeholder="Rue, ville, code postal" value="<?= h($adresse) ?>">
      </div>
    </div>

    <div class="col-md-5">
      <div class="boite-bleue">
        <h6 class="fw-bold">Votre commande</h6>
        <?php foreach ($lignes as $l) { ?>
          <div class="d-flex justify-content-between mt-2">
            <span><?= h($l["produit"]["designation"]) ?> <small class="text-muted">× <?= $l["quantite"] ?></small></span>
            <span><?= prix($l["montant"]) ?></span>
          </div>
        <?php } ?>
        <hr>
        <div class="d-flex justify-content-between"><span class="text-muted">Commande</span><span><?= prix($total) ?></span></div>
        <div class="d-flex justify-content-between"><span class="text-muted">Livraison</span><span><?= prix($livraison) ?></span></div>
        <div class="d-flex justify-content-between fw-bold mt-2">
          <span>Total</span><span class="prix"><?= prix($total + $livraison) ?></span>
        </div>
        <button type="submit" class="btn btn-bleu w-100 mt-3">Confirmer la commande</button>
      </div>
    </div>
  </form>

  <?php } ?>
</div>
