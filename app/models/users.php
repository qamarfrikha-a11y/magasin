<?php

function find_user_by_email($email)
{
    $statement = db()->prepare('SELECT * FROM users WHERE email = ?');
    $statement->execute([$email]);

    return $statement->fetch();
}

function create_user($name, $email, $password)
{
    $statement = db()->prepare(
        'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "customer")'
    );
    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
}
