<?php
// CONTRÔLEUR AJAX : actions du panier, répond en JSON (pas de vue HTML)

header("Content-Type: application/json");

if (!isset($_SESSION["panier"])) {
    $_SESSION["panier"] = [];
}

$action = $_POST["action"] ?? "";
$id = (int)($_POST["id"] ?? 0);

if ($action == "ajouter") {
    $quantite = (int)($_POST["quantite"] ?? 1);
    $p = un_produit($id);

    if (!$p || $p["disponible"] == 0 || $p["stock"] <= 0) {
        echo json_encode(["ok" => false, "message" => "Produit indisponible"]);
        exit;
    }

    $deja = $_SESSION["panier"][$id] ?? 0;
    $nouvelle = $deja + $quantite;
    if ($nouvelle > $p["stock"]) {
        $nouvelle = $p["stock"]; // on ne dépasse pas le stock
    }
    $_SESSION["panier"][$id] = $nouvelle;
    echo json_encode(["ok" => true, "nb" => nb_panier()]);
    exit;
}

if ($action == "changer") {
    $changement = (int)($_POST["changement"] ?? 0);
    if (isset($_SESSION["panier"][$id])) {
        $p = un_produit($id);
        $nouvelle = $_SESSION["panier"][$id] + $changement;
        if ($nouvelle < 1) {
            $nouvelle = 1;
        }
        if ($nouvelle > $p["stock"]) {
            $nouvelle = $p["stock"];
        }
        $_SESSION["panier"][$id] = $nouvelle;
    }
    echo json_encode(["ok" => true, "nb" => nb_panier()]);
    exit;
}

if ($action == "supprimer") {
    unset($_SESSION["panier"][$id]);
    echo json_encode(["ok" => true, "nb" => nb_panier()]);
    exit;
}

if ($action == "vider") {
    $_SESSION["panier"] = [];
    echo json_encode(["ok" => true, "nb" => 0]);
    exit;
}

echo json_encode(["ok" => false, "message" => "Action inconnue"]);
