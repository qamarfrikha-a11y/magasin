<?php
// CONTRÔLEUR : connexion d'un client

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $client = connecter_client($_POST["email"] ?? "", $_POST["mot_de_passe"] ?? "");
    if ($client) {
        session_regenerate_id(true); // nouvel identifiant de session après connexion (sécurité)
        $_SESSION["client"] = $client;
        // si le client venait de son panier, on l'envoie à la commande
        if (nb_panier() > 0 && isset($_GET["suite"])) {
            aller_a("index.php?page=commande");
        }
        aller_a("index.php");
    } else {
        $erreur = "E-mail ou mot de passe incorrect.";
    }
}

// pas de layout : la page de connexion a son propre design
vue("front/login", ["titre" => "Connexion", "erreur" => $erreur]);
