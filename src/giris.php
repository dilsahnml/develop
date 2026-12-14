
<?php
declare(strict_types=1);

session_start();

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

function cevap(int $kod, array $veri): void
{
    http_response_code($kod);
    echo json_encode($veri, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    cevap(405, [
        'basarili' => false,
        'mesaj' => 'Bu işlem için POST isteği gereklidir.'
    ]);
}

$email = strtolower(trim($_POST['email'] ?? ''));
$sifre = $_POST['sifre'] ?? '';

if ($email === '' || $sifre === '') {
    cevap(400, [
        'basarili' => false,
        'mesaj' => 'E-posta ve şifre alanlarını doldurun.'
    ]);
}

try {
    $sorgu = $pdo->prepare(
        'SELECT id, full_name, email, password_hash, role
         FROM users
         WHERE email = :email
         LIMIT 1'
    );

    $sorgu->execute(['email' => $email]);

    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if (!$kullanici || !password_verify($sifre, $kullanici['password_hash'])) {
        cevap(401, [
            'basarili' => false,
            'mesaj' => 'E-posta veya şifre hatalı.'
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $kullanici['id'];
    $_SESSION['user_name'] = $kullanici['full_name'];
    $_SESSION['user_email'] = $kullanici['email'];
    $_SESSION['user_role'] = $kullanici['role'];

    cevap(200, [
        'basarili' => true,
        'mesaj' => 'Giriş başarılı.',
        'kullanici' => [
            'ad_soyad' => $kullanici['full_name'],
            'email' => $kullanici['email'],
            'rol' => $kullanici['role']
        ]
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    cevap(500, [
        'basarili' => false,
        'mesaj' => 'Giriş sırasında bir hata oluştu.'
    ]);
}
