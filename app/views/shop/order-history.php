<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="container cart-section">
    <span class="eyebrow">Your Sfax Market purchases</span>
    <h1 class="page-heading">My orders<span>.</span></h1>
    <?php if (!$orders): ?>
        <div class="empty-cart">
            <span class="empty-basket-mark">s.</span>
            <h2>No orders yet.</h2>
            <p>Your orders will appear here after checkout.</p>
            <a class="btn btn-dark" href="<?= e(url('home')) ?>">Explore the shop</a>
        </div>
    <?php else: ?>
        <div class="order-history-list">
            <?php foreach ($orders as $order): ?>
                <article class="order-history-card">
                    <div class="order-history-heading">
                        <div>
                            <span class="eyebrow">Order #<?= (int) $order['id'] ?></span>
                            <p class="muted-copy mb-0"><?= e($order['created_at']) ?></p>
                        </div>
                        <span class="status-pill status-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span>
                    </div>
                    <ul>
                        <?php foreach ($order['items'] as $item): ?>
                            <li><?= e($item['product_name']) ?> × <?= (int) $item['quantity'] ?> <span><?= e(money($item['unit_price'])) ?> each</span></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="order-history-footer">
                        <span>Delivery: <strong><?= e($order['delivery_date'] ?: 'Not scheduled yet') ?></strong></span>
                        <strong>Total: <?= e(money($order['total'])) ?></strong>
                    </div>
                    <?php if ($order['status'] === 'pending'): ?>
                        <form method="post" action="<?= e(url('order-cancel')) ?>" onsubmit="return confirm('Cancel this pending order? The items will be returned to stock.')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                            <button class="btn btn-sm btn-outline-dark" type="submit">Cancel pending order</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
