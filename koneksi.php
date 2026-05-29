<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "login_db";

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Jangan gunakan 'echo' di sini jika file ini di-include ke halaman login/register
// Karena tulisan "koneksi berhasil" akan muncul di pojok kiri atas layar dan merusak CSS.
?>

