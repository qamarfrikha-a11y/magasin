<?php // VUE : historique des commandes du client. Variable : $commandes (chaque commande contient ses "lignes") ?>
<div class="container mt-4" style="max-width:900px">
  <h3 class="fw-bold">Mes commandes <small class="text-muted fw-normal" style="font-size:13px"><?= count($commandes) ?> commande(s)</small></h3>

  <?php if (count($commandes) == 0) { ?>
    <div class="boite text-center mt-3">
      <p class="text-muted">Vous n'avez pas encore passé de commande.</p>
      <a href="index.php" class="btn btn-bleu">Voir les produits</a>
    </div>
  <?php } ?>

  <?php foreach ($commandes as $c) {
      if ($c["statut"] == "Validée") { $classe = "statut-bleu"; }
      elseif ($c["statut"] == "Annulée") { $classe = "statut-rouge"; }
      else { $classe = "statut-jaune"; }
  ?>
    <div class="boite mt-3">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <b>Commande #<?= $c["id"] ?></b>
          <span class="text-muted ms-2" style="font-size:12px"><?= h($c["date_commande"]) ?></span>
        </div>
        <span class="statut <?= $classe ?>"><?= h($c["statut"]) ?></span>
      </div>

      <table class="table table-sm mt-2 mb-2" style="font-size:13px">
        <thead><tr class="text-muted"><th>Produit</th><th>Prix</th><th>Quantité</th><th class="text-end">Montant</th></tr></thead>
        <?php foreach ($c["lignes"] as $l) { ?>
          <tr>
            <td><?= h($l["designation"]) ?></td>
            <td><?= prix($l["prix_unitaire"]) ?></td>
            <td><?= $l["quantite"] ?></td>
            <td class="text-end"><?= prix($l["prix_unitaire"] * $l["quantite"]) ?></td>
          </tr>
        <?php } ?>
      </table>

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2" style="font-size:13px">
        <div class="text-muted">
          <i class="bi bi-geo-alt"></i> <?= h($c["adresse_livraison"]) ?> · <?= h($c["mode_paiement"]) ?>
          <?php if ($c["date_livraison"] != "") { ?>
            <br><i class="bi bi-truck"></i> Livraison prévue le <b class="text-dark"><?= h($c["date_livraison"]) ?></b>
          <?php } ?>
        </div>
        <div>Total (livraison incluse) : <span class="prix" style="font-size:16px"><?= prix($c["total"]) ?></span></div>
      </div>
    </div>
  <?php } ?>
</div>
