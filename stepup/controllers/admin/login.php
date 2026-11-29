<?php
// CONTRÔLEUR ADMIN : connexion de l'administrateur

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin = connecter_admin($_POST["email"] ?? "", $_POST["mot_de_passe"] ?? "");
    if ($admin) {
        session_regenerate_id(true); // nouvel identifiant de session après connexion (sécurité)
        $_SESSION["admin"] = $admin;
        aller_a("index.php?page=dashboard");
    } else {
        $erreur = "E-mail ou mot de passe incorrect.";
    }
}

vue("admin/login", ["erreur" => $erreur]);
