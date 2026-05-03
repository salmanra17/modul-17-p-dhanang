<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'admin') {
    header("Location: tampil.php");
    exit;
}

include "koneksi.php";

$id  = (int) $_GET['id'];
$sql = "SELECT * FROM news WHERE id = $id";
$row = $conn->query($sql)->fetch_assoc();

if (!$row) {
    echo "Data tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .current-img { border-radius: 8px; object-fit: cover; }
    </style>
</head>
<body>
<div class="container py-5" style="max-width: 680px;">
    <a href="tampil.php" class="text-decoration-none text-muted small">← Kembali ke daftar</a>

    <div class="card mt-3 p-4">
        <h5 class="fw-semibold mb-4">Edit Berita</h5>

        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="old_image" value="<?= $row['image'] ?>">

            <div class="mb-3">
                <label class="form-label small fw-medium">Judul</label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($row['title']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-medium">Konten</label>
                <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($row['content']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-medium">Author</label>
                <input type="text" name="author" class="form-control"
                       value="<?= htmlspecialchars($row['author']) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-medium">Gambar</label>
                <div class="mb-2">
                    <img src="upload/<?= $row['image'] ?>" class="current-img" width="120" height="80" alt="">
                    <span class="ms-2 small text-muted">Gambar saat ini</span>
                </div>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                <small class="text-muted">Kosongkan jika tidak ingin ganti gambar</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                <a href="tampil.php" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>