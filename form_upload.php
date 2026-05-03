<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'admin') {
    header("Location: tampil.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
        .btn-dark { background: #333; border-color: #333; }
        .btn-dark:hover { background: #555; border-color: #555; }
    </style>
</head>
<body>

<div class="container py-5" style="max-width: 680px;">
    <a href="tampil.php" class="text-decoration-none text-muted small">← Kembali ke daftar</a>

    <div class="card mt-3 p-4">
        <h5 class="fw-semibold mb-4">Tambah Berita</h5>

        <form action="proses_upload.php" method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label small fw-medium">Judul</label>
                <input type="text" name="title" class="form-control" placeholder="Masukkan judul berita" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-medium">Konten</label>
                <textarea name="content" class="form-control" rows="5" placeholder="Tulis isi berita di sini..." required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-medium">Author</label>
                <input type="text" name="author" class="form-control" placeholder="Nama penulis" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-medium">Gambar</label>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                <small class="text-muted">Format: JPG, JPEG, PNG, GIF</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark">Upload Berita</button>
                <a href="tampil.php" class="btn btn-outline-secondary">Batal</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>