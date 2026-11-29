<?php
// CONTRÔLEUR ADMIN : suivi des commandes (détails, validation + e-mail, annulation)

// Valider une commande (formulaire POST : le jeton est déjà vérifié par le routeur)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["valider"])) {
    valider_commande($_POST["id"], $_POST["date_livraison"]);
    aller_a("index.php?page=commandes&msg=validee");
}

// Annuler une commande (le lien contient le jeton de sécurité)
if (isset($_GET["annuler"])) {
    verifier_csrf($_GET["csrf"] ?? "");
    annuler_commande($_GET["annuler"]);
    aller_a("index.php?page=commandes&msg=annulee");
}

// Détail d'une commande (si ?voir=...)
$detail = null;
$lignes = [];
if (isset($_GET["voir"])) {
    $detail = une_commande($_GET["voir"]);
    if ($detail) {
        $lignes = lignes_de_commande($detail["id"]);
    }
}

$message = "";
if (isset($_GET["msg"])) {
    $message = ($_GET["msg"] == "validee") ? "Commande validée, e-mail envoyé au client." : "Commande annulée.";
}

vue("admin/commandes", [
    "page_active" => "commandes",
    "commandes"   => toutes_commandes(),
    "detail"      => $detail,
    "lignes"      => $lignes,
    "message"     => $message,
], "admin");
