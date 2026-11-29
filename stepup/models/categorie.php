<?php
// MODÈLE : table "categories"

function toutes_categories() {
    return lire("SELECT * FROM categories ORDER BY nom");
}

function une_categorie($id) {
    return lire_une("SELECT * FROM categories WHERE id = ?", [(int)$id]);
}

function ajouter_categorie($code, $nom, $description) {
    return executer("INSERT INTO categories (code, nom, description) VALUES (?, ?, ?)",
                    [trim($code), trim($nom), trim($description)]);
}

function modifier_categorie($id, $code, $nom, $description) {
    return executer("UPDATE categories SET code = ?, nom = ?, description = ? WHERE id = ?",
                    [trim($code), trim($nom), trim($description), (int)$id]);
}

// On ne supprime pas une catégorie qui contient des produits
function supprimer_categorie($id) {
    $nb = lire_une("SELECT COUNT(*) AS n FROM produits WHERE categorie_id = ?", [(int)$id]);
    if ($nb["n"] > 0) {
        return false;
    }
    return executer("DELETE FROM categories WHERE id = ?", [(int)$id]);
}
