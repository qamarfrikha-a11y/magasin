// app.js : JavaScript du site (AJAX avec fetch)

// Jeton de sécurité (CSRF) lu dans la balise <meta> de la page
function jeton() {
    return document.querySelector('meta[name="csrf-token"]').content;
}

// Ajouter un produit au panier sans recharger la page
function ajouterAuPanier(id, quantite) {
    if (!quantite) {
        quantite = 1;
    }
    var donnees = new FormData();
    donnees.append("csrf", jeton());
    donnees.append("action", "ajouter");
    donnees.append("id", id);
    donnees.append("quantite", quantite);

    fetch("index.php?page=panier_action", { method: "POST", body: donnees })
        .then(function (reponse) { return reponse.json(); })
        .then(function (resultat) {
            if (resultat.ok) {
                // met à jour le petit chiffre sur l'icône du panier
                document.getElementById("nb-panier").textContent = resultat.nb;
                alert("Produit ajouté au panier !");
            } else {
                alert(resultat.message);
            }
        });
}

// Changer la quantité (+1 / -1) dans la page panier
function changerQuantite(id, changement) {
    var donnees = new FormData();
    donnees.append("csrf", jeton());
    donnees.append("action", "changer");
    donnees.append("id", id);
    donnees.append("changement", changement);

    fetch("index.php?page=panier_action", { method: "POST", body: donnees })
        .then(function (reponse) { return reponse.json(); })
        .then(function () {
            location.reload(); // on recharge pour recalculer les montants
        });
}

// Supprimer un produit du panier
function supprimerDuPanier(id) {
    var donnees = new FormData();
    donnees.append("csrf", jeton());
    donnees.append("action", "supprimer");
    donnees.append("id", id);

    fetch("index.php?page=panier_action", { method: "POST", body: donnees })
        .then(function (reponse) { return reponse.json(); })
        .then(function () {
            location.reload();
        });
}

// Vider tout le panier
function viderPanier() {
    if (!confirm("Vider le panier ?")) {
        return;
    }
    var donnees = new FormData();
    donnees.append("csrf", jeton());
    donnees.append("action", "vider");
    fetch("index.php?page=panier_action", { method: "POST", body: donnees })
        .then(function () { location.reload(); });
}

// Page détail : quantité choisie avant d'ajouter
function changerQuantiteDetail(changement) {
    var champ = document.getElementById("quantite-detail");
    var valeur = parseInt(champ.textContent) + changement;
    if (valeur < 1) {
        valeur = 1;
    }
    champ.textContent = valeur;
}

function ajouterDepuisDetail(id) {
    var quantite = parseInt(document.getElementById("quantite-detail").textContent);
    ajouterAuPanier(id, quantite);
}

// Admin : confirmation avant suppression
function confirmerSuppression(message) {
    return confirm(message);
}
