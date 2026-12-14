
<?php
declare(strict_types=1);

session_start();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametreler = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametreler['path'],
        $parametreler['domain'],
        $parametreler['secure'],
        $parametreler['httponly']
    );
}

session_destroy();

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'basarili' => true,
    'mesaj' => 'Oturumunuz güvenli şekilde kapatıldı.'
], JSON_UNESCAPED_UNICODE);
