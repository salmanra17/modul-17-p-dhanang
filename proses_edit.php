<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['level'] !== 'admin') {
    header("Location: tampil.php");
    exit;
}

include "koneksi.php";

$id        = (int) $_POST['id'];
$title     = $_POST['title'];
$content   = $_POST['content'];
$author    = $_POST['author'];
$old_image = $_POST['old_image'];

// Cek apakah ada gambar baru yang diupload
if ($_FILES['image']['error'] === 0) {
    $image     = $_FILES['image']['name'];
    $image_baru = time() . '_' . basename($image);
    $tmp       = $_FILES['image']['tmp_name'];
    $target    = "upload/" . $image_baru;

    // Validasi ekstensi
    $ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) {
        die("Format gambar tidak valid!");
    }

    if (!move_uploaded_file($tmp, $target)) {
        die("Gagal upload gambar baru!");
    }

    // Hapus gambar lama
    if (file_exists("upload/" . $old_image)) {
        unlink("upload/" . $old_image);
    }
} else {
    // Tetap pakai gambar lama
    $image_baru = $old_image;
}

$sql = "UPDATE news SET 
    title   = '$title', 
    content = '$content', 
    author  = '$author', 
    image   = '$image_baru' 
    WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: tampil.php");
    exit;
} else {
    echo "Error: " . $conn->error;
}
?>