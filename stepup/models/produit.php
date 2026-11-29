<?php
// MODÈLE : tout ce qui touche à la table "produits"
// (requêtes préparées : les valeurs sont données séparément avec des "?")

// Prix réellement payé (promo ou normal)
function prix_final($p) {
    if ($p["en_promotion"] == 1 && $p["prix_promo"] > 0) {
        return $p["prix_promo"];
    }
    return $p["prix"];
}

// Liste avec filtres : catégorie, promotions seulement, mot-clé, tri
function liste_produits($categorie = 0, $promo = false, $mot = "", $tri = "") {
    $sql = "SELECT p.*, c.nom AS categorie_nom FROM produits p
            JOIN categories c ON c.id = p.categorie_id WHERE 1=1";
    $valeurs = [];

    if ($categorie > 0) {
        $sql .= " AND p.categorie_id = ?";
        $valeurs[] = (int)$categorie;
    }
    if ($promo) {
        $sql .= " AND p.en_promotion = 1";
    }
    if ($mot != "") {
        $sql .= " AND (p.designation LIKE ? OR p.reference LIKE ?)";
        $valeurs[] = "%" . $mot . "%";
        $valeurs[] = "%" . $mot . "%";
    }

    if ($tri == "prix_asc") {
        $sql .= " ORDER BY p.prix ASC";
    } elseif ($tri == "prix_desc") {
        $sql .= " ORDER BY p.prix DESC";
    } else {
        $sql .= " ORDER BY p.id ASC";
    }
    return lire($sql, $valeurs);
}

function un_produit($id) {
    return lire_une("SELECT p.*, c.nom AS categorie_nom FROM produits p
                     JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?", [(int)$id]);
}

function produits_similaires($categorie_id, $id_exclu) {
    return lire("SELECT p.*, c.nom AS categorie_nom FROM produits p
                 JOIN categories c ON c.id = p.categorie_id
                 WHERE p.categorie_id = ? AND p.id != ? LIMIT 4",
                [(int)$categorie_id, (int)$id_exclu]);
}

function ajouter_produit($d) {
    return executer("INSERT INTO produits (reference, designation, description, stock, prix, prix_promo, photo, disponible, en_promotion, categorie_id)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [trim($d["reference"]), trim($d["designation"]), trim($d["description"]),
         (int)$d["stock"], (float)$d["prix"], (float)$d["prix_promo"], $d["photo"],
         (int)$d["disponible"], (int)$d["en_promotion"], (int)$d["categorie_id"]]);
}

function modifier_produit($id, $d) {
    $sql = "UPDATE produits SET reference = ?, designation = ?, description = ?, stock = ?,
            prix = ?, prix_promo = ?, disponible = ?, en_promotion = ?, categorie_id = ?";
    $valeurs = [trim($d["reference"]), trim($d["designation"]), trim($d["description"]),
                (int)$d["stock"], (float)$d["prix"], (float)$d["prix_promo"],
                (int)$d["disponible"], (int)$d["en_promotion"], (int)$d["categorie_id"]];

    if ($d["photo"] != "") {
        $sql .= ", photo = ?";
        $valeurs[] = $d["photo"];
    }
    $sql .= " WHERE id = ?";
    $valeurs[] = (int)$id;
    return executer($sql, $valeurs);
}

// Retourne false si le produit est déjà dans une commande
function supprimer_produit($id) {
    return executer("DELETE FROM produits WHERE id = ?", [(int)$id]);
}
