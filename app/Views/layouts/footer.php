</main>

<div id="toasts" aria-live="polite"></div>

<section class="newsletter fullbleed">
    <div class="wrap newsletter-in">
        <div>
            <small>RESTEZ CONNECTÉ</small>
            <h3>Les nouveautés tech, en avant-première.</h3>
            <p>Nouveaux accessoires, conseils et offres dans votre boîte mail.</p>
        </div>
        <form class="nl-form" data-newsletter>
            <div class="nl-box">
                <input type="email" placeholder="Votre adresse e-mail" required aria-label="Adresse e-mail">
                <button>S'inscrire ›</button>
            </div>
            <small>En vous inscrivant, vous acceptez notre politique de confidentialité.</small>
        </form>
    </div>
</section>

<footer class="site-footer fullbleed">
    <div class="wrap footer-in">
        <div>
            <div class="logo logo-light">connect.</div>
            <p>Accessoires pour téléphone &amp; PC.</p>
        </div>
        <div>
            <h6>Explorer</h6>
            <a href="<?= e(url('catalogue')) ?>">Nouveautés</a>
            <a href="<?= e(url('catalogue')) ?>">Tous les produits</a>
            <a href="<?= e(url('panier')) ?>">Mon panier</a>
        </div>
        <div>
            <h6>À votre service</h6>
            <a href="#">Contactez-nous</a>
            <a href="#">Livraison &amp; retours</a>
            <a href="<?= e(url('auth', 'login')) ?>">Mon compte</a>
        </div>
        <div>
            <h6>À propos</h6>
            <a href="#">Qui sommes-nous ?</a>
            <a href="#">Notre sélection</a>
            <span>&copy; <?= date('Y') ?> connect.</span>
        </div>
    </div>
</footer>

<script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
