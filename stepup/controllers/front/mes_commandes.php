<?php
// CONTRÔLEUR : historique des commandes du client connecté

exiger_client();

$commandes = [];
foreach (commandes_du_client($_SESSION["client"]["id"]) as $c) {
    $c["lignes"] = lignes_de_commande($c["id"]); // les produits de chaque commande
    $commandes[] = $c;
}

vue("front/mes_commandes", [
    "titre"     => "Mes commandes",
    "commandes" => $commandes,
], "front");
