
<?php
declare(strict_types=1);

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: giris.html');
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Paneli | Kampüs Etkinlik</title>
</head>
<body>

    <h1>Kampüs Etkinlik Paneli</h1>

    <h2>
        Hoş geldin,
        <?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?>
    </h2>

    <p>
        E-posta:
        <?= htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Kullanıcı rolü:
        <?= htmlspecialchars($_SESSION['user_role'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <button onclick="cikisYap()">Çıkış Yap</button>

    <script>
    async function cikisYap() {
        const cevap = await fetch('cikis.php', {
            method: 'POST'
        });

        if (cevap.ok) {
            window.location.href = 'giris.html';
        }
    }
    </script>

</body>
</html>
