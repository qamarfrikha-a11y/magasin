<?php
// CONTRÔLEUR ADMIN : tableau de bord (statistiques + graphiques)

// Commandes par statut (pour le graphique en anneau)
$statuts = [];
$nb_par_statut = [];
$nb_commandes = 0;
$nb_en_attente = 0;
foreach (commandes_par_statut() as $ligne) {
    $statuts[] = $ligne["statut"];
    $nb_par_statut[] = (int)$ligne["n"];
    $nb_commandes = $nb_commandes + $ligne["n"];
    if ($ligne["statut"] == "En attente") {
        $nb_en_attente = $ligne["n"];
    }
}

// Produits les plus vendus (pour le graphique en barres)
$noms_vendus = [];
$qte_vendus = [];
foreach (produits_plus_vendus() as $ligne) {
    $noms_vendus[] = $ligne["designation"];
    $qte_vendus[] = (int)$ligne["vendus"];
}

vue("admin/dashboard", [
    "page_active"   => "dashboard",
    "ca"            => chiffre_affaires(),
    "nb_clients"    => nombre_clients(),
    "nb_produits"   => nombre_produits(),
    "nb_commandes"  => $nb_commandes,
    "nb_en_attente" => $nb_en_attente,
    "statuts"       => $statuts,
    "nb_par_statut" => $nb_par_statut,
    "noms_vendus"   => $noms_vendus,
    "qte_vendus"    => $qte_vendus,
    "stock_faible"  => produits_stock_faible(),
    "dernieres"     => array_slice(toutes_commandes(), 0, 5),
], "admin");
