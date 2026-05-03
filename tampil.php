<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";
$sql    = "SELECT * FROM news ORDER BY id DESC";
$result = $conn->query($sql);

$level    = $_SESSION['level'];
$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: #fff; border-bottom: 1px solid #eee; }
        .table img { border-radius: 6px; object-fit: cover; }
        .badge-admin { background: #333; }
        .badge-user  { background: #6c757d; }
        .table th { font-weight: 600; font-size: .85rem; color: #555; }
        .btn-sm { font-size: .78rem; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar px-4 py-3 mb-4">
    <span class="fw-semibold">🗞️ Portal Berita</span>
    <div class="d-flex align-items-center gap-3">
        <span class="small text-muted">
            Halo, <strong><?= htmlspecialchars($username) ?></strong>
            <span class="badge ms-1 <?= $level === 'admin' ? 'badge-admin' : 'badge-user' ?> text-white">
                <?= $level ?>
            </span>
        </span>
        <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
    </div>
</nav>

<div class="container-lg">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Berita</h5>
        <?php if ($level === 'admin'): ?>
            <a href="form_upload.php" class="btn btn-dark btn-sm">+ Tambah Berita</a>
        <?php endif; ?>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="40">No</th>
                        <th>Judul</th>
                        <th>Konten</th>
                        <th>Author</th>
                        <th>Gambar</th>
                        <th>Tanggal</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="text-muted small"><?= $no++ ?></td>
                        <td class="fw-medium"><?= htmlspecialchars($row['title']) ?></td>
                        <td class="text-muted small"><?= substr(strip_tags($row['content']), 0, 80) ?>...</td>
                        <td class="small"><?= htmlspecialchars($row['author']) ?></td>
                        <td>
                            <img src="upload/<?= $row['image'] ?>" width="70" height="50" alt="">
                        </td>
                        <td class="small text-muted"><?= date('d M Y', strtotime($row['date'])) ?></td>
                        <td>
                            <div class="d-flex gap-1 flex-nowrap">
                                <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm">Detail</a>
                                <?php if ($level === 'admin'): ?>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id'] ?>"
                                       class="btn btn-outline-danger btn-sm"
                                       onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>