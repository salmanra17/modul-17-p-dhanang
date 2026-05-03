<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$id  = (int) $_GET['id'];
$sql = "SELECT * FROM news WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (!$row) {
    echo "Berita tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .article-img {
            width: 100%;
            max-height: 380px;
            object-fit: cover;
            border-radius: 10px;
        }
        .article-card {
            background: #fff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .meta { color: #888; font-size: .85rem; }
    </style>
</head>
<body>
<div class="container py-5" style="max-width: 760px;">

    <a href="tampil.php" class="text-decoration-none text-muted small">← Kembali ke daftar</a>

    <div class="article-card mt-3">
        <img src="upload/<?= htmlspecialchars($row['image']) ?>" class="article-img mb-4" alt="<?= htmlspecialchars($row['title']) ?>">

        <h3 class="fw-semibold mb-2"><?= htmlspecialchars($row['title']) ?></h3>
        <p class="meta mb-4">
            ✍️ <?= htmlspecialchars($row['author']) ?> &nbsp;·&nbsp;
            📅 <?= date('d F Y, H:i', strtotime($row['date'])) ?>
        </p>

        <div style="line-height: 1.8; color: #333;">
            <?= nl2br(htmlspecialchars($row['content'])) ?>
        </div>

        <?php if ($_SESSION['level'] === 'admin'): ?>
        <hr class="my-4">
        <div class="d-flex gap-2">
            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Edit Berita</a>
            <a href="hapus.php?id=<?= $row['id'] ?>"
               class="btn btn-outline-danger btn-sm"
               onclick="return confirm('Yakin hapus berita ini?')">Hapus Berita</a>
        </div>
        <?php endif; ?>
    </div>

</div>
</body>
</html>