<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="container auth-section">
    <div class="auth-card">
        <span class="eyebrow">Join the good finds</span>
        <h1>Make yourself<br>at home<span>.</span></h1>
        <p>Create an account to place and track your orders.</p>
        <form method="post" action="<?= e(url('register')) ?>" class="simple-form">
            <?= csrf_field() ?>
            <label>Your name<input type="text" name="name" autocomplete="name" maxlength="120" required></label>
            <label>Email address<input type="email" name="email" autocomplete="email" required></label>
            <label>Password <span class="label-hint">(8 characters minimum)</span><input type="password" name="password" autocomplete="new-password" minlength="8" required></label>
            <button class="btn btn-dark btn-lg w-100" type="submit">Create my account</button>
        </form>
        <div class="auth-bottom">Already a customer? <a href="<?= e(url('login')) ?>">Sign in</a></div>
    </div>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
