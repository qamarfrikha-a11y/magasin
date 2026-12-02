<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="container detail-section">
    <a class="back-link" href="<?= e(url('home')) ?>">← Back to the shop</a>
    <div class="row g-5 align-items-center mt-1">
        <div class="col-md-6">
            <div class="detail-photo">
                <?php if ((float) $product['promotion_percentage'] > 0): ?><span class="product-badge"><?= e(rtrim(rtrim(number_format((float) $product['promotion_percentage'], 2, '.', ''), '0'), '.')) ?>% off</span><?php endif; ?>
                <?php if ($product['image_url']): ?>
                    <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                <?php else: ?>
                    <span class="image-placeholder">S.</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-5">
            <span class="eyebrow"><?= e($product['category_name']) ?> · <?= e($product['reference']) ?></span>
            <h1 class="detail-title"><?= e($product['name']) ?></h1>
            <p class="detail-price"><?= e(money($product['sale_price'])) ?><?php if ((float) $product['promotion_percentage'] > 0): ?> <del><?= e(money($product['price'])) ?></del><?php endif; ?></p>
            <p class="detail-description"><?= nl2br(e($product['description'])) ?></p>
            <p class="stock-line"><?= (int) $product['stock'] > 0 ? (int) $product['stock'] . ' in stock' : 'Currently out of stock' ?></p>
            <?php if ($product['is_available'] && (int) $product['stock'] > 0): ?>
                <div class="detail-buy">
                    <input type="number" min="1" max="<?= (int) $product['stock'] ?>" value="1" id="detail-quantity" aria-label="Quantity">
                    <button class="btn btn-dark btn-lg" type="button" data-add-to-cart="<?= (int) $product['id'] ?>" data-product-name="<?= e($product['name']) ?>" data-quantity-input="detail-quantity">Add to basket</button>
                </div>
            <?php endif; ?>
            <div class="detail-promise">✳ &nbsp;Thoughtfully picked. Ready to make your day.</div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
