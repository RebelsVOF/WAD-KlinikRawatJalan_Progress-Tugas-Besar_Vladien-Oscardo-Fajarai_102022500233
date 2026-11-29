<?php

$kode_ruang = $nama_poli = $blok_gedung = $lantai = $nomor_ruang = $status_poli = ""; 
$kode_ruangErr = $nama_poliErr = $blok_gedungErr = $lantaiErr =$nomor_ruangErr = $status_poliErr = "";

if ($_SERVER[REQUEST_METHOD] == "POST" ) {
    
    $kode_ruang = trim($_POST["Kode ruang"]);
    if (empty($koder_uang)) {
        $kode_ruangErr = "Invalid";
    }

    $nama_poli = trim($_POST["Nama poli"]);
    if (empty($nama_poli)) {
        $nama_poliErr = "nama poli wajib diisi";
    }

    $blok_gedung = trim($_POST["Blok gedung"]); 
    if (empty($blok_gedung)) {
        $blok_gedungErr = "Pilih jenis gedung";
    }

    $lantai = trim($_POST["Lantai"]); 
    if (empty($lantai)) {
        $lantaiErr = "Pilih lantai";
    }

    $nomor_ruang = trim($_POST["Nomor ruangan"]);
    if (empty($nomor_ruang)) {
        $nomor_ruangErr = "Nomor ruangan wajib diisi";
    } elseif (!ctype_digit($nomor)) {
        $nomor_ruangErr = "Nomor ruangan hanya boleh angka";
    }

    $status_poli = trim($_POST["Status poli"]); 
    if (empty($status_poli)) {
        $status_poliErr = "Status poli Invalid";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sistem Informasi Klinik Rawat Jalan </title>
    <link rel="stylesheet" href="style.css">
</head>



