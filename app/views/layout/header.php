<?php

$flashMessage = take_flash();
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle ?? 'Sfax Market') ?> · Sfax Market</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <nav class="navbar navbar-expand-lg container">
        <a class="navbar-brand brand" href="<?= e(url('home')) ?>"><span class="brand-mark">s.</span> sfax<span>market</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <a class="nav-link" href="<?= e(url('home')) ?>">Shop</a>
                <a class="nav-link" href="<?= e(url('home', ['promotions' => 1])) ?>">Offers</a>
                <?php if ($user && $user['role'] === 'admin'): ?>
                    <a class="nav-link" href="<?= e(url('admin')) ?>">Dashboard</a>
                <?php elseif ($user): ?>
                    <a class="nav-link" href="<?= e(url('orders')) ?>">My orders</a>
                <?php endif; ?>
                <?php if ($user): ?>
                    <span class="nav-greeting">Hello, <?= e(explode(' ', $user['name'])[0]) ?></span>
                    <form method="post" action="<?= e(url('logout')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-link nav-link" type="submit">Sign out</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link" href="<?= e(url('login')) ?>">Sign in</a>
                <?php endif; ?>
                <a class="btn btn-dark btn-sm basket-link" href="<?= e(url('cart')) ?>">Basket <span id="basket-count"><?= cart_count() ?></span></a>
            </div>
        </div>
    </nav>
</header>
<div class="basket-toast" id="basket-toast" role="status" aria-live="polite" aria-atomic="true" hidden>
    <span class="basket-toast-check" id="basket-toast-icon" aria-hidden="true">✓</span>
    <p id="basket-toast-message"></p>
    <a class="basket-toast-link" href="<?= e(url('cart')) ?>">View basket <span aria-hidden="true">↗</span></a>
</div>
<main>
    <?php if ($flashMessage): ?>
        <div class="container pt-3">
            <div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flashMessage['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
