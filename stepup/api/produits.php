<?php
// Petite API REST qui renvoie les produits en JSON
//   GET api/produits.php            -> tous les produits
//   GET api/produits.php?id=3       -> un seul produit
//   GET api/produits.php?promo=1    -> produits en promotion
//   GET api/produits.php?cat=2&q=run
require_once "../config.php";
require_once "../models/produit.php";

header("Content-Type: application/json; charset=utf-8");

if (isset($_GET["id"])) {
    $p = un_produit($_GET["id"]);
    if (!$p) {
        http_response_code(404);
        echo json_encode(["erreur" => "Produit introuvable"]);
    } else {
        echo json_encode($p);
    }
    exit;
}

$produits = liste_produits((int)($_GET["cat"] ?? 0), isset($_GET["promo"]), $_GET["q"] ?? "", $_GET["tri"] ?? "");
echo json_encode($produits);
