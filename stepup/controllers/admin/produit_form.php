<?php
// CONTRÔLEUR ADMIN : ajouter un produit, ou le modifier si ?id=... est présent

$id = (int)($_GET["id"] ?? 0);
$produit = $id > 0 ? un_produit($id) : null;
$erreur = "";
$envoye = ($_SERVER["REQUEST_METHOD"] == "POST");

if ($envoye) {
    // Upload de la photo (facultatif) : on vérifie que c'est bien une vraie image
    $photo = "";
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        $est_image = (getimagesize($_FILES["photo"]["tmp_name"]) !== false);
        if (in_array($extension, ["jpg", "jpeg", "png", "webp"]) && $est_image) {
            $photo = time() . "." . $extension; // nom généré par nous (pas celui de l'utilisateur)
            move_uploaded_file($_FILES["photo"]["tmp_name"], __DIR__ . "/../../assets/uploads/" . $photo);
        } else {
            $erreur = "La photo doit être une image JPG, PNG ou WEBP.";
        }
    }

    $donnees = [
        "reference"    => $_POST["reference"],
        "designation"  => $_POST["designation"],
        "description"  => $_POST["description"],
        "stock"        => $_POST["stock"],
        "prix"         => $_POST["prix"],
        "prix_promo"   => $_POST["prix_promo"] == "" ? 0 : $_POST["prix_promo"],
        "photo"        => $photo,
        "disponible"   => isset($_POST["disponible"]) ? 1 : 0,
        "en_promotion" => isset($_POST["en_promotion"]) ? 1 : 0,
        "categorie_id" => $_POST["categorie_id"],
    ];

    if ($erreur == "") {
        if ($id > 0) {
            $ok = modifier_produit($id, $donnees);
        } else {
            $ok = ajouter_produit($donnees);
        }
        if ($ok) {
            aller_a("index.php?page=produits&msg=ok");
        }
        $erreur = "Enregistrement impossible : cette référence existe déjà.";
    }
}

// Valeurs à afficher dans le formulaire (celles envoyées, sinon celles du produit)
$v = [];
foreach (["reference", "designation", "description", "stock", "prix", "prix_promo", "categorie_id"] as $champ) {
    $v[$champ] = $_POST[$champ] ?? ($produit[$champ] ?? "");
}
if ($v["stock"] === "") { $v["stock"] = 0; }
if ($v["prix_promo"] == 0) { $v["prix_promo"] = ""; }

if ($envoye) {
    $disponible = isset($_POST["disponible"]);
    $en_promotion = isset($_POST["en_promotion"]);
} else {
    $disponible = (!$produit || $produit["disponible"] == 1);
    $en_promotion = ($produit && $produit["en_promotion"] == 1);
}

vue("admin/produit_form", [
    "page_active"  => "produits",
    "id"           => $id,
    "v"            => $v,
    "categories"   => toutes_categories(),
    "disponible"   => $disponible,
    "en_promotion" => $en_promotion,
    "erreur"       => $erreur,
], "admin");
