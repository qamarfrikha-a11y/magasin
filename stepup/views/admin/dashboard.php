<?php // VUE ADMIN : tableau de bord. Variables : $ca, $nb_clients, $nb_produits, $nb_commandes, $nb_en_attente, $statuts, $nb_par_statut, $noms_vendus, $qte_vendus, $stock_faible, $dernieres ?>
<h4 class="fw-bold mb-0">Tableau de bord</h4>
<small class="text-muted">Vue d'ensemble de votre boutique.</small>

<div class="row g-3 mt-1 mb-3">
  <div class="col-6 col-md-3"><div class="stat-box"><small>Chiffre d'affaires (validé)</small><div class="valeur" style="font-size:20px"><?= prix($ca) ?></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-box"><small>Commandes</small><div class="valeur"><?= $nb_commandes ?></div><small class="text-muted"><?= $nb_en_attente ?> en attente</small></div></div>
  <div class="col-6 col-md-3"><div class="stat-box"><small>Clients</small><div class="valeur"><?= $nb_clients ?></div></div></div>
  <div class="col-6 col-md-3"><div class="stat-box"><small>Produits</small><div class="valeur"><?= $nb_produits ?></div></div></div>
</div>

<div class="row g-3">
  <div class="col-md-7">
    <div class="boite">
      <h6 class="fw-bold">Produits les plus vendus</h6>
      <?php if (count($noms_vendus) == 0) { ?>
        <p class="text-muted mb-0">Pas encore de ventes.</p>
      <?php } else { ?>
        <canvas id="graph-ventes" height="140"></canvas>
      <?php } ?>
    </div>
  </div>
  <div class="col-md-5">
    <div class="boite">
      <h6 class="fw-bold">Commandes par statut</h6>
      <?php if (count($statuts) == 0) { ?>
        <p class="text-muted mb-0">Pas encore de commandes.</p>
      <?php } else { ?>
        <canvas id="graph-statuts" height="200"></canvas>
      <?php } ?>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-md-7">
    <div class="table-su">
      <div class="p-3 pb-0 d-flex justify-content-between">
        <h6 class="fw-bold">Dernières commandes</h6>
        <a href="index.php?page=commandes" style="font-size:12px">Tout voir</a>
      </div>
      <table class="table table-hover">
        <thead><tr><th>N°</th><th>Client</th><th>Total</th><th>Statut</th></tr></thead>
        <tbody>
          <?php foreach ($dernieres as $c) {
              if ($c["statut"] == "Validée") { $classe = "statut-bleu"; }
              elseif ($c["statut"] == "Annulée") { $classe = "statut-rouge"; }
              else { $classe = "statut-jaune"; }
          ?>
            <tr>
              <td>#<?= $c["id"] ?></td>
              <td><?= h($c["client_nom"]) ?></td>
              <td><?= prix($c["total"]) ?></td>
              <td><span class="statut <?= $classe ?>"><?= h($c["statut"]) ?></span></td>
            </tr>
          <?php } ?>
          <?php if (count($dernieres) == 0) { ?>
            <tr><td colspan="4" class="text-center text-muted py-3">Aucune commande.</td></tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-5">
    <div class="table-su">
      <div class="p-3 pb-0 d-flex justify-content-between">
        <h6 class="fw-bold">Stock faible</h6>
        <a href="index.php?page=produits&statut=stock_faible" style="font-size:12px">Tout voir</a>
      </div>
      <table class="table table-hover">
        <thead><tr><th>Produit</th><th class="text-end">Stock</th></tr></thead>
        <tbody>
          <?php foreach ($stock_faible as $p) { ?>
            <tr>
              <td><?= h($p["designation"]) ?><br><small class="text-muted"><?= h($p["reference"]) ?></small></td>
              <td class="text-end"><span class="statut <?= $p["stock"] == 0 ? 'statut-rouge' : 'statut-jaune' ?>"><?= $p["stock"] ?></span></td>
            </tr>
          <?php } ?>
          <?php if (count($stock_faible) == 0) { ?>
            <tr><td colspan="2" class="text-center text-muted py-3">Tous les stocks sont corrects.</td></tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  // Les données viennent du contrôleur (converties en JSON par PHP)
  var nomsVendus = <?= json_encode($noms_vendus) ?>;
  var qteVendus = <?= json_encode($qte_vendus) ?>;
  var statuts = <?= json_encode($statuts) ?>;
  var nbParStatut = <?= json_encode($nb_par_statut) ?>;

  if (document.getElementById("graph-ventes")) {
    new Chart(document.getElementById("graph-ventes"), {
      type: "bar",
      data: {
        labels: nomsVendus,
        datasets: [{ label: "Quantité vendue", data: qteVendus, backgroundColor: "#5f6b48", borderRadius: 6 }]
      },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }

  if (document.getElementById("graph-statuts")) {
    // une couleur par statut
    var couleurs = { "En attente": "#d97706", "Validée": "#5f6b48", "Annulée": "#dc2626" };
    var fond = statuts.map(function (s) { return couleurs[s] || "#a9b390"; });
    new Chart(document.getElementById("graph-statuts"), {
      type: "doughnut",
      data: { labels: statuts, datasets: [{ data: nbParStatut, backgroundColor: fond }] },
      options: { plugins: { legend: { position: "bottom" } } }
    });
  }
</script>
