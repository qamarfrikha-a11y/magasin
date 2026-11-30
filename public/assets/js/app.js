/* =========================================================
   Magasin Pro : comportements de l'interface
   (le serveur, l'API JSON et la base ne changent pas)
   ========================================================= */

// ---------- Outils ----------
const el = (tag, cls, text) => {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;   // textContent : jamais de HTML injecté (anti-XSS)
    return n;
};
const hash = (s) => [...String(s)].reduce((h, c) => (h * 31 + c.charCodeAt(0)) >>> 0, 7);

// ---------- 1. Photos des produits ----------
// Ordre de recherche d'une photo : 1) assets/img/produits/<code>.jpg (vos propres photos)
//                                  2) photo libre trouvée par mot-clé  3) pictogramme
const REGLES_PHOTO = [
    [/clavier|keyboard/i,        'keyboard,computer'],
    [/souris|mouse/i,            'mouse,computer'],
    [/micro/i,                   'microphone'],
    [/chaise|fauteuil/i,         'office,chair'],
    [/bureau|table/i,            'desk,office'],
    [/ecran|écran|moniteur/i,    'computer,monitor'],
    [/casque|ecouteur|écouteur/i,'headphones'],
    [/ordinateur|laptop|pc/i,    'laptop,computer'],
    [/imprimante/i,              'printer'],
    [/lampe/i,                   'desk,lamp'],
];
const REGLES_CATEGORIE = [
    [/informatique/i, 'computer,technology', '💻'],
    [/accessoire/i,   'gadget,electronics',  '🎧'],
    [/meuble/i,       'furniture,office',    '🪑'],
];
function motsCles(nom, cat) {
    for (const [re, kw] of REGLES_PHOTO) if (re.test(nom)) return kw;
    for (const [re, kw] of REGLES_CATEGORIE) if (re.test(cat)) return kw;
    return 'product,shop';
}
function pictogramme(nom, cat) {
    if (/clavier/i.test(nom)) return '⌨️';
    if (/souris/i.test(nom)) return '🖱️';
    if (/micro/i.test(nom)) return '🎤';
    for (const [re, , emoji] of REGLES_CATEGORIE) if (re.test(cat)) return emoji;
    return '📦';
}
function hydraterPhotos(racine = document) {
    racine.querySelectorAll('img[data-photo]:not([data-pret])').forEach((img) => {
        img.dataset.pret = '1';
        const { code, nom = '', cat = '', w = 480, h = 360, local } = img.dataset;
        const kw = img.dataset.kw || motsCles(nom, cat);
        const lock = img.dataset.lock || code || hash(nom);
        const sources = [];
        if (local) sources.push(local);
        if (code) sources.push('assets/img/produits/' + code + '.jpg');
        sources.push('https://loremflickr.com/' + w + '/' + h + '/' + kw + '/all?lock=' + lock);
        let i = 0;
        img.addEventListener('load', () => img.classList.add('loaded'));
        img.addEventListener('error', () => {
            if (++i < sources.length) { img.src = sources[i]; return; }
            if (img.dataset.fail === 'hide') { img.remove(); return; }
            const ph = el('div', 'ph', pictogramme(nom, cat));
            img.replaceWith(ph);
        });
        img.src = sources[0];
    });
}
hydraterPhotos();

// Vignettes (panier, admin, top 5) : même principe, en plus petit
document.querySelectorAll('img[data-thumb]').forEach((img) => { img.dataset.photo = ''; img.dataset.w = 120; img.dataset.h = 120; });
hydraterPhotos();

// ---------- 2. Barre de navigation : ombre au défilement ----------
const barre = document.querySelector('.site-nav');
if (barre) {
    const maj = () => barre.classList.toggle('scrolled', window.scrollY > 8);
    window.addEventListener('scroll', maj, { passive: true });
    maj();
}

// Menu mobile
document.getElementById('burger')?.addEventListener('click', () => document.getElementById('siteNav').classList.toggle('open'));

