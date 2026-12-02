<?php

function api_response($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function api_request_parts()
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    if (preg_match('#(?:^|/)api/products(?:/([1-9][0-9]*))?/?$#', $path, $matches)) {
        return ['products', $matches[1] ?? null];
    }

    if (preg_match('#(?:^|/)api/cart/?$#', $path)) {
        return ['cart', null];
    }

    return [null, null];
}

function handle_api_request()
{
    $requestParts = api_request_parts();
    $resource = $requestParts[0];
    $resourceId = $requestParts[1];
    if ($resource === null) {
        api_response(['error' => 'API resource not found.'], 404);
    }

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($resource === 'products') {
        if ($method !== 'GET') {
            header('Allow: GET');
            api_response(['error' => 'Method not allowed.'], 405);
        }

        if ($resourceId !== null) {
            $product = get_product((int) $resourceId);
            if (!$product || !$product['is_available']) {
                api_response(['error' => 'Product not found.'], 404);
            }

            api_response(['data' => $product]);
        }

        $products = get_products([
            'search' => trim($_GET['q'] ?? ''),
            'category_id' => (int) ($_GET['category'] ?? 0),
            'promotion' => !empty($_GET['promotions']),
        ]);
        api_response(['data' => $products]);
    }

    if ($method === 'GET') {
        api_response(['data' => get_cart_data()]);
    }

    if (!in_array($method, ['POST', 'PATCH', 'DELETE'], true)) {
        header('Allow: GET, POST, PATCH, DELETE');
        api_response(['error' => 'Method not allowed.'], 405);
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        api_response(['error' => 'Your session expired. Refresh the page and try again.'], 403);
    }

    $body = json_decode(file_get_contents('php://input'), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        api_response(['error' => 'The request body must be valid JSON.'], 400);
    }

    if (!is_array($body)) {
        api_response(['error' => 'The request body must be a JSON object.'], 400);
    }

    $productId = filter_var($body['product_id'] ?? null, FILTER_VALIDATE_INT);
    if ($method === 'DELETE') {
        $quantity = 1;
    } else {
        $quantity = filter_var($body['quantity'] ?? null, FILTER_VALIDATE_INT);
    }

    if (!$productId || $quantity === false || $quantity < 1) {
        api_response(['error' => 'Choose a valid product and quantity.'], 422);
    }

    $result = change_cart_item($method, $productId, $quantity);
    if (isset($result['error'])) {
        api_response(['error' => $result['error']], $result['status']);
    }

    api_response(['data' => $result['data']]);
}
