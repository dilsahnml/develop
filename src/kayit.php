
<?php
declare(strict_types=1);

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

$adSoyad = trim($_POST['ad_soyad'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$sifre = $_POST['sifre'] ?? '';
$kvkk = $_POST['kvkk'] ?? '';

if ($adSoyad === '' || $email === '' || $sifre === '') {
    cevap(400, [
        'basarili' => false,
        'mesaj' => 'Lütfen tüm alanları doldurun.'
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    cevap(400, [
        'basarili' => false,
        'mesaj' => 'Geçerli bir e-posta adresi girin.'
    ]);
}

if (!str_ends_with($email, '@ogr.duzce.edu.tr')) {
    cevap(400, [
        'basarili' => false,
        'mesaj' => 'Yalnızca Düzce Üniversitesi öğrenci e-postalarıyla kayıt olabilirsiniz.'
    ]);
}

if (strlen($sifre) < 8) {
    cevap(400, [
        'basarili' => false,
        'mesaj' => 'Şifre en az 8 karakter olmalıdır.'
    ]);
}

if ($kvkk !== '1') {
    cevap(400, [
        'basarili' => false,
        'mesaj' => 'KVKK onayı gereklidir.'
    ]);
}

try {
    $kontrol = $pdo->prepare(
        'SELECT id FROM users WHERE email = :email LIMIT 1'
    );
    $kontrol->execute(['email' => $email]);

    if ($kontrol->fetch()) {
        cevap(409, [
            'basarili' => false,
            'mesaj' => 'Bu e-posta adresi zaten kayıtlı.'
        ]);
    }

    $sifreHash = password_hash($sifre, PASSWORD_DEFAULT);

    $kayit = $pdo->prepare(
        'INSERT INTO users
        (full_name, email, password_hash, role, kvkk_accepted_at)
        VALUES
        (:full_name, :email, :password_hash, :role, NOW())'
    );

    $kayit->execute([
        'full_name' => $adSoyad,
        'email' => $email,
        'password_hash' => $sifreHash,
        'role' => 'student'
    ]);

    cevap(201, [
        'basarili' => true,
        'mesaj' => 'Kaydınız başarıyla oluşturuldu.'
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    cevap(500, [
        'basarili' => false,
        'mesaj' => 'Kayıt sırasında bir hata oluştu.'
    ]);
}
