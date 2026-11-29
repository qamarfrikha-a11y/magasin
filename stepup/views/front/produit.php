<?php
// VUE : détail d'un produit. Variables : $produit, $similaires
$en_stock = ($produit["disponible"] == 1 && $produit["stock"] > 0);
$en_promo = ($produit["en_promotion"] == 1 && $produit["prix_promo"] > 0);
?>
<div class="container mt-3">
  <div class="text-muted mb-3" style="font-size:12px">
    <a href="index.php" class="text-muted">Accueil</a> &rsaquo;
    <a href="index.php?cat=<?= $produit["categorie_id"] ?>" class="text-muted"><?= h($produit["categorie_nom"]) ?></a> &rsaquo;
    <b class="text-dark"><?= h($produit["designation"]) ?></b>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="carte-produit">
        <div class="image" style="height:340px;font-size:80px">
          <?php if ($en_promo) { echo '<span class="badge-promo">Promo</span>'; } ?>
          <?php if ($produit["photo"] != "") { ?>
            <img src="<?= $base ?>assets/uploads/<?= h($produit["photo"]) ?>" alt="">
          <?php } else { ?>
            <i class="bi bi-box-seam"></i>
          <?php } ?>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <small class="text-muted"><?= h($produit["categorie_nom"]) ?></small>
      <h2 class="fw-bold"><?= h($produit["designation"]) ?></h2>
      <div class="mb-2">
        <span class="prix" style="font-size:26px"><?= prix(prix_final($produit)) ?></span>
        <?php if ($en_promo) { ?><span class="ancien-prix"><?= prix($produit["prix"]) ?></span><?php } ?>
      </div>
      <?php if ($en_stock) { ?>
        <span class="statut statut-vert">Disponible</span>
      <?php } else { ?>
        <span class="statut statut-rouge">Indisponible</span>
      <?php } ?>

      <p class="mt-3 text-muted"><?= h($produit["description"]) ?></p>

      <table class="table table-sm" style="font-size:13px">
        <tr><td class="text-muted">Référence</td><td class="text-end"><?= h($produit["reference"]) ?></td></tr>
        <tr><td class="text-muted">Catégorie</td><td class="text-end"><?= h($produit["categorie_nom"]) ?></td></tr>
        <tr><td class="text-muted">Stock</td><td class="text-end"><?= $produit["stock"] ?> unité(s)</td></tr>
      </table>

      <?php if ($en_stock) { ?>
        <label>Quantité</label><br>
        <div class="qte-box mb-3">
          <button onclick="changerQuantiteDetail(-1)">−</button>
          <span id="quantite-detail">1</span>
          <button onclick="changerQuantiteDetail(1)">+</button>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-bleu flex-fill" onclick="ajouterDepuisDetail(<?= $produit["id"] ?>)">Ajouter au panier</button>
          <a href="index.php" class="btn btn-blanc flex-fill">Retour au catalogue</a>
        </div>
      <?php } else { ?>
        <a href="index.php" class="btn btn-blanc">Retour au catalogue</a>
      <?php } ?>
    </div>
  </div>

  <?php if (count($similaires) > 0) { ?>
    <h5 class="fw-bold mt-5 mb-3">Produits similaires</h5>
    <div class="row g-3">
      <?php foreach ($similaires as $p) { ?>
        <div class="col-6 col-md-3"><?php include __DIR__ . "/carte_produit.php"; ?></div>
      <?php } ?>
    </div>
  <?php } ?>
</div>