// Newsletter (démonstration : rien n'est enregistré côté serveur)
document.querySelector('form[data-newsletter]')?.addEventListener('submit', (e) => {
    e.preventDefault();
    e.target.reset();
    toast('Merci ! (démonstration : aucune adresse n\'est enregistrée)');
});

// ---------- 3. Notifications (toasts) ----------
function toast(message, type = 'success') {
    const zone = document.getElementById('toasts');
    if (!zone) return;
    const t = el('div', 'toast-msg ' + type, message);
    zone.append(t);
    setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 300); }, 3200);
}
// Le message "flash" posé par PHP se referme tout seul après quelques secondes
document.querySelectorAll('main > .alert').forEach((a) => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(a).close(), 4500);
});

// ---------- 4. Modale de suppression (admin produits) ----------
const modalSupprimer = document.getElementById('modalSupprimer');
if (modalSupprimer) {
    modalSupprimer.addEventListener('show.bs.modal', function (event) {
        const bouton = event.relatedTarget;
        document.getElementById('modalCode').value = bouton.dataset.code;
        document.getElementById('modalDesignation').textContent = bouton.dataset.designation;
    });
}

// ---------- 5. Ajout au panier SANS recharger la page (AJAX) ----------
// On poste le même formulaire que d'habitude ; PHP répond comme avant (redirection + message flash).
// On lit simplement la page renvoyée pour récupérer le message et le nouveau nombre d'articles.
document.addEventListener('submit', async (ev) => {
    const form = ev.target.closest('form[data-cart]');
    if (!form) return;
    ev.preventDefault();
    const bouton = form.querySelector('button');
    bouton.disabled = true;
    bouton.classList.add('loading');
    try {
        const rep = await fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
        const doc = new DOMParser().parseFromString(await rep.text(), 'text/html');
        const alerte = doc.querySelector('main > .alert');
        const type = alerte ? [...alerte.classList].find((c) => c.startsWith('alert-') && c !== 'alert-dismissible')?.slice(6) : 'success';
        const message = alerte ? alerte.childNodes[0].textContent.trim() : 'Produit ajouté au panier.';
        toast(message, type || 'success');

        const nouveau = doc.getElementById('cartCount');
        const compteurPanier = document.getElementById('cartCount');
        if (nouveau && compteurPanier) {
            compteurPanier.textContent = nouveau.textContent;
            compteurPanier.classList.remove('bump'); void compteurPanier.offsetWidth; compteurPanier.classList.add('bump');
        }
        if (type === 'success') {
            const libelle = bouton.textContent;
            bouton.classList.add('done'); bouton.textContent = '✓ Ajouté';
            setTimeout(() => { bouton.classList.remove('done'); bouton.textContent = libelle; }, 1400);
        }
    } catch (e) {
        form.submit();   // en cas de problème réseau : comportement classique
        return;
    }
    bouton.classList.remove('loading');
    bouton.disabled = false;
});

// ---------- 6. Catalogue : recherche en direct + catégories (fetch vers l'API JSON) ----------
const grille = document.getElementById('grille');
const champ = document.getElementById('recherche');
const filtre = document.getElementById('filtreCat');   // champ caché mis à jour par les pastilles

