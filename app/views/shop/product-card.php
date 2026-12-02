<article class="product-card">
    <a class="product-photo" href="<?= e(url('product', ['id' => $product['id']])) ?>">
        <?php if ((float) $product['promotion_percentage'] > 0): ?><span class="product-badge"><?= e(rtrim(rtrim(number_format((float) $product['promotion_percentage'], 2, '.', ''), '0'), '.')) ?>% off</span><?php endif; ?>
        <?php if ($product['image_url']): ?>
            <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
        <?php else: ?>
            <span class="image-placeholder">S.</span>
        <?php endif; ?>
        <span class="photo-arrow" aria-hidden="true">↗</span>
    </a>
    <div class="product-info">
        <span class="product-category"><?= e($product['category_name'] ?? '') ?></span>
        <a class="product-name" href="<?= e(url('product', ['id' => $product['id']])) ?>"><?= e($product['name']) ?></a>
        <div class="product-bottom"><span class="product-prices"><strong><?= e(money($product['sale_price'])) ?></strong><?php if ((float) $product['promotion_percentage'] > 0): ?><del><?= e(money($product['price'])) ?></del><?php endif; ?></span>
            <?php if ((int) $product['stock'] > 0): ?>
                <button class="add-button" type="button" data-add-to-cart="<?= (int) $product['id'] ?>" data-product-name="<?= e($product['name']) ?>" aria-label="Add <?= e($product['name']) ?> to basket">+</button>
            <?php else: ?>
                <span class="stock-note">Sold out</span>
            <?php endif; ?>
        </div>
    </div>
</article>
