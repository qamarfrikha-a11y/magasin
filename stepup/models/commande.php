<?php
// MODÈLE : commandes + lignes de commande

// Crée la commande à partir du panier (session)
function creer_commande($client_id, $mode_paiement, $adresse) {
    $total = 7; // frais de livraison fixes (7 DT)
    foreach ($_SESSION["panier"] as $id => $qte) {
        $p = un_produit($id);
        $total = $total + prix_final($p) * $qte;
    }

    executer("INSERT INTO commandes (client_id, date_commande, total, statut, mode_paiement, adresse_livraison)
              VALUES (?, NOW(), ?, 'En attente', ?, ?)",
             [(int)$client_id, $total, $mode_paiement, trim($adresse)]);
    $commande_id = dernier_id();

    foreach ($_SESSION["panier"] as $id => $qte) {
        $p = un_produit($id);
        executer("INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)",
                 [$commande_id, (int)$id, (int)$qte, prix_final($p)]);
        // on diminue le stock
        executer("UPDATE produits SET stock = stock - ? WHERE id = ?", [(int)$qte, (int)$id]);
    }
    return $commande_id;
}

function toutes_commandes() {
    return lire("SELECT o.*, c.nom AS client_nom, c.email AS client_email FROM commandes o
                 JOIN clients c ON c.id = o.client_id ORDER BY o.id DESC");
}

function une_commande($id) {
    return lire_une("SELECT o.*, c.nom AS client_nom, c.email AS client_email FROM commandes o
                     JOIN clients c ON c.id = o.client_id WHERE o.id = ?", [(int)$id]);
}

function lignes_de_commande($commande_id) {
    return lire("SELECT l.*, p.designation FROM lignes_commande l
                 JOIN produits p ON p.id = l.produit_id WHERE l.commande_id = ?", [(int)$commande_id]);
}

function commandes_du_client($client_id) {
    return lire("SELECT * FROM commandes WHERE client_id = ? ORDER BY id DESC", [(int)$client_id]);
}

// Valide une commande et envoie un e-mail au client
function valider_commande($id, $date_livraison) {
    executer("UPDATE commandes SET statut = 'Validée', date_livraison = ? WHERE id = ?",
             [$date_livraison, (int)$id]);

    $cmd = une_commande($id);
    $sujet = "StepUp - Votre commande #" . $id . " est validée";
    $message = "Bonjour " . $cmd["client_nom"] . ",\n\n"
             . "Votre commande #" . $id . " a été validée.\n"
             . "Date de livraison prévue : " . $date_livraison . "\n"
             . "Montant total : " . prix($cmd["total"]) . "\n\n"
             . "Merci pour votre confiance,\nL'équipe StepUp";
    // mail() ne marche que si le serveur mail est configuré (voir README)
    @mail($cmd["client_email"], $sujet, $message, "From: no-reply@stepup.tn");
}

// Annule une commande et remet les produits en stock
function annuler_commande($id) {
    $cmd = une_commande($id);
    if (!$cmd || $cmd["statut"] == "Annulée") {
        return;
    }
    foreach (lignes_de_commande($id) as $l) {
        executer("UPDATE produits SET stock = stock + ? WHERE id = ?", [(int)$l["quantite"], (int)$l["produit_id"]]);
    }
    executer("UPDATE commandes SET statut = 'Annulée' WHERE id = ?", [(int)$id]);
}
