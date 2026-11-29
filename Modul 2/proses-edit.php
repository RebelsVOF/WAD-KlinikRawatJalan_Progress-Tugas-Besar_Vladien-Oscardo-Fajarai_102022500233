<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id              = $_POST['id'];
    $kode_ruang      = $_POST['kode_ruang'];
    $nama_poli       = $_POST['nama_poli'];
    $blok_gedung     = $_POST['blok_gedung'];
    $lantai          = $_POST['lantai'];
    $nomor_ruang     = $_POST['nomor_ruang'];
    $status_poli     = $_POST['status_poli'];
    $inventaris_alat = $_POST['inventaris_alat'];

    // Update data ke tabel ruang_poliklinik
    $query = "UPDATE ruang_poliklinik SET 
                kode_ruang = '$kode_ruang', 
                nama_poli = '$nama_poli', 
                blok_gedung = '$blok_gedung', 
                lantai = '$lantai', 
                nomor_ruang = '$nomor_ruang', 
                status_poli = '$status_poli', 
                inventaris_alat = '$inventaris_alat' 
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php");
    exit();
}
?>