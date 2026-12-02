<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="container success-section">
    <div class="success-mark">✓</div>
    <span class="eyebrow">All set</span>
    <h1>Your order is in good hands.</h1>
    <p>Order <strong>#<?= (int) $orderId ?></strong> is waiting for our team to confirm it. The delivery date will appear in your order history after approval.</p>
    <a class="btn btn-outline-dark mb-2" href="<?= e(url('orders')) ?>">View my orders</a>
    <a class="btn btn-dark" href="<?= e(url('home')) ?>">Back to the shop</a>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
