<?php
// MODÈLE : statistiques pour le tableau de bord de l'admin

// Chiffre d'affaires = total des commandes validées
function chiffre_affaires() {
    $r = lire_une("SELECT COALESCE(SUM(total), 0) AS n FROM commandes WHERE statut = 'Validée'");
    return $r["n"];
}

function nombre_clients() {
    $r = lire_une("SELECT COUNT(*) AS n FROM clients");
    return $r["n"];
}

function nombre_produits() {
    $r = lire_une("SELECT COUNT(*) AS n FROM produits");
    return $r["n"];
}

// Nombre de commandes par statut : [["statut" => "Validée", "n" => 3], ...]
function commandes_par_statut() {
    return lire("SELECT statut, COUNT(*) AS n FROM commandes GROUP BY statut");
}

// Les 5 produits les plus vendus (commandes non annulées)
function produits_plus_vendus() {
    return lire("SELECT p.designation, SUM(l.quantite) AS vendus
                 FROM lignes_commande l
                 JOIN produits p ON p.id = l.produit_id
                 JOIN commandes o ON o.id = l.commande_id
                 WHERE o.statut != 'Annulée'
                 GROUP BY p.id, p.designation
                 ORDER BY vendus DESC LIMIT 5");
}

// Produits dont le stock est faible
function produits_stock_faible() {
    return lire("SELECT * FROM produits WHERE stock <= 5 ORDER BY stock ASC LIMIT 5");
}
