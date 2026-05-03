<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'admin') {
    header("Location: tampil.php");
    exit;
}

include "koneksi.php";

$id = (int) $_GET['id'];

// Ambil nama gambar dulu sebelum dihapus
$result = $conn->query("SELECT image FROM news WHERE id = $id");
$row    = $result->fetch_assoc();

if ($row) {
    // Hapus file gambar dari folder upload
    $file = "upload/" . $row['image'];
    if (file_exists($file)) {
        unlink($file);
    }

    // Hapus dari database
    $conn->query("DELETE FROM news WHERE id = $id");
}

header("Location: tampil.php");
exit;
?>