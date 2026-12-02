<?php

require_once __DIR__ . '/../app/config.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$connection = db();
$columns = $connection->query('SHOW COLUMNS FROM products')->fetchAll(PDO::FETCH_COLUMN, 0);

if (!in_array('promotion_percentage', $columns, true)) {
    $connection->exec(
        'ALTER TABLE products ADD promotion_percentage DECIMAL(5, 2) NOT NULL DEFAULT 0 AFTER is_promotion'
    );
    $connection->exec(
        'UPDATE products SET promotion_percentage = 10 WHERE is_promotion = 1'
    );
    fwrite(STDOUT, "Added percentage discounts; existing offers were set to 10%.\n");
} else {
    fwrite(STDOUT, "Percentage discounts are already installed.\n");
}
