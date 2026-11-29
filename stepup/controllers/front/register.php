<?php
// CONTRÔLEUR : inscription d'un nouveau client

$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["mot_de_passe"] ?? "";
    $mdp2 = $_POST["mot_de_passe2"] ?? "";

    if ($nom == "" || $email == "" || $mdp == "") {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse e-mail n'est pas valide.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } elseif ($mdp != $mdp2) {
        $erreur = "Les deux mots de passe sont différents.";
    } elseif (!inscrire_client($nom, $email, $mdp)) {
        $erreur = "Cet e-mail est déjà utilisé.";
    } else {
        // inscription réussie : on connecte directement le client
        session_regenerate_id(true);
        $_SESSION["client"] = connecter_client($email, $mdp);
        aller_a("index.php");
    }
}

vue("front/register", [
    "titre"  => "Inscription",
    "erreur" => $erreur,
    "nom"    => $_POST["nom"] ?? "",
    "email"  => $_POST["email"] ?? "",
]);
