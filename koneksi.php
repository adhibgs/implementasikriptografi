<?php
$host = "localhost";
$user = "admin";
$pass = "admin123";
$db   = "db_kripto_xor";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
