<?php

$total = 0;
foreach ($items as $item) {
    $total += (float) $item['sale_price'] * (int) $item['cart_quantity'];
}
require __DIR__ . '/../layout/header.php';
?>
<section class="container cart-section" data-cart-page>
    <span class="eyebrow">Your little collection</span>
    <h1 class="page-heading">Your basket<span>.</span></h1>
    <?php if (!$items): ?>
        <div class="empty-cart"><span class="empty-basket-mark">s.</span><h2>Nothing in your basket yet.</h2><p>There's something lovely waiting in the shop.</p><a class="btn btn-dark" href="<?= e(url('home')) ?>">Explore the shop</a></div>
    <?php else: ?>
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="cart-items" id="cart-items">
                    <?php foreach ($items as $item): ?>
                        <article class="cart-item" data-cart-item="<?= (int) $item['id'] ?>">
                            <a class="cart-thumb" href="<?= e(url('product', ['id' => $item['id']])) ?>"><img src="<?= e($item['image_url']) ?>" alt=""></a>
                            <div class="cart-item-copy">
                                <span><?= e($item['reference']) ?></span>
                                <a href="<?= e(url('product', ['id' => $item['id']])) ?>"><?= e($item['name']) ?></a>
                                <strong><?= e(money($item['sale_price'])) ?><?php if ((float) $item['promotion_percentage'] > 0): ?> <del><?= e(money($item['price'])) ?></del><?php endif; ?></strong>
                            </div>
                            <div class="cart-quantity">
                                <button type="button" data-cart-action="decrease" data-product-id="<?= (int) $item['id'] ?>" aria-label="Decrease quantity">−</button>
                                <input class="cart-quantity-input" type="number" min="1" max="<?= (int) $item['stock'] ?>" step="1" value="<?= (int) $item['cart_quantity'] ?>" data-current-quantity="<?= (int) $item['cart_quantity'] ?>" aria-label="Quantity for <?= e($item['name']) ?>">
                                <button type="button" data-cart-action="increase" data-product-id="<?= (int) $item['id'] ?>" aria-label="Increase quantity">+</button>
                            </div>
                            <strong class="cart-line-total"><?= e(money($item['sale_price'] * $item['cart_quantity'])) ?></strong>
                            <button class="remove-item" type="button" data-cart-action="remove" data-product-id="<?= (int) $item['id'] ?>" aria-label="Remove item">×</button>
                        </article>
                    <?php endforeach; ?>
                </div>
                <p class="cart-help">Items are reserved at checkout and returned to stock if a pending order is cancelled or rejected.</p>
            </div>
            <aside class="col-lg-4">
                <div class="summary-card">
                    <span class="eyebrow">The little details</span>
                    <h2>Order summary</h2>
                    <div class="summary-row"><span>Subtotal</span><strong id="cart-total"><?= e(money($total)) ?></strong></div>
                    <div class="summary-row"><span>Delivery</span><strong>Confirmed by email</strong></div>
                    <p class="summary-note">Your order will be reviewed by our team before dispatch.</p>
                    <?php if (current_user()): ?>
                        <form method="post" action="<?= e(url('checkout')) ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-dark w-100 btn-lg" type="submit">Place my order <span aria-hidden="true">→</span></button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-dark w-100 btn-lg" href="<?= e(url('login')) ?>">Sign in to order <span aria-hidden="true">→</span></a>
                        <p class="sign-in-note">New around here? <a href="<?= e(url('register')) ?>">Create an account</a></p>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
