<?php // VUE ADMIN : formulaire produit. Variables : $id, $v, $categories, $disponible, $en_promotion, $erreur ?>
<div class="text-muted mb-1" style="font-size:12px">Produits &rsaquo; <b class="text-dark"><?= $id > 0 ? "Modifier" : "Nouveau produit" ?></b></div>
<h4 class="fw-bold"><?= $id > 0 ? "Modifier le produit" : "Ajouter un produit" ?></h4>
<p class="text-muted">Renseignez les informations du produit.</p>

<?php if ($erreur != "") { ?><div class="alerte-su alerte-ko"><?= h($erreur) ?></div><?php } ?>

<form method="post" enctype="multipart/form-data">
        <?= csrf_champ() ?>
  <div class="row g-3">
    <div class="col-md-8">
      <div class="boite">
        <h6 class="fw-bold mb-3">Informations générales</h6>
        <div class="row g-3">
          <div class="col-6"><label>Référence</label>
            <input name="reference" class="form-control" placeholder="SU-RN-0042" value="<?= h($v["reference"]) ?>" required></div>
          <div class="col-6"><label>Désignation</label>
            <input name="designation" class="form-control" placeholder="Nom du produit" value="<?= h($v["designation"]) ?>" required></div>
          <div class="col-6"><label>Catégorie</label>
            <select name="categorie_id" class="form-select" required>
              <option value="">Choisir une catégorie</option>
              <?php foreach ($categories as $c) { ?>
                <option value="<?= $c["id"] ?>" <?= ($v["categorie_id"] == $c["id"]) ? "selected" : "" ?>><?= h($c["nom"]) ?></option>
              <?php } ?>
            </select></div>
          <div class="col-6"><label>Quantité en stock</label>
            <input type="number" min="0" name="stock" class="form-control" value="<?= h($v["stock"]) ?>" required></div>
          <div class="col-6"><label>Prix (DT)</label>
            <input type="number" step="0.001" min="0" name="prix" class="form-control" value="<?= h($v["prix"]) ?>" required></div>
          <div class="col-6"><label>Prix en promotion (DT)</label>
            <input type="number" step="0.001" min="0" name="prix_promo" class="form-control" value="<?= h($v["prix_promo"]) ?>"></div>
          <div class="col-12"><label>Description</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Décrivez le produit..."><?= h($v["description"]) ?></textarea></div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="boite mb-3">
        <h6 class="fw-bold">Photo du produit</h6>
        <div class="zone-photo">
          <i class="bi bi-cloud-arrow-up" style="font-size:22px"></i><br>
          <input type="file" name="photo" class="form-control form-control-sm mt-2" accept=".jpg,.jpeg,.png,.webp">
          <small>PNG, JPG ou WEBP</small>
        </div>
      </div>

      <div class="boite">
        <h6 class="fw-bold">Statut</h6>
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="disponible" id="dispo" <?= $disponible ? "checked" : "" ?>>
          <label class="form-check-label" for="dispo">Disponible</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="en_promotion" id="promo" <?= $en_promotion ? "checked" : "" ?>>
          <label class="form-check-label" for="promo">En promotion</label>
        </div>
      </div>

      <div class="d-flex gap-2 justify-content-end mt-3">
        <a href="index.php?page=produits" class="btn btn-blanc">Annuler</a>
        <button class="btn btn-bleu">Enregistrer le produit</button>
      </div>
    </div>
  </div>
</form>
