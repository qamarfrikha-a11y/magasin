<?php
// CONTRÔLEUR : profil du client (infos personnelles + changement de mot de passe)

exiger_client();

$id = $_SESSION["client"]["id"];
$message = "";
$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (($_POST["action"] ?? "") == "infos") {
        if (trim($_POST["nom"] ?? "") == "") {
            $erreur = "Le nom est obligatoire.";
        } else {
            modifier_client($id, $_POST["nom"], $_POST["adresse"] ?? "", $_POST["telephone"] ?? "");
            $_SESSION["client"] = un_client($id); // on rafraîchit la session
            $message = "Vos informations ont été mises à jour.";
        }
    }

    if (($_POST["action"] ?? "") == "mot_de_passe") {
        $nouveau = $_POST["nouveau"] ?? "";
        if (strlen($nouveau) < 6) {
            $erreur = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
        } elseif ($nouveau != ($_POST["nouveau2"] ?? "")) {
            $erreur = "Les deux nouveaux mots de passe sont différents.";
        } elseif (!changer_mot_de_passe($id, $_POST["ancien"] ?? "", $nouveau)) {
            $erreur = "L'ancien mot de passe est incorrect.";
        } else {
            $message = "Votre mot de passe a été changé.";
        }
    }
}

vue("front/profil", [
    "titre"   => "Mon profil",
    "client"  => un_client($id),
    "message" => $message,
    "erreur"  => $erreur,
], "front");
