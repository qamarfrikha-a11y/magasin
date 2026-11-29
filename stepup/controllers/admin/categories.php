<?php
// CONTRÔLEUR ADMIN : catégories (ajouter, modifier, supprimer)

$message = "";
$erreur = "";

// Suppression (le lien contient le jeton de sécurité)
if (isset($_GET["supprimer"])) {
    verifier_csrf($_GET["csrf"] ?? "");
    if (supprimer_categorie($_GET["supprimer"])) {
        $message = "Catégorie supprimée.";
    } else {
        $erreur = "Impossible : cette catégorie contient des produits.";
    }
}

// Ajout ou modification (formulaire envoyé)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["id"];
    if (trim($_POST["code"]) == "" || trim($_POST["nom"]) == "") {
        $erreur = "Le code et le nom sont obligatoires.";
    } else {
        if ($id > 0) {
            $ok = modifier_categorie($id, $_POST["code"], $_POST["nom"], $_POST["description"]);
        } else {
            $ok = ajouter_categorie($_POST["code"], $_POST["nom"], $_POST["description"]);
        }
        if ($ok) {
            aller_a("index.php?page=categories&msg=ok");
        }
        $erreur = "Enregistrement impossible : ce code existe déjà.";
    }
}
if (isset($_GET["msg"])) {
    $message = "Opération effectuée avec succès.";
}

vue("admin/categories", [
    "page_active" => "categories",
    "categories"  => toutes_categories(),
    "modif"       => isset($_GET["modifier"]) ? une_categorie($_GET["modifier"]) : null,
    "message"     => $message,
    "erreur"      => $erreur,
], "admin");
