<?php

session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/models/products.php';
require_once __DIR__ . '/models/cart.php';
require_once __DIR__ . '/models/users.php';
require_once __DIR__ . '/models/orders.php';
require_once __DIR__ . '/services/order-email.php';

$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}
