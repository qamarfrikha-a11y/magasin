<?php

$dbHost = getenv('DB_HOST');
if (!$dbHost) {
    $dbHost = '127.0.0.1';
}
define('DB_HOST', $dbHost);

$dbName = getenv('DB_NAME');
if (!$dbName) {
    $dbName = 'sfax_market';
}
define('DB_NAME', $dbName);

$dbUser = getenv('DB_USER');
if (!$dbUser) {
    $dbUser = 'root';
}
define('DB_USER', $dbUser);

$dbPass = getenv('DB_PASS');
if (!$dbPass) {
    $dbPass = '';
}
define('DB_PASS', $dbPass);

$smtpHost = getenv('SMTP_HOST');
if (!$smtpHost) {
    $smtpHost = '';
}
define('SMTP_HOST', $smtpHost);

$smtpPort = getenv('SMTP_PORT');
if (!$smtpPort) {
    $smtpPort = 587;
}
define('SMTP_PORT', (int) $smtpPort);

$smtpUsername = getenv('SMTP_USERNAME');
if (!$smtpUsername) {
    $smtpUsername = '';
}
define('SMTP_USERNAME', $smtpUsername);

$smtpPassword = getenv('SMTP_PASSWORD');
if (!$smtpPassword) {
    $smtpPassword = '';
}
define('SMTP_PASSWORD', $smtpPassword);

$smtpEncryption = getenv('SMTP_ENCRYPTION');
if ($smtpEncryption === false) {
    $smtpEncryption = 'tls';
}
define('SMTP_ENCRYPTION', strtolower($smtpEncryption));

$mailFrom = getenv('MAIL_FROM');
if (!$mailFrom) {
    $mailFrom = SMTP_USERNAME;
}
define('MAIL_FROM', $mailFrom);

$mailFromName = getenv('MAIL_FROM_NAME');
if (!$mailFromName) {
    $mailFromName = 'Sfax Market';
}
define('MAIL_FROM_NAME', $mailFromName);

function db()
{
    static $connection = null;

    if ($connection === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $connection = new PDO($dsn, DB_USER, DB_PASS);
        $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    return $connection;
}
