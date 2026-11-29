<?php // VUE ADMIN : commandes. Variables : $commandes, $detail, $lignes, $message ?>
<h4 class="fw-bold mb-0">Suivi des commandes</h4>
<small class="text-muted">Validez les commandes : un e-mail est envoyé au client.</small>

<?php if ($message != "") { ?><div class="alerte-su alerte-ok mt-3"><?= h($message) ?></div><?php } ?>

<?php if ($detail) { ?>
  <div class="boite mt-3">
    <div class="d-flex justify-content-between">
      <h6 class="fw-bold">Commande #<?= $detail["id"] ?> - <?= h($detail["client_nom"]) ?></h6>
      <a href="index.php?page=commandes" class="btn btn-blanc btn-sm">Fermer</a>
    </div>
    <p class="text-muted mb-2" style="font-size:13px">
      <?= h($detail["client_email"]) ?> · <?= h($detail["adresse_livraison"]) ?> · <?= h($detail["mode_paiement"]) ?>
    </p>
    <table class="table table-sm">
      <thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th></tr></thead>
      <?php foreach ($lignes as $l) { ?>
        <tr>
          <td><?= h($l["designation"]) ?></td>
          <td><?= prix($l["prix_unitaire"]) ?></td>
          <td><?= $l["quantite"] ?></td>
          <td><?= prix($l["prix_unitaire"] * $l["quantite"]) ?></td>
        </tr>
      <?php } ?>
    </table>
    <div class="text-end fw-bold">Total (livraison incluse) : <span class="prix"><?= prix($detail["total"]) ?></span></div>
  </div>
<?php } ?>

<div class="table-su mt-3">
  <table class="table table-hover">
    <thead>
      <tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th><th class="text-end">Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($commandes as $c) {
          if ($c["statut"] == "Validée") { $classe = "statut-bleu"; }
          elseif ($c["statut"] == "Annulée") { $classe = "statut-rouge"; }
          else { $classe = "statut-jaune"; }
      ?>
        <tr>
          <td>#<?= $c["id"] ?></td>
          <td><?= h($c["client_nom"]) ?><br><small class="text-muted"><?= h($c["client_email"]) ?></small></td>
          <td><?= h($c["date_commande"]) ?></td>
          <td><?= prix($c["total"]) ?></td>
          <td><span class="statut <?= $classe ?>"><?= h($c["statut"]) ?></span></td>
          <td class="text-end">
            <a href="index.php?page=commandes&voir=<?= $c["id"] ?>" class="btn btn-blanc btn-sm">Détails</a>
            <?php if ($c["statut"] == "En attente") { ?>
              <form method="post" action="index.php?page=commandes" class="d-inline-flex gap-1">
        <?= csrf_champ() ?>
                <input type="hidden" name="id" value="<?= $c["id"] ?>">
                <input type="date" name="date_livraison" class="form-control form-control-sm" style="width:140px"
                       value="<?= date("Y-m-d", strtotime("+3 days")) ?>" required>
                <button name="valider" class="btn btn-bleu btn-sm">Valider</button>
              </form>
              <a href="index.php?page=commandes&annuler=<?= $c["id"] ?>&csrf=<?= csrf_token() ?>" class="btn btn-rouge btn-sm"
                 onclick="return confirmerSuppression('Annuler cette commande ?')">Annuler</a>
            <?php } ?>
          </td>
        </tr>
      <?php } ?>
      <?php if (count($commandes) == 0) { ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Aucune commande pour le moment.</td></tr>
      <?php } ?>
    </tbody>
  </table>
</div>
