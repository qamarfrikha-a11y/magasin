<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="container admin-section">
    <div class="admin-heading">
        <div><span class="eyebrow">Back office · <?= e(current_user()['name']) ?></span><h1>Shop management<span>.</span></h1></div>
        <a class="btn btn-outline-dark" href="<?= e(url('home')) ?>">View the shop ↗</a>
    </div>

    <section class="admin-panel" id="products">
        <div class="admin-panel-heading"><div><span class="eyebrow">Your catalogue</span><h2><?= $editingProduct ? 'Edit product' : 'Add a product' ?></h2></div><span class="muted-copy"><?= count($products) ?> products</span></div>
        <form class="admin-form" method="post" action="<?= e(url('admin-product-save')) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($editingProduct['id'] ?? 0) ?>">
            <label>Reference<input name="reference" maxlength="50" value="<?= e($editingProduct['reference'] ?? '') ?>" required></label>
            <label>Name<input name="name" maxlength="160" value="<?= e($editingProduct['name'] ?? '') ?>" required></label>
            <label>Category<select name="category_id" required><option value="">Choose one</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (int) ($editingProduct['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
            <label>Price (TND)<input name="price" type="number" step="0.001" min="0.001" value="<?= e($editingProduct['price'] ?? '') ?>" required></label>
            <label>Stock<input name="stock" type="number" min="0" value="<?= e($editingProduct['stock'] ?? 0) ?>" required></label>
            <label class="wide-field">Photo URL<input name="image_url" type="text" value="<?= e($editingProduct['image_url'] ?? '') ?>" placeholder="https://…"></label>
            <label class="wide-field">Or upload a photo<input name="photo" type="file" accept="image/*"></label>
            <label class="wide-field">Description<textarea name="description" rows="2" required><?= e($editingProduct['description'] ?? '') ?></textarea></label>
            <label class="check-field"><input type="checkbox" name="is_available" value="1" <?= !isset($editingProduct['is_available']) || $editingProduct['is_available'] ? 'checked' : '' ?>> Available</label>
            <label>Discount (%)<input name="promotion_percentage" type="number" step="0.01" min="0" max="99" value="<?= e($editingProduct['promotion_percentage'] ?? '0') ?>" required></label>
            <div class="form-actions"><button class="btn btn-dark" type="submit"><?= $editingProduct ? 'Save changes' : 'Add product' ?></button><?php if ($editingProduct): ?><a class="btn btn-outline-dark" href="<?= e(url('admin')) ?>">Cancel</a><?php endif; ?></div>
        </form>

        <div class="table-responsive admin-table-wrap">
            <table class="table admin-table align-middle">
                <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>State</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><strong><?= e($product['name']) ?></strong><small><?= e($product['reference']) ?></small></td>
                        <td><?= e($product['category_name']) ?></td>
                        <td><?= e(money($product['sale_price'])) ?><?php if ((float) $product['promotion_percentage'] > 0): ?><small><del><?= e(money($product['price'])) ?></del> · <?= e($product['promotion_percentage']) ?>% off</small><?php endif; ?></td>
                        <td><?= (int) $product['stock'] ?></td>
                        <td><?= $product['is_available'] ? 'Available' : 'Hidden' ?><?= (float) $product['promotion_percentage'] > 0 ? ' · Offer' : '' ?></td>
                        <td class="table-actions"><a href="<?= e(url('admin', ['edit' => $product['id']])) ?>">Edit</a>
                            <form method="post" action="<?= e(url('admin-product-delete')) ?>" onsubmit="return confirm('Delete this product?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $product['id'] ?>"><button type="submit">Delete</button></form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-panel" id="categories">
        <div class="admin-panel-heading"><div><span class="eyebrow">Organise the shop</span><h2><?= $editingCategory ? 'Edit category' : 'Categories' ?></h2></div></div>
        <form class="admin-form category-form" method="post" action="<?= e(url('admin-category-save')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) ($editingCategory['id'] ?? 0) ?>">
            <label>Code<input name="code" maxlength="30" value="<?= e($editingCategory['code'] ?? '') ?>" required></label>
            <label>Name<input name="name" maxlength="120" value="<?= e($editingCategory['name'] ?? '') ?>" required></label>
            <label class="wide-field">Description<input name="description" value="<?= e($editingCategory['description'] ?? '') ?>" required></label>
            <div class="form-actions"><button class="btn btn-dark" type="submit"><?= $editingCategory ? 'Save category' : 'Add category' ?></button><?php if ($editingCategory): ?><a class="btn btn-outline-dark" href="<?= e(url('admin')) ?>">Cancel</a><?php endif; ?></div>
        </form>
        <div class="category-admin-list">
            <?php foreach ($categories as $category): ?>
                <article><span><strong><?= e($category['name']) ?></strong><small><?= e($category['code']) ?> · <?= e($category['description']) ?></small></span>
                    <div class="table-actions"><a href="<?= e(url('admin', ['edit_category' => $category['id']])) ?>">Edit</a>
                        <form method="post" action="<?= e(url('admin-category-delete')) ?>" onsubmit="return confirm('Delete this category? Products inside it must be moved first.')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $category['id'] ?>"><button type="submit">Delete</button></form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="admin-panel" id="orders">
        <div class="admin-panel-heading"><div><span class="eyebrow">Keep things moving</span><h2>Customer orders</h2></div><span class="muted-copy"><?= count($orders) ?> total</span></div>
        <?php if (!$orders): ?><p class="empty-note">No orders just yet. They’ll show up here.</p><?php else: ?>
            <div class="table-responsive">
                <table class="table admin-table order-table align-middle">
                    <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th>Delivery</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?= (int) $order['id'] ?></strong><small><?= e($order['created_at']) ?></small></td>
                            <td><?= e($order['customer_name']) ?><small><?= e($order['email']) ?></small></td>
                            <td><?php foreach ($order['items'] as $orderItem): ?><small><?= e($orderItem['product_name']) ?> × <?= (int) $orderItem['quantity'] ?></small><?php endforeach; ?></td>
                            <td><?= e(money($order['total'])) ?></td><td><span class="status-pill status-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td>
                            <td><?= e($order['delivery_date'] ?: '—') ?></td>
                            <td>
                                <?php if ($order['status'] === 'pending'): ?>
                                    <form class="order-action-form" method="post" action="<?= e(url('admin-order-validate')) ?>">
                                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                        <label class="visually-hidden" for="delivery-date-<?= (int) $order['id'] ?>">Delivery date for order #<?= (int) $order['id'] ?></label>
                                        <input id="delivery-date-<?= (int) $order['id'] ?>" type="date" name="delivery_date" min="<?= e(date('Y-m-d')) ?>" required>
                                        <button class="btn btn-sm btn-dark" type="submit">Validate & email</button>
                                    </form>
                                    <form class="order-action-form" method="post" action="<?= e(url('admin-order-reject')) ?>" onsubmit="return confirm('Reject this order and return its items to stock?')">
                                        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                        <button class="btn btn-sm btn-outline-dark" type="submit">Reject & restock</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
