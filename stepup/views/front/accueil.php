<?php // VUE : catalogue. Variables : $produits, $categories, $categorie, $promo, $mot, $tri ?>
<div class="container mt-4">

  <div class="banniere">
    <span class="badge-top">Offre limitée</span>
    <h1>Jusqu'à -40% sur une<br>sélection de sneakers</h1>
    <p class="mb-3" style="font-size:13px;opacity:.9">Profitez des promotions sur vos produits préférés jusqu'à la fin de la semaine.</p>
    <a href="index.php?promo=1#produits" class="btn btn-blanc btn-sm">Voir les promotions</a>
    <div class="rond"><i class="bi bi-box-seam"></i></div>
  </div>

  <!-- Filtres : catégories + tri -->
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4" id="produits">
    <div class="d-flex gap-2 flex-wrap">
      <a href="index.php" class="pill <?= ($categorie == 0 && !$promo) ? 'actif' : '' ?>">Tous</a>
      <?php foreach ($categories as $c) { ?>
        <a href="index.php?cat=<?= $c["id"] ?>#produits" class="pill <?= ($categorie == $c["id"]) ? 'actif' : '' ?>"><?= h($c["nom"]) ?></a>
      <?php } ?>
      <a href="index.php?promo=1#produits" class="pill <?= $promo ? 'actif' : '' ?>">Promotions</a>
    </div>

    <form method="get" action="index.php#produits" class="m-0">
      <?php if ($categorie > 0) { ?><input type="hidden" name="cat" value="<?= $categorie ?>"><?php } ?>
      <?php if ($promo) { ?><input type="hidden" name="promo" value="1"><?php } ?>
      <?php if ($mot != "") { ?><input type="hidden" name="q" value="<?= h($mot) ?>"><?php } ?>
      <select name="tri" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Trier : Plus récents</option>
        <option value="prix_asc" <?= $tri == "prix_asc" ? "selected" : "" ?>>Prix croissant</option>
        <option value="prix_desc" <?= $tri == "prix_desc" ? "selected" : "" ?>>Prix décroissant</option>
      </select>
    </form>
  </div>

  <h5 class="mt-4 mb-3 fw-bold">Nos produits <small class="text-muted fw-normal" style="font-size:12px"><?= $total ?> résultat(s)</small></h5>

  <?php if (count($produits) == 0) { ?>
    <div class="boite text-center text-muted">Aucun produit trouvé.</div>
  <?php } ?>

  <div class="row g-3">
    <?php foreach ($produits as $p) { ?>
      <div class="col-6 col-md-3">
        <?php include __DIR__ . "/carte_produit.php"; ?>
      </div>
    <?php } ?>
  </div>

  <!-- Pagination -->
  <?php if ($nb_pages > 1) { ?>
    <div class="d-flex justify-content-center gap-1 mt-4">
      <?php for ($i = 1; $i <= $nb_pages; $i++) { ?>
        <a href="index.php?<?= h(http_build_query($filtres + ["p" => $i])) ?>#produits"
           class="btn btn-sm <?= $i == $num_page ? 'btn-bleu' : 'btn-blanc' ?>"><?= $i ?></a>
      <?php } ?>
    </div>
  <?php } ?>

</div>
