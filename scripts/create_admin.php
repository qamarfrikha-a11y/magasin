<?php

require_once __DIR__ . '/../app/config.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if ($argc !== 3 || !filter_var($argv[1], FILTER_VALIDATE_EMAIL) || strlen($argv[2]) < 8) {
    fwrite(STDERR, "Usage: php scripts/create_admin.php admin@example.com password-at-least-8-chars\n");
    exit(1);
}

$connection = db();
$check = $connection->prepare('SELECT id FROM users WHERE email = ?');
$check->execute([strtolower($argv[1])]);

if ($check->fetch()) {
    fwrite(STDERR, "That email address already has an account. No account was changed.\n");
    exit(1);
}

$insert = $connection->prepare(
    'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "admin")'
);
$insert->execute([
    'Shop administrator',
    strtolower($argv[1]),
    password_hash($argv[2], PASSWORD_DEFAULT),
]);

fwrite(STDOUT, "Administrator account created for " . strtolower($argv[1]) . ".\n");
