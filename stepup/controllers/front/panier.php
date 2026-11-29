<?php
// CONTRÔLEUR : affichage du panier (produit, prix, quantité, montant, total)

$lignes = [];
$total = 0;
if (isset($_SESSION["panier"])) {
    foreach ($_SESSION["panier"] as $id => $quantite) {
        $p = un_produit($id);
        if ($p) {
            $montant = prix_final($p) * $quantite;
            $total = $total + $montant;
            $lignes[] = ["produit" => $p, "quantite" => $quantite, "montant" => $montant];
        }
    }
}
$livraison = ($total > 0) ? 7.000 : 0;

vue("front/panier", [
    "titre"     => "Mon panier",
    "lignes"    => $lignes,
    "total"     => $total,
    "livraison" => $livraison,
], "front");
