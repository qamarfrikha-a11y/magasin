<?php

function show_register()
{
    if (current_user()) {
        redirect('home');
    }

    $pageTitle = 'Create an account';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            flash('Enter your name, a valid email address, and a password of at least 8 characters.', 'warning');
        } elseif (find_user_by_email($email)) {
            flash('An account with that email already exists.', 'warning');
        } else {
            try {
                create_user($name, $email, $password);
            } catch (PDOException $error) {
                if ($error->getCode() !== '23000') {
                    throw $error;
                }

                flash('An account with that email already exists.', 'warning');
                require __DIR__ . '/../views/auth/register.php';
                return;
            }

            flash('Your account is ready. Sign in to place an order.');
            redirect('login');
        }
    }

    require __DIR__ . '/../views/auth/register.php';
}

function show_login()
{
    if (current_user()) {
        redirect(current_user()['role'] === 'admin' ? 'admin' : 'home');
    }

    $pageTitle = 'Sign in';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $user = find_user_by_email($email);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('The email or password is not correct.', 'warning');
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            redirect($user['role'] === 'admin' ? 'admin' : 'home');
        }
    }

    require __DIR__ . '/../views/auth/login.php';
}

function sign_out()
{
    require_post();
    $_SESSION = [];
    session_destroy();
    session_start();
    flash('You are signed out.');
    redirect('home');
}
