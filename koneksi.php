<?php
$host = "localhost";
$user = "xirpl2-31";
$pass = "3095660029";
$db   = "db_xirpl2-31_3";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
