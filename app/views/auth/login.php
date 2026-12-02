<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="container auth-section">
    <div class="auth-card">
        <span class="eyebrow">Welcome back</span>
        <h1>Good to see you<span>.</span></h1>
        <p>Sign in to finish your order.</p>
        <form method="post" action="<?= e(url('login')) ?>" class="simple-form">
            <?= csrf_field() ?>
            <label>Email address<input type="email" name="email" autocomplete="email" required></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="btn btn-dark btn-lg w-100" type="submit">Sign in</button>
        </form>
        <div class="auth-bottom">New to the shop? <a href="<?= e(url('register')) ?>">Create an account</a></div>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
