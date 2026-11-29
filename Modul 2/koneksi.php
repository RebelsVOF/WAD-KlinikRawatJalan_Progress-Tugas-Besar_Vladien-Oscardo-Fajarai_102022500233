<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";               
$db   = "db_poliklinik";   // Sesuai nama database di phpMyAdmin
$port = 3306;             // Port default MySQL XAMPP

$koneksi = mysqli_connect($host, $user, $pass, $db, $port);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
