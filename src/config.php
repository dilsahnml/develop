
<?php

declare(strict_types=1);

/*
 * Veritabanı bağlantısı.
 * Gerçek şifreleri GitHub'a yüklemeyin.
 * Sunucuda DB_HOST, DB_NAME, DB_USER ve DB_PASS
 * ortam değişkenlerini tanımlayın.
 */

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'kampus_etkinlik';
$username = getenv('DB_USER') ?: '';
$password = getenv('DB_PASS') ?: '';

if ($username === '' || $password === '') {
    http_response_code(500);
    exit('Veritabanı bağlantı ayarları yapılandırılmamış.');
}

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Veritabanına bağlanılamadı.');
}
