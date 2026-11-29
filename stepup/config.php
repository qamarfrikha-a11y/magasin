<?php
// ------------------------------------------------------------
// config.php : connexion à la base + petites fonctions utiles
// ------------------------------------------------------------
session_start();

mysqli_report(MYSQLI_REPORT_OFF); // on gère nous-mêmes les erreurs (pas d'exception)

$conn = mysqli_connect("localhost", "root", "", "stepup");
if (!$conn) {
    die("Erreur de connexion à la base de données");
}
mysqli_set_charset($conn, "utf8mb4");

// ------------------------------------------------------------
// REQUÊTES SÉCURISÉES (requêtes préparées)
// On écrit des "?" dans le SQL et on donne les valeurs à part :
//   lire("SELECT * FROM produits WHERE id = ?", [$id]);
// Les valeurs ne peuvent jamais modifier la requête (pas d'injection SQL).
// ------------------------------------------------------------
function preparer($sql, $valeurs) {
    global $conn;
    $requete = mysqli_prepare($conn, $sql);
    if (!$requete) {
        die("Erreur SQL : " . mysqli_error($conn));
    }
    if (count($valeurs) > 0) {
        $types = str_repeat("s", count($valeurs)); // "s" = chaîne (MySQL convertit si besoin)
        mysqli_stmt_bind_param($requete, $types, ...$valeurs);
    }
    mysqli_stmt_execute($requete);
    return $requete;
}

// SELECT : retourne un tableau de lignes
function lire($sql, $valeurs = []) {
    $requete = preparer($sql, $valeurs);
    $resultat = mysqli_stmt_get_result($requete);
    $lignes = [];
    while ($ligne = mysqli_fetch_assoc($resultat)) {
        $lignes[] = $ligne;
    }
    mysqli_stmt_close($requete);
    return $lignes;
}

// SELECT : retourne une seule ligne (ou null)
function lire_une($sql, $valeurs = []) {
    $lignes = lire($sql, $valeurs);
    return count($lignes) > 0 ? $lignes[0] : null;
}

// INSERT / UPDATE / DELETE : retourne true si ça a marché, false sinon
function executer($sql, $valeurs = []) {
    $requete = preparer($sql, $valeurs);
    $ok = (mysqli_stmt_errno($requete) == 0);
    mysqli_stmt_close($requete);
    return $ok;
}

function dernier_id() {
    global $conn;
    return mysqli_insert_id($conn);
}

// ------------------------------------------------------------
// PROTECTION CSRF
// Chaque formulaire contient un jeton secret. Le routeur vérifie
// que le jeton reçu est le même que celui de la session.
// ------------------------------------------------------------
function csrf_token() {
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(16));
    }
    return $_SESSION["csrf"];
}

// Champ caché à mettre dans chaque <form method="post">
function csrf_champ() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function verifier_csrf($valeur) {
    if (!hash_equals(csrf_token(), (string)$valeur)) {
        http_response_code(403);
        die("Requête invalide (jeton de sécurité incorrect). Retournez en arrière et réessayez.");
    }
}

// ------------------------------------------------------------
// Petites fonctions utiles
// ------------------------------------------------------------

// Protège une valeur avant de l'afficher en HTML
function h($valeur) {
    return htmlspecialchars($valeur ?? "");
}

// Formate un prix : 129.9 -> "129,900 DT"
function prix($nombre) {
    return number_format($nombre, 3, ",", " ") . " DT";
}

// Redirige vers une page
function aller_a($page) {
    header("Location: " . $page);
    exit;
}

// Doit être connecté en tant que client
function exiger_client() {
    if (!isset($_SESSION["client"])) {
        aller_a("index.php?page=login&suite=1");
    }
}

// Doit être connecté en tant qu'admin
function exiger_admin() {
    if (!isset($_SESSION["admin"])) {
        aller_a("index.php?page=login");
    }
}

// Affiche une VUE (fichier HTML du dossier views/).
// $donnees = les variables que la vue pourra utiliser
// $layout  = "front" ou "admin" pour ajouter l'en-tête et le pied de page
function vue($fichier, $donnees = [], $layout = "") {
    global $base;
    extract($donnees);
    if ($layout != "") {
        require __DIR__ . "/views/$layout/header.php";
    }
    require __DIR__ . "/views/$fichier.php";
    if ($layout != "") {
        require __DIR__ . "/views/$layout/footer.php";
    }
}

// On charge tous les modèles
require_once __DIR__ . "/models/produit.php";
require_once __DIR__ . "/models/categorie.php";
require_once __DIR__ . "/models/commande.php";
require_once __DIR__ . "/models/client.php";
require_once __DIR__ . "/models/stats.php";

// Nombre d'articles dans le panier
function nb_panier() {
    $total = 0;
    if (isset($_SESSION["panier"])) {
        foreach ($_SESSION["panier"] as $quantite) {
            $total = $total + $quantite;
        }
    }
    return $total;
}
