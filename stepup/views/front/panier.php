<?php // VUE : panier. Variables : $lignes, $total, $livraison ?>
<div class="container mt-4">
  <h3 class="fw-bold">Mon panier <small class="text-muted fw-normal" style="font-size:13px"><?= count($lignes) ?> article(s)</small></h3>

  <?php if (count($lignes) == 0) { ?>
    <div class="boite text-center mt-3">
      <p class="text-muted">Votre panier est vide.</p>
      <a href="index.php" class="btn btn-bleu">Voir les produits</a>
    </div>
  <?php } else { ?>

  <div class="row g-4 mt-1">
    <div class="col-md-8">
      <div class="boite">
        <div class="d-flex text-muted" style="font-size:11px">
          <div style="flex:3">Produit</div><div style="flex:1">Prix</div>
          <div style="flex:1.2">Quantité</div><div style="flex:1.2">Montant</div><div style="width:34px"></div>
        </div>

        <?php foreach ($lignes as $l) { $p = $l["produit"]; ?>
          <div class="ligne-panier">
            <div style="flex:3" class="d-flex align-items-center">
              <div class="mini-image">
                <?php if ($p["photo"] != "") { ?><img src="<?= $base ?>assets/uploads/<?= h($p["photo"]) ?>"><?php } else { ?><i class="bi bi-box-seam"></i><?php } ?>
              </div>
              <div>
                <a href="index.php?page=produit&id=<?= $p["id"] ?>" class="fw-semibold text-dark"><?= h($p["designation"]) ?></a><br>
                <small class="text-muted"><?= h($p["reference"]) ?></small>
              </div>
            </div>
            <div style="flex:1"><?= prix(prix_final($p)) ?></div>
            <div style="flex:1.2">
              <div class="qte-box">
                <button onclick="changerQuantite(<?= $p["id"] ?>, -1)">−</button>
                <span><?= $l["quantite"] ?></span>
                <button onclick="changerQuantite(<?= $p["id"] ?>, 1)">+</button>
              </div>
            </div>
            <div style="flex:1.2" class="fw-bold"><?= prix($l["montant"]) ?></div>
            <div style="width:34px">
              <button class="btn-icone suppr" onclick="supprimerDuPanier(<?= $p["id"] ?>)"><i class="bi bi-trash"></i></button>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="d-flex justify-content-between mt-3">
        <a href="index.php" class="text-primary">← Continuer mes achats</a>
        <button class="btn btn-rouge btn-sm" onclick="viderPanier()">Vider le panier</button>
      </div>
    </div>

    <div class="col-md-4">
      <div class="boite-bleue">
        <h6 class="fw-bold">Récapitulatif</h6>
        <div class="d-flex justify-content-between mt-3"><span class="text-muted">Sous-total</span><span><?= prix($total) ?></span></div>
        <div class="d-flex justify-content-between mt-2"><span class="text-muted">Livraison</span><span><?= prix($livraison) ?></span></div>
        <hr>
        <div class="d-flex justify-content-between fw-bold">
          <span>Total</span><span class="prix" style="font-size:18px"><?= prix($total + $livraison) ?></span>
        </div>
        <a href="index.php?page=commande" class="btn btn-bleu w-100 mt-3">Passer la commande</a>
      </div>
    </div>
  </div>

  <?php } ?>
</div>
