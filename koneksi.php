<?php
$host = "localhost";
$user = "xirpl3-23";
$pass = "0097205589";
$db = "db_xirpl3-23_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
