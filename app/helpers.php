<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url($page, $parameters = [])
{
    return 'index.php?' . http_build_query(array_merge(['page' => $page], $parameters));
}

function redirect($page, $parameters = [])
{
    header('Location: ' . url($page, $parameters));
    exit;
}

function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function take_flash()
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf()
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        exit('Invalid form token. Please go back and try again.');
    }
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function require_login()
{
    if (!current_user()) {
        flash('Please sign in to continue.', 'warning');
        redirect('login');
    }
}

function require_admin()
{
    if (!current_user() || current_user()['role'] !== 'admin') {
        flash('Administrator access is required.', 'warning');
        redirect('login');
    }
}

function require_post()
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Method not allowed.');
    }
}

function cart_count()
{
    return array_sum($_SESSION['cart'] ?? []);
}

function money($amount)
{
    return number_format((float) $amount, 3, '.', ' ') . ' TND';
}
