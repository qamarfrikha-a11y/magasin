<?php // VUE ADMIN : catégories. Variables : $categories, $modif, $message, $erreur ?>
<h4 class="fw-bold mb-0">Gestion des catégories</h4>
<small class="text-muted">Organisez vos produits par catégorie.</small>

<?php if ($message != "") { ?><div class="alerte-su alerte-ok mt-3"><?= h($message) ?></div><?php } ?>
<?php if ($erreur != "") { ?><div class="alerte-su alerte-ko mt-3"><?= h($erreur) ?></div><?php } ?>

<div class="row g-3 mt-1">
  <div class="col-md-8">
    <div class="table-su">
      <table class="table table-hover">
        <thead><tr><th>Code</th><th>Nom</th><th>Description</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php foreach ($categories as $c) { ?>
            <tr>
              <td><b><?= h($c["code"]) ?></b></td>
              <td><?= h($c["nom"]) ?></td>
              <td class="text-muted"><?= h($c["description"]) ?></td>
              <td class="text-end">
                <a href="index.php?page=categories&modifier=<?= $c["id"] ?>" class="btn-icone modif"><i class="bi bi-pencil"></i></a>
                <a href="index.php?page=categories&supprimer=<?= $c["id"] ?>&csrf=<?= csrf_token() ?>" class="btn-icone suppr"
                   onclick="return confirmerSuppression('Supprimer cette catégorie ?')"><i class="bi bi-trash"></i></a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-4">
    <div class="boite">
      <h6 class="fw-bold"><?= $modif ? "Modifier la catégorie" : "Nouvelle catégorie" ?></h6>
      <form method="post" action="index.php?page=categories">
        <?= csrf_champ() ?>
        <input type="hidden" name="id" value="<?= $modif ? $modif["id"] : 0 ?>">
        <label>Code</label>
        <input name="code" class="form-control mb-2" value="<?= $modif ? h($modif["code"]) : "" ?>" required>
        <label>Nom</label>
        <input name="nom" class="form-control mb-2" value="<?= $modif ? h($modif["nom"]) : "" ?>" required>
        <label>Description</label>
        <textarea name="description" rows="3" class="form-control mb-3"><?= $modif ? h($modif["description"]) : "" ?></textarea>
        <button class="btn btn-bleu w-100">Enregistrer</button>
        <?php if ($modif) { ?><a href="index.php?page=categories" class="btn btn-blanc w-100 mt-2">Annuler</a><?php } ?>
      </form>
    </div>
  </div>
</div>
