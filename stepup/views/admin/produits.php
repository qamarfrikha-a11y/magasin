<?php // VUE ADMIN : liste des produits ?>
<div class="d-flex justify-content-between align-items-start mb-3">
  <div>
    <h4 class="fw-bold mb-0">Gestion des produits</h4>
    <small class="text-muted">Ajoutez, modifiez et suivez le stock de votre catalogue.</small>
  </div>
  <a href="index.php?page=produit_form" class="btn btn-bleu">+ Ajouter un produit</a>
</div>

<?php if ($message != "") { ?><div class="alerte-su alerte-ok"><?= h($message) ?></div><?php } ?>
<?php if ($erreur != "") { ?><div class="alerte-su alerte-ko"><?= h($erreur) ?></div><?php } ?>

<div class="row g-3 mb-3">
  <div class="col-6 col-md-3"><div class="stat-box"><small>Total produits</small><div class="valeur"><?= $nb_total ?></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-box"><small>En promotion</small><div class="valeur"><?= $nb_promo ?></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-box"><small>Stock faible</small><div class="valeur"><?= $nb_faible ?></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-box"><small>En rupture</small><div class="valeur"><?= $nb_rupture ?></div></div></div>
</div>

<form method="get" action="index.php" class="d-flex gap-2 mb-3 flex-wrap">
  <input type="hidden" name="page" value="produits">
  <input type="text" name="q" class="form-control" style="max-width:300px" placeholder="Rechercher par référence ou désignation" value="<?= h($mot) ?>">
  <select name="cat" class="form-select" style="max-width:190px" onchange="this.form.submit()">
    <option value="0">Toutes les catégories</option>
    <?php foreach ($categories as $c) { ?>
      <option value="<?= $c["id"] ?>" <?= $categorie == $c["id"] ? "selected" : "" ?>><?= h($c["nom"]) ?></option>
    <?php } ?>
  </select>
  <select name="statut" class="form-select" style="max-width:170px" onchange="this.form.submit()">
    <option value="">Tous les statuts</option>
    <option value="promo" <?= $statut == "promo" ? "selected" : "" ?>>En promotion</option>
    <option value="stock_faible" <?= $statut == "stock_faible" ? "selected" : "" ?>>Stock faible</option>
    <option value="indispo" <?= $statut == "indispo" ? "selected" : "" ?>>Indisponible</option>
  </select>
  <button class="btn btn-blanc">Filtrer</button>
</form>

<div class="table-su">
  <table class="table table-hover">
    <thead>
      <tr><th>Produit</th><th>Catégorie</th><th>Stock</th><th>Prix</th><th>Statut</th><th class="text-end">Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($produits as $p) { ?>
        <tr>
          <td>
            <div class="d-flex align-items-center">
              <div class="mini-image">
                <?php if ($p["photo"] != "") { ?><img src="<?= $base ?>assets/uploads/<?= h($p["photo"]) ?>"><?php } else { ?><i class="bi bi-box-seam"></i><?php } ?>
              </div>
              <div><b><?= h($p["designation"]) ?></b><br><small class="text-muted"><?= h($p["reference"]) ?></small></div>
            </div>
          </td>
          <td><?= h($p["categorie_nom"]) ?></td>
          <td><?= $p["stock"] ?></td>
          <td><?= prix(prix_final($p)) ?></td>
          <td>
            <?php if ($p["disponible"] == 1 && $p["stock"] > 5) { ?>
              <span class="statut statut-vert">Disponible</span>
            <?php } elseif ($p["disponible"] == 1 && $p["stock"] > 0) { ?>
              <span class="statut statut-jaune">Stock faible</span>
            <?php } else { ?>
              <span class="statut statut-rouge">Indisponible</span>
            <?php } ?>
            <?php if ($p["en_promotion"] == 1) { ?><span class="statut statut-rouge">Promo</span><?php } ?>
          </td>
          <td class="text-end">
            <a href="index.php?page=produit_form&id=<?= $p["id"] ?>" class="btn-icone modif"><i class="bi bi-pencil"></i></a>
            <a href="index.php?page=produits&supprimer=<?= $p["id"] ?>&csrf=<?= csrf_token() ?>" class="btn-icone suppr"
               onclick="return confirmerSuppression('Supprimer ce produit ?')"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
      <?php } ?>
      <?php if (count($produits) == 0) { ?>
        <tr><td colspan="6" class="text-center text-muted py-4">Aucun produit.</td></tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
  <small class="text-muted">Affichage de <?= count($produits) ?> sur <?= $total_filtre ?> produits</small>
  <div class="d-flex gap-1">
    <?php for ($i = 1; $i <= $nb_pages; $i++) { ?>
      <a href="index.php?page=produits&p=<?= $i ?>&q=<?= urlencode($mot) ?>&cat=<?= $categorie ?>&statut=<?= h($statut) ?>"
         class="btn btn-sm <?= $i == $num_page ? 'btn-bleu' : 'btn-blanc' ?>"><?= $i ?></a>
    <?php } ?>
  </div>
</div>
