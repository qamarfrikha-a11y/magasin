<?php

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/controllers/shop.php';
require_once __DIR__ . '/../app/controllers/auth.php';
require_once __DIR__ . '/../app/controllers/admin.php';
require_once __DIR__ . '/../app/controllers/api.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (preg_match('#(?:^|/)api(?:/|$)#', $requestPath)) {
    handle_api_request();
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
}

$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'home':
        show_home();
        break;
    case 'product':
        show_product();
        break;
    case 'cart':
        show_cart();
        break;
    case 'checkout':
        place_order();
        break;
    case 'order-success':
        show_order_success();
        break;
    case 'orders':
        show_order_history();
        break;
    case 'order-cancel':
        cancel_order();
        break;
    case 'register':
        show_register();
        break;
    case 'login':
        show_login();
        break;
    case 'logout':
        sign_out();
        break;
    case 'admin':
        show_admin();
        break;
    case 'admin-product-save':
        save_product();
        break;
    case 'admin-product-delete':
        delete_product();
        break;
    case 'admin-category-save':
        save_category();
        break;
    case 'admin-category-delete':
        delete_category();
        break;
    case 'admin-order-validate':
        validate_order();
        break;
    case 'admin-order-reject':
        reject_order();
        break;
    default:
        http_response_code(404);
        $pageTitle = 'Page not found';
        require __DIR__ . '/../app/views/errors/not-found.php';
        exit;
}
