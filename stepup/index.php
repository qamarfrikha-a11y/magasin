<?php
// ------------------------------------------------------------
// POINT D'ENTRÉE du Front Office (le "routeur")
// Toutes les pages passent par ici : index.php?page=nom_de_la_page
// Il choisit le bon CONTRÔLEUR dans controllers/front/
// ------------------------------------------------------------
require_once "config.php";

$base = ""; // chemin vers le dossier du site (pour les images, css, js)

$page = $_GET["page"] ?? "accueil";

$pages_autorisees = ["accueil", "produit", "panier", "panier_action", "commande", "login", "register", "logout", "mes_commandes", "profil"];
if (!in_array($page, $pages_autorisees)) {
    $page = "accueil";
}

// Sécurité CSRF : tout formulaire (POST) doit contenir le bon jeton secret
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verifier_csrf($_POST["csrf"] ?? "");
}

require __DIR__ . "/controllers/front/" . $page . ".php";
