<?php
// Aide d'affichage locale (aucune donnée métier) : mention de stock
function stock_tag(int $qte): ?array
{
    if ($qte <= 0) return ['out', 'Rupture'];
    if ($qte <= 5) return ['low', 'Plus que ' . $qte];
    return null;
}
?>
<!-- HERO -->
<section class="hero fullbleed">
    <div class="hero-text">
        <small class="eyebrow">VOTRE QUOTIDIEN, EN MIEUX</small>
        <h1>Bien équipé.<br>Bien connecté.</h1>
        <p>Coques, chargeurs, audio et accessoires PC.<br>Tout pour votre quotidien connecté.</p>
        <a class="btn-blue" href="#selection">Explorer les accessoires <span>›</span></a>
        <small class="muted-note">Pour s'installer, jouer ou rester connecté.</small>
    </div>
    <div class="hero-photo">
        <img data-photo data-local="assets/img/hero.jpg" data-kw="headphones,laptop,desk" data-lock="21" data-w="1000" data-h="800" data-fail="hide" alt="">
    </div>
</section>

<!-- CATÉGORIES (filtres dynamiques, AJAX) -->
<section class="cats fullbleed">
    <div class="wrap">
        <small class="eyebrow">TROUVEZ VOTRE ACCESSOIRE</small>
        <div class="cat-row" id="chips">
            <button type="button" class="chip <?= $cat === 0 ? 'active' : '' ?>" data-cat="0"><b>00</b> Tout voir <i>↗</i></button>
            <?php foreach ($categories as $n => $c): ?>
                <button type="button" class="chip <?= $cat === (int) $c['code'] ? 'active' : '' ?>" data-cat="<?= (int) $c['code'] ?>">
                    <b><?= sprintf('%02d', $n + 1) ?></b> <?= e($c['nom']) ?> <i>↗</i>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SÉLECTION -->
<section class="selection fullbleed" id="selection">
    <div class="wrap">
        <div class="sel-head">
            <div>
                <small class="eyebrow">LA SÉLECTION CONNECT</small>
                <h2>Vos prochains indispensables</h2>
            </div>
            <form class="search-line" id="formRecherche" method="get" action="index.php">
                <input type="hidden" name="controller" value="catalogue">
                <input type="hidden" name="cat" id="filtreCat" value="<?= (int) $cat ?>">
                <input type="search" id="recherche" name="q" placeholder="Rechercher un produit…" value="<?= e($q) ?>" autocomplete="off">
                <span class="search-spinner" aria-hidden="true"></span>
                <button class="link-btn blue">Tout voir ›</button>
            </form>
        </div>
        <p class="count" id="compteur"><?= count($produits) ?> produit<?= count($produits) > 1 ? 's' : '' ?></p>

        <div class="row g-4" id="grille"
             data-api="index.php?controller=api&action=produits"
             data-csrf="<?= e(Csrf::token()) ?>"
             data-action="<?= e(url('panier', 'ajouter')) ?>">
            <?php foreach ($produits as $i => $p): $tag = stock_tag((int) $p['qte']); ?>
                <div class="col-6 col-lg-3 reveal" style="--i: <?= (int) $i ?>">
                    <article class="pcard">
                        <div class="pmedia">
                            <img data-photo data-code="<?= (int) $p['code'] ?>" data-nom="<?= e($p['designation']) ?>" data-cat="<?= e($p['categorie']) ?>" alt="<?= e($p['designation']) ?>" loading="lazy">
                            <?php if ($tag): ?><span class="ptag <?= e($tag[0]) ?>"><?= e($tag[1]) ?></span><?php endif; ?>
                        </div>
                        <div class="pmeta"><span class="pname"><?= e($p['designation']) ?></span><span class="pprice"><?= (int) $p['prix'] ?>,00 DT</span></div>
                        <div class="psub"><?= e($p['categorie']) ?> · <?= $p['qte'] > 0 ? 'En stock (' . (int) $p['qte'] . ')' : 'Rupture de stock' ?></div>
                        <form method="post" action="<?= e(url('panier', 'ajouter')) ?>" data-cart>
                            <?= csrf_field() ?>
                            <input type="hidden" name="code" value="<?= (int) $p['code'] ?>">
                            <button class="btn-add" <?= $p['qte'] > 0 ? '' : 'disabled' ?>>Ajouter au panier</button>
                        </form>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php if (!$produits): ?><div class="vide">Aucun produit trouvé.</div><?php endif; ?>
        </div>
    </div>
</section>

<!-- BANNIÈRE BUREAU -->
<section class="banner fullbleed">
    <div class="banner-photo">
        <img data-photo data-local="assets/img/bureau.jpg" data-kw="desk,setup,keyboard" data-lock="22" data-w="1000" data-h="700" data-fail="hide" alt="">
    </div>
    <div class="banner-text">
        <small class="eyebrow">LE BON SETUP CHANGE TOUT</small>
        <h2>Votre bureau,<br>à votre façon.</h2>
        <p>Au bureau, à la maison ou en déplacement : trouvez les accessoires qui suivent votre rythme. Claviers, casques, supports et hubs USB-C pour un espace de travail aussi performant que personnel.</p>
        <a class="link-blue" href="#selection">Équiper mon bureau ›</a>
    </div>
</section>

<!-- AVANTAGES -->
<section class="perks fullbleed">
    <div class="wrap perks-in">
        <div><small>01</small><b>Le bon accessoire</b><span>Des usages pour chaque appareil</span></div>
        <div><small>02</small><b>Livraison offerte</b><span>Dès 100 DT d'achat</span></div>
        <div><small>03</small><b>Retours simples</b><span>Retours sous 30 jours</span></div>
        <div><small>04</small><b>Besoin d'un conseil ?</b><span>On vous aide à choisir</span></div>
    </div>
</section>
