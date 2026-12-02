<?php

function get_cart_products()
{
    $cart = $_SESSION['cart'] ?? [];
    $products = get_products_by_ids(array_keys($cart));
    $items = [];

    foreach ($products as $product) {
        $quantity = (int) ($cart[$product['id']] ?? 0);

        if ($quantity > 0) {
            $product['cart_quantity'] = $quantity;
            $items[] = $product;
        }
    }

    return $items;
}

function get_cart_data()
{
    $items = [];
    $total = 0;

    foreach (get_cart_products() as $product) {
        $lineTotal = (float) $product['sale_price'] * $product['cart_quantity'];
        $total += $lineTotal;
        $items[] = [
            'id' => (int) $product['id'],
            'name' => $product['name'],
            'image_url' => $product['image_url'],
            'price' => (float) $product['sale_price'],
            'regular_price' => (float) $product['price'],
            'promotion_percentage' => (float) $product['promotion_percentage'],
            'quantity' => (int) $product['cart_quantity'],
            'stock' => (int) $product['stock'],
            'line_total' => $lineTotal,
        ];
    }

    return ['items' => $items, 'total' => $total, 'count' => cart_count()];
}

function change_cart_item($method, $productId, $quantity)
{
    $cart = $_SESSION['cart'] ?? [];

    if ($method === 'DELETE') {
        unset($cart[$productId]);
    } else {
        $product = get_product($productId);

        if (!$product || !$product['is_available']) {
            return ['status' => 404, 'error' => 'This product is no longer available.'];
        }

        $newQuantity = $method === 'POST'
            ? (int) ($cart[$productId] ?? 0) + $quantity
            : $quantity;

        if ($newQuantity > (int) $product['stock']) {
            return ['status' => 422, 'error' => 'There are not enough items in stock.'];
        }

        $cart[$productId] = $newQuantity;
    }

    $_SESSION['cart'] = $cart;

    return ['status' => 200, 'data' => get_cart_data()];
}
