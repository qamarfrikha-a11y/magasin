$env:SMTP_HOST = 'smtp.gmail.com'
$env:SMTP_PORT = '587'
$env:SMTP_USERNAME = 'votre.email@gmail.com'
$env:SMTP_PASSWORD = 'mot-de-passe-application'
$env:SMTP_ENCRYPTION = 'tls'
php -S localhost:8000 -t public