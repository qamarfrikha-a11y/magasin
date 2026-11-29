<?php
// ------------------------------------------------------------
// POINT D'ENTRÉE du Back Office (le "routeur" de l'admin)
// admin/index.php?page=nom_de_la_page
// ------------------------------------------------------------
require_once "../config.php";

$base = "../"; // on est dans le dossier admin/, donc on remonte d'un niveau

$page = $_GET["page"] ?? "dashboard";

$pages_autorisees = ["login", "logout", "dashboard", "produits", "produit_form", "categories", "commandes"];
if (!in_array($page, $pages_autorisees)) {
    $page = "dashboard";
}

// Toutes les pages sauf login/logout demandent d'être administrateur connecté
if ($page != "login" && $page != "logout") {
    exiger_admin();
}

// Sécurité CSRF : tout formulaire (POST) doit contenir le bon jeton secret
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    verifier_csrf($_POST["csrf"] ?? "");
}

require __DIR__ . "/../controllers/admin/" . $page . ".php";
