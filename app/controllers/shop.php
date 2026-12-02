<?php

function show_home()
{
    $filters = [
        'search' => trim($_GET['q'] ?? ''),
        'category_id' => (int) ($_GET['category'] ?? 0),
        'promotion' => !empty($_GET['promotions']),
    ];

    $products = get_products($filters);
    $categories = get_categories();
    require __DIR__ . '/../views/shop/home.php';
}

function show_product()
{
    $product = get_product((int) ($_GET['id'] ?? 0));

    if (!$product) {
        http_response_code(404);
        $pageTitle = 'Product not found';
        require __DIR__ . '/../views/errors/not-found.php';
        return;
    }

    $pageTitle = $product['name'];
    require __DIR__ . '/../views/shop/product.php';
}

function show_cart()
{
    $items = get_cart_products();
    $pageTitle = 'Your basket';
    require __DIR__ . '/../views/shop/cart.php';
}

function place_order()
{
    require_post();
    require_login();

    $cart = $_SESSION['cart'] ?? [];

    if (!$cart) {
        flash('Your basket is empty.', 'warning');
        redirect('cart');
    }

    $connection = db();
    $connection->beginTransaction();

    try {
        $lines = [];
        $total = 0;
        $productQuery = $connection->prepare(
            'SELECT id, name, price, promotion_percentage,
                    ROUND(price * (100 - promotion_percentage) / 100, 3) AS sale_price,
                    stock, is_available
             FROM products WHERE id = ? FOR UPDATE'
        );

        foreach ($cart as $productId => $quantity) {
            $quantity = (int) $quantity;
            $productQuery->execute([(int) $productId]);
            $product = $productQuery->fetch();

            if (!$product || !$product['is_available'] || $quantity < 1 || $quantity > $product['stock']) {
                throw new RuntimeException('One or more products are no longer available in the requested quantity.');
            }

            $product['quantity'] = $quantity;
            $product['line_total'] = round((float) $product['sale_price'] * $quantity, 3);
            $total += $product['line_total'];
            $lines[] = $product;
        }

        $orderQuery = $connection->prepare(
            'INSERT INTO orders (user_id, total, status) VALUES (?, ?, "pending")'
        );
        $orderQuery->execute([current_user()['id'], $total]);
        $orderId = (int) $connection->lastInsertId();
        $itemQuery = $connection->prepare(
            'INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)'
        );
        $stockQuery = $connection->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

        foreach ($lines as $line) {
            $itemQuery->execute([$orderId, $line['id'], $line['quantity'], $line['sale_price']]);
            $stockQuery->execute([$line['quantity'], $line['id']]);
        }

        $connection->commit();
    } catch (Throwable $error) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }

        if ($error instanceof RuntimeException) {
            flash($error->getMessage(), 'warning');
            redirect('cart');
        }

        throw $error;
    }

    unset($_SESSION['cart']);
    flash('Thank you. Your order has been placed and is awaiting confirmation.');
    redirect('order-success', ['id' => $orderId]);
}

function show_order_success()
{
    require_login();
    $orderId = (int) ($_GET['id'] ?? 0);

    $statement = db()->prepare('SELECT id, delivery_date FROM orders WHERE id = ? AND user_id = ?');
    $statement->execute([$orderId, current_user()['id']]);
    $order = $statement->fetch();

    if (!$order) {
        http_response_code(404);
        $pageTitle = 'Order not found';
        require __DIR__ . '/../views/errors/not-found.php';
        return;
    }

    $orderId = (int) $order['id'];
    $pageTitle = 'Order received';
    require __DIR__ . '/../views/shop/order-success.php';
}

function show_order_history()
{
    require_login();

    $orders = get_user_orders(current_user()['id']);
    $pageTitle = 'My orders';
    require __DIR__ . '/../views/shop/order-history.php';
}

function cancel_order()
{
    require_post();
    require_login();

    $orderId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$orderId || !cancel_customer_order($orderId, current_user()['id'])) {
        flash('This order cannot be cancelled. Only pending orders can be cancelled.', 'warning');
        redirect('orders');
    }

    flash('Your order was cancelled and the items were returned to stock.');
    redirect('orders');
}
