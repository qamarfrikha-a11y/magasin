<?php
// CONTRÔLEUR : catalogue (recherche, catégories, promotions, tri, pagination)

$categorie = (int)($_GET["cat"] ?? 0);
$promo = isset($_GET["promo"]);
$mot = $_GET["q"] ?? "";
$tri = $_GET["tri"] ?? "";

$tous = liste_produits($categorie, $promo, $mot, $tri);

// Pagination : 8 produits par page (paramètre "p" dans l'URL)
$par_page = 8;
$total = count($tous);
$nb_pages = max(1, ceil($total / $par_page));
$num_page = max(1, min((int)($_GET["p"] ?? 1), $nb_pages));
$produits = array_slice($tous, ($num_page - 1) * $par_page, $par_page);

// Filtres actuels (sans "p") : servent à construire les liens de pagination
$filtres = $_GET;
unset($filtres["p"]);

vue("front/accueil", [
    "titre"      => "Catalogue",
    "produits"   => $produits,
    "categories" => toutes_categories(),
    "categorie"  => $categorie,
    "promo"      => $promo,
    "mot"        => $mot,
    "tri"        => $tri,
    "total"      => $total,
    "nb_pages"   => $nb_pages,
    "num_page"   => $num_page,
    "filtres"    => $filtres,
], "front");
