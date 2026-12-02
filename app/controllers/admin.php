<?php

function show_admin()
{
    require_admin();

    $products = get_products(['include_unavailable' => true]);
    $categories = get_categories();
    $orders = get_orders();
    $editingProduct = !empty($_GET['edit']) ? get_product((int) $_GET['edit']) : null;
    $editingCategory = !empty($_GET['edit_category']) ? get_category((int) $_GET['edit_category']) : null;
    $pageTitle = 'Shop management';

    require __DIR__ . '/../views/admin/dashboard.php';
}

function save_product()
{
    require_post();
    require_admin();

    $id = (int) ($_POST['id'] ?? 0);
    $reference = trim($_POST['reference'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $promotionPercentage = filter_var($_POST['promotion_percentage'] ?? '0', FILTER_VALIDATE_FLOAT);
    $imageUrl = trim($_POST['image_url'] ?? '');
    $available = isset($_POST['is_available']) ? 1 : 0;
    $promotion = $promotionPercentage !== false && $promotionPercentage > 0 ? 1 : 0;
    $hasPhoto = isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE;

    if ($reference === '' || $name === '' || $description === '' || !$categoryId
        || $stock === false || $stock < 0 || $price === false || $price <= 0
        || $promotionPercentage === false || $promotionPercentage < 0 || $promotionPercentage > 99
        || (!$hasPhoto && $imageUrl !== '' && !filter_var($imageUrl, FILTER_VALIDATE_URL) && strpos($imageUrl, 'uploads/') !== 0)) {
        flash('Check the product fields. Price must be positive, stock cannot be negative, discount must be between 0 and 99%, and the photo must be a URL or uploaded image.', 'warning');
        redirect('admin');
    }

    if ($hasPhoto) {
        $photo = $_FILES['photo'];
        if ($photo['error'] !== UPLOAD_ERR_OK) {
            flash('The photo could not be uploaded. Check the file size and try again.', 'warning');
            redirect('admin');
        }

        if ($photo['size'] > 5 * 1024 * 1024) {
            flash('The photo must be 5 MB or smaller.', 'warning');
            redirect('admin');
        }

        if (!is_uploaded_file($photo['tmp_name'])) {
            flash('The uploaded photo could not be verified.', 'warning');
            redirect('admin');
        }

        $imageInfo = @getimagesize($photo['tmp_name']);
        $imageExtensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!$imageInfo || !isset($imageExtensions[$imageInfo['mime']])) {
            flash('The photo must be a valid JPG, PNG or WebP image.', 'warning');
            redirect('admin');
        }

        $uploadDirectory = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
            flash('The photo upload folder is not available. Check the public/uploads folder permissions.', 'warning');
            redirect('admin');
        }

        $fileName = uniqid('product_') . '.' . $imageExtensions[$imageInfo['mime']];
        $filePath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($photo['tmp_name'], $filePath)) {
            flash('The photo could not be saved. Please try again.', 'warning');
            redirect('admin');
        }

        $imageUrl = 'uploads/' . $fileName;
    }

    $values = [$reference, $name, $description, $stock, $price, $imageUrl, $available, $promotion, $promotionPercentage, $categoryId];

    if ($id > 0) {
        $values[] = $id;
        $statement = db()->prepare(
            'UPDATE products SET reference=?, name=?, description=?, stock=?, price=?, image_url=?,
             is_available=?, is_promotion=?, promotion_percentage=?, category_id=? WHERE id=?'
        );
    } else {
        $statement = db()->prepare(
            'INSERT INTO products
             (reference, name, description, stock, price, image_url, is_available, is_promotion, promotion_percentage, category_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
    }

    try {
        $statement->execute($values);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            flash('That product reference is already used, or the selected category no longer exists.', 'warning');
            redirect('admin');
        }

        throw $error;
    }

    flash($id > 0 ? 'Product updated.' : 'Product added.');
    redirect('admin');
}

function delete_product()
{
    require_post();
    require_admin();
    $statement = db()->prepare('DELETE FROM products WHERE id = ?');

    try {
        $statement->execute([(int) ($_POST['id'] ?? 0)]);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            flash('This product is part of an order and cannot be deleted.', 'warning');
            redirect('admin');
        }

        throw $error;
    }

    flash('Product deleted.');
    redirect('admin');
}

function save_category()
{
    require_post();
    require_admin();

    $id = (int) ($_POST['id'] ?? 0);
    $code = strtoupper(trim($_POST['code'] ?? ''));
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($code === '' || $name === '' || $description === '') {
        flash('Fill in the category code, name and description.', 'warning');
        redirect('admin');
    }

    $values = [$code, $name, $description];

    if ($id > 0) {
        $values[] = $id;
        $statement = db()->prepare('UPDATE categories SET code=?, name=?, description=? WHERE id=?');
    } else {
        $statement = db()->prepare('INSERT INTO categories (code, name, description) VALUES (?, ?, ?)');
    }

    try {
        $statement->execute($values);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            flash('That category code is already in use.', 'warning');
            redirect('admin');
        }

        throw $error;
    }

    flash($id > 0 ? 'Category updated.' : 'Category added.');
    redirect('admin');
}

function delete_category()
{
    require_post();
    require_admin();
    $statement = db()->prepare('DELETE FROM categories WHERE id = ?');

    try {
        $statement->execute([(int) ($_POST['id'] ?? 0)]);
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            flash('Move or remove this category’s products before deleting it.', 'warning');
            redirect('admin');
        }

        throw $error;
    }

    flash('Category deleted.');
    redirect('admin');
}

function validate_order()
{
    require_post();
    require_admin();

    $orderId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $deliveryDate = trim($_POST['delivery_date'] ?? '');
    $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $deliveryDate);

    if (!$orderId || !$parsedDate || $parsedDate->format('Y-m-d') !== $deliveryDate
        || $deliveryDate < date('Y-m-d')) {
        flash('Choose a valid delivery date that is today or later.', 'warning');
        redirect('admin');
    }

    if (!validate_pending_order($orderId, $deliveryDate)) {
        flash('This order was not found or has already been processed.', 'warning');
        redirect('admin');
    }

    $order = get_order_for_email($orderId);

    try {
        send_order_confirmation_email($order);
        flash('Order validated and confirmation email sent.');
    } catch (RuntimeException $error) {
        flash('Order validated, but the confirmation email failed: ' . $error->getMessage(), 'warning');
    }

    redirect('admin');
}

function reject_order()
{
    require_post();
    require_admin();

    $orderId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$orderId || !reject_pending_order($orderId)) {
        flash('This order was not found or has already been processed.', 'warning');
        redirect('admin');
    }

    flash('Order rejected and its items returned to stock.');
    redirect('admin');
}
