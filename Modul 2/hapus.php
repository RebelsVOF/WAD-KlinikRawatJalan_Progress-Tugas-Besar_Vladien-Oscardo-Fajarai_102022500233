<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Hapus data dari tabel ruang_poliklinik berdasarkan ID
    $query = "DELETE ruang_poliklinik WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
    exit();
}
?>