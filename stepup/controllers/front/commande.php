<?php
// CONTRÔLEUR : passer la commande (il faut être connecté)

exiger_client();

if (!isset($_SESSION["panier"]) || count($_SESSION["panier"]) == 0) {
    aller_a("index.php?page=panier");
}

// Calcul des lignes et du total
$lignes = [];
$total = 0;
foreach ($_SESSION["panier"] as $id => $quantite) {
    $p = un_produit($id);
    $montant = prix_final($p) * $quantite;
    $total = $total + $montant;
    $lignes[] = ["produit" => $p, "quantite" => $quantite, "montant" => $montant];
}
$livraison = 7.000;

$erreur = "";
$numero_commande = 0;
$adresse = $_SESSION["client"]["adresse"] ?? ""; // adresse du profil par défaut

// Formulaire envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adresse = trim($_POST["adresse"] ?? "");
    $mode = $_POST["mode_paiement"] ?? "Paiement à la livraison";
    if ($mode != "Carte bancaire") {
        $mode = "Paiement à la livraison";
    }

    if ($adresse == "") {
        $erreur = "Veuillez saisir votre adresse de livraison.";
    } else {
        $numero_commande = creer_commande($_SESSION["client"]["id"], $mode, $adresse);
        $_SESSION["panier"] = [];
    }
}

vue("front/commande", [
    "titre"           => "Commande",
    "lignes"          => $lignes,
    "total"           => $total,
    "livraison"       => $livraison,
    "erreur"          => $erreur,
    "numero_commande" => $numero_commande,
    "adresse"         => $adresse,
    "nom_client"      => $_SESSION["client"]["nom"],
], "front");
