<?php
require 'db.php';

$error = '';
$pesanList = [];
$dbError = false;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama  = trim($_POST['nama'] ?? '');
        $pesan = trim($_POST['pesan'] ?? '');

        if ($nama === '' || $pesan === '') {
            $error = 'Nama dan pesan wajib diisi.';
        } elseif (strlen($nama) > 50) {
            $error = 'Nama maksimal 50 karakter.';
        } elseif (strlen($pesan) > 500) {
            $error = 'Pesan maksimal 500 karakter.';
        } else {
            $stmt = db()->prepare('INSERT INTO pesan (nama, pesan) VALUES (?, ?)');
            $stmt->execute([$nama, $pesan]);
            header('Location: index.php');
            exit;
        }
    }

    if (isset($_GET['hapus'])) {
        $id = (int) $_GET['hapus'];
        $stmt = db()->prepare('DELETE FROM pesan WHERE id = ?');
        $stmt->execute([$id]);
        header('Location: index.php');
        exit;
    }

    $pesanList = db()->query('SELECT * FROM pesan ORDER BY id DESC')->fetchAll();
} catch (PDOException $e) {
    $dbError = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Buku Tamu</h1>
    <p class="sub">PHP + MySQL + Docker Compose</p>

    <?php if ($dbError): ?>
        <div class="alert">
            Database belum tersambung. Jalankan aplikasi lewat docker compose.
        </div>
    <?php else: ?>
        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="post">
                <label>Nama</label>
                <input type="text" name="nama" maxlength="50" required>
                <label>Pesan</label>
                <textarea name="pesan" maxlength="500" rows="3" required></textarea>
                <button type="submit">Kirim</button>
                <button type="reset" style="background-color: #6b7280; margin-left: 8px;">Batal</button>
            </form>
        </div>

        <p class="count"><?= count($pesanList) ?> pesan</p>

        <?php foreach ($pesanList as $p): ?>
            <div class="pesan">
                <div class="pesan-head">
                    <strong><?= htmlspecialchars($p['nama']) ?></strong>
                    <span><?= htmlspecialchars($p['dibuat_pada']) ?></span>
                </div>
                <p><?= nl2br(htmlspecialchars($p['pesan'])) ?></p>
                <a class="hapus" href="?hapus=<?= (int) $p['id'] ?>"
                   onclick="return confirm('Hapus pesan ini?')">Hapus</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>