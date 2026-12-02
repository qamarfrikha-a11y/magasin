<?php

$pageTitle = 'Find something good';
require __DIR__ . '/../layout/header.php';
?>
<section class="hero container">
    <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> A little shop from Sfax</span>
        <h1>Good things,<br><em>picked for you.</em></h1>
        <p>Everyday favourites, thoughtful details, and a few very good finds.</p>
        <a class="btn btn-dark btn-lg" href="#catalogue">Explore the collection <span aria-hidden="true">↘</span></a>
        <div class="hero-note"><span>✳</span> A more personal kind of shopping</div>
    </div>
    <div class="hero-art" role="img" aria-label="A curated collection of home and lifestyle goods">
        <div class="hero-image"></div>
        <div class="hero-sticker"><span>THE SFAX</span><strong>EDIT</strong><small>vol. 01 / 26</small></div>
        <div class="hero-caption">Small details.<br>Big everyday joy.</div>
    </div>
</section>

<section class="container shop-section" id="catalogue">
    <div class="section-heading">
        <div><span class="eyebrow">A good place to start</span><h2>Find your next favourite</h2></div>
        <span class="muted-copy" id="product-count"><?= count($products) ?> picks to explore</span>
    </div>
    <form class="filter-bar" method="get" action="index.php" data-product-search>
        <input type="hidden" name="page" value="home">
        <label class="search-control"><span aria-hidden="true">⌕</span><input type="search" name="q" value="<?= e($filters['search']) ?>" placeholder="Search something you love…" aria-label="Search products"></label>
        <div class="price-range">
            <label><span>Min TND</span><input type="number" name="min_price" min="0" step="0.001" placeholder="Any" aria-label="Minimum price"></label>
            <label><span>Max TND</span><input type="number" name="max_price" min="0" step="0.001" placeholder="Any" aria-label="Maximum price"></label>
        </div>
        <select name="category" aria-label="Choose a category">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= $filters['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="sort" aria-label="Sort products">
            <option value="newest">Newest</option>
            <option value="price-low">Price: low to high</option>
            <option value="price-high">Price: high to low</option>
            <option value="name">Name: A to Z</option>
        </select>
        <label class="promotion-toggle"><input type="checkbox" name="promotions" value="1" <?= $filters['promotion'] ? 'checked' : '' ?>> On offer</label>
        <button class="btn btn-outline-dark" type="submit">Search</button>
    </form>
    <div class="product-grid" id="product-grid">
        <?php foreach ($products as $product): ?>
            <?php require __DIR__ . '/product-card.php'; ?>
        <?php endforeach; ?>
        <?php if (!$products): ?>
            <p class="empty-note">No products match just yet. Try another search.</p>
        <?php endif; ?>
    </div>
    <div class="catalogue-footer">
        <span class="muted-copy" id="product-range" aria-live="polite"></span>
        <nav class="catalogue-pagination" id="product-pagination" aria-label="Product pages"></nav>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
