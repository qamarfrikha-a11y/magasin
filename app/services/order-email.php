<?php

function send_order_confirmation_email($order)
{
    if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
        throw new RuntimeException('PHPMailer is not installed. Run composer install.');
    }

    if (SMTP_HOST === '' || !filter_var(MAIL_FROM, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('SMTP is not configured. Set SMTP_HOST and MAIL_FROM in the server environment.');
    }

    $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mailer->isSMTP();
        $mailer->Host = SMTP_HOST;
        $mailer->Port = SMTP_PORT;
        $mailer->SMTPAuth = SMTP_USERNAME !== '';
        if ($mailer->SMTPAuth) {
            $mailer->Username = SMTP_USERNAME;
            $mailer->Password = SMTP_PASSWORD;
        }

        if (SMTP_ENCRYPTION === 'ssl') {
            $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
        } elseif (SMTP_ENCRYPTION === 'tls') {
            $mailer->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        } elseif (SMTP_ENCRYPTION !== '') {
            throw new RuntimeException('SMTP_ENCRYPTION must be tls, ssl, or empty.');
        }

        $mailer->CharSet = 'UTF-8';
        $mailer->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mailer->addAddress($order['email'], $order['name']);
        $mailer->Subject = 'Your Sfax Market order #' . $order['id'] . ' is confirmed';
        $mailer->Body = "Hello " . $order['name'] . ",\n\n"
            . "Your order has been confirmed. The expected delivery date is "
            . $order['delivery_date'] . ".\n\nThank you for shopping with Sfax Market.";
        $mailer->send();
    } catch (\PHPMailer\PHPMailer\Exception $error) {
        throw new RuntimeException('SMTP email failed: ' . $error->getMessage(), 0, $error);
    }
}