if (grille && champ) {
    let minuteur, sequence = 0;
    const compteur = document.getElementById('compteur');
    const boite = document.getElementById('formRecherche');

    const lancer = () => {
        clearTimeout(minuteur);
        minuteur = setTimeout(charger, 250);   // attend 250 ms après la dernière frappe
    };

    async function charger() {
        const mien = ++sequence;                // ignore les réponses périmées
        const params = new URLSearchParams({ q: champ.value, cat: filtre.value });
        grille.classList.add('is-loading');
        boite?.classList.add('is-searching');
        try {
            const reponse = await fetch(grille.dataset.api + '&' + params);
            const produits = await reponse.json();
            if (mien !== sequence) return;
            afficher(produits);
            history.replaceState(null, '', 'index.php?controller=catalogue&' + params);
        } catch (e) {
            toast('Impossible de charger les produits.', 'danger');
        } finally {
            if (mien === sequence) {
                grille.classList.remove('is-loading');
                boite?.classList.remove('is-searching');
            }
        }
    }

    champ.addEventListener('input', lancer);
    boite?.addEventListener('submit', (e) => { e.preventDefault(); charger(); });
    document.getElementById('chips')?.addEventListener('click', (e) => {
        const chip = e.target.closest('.chip');
        if (!chip) return;
        document.querySelectorAll('#chips .chip').forEach((c) => c.classList.toggle('active', c === chip));
        filtre.value = chip.dataset.cat;
        charger();
    });

    function etatStock(qte) {
        if (qte <= 0) return ['out', 'Rupture'];
        if (qte <= 5) return ['low', 'Plus que ' + qte];
        return null;
    }

    function afficher(produits) {
        grille.replaceChildren();
        compteur.textContent = produits.length + ' produit' + (produits.length > 1 ? 's' : '');
        if (produits.length === 0) {
            grille.append(el('div', 'vide', 'Aucun produit trouvé.'));
            return;
        }
        produits.forEach((p, i) => {
            const col = el('div', 'col-6 col-lg-3 reveal');
            col.style.setProperty('--i', i);
            const carte = el('article', 'pcard');

            const media = el('div', 'pmedia');
            const img = el('img');
            img.dataset.photo = ''; img.dataset.code = p.code; img.dataset.nom = p.designation; img.dataset.cat = p.categorie || '';
            img.alt = p.designation; img.loading = 'lazy';
            media.append(img);
            const tag = etatStock(Number(p.qte));
            if (tag) media.append(el('span', 'ptag ' + tag[0], tag[1]));

            const meta = el('div', 'pmeta');
            meta.append(el('span', 'pname', p.designation), el('span', 'pprice', p.prix + ',00 DT'));
            const sub = el('div', 'psub', (p.categorie || '') + ' · ' + (p.qte > 0 ? 'En stock (' + p.qte + ')' : 'Rupture de stock'));

            const form = el('form');
            form.method = 'post'; form.action = grille.dataset.action; form.dataset.cart = '';
            for (const [nom, valeur] of [['csrf_token', grille.dataset.csrf], ['code', p.code]]) {
                const input = el('input'); input.type = 'hidden'; input.name = nom; input.value = valeur;
                form.append(input);
            }
            const bouton = el('button', 'btn-add', 'Ajouter au panier');
            bouton.disabled = p.qte <= 0;
            form.append(bouton);

            carte.append(media, meta, sub, form);
            col.append(carte);
            grille.append(col);
        });
        hydraterPhotos(grille);
    }
}

// ---------- 7. Tableau de bord : compteurs animés + graphique (Chart.js) ----------
document.querySelectorAll('[data-count]').forEach((n) => {
    const cible = Number(n.dataset.count);
    const debut = performance.now();
    const pas = (t) => {
        const k = Math.min((t - debut) / 900, 1);
        n.textContent = Math.round(cible * (1 - Math.pow(1 - k, 3)));
        if (k < 1) requestAnimationFrame(pas);
    };
    requestAnimationFrame(pas);
});

const graphe = document.getElementById('grapheCA');
if (graphe && window.Chart) {
    const ctx = graphe.getContext('2d');
    const degrade = ctx.createLinearGradient(0, 0, 0, 260);
    degrade.addColorStop(0, '#4f6bf0');
    degrade.addColorStop(1, '#2347e0');
    new Chart(graphe, {
        type: 'bar',
        data: {
            labels: JSON.parse(graphe.dataset.labels),
            datasets: [{ label: "Chiffre d'affaires (DT)", data: JSON.parse(graphe.dataset.values), backgroundColor: degrade, borderRadius: 8 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#eef0f8' } }, x: { grid: { display: false } } } }
    });
}
