<?php
// CONTRÔLEUR ADMIN : liste des produits (stats, filtres, pagination, suppression)

$message = "";
$erreur = "";

// Suppression (le lien contient le jeton de sécurité)
if (isset($_GET["supprimer"])) {
    verifier_csrf($_GET["csrf"] ?? "");
    if (supprimer_produit($_GET["supprimer"])) {
        aller_a("index.php?page=produits&msg=ok");
    }
    $erreur = "Impossible de supprimer : ce produit est dans une commande. Rendez-le plutôt indisponible.";
}
if (isset($_GET["msg"])) {
    $message = "Opération effectuée avec succès.";
}

// Filtres
$mot = $_GET["q"] ?? "";
$categorie = (int)($_GET["cat"] ?? 0);
$statut = $_GET["statut"] ?? "";

$tous = liste_produits($categorie, false, $mot, "");
$produits_filtres = [];
foreach ($tous as $p) {
    if ($statut == "promo" && $p["en_promotion"] != 1) { continue; }
    if ($statut == "stock_faible" && !($p["stock"] <= 5)) { continue; }
    if ($statut == "indispo" && $p["disponible"] == 1 && $p["stock"] > 0) { continue; }
    $produits_filtres[] = $p;
}

// Pagination : 7 produits par page (paramètre "p" dans l'URL)
$par_page = 7;
$total_filtre = count($produits_filtres);
$nb_pages = max(1, ceil($total_filtre / $par_page));
$num_page = max(1, min((int)($_GET["p"] ?? 1), $nb_pages));
$affiches = array_slice($produits_filtres, ($num_page - 1) * $par_page, $par_page);

// Statistiques
$all = liste_produits();
$nb_total = count($all);
$nb_promo = 0;
$nb_faible = 0;
$nb_rupture = 0;
foreach ($all as $p) {
    if ($p["en_promotion"] == 1) { $nb_promo++; }
    if ($p["stock"] > 0 && $p["stock"] <= 5) { $nb_faible++; }
    if ($p["stock"] == 0) { $nb_rupture++; }
}

vue("admin/produits", [
    "page_active"  => "produits",
    "produits"     => $affiches,
    "categories"   => toutes_categories(),
    "mot"          => $mot,
    "categorie"    => $categorie,
    "statut"       => $statut,
    "total_filtre" => $total_filtre,
    "nb_pages"     => $nb_pages,
    "num_page"     => $num_page,
    "nb_total"     => $nb_total,
    "nb_promo"     => $nb_promo,
    "nb_faible"    => $nb_faible,
    "nb_rupture"   => $nb_rupture,
    "message"      => $message,
    "erreur"       => $erreur,
], "admin");
