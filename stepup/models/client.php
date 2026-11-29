<?php
// MODÈLE : table "clients" (et "admins" pour la connexion)

function inscrire_client($nom, $email, $mot_de_passe) {
    $deja = lire_une("SELECT id FROM clients WHERE email = ?", [trim($email)]);
    if ($deja) {
        return false; // e-mail déjà utilisé
    }
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    return executer("INSERT INTO clients (nom, email, mot_de_passe) VALUES (?, ?, ?)",
                    [trim($nom), trim($email), $hash]);
}

// Retourne le client (sans son mot de passe) si e-mail + mot de passe corrects, sinon null
function connecter_client($email, $mot_de_passe) {
    $c = lire_une("SELECT * FROM clients WHERE email = ?", [trim($email)]);
    if ($c && password_verify($mot_de_passe, $c["mot_de_passe"])) {
        unset($c["mot_de_passe"]); // on ne garde jamais le mot de passe en session
        return $c;
    }
    return null;
}

function un_client($id) {
    $c = lire_une("SELECT * FROM clients WHERE id = ?", [(int)$id]);
    if ($c) {
        unset($c["mot_de_passe"]);
    }
    return $c;
}

function modifier_client($id, $nom, $adresse, $telephone) {
    return executer("UPDATE clients SET nom = ?, adresse = ?, telephone = ? WHERE id = ?",
                    [trim($nom), trim($adresse), trim($telephone), (int)$id]);
}

// Change le mot de passe seulement si l'ancien est correct
function changer_mot_de_passe($id, $ancien, $nouveau) {
    $c = lire_une("SELECT mot_de_passe FROM clients WHERE id = ?", [(int)$id]);
    if (!$c || !password_verify($ancien, $c["mot_de_passe"])) {
        return false;
    }
    return executer("UPDATE clients SET mot_de_passe = ? WHERE id = ?",
                    [password_hash($nouveau, PASSWORD_DEFAULT), (int)$id]);
}

function connecter_admin($email, $mot_de_passe) {
    $a = lire_une("SELECT * FROM admins WHERE email = ?", [trim($email)]);
    if ($a && password_verify($mot_de_passe, $a["mot_de_passe"])) {
        unset($a["mot_de_passe"]);
        return $a;
    }
    return null;
}
