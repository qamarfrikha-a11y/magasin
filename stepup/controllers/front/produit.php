<?php
// CONTRÔLEUR : détail d'un produit

$produit = un_produit($_GET["id"] ?? 0);
if (!$produit) {
    aller_a("index.php");
}

$similaires = produits_similaires($produit["categorie_id"], $produit["id"]);

vue("front/produit", [
    "titre"      => "Détail produit",
    "produit"    => $produit,
    "similaires" => $similaires,
], "front");
