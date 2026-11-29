<?php
// VUE partielle : carte d'un produit. Variable attendue : $p
$en_stock = ($p["disponible"] == 1 && $p["stock"] > 0);
$en_promo = ($p["en_promotion"] == 1 && $p["prix_promo"] > 0);
?>
<div class="carte-produit">
  <a href="index.php?page=produit&id=<?= $p["id"] ?>">
    <div class="image">
      <?php if ($en_promo) {
          $pourcent = round(100 - ($p["prix_promo"] * 100 / $p["prix"]));
          echo '<span class="badge-promo">-' . $pourcent . '%</span>';
      } ?>
      <?php if ($p["photo"] != "") { ?>
        <img src="<?= $base ?>assets/uploads/<?= h($p["photo"]) ?>" alt="<?= h($p["designation"]) ?>">
      <?php } else { ?>
        <i class="bi bi-box-seam"></i>
      <?php } ?>
    </div>
  </a>
  <div class="categorie-mini"><?= h($p["categorie_nom"]) ?></div>
  <a href="index.php?page=produit&id=<?= $p["id"] ?>" class="nom-produit"><?= h($p["designation"]) ?></a>
  <div>
    <span class="prix"><?= prix(prix_final($p)) ?></span>
    <?php if ($en_promo) { ?><span class="ancien-prix"><?= prix($p["prix"]) ?></span><?php } ?>
  </div>
  <?php if ($en_stock) { ?>
    <div class="stock-ok mb-2"><i class="bi bi-circle-fill" style="font-size:6px"></i> En stock</div>
    <button class="btn btn-bleu w-100" onclick="ajouterAuPanier(<?= $p["id"] ?>, 1)">Ajouter au panier</button>
  <?php } else { ?>
    <div class="stock-ko mb-2"><i class="bi bi-circle-fill" style="font-size:6px"></i> Indisponible</div>
    <button class="btn btn-blanc w-100" disabled>Indisponible</button>
  <?php } ?>
</div>
