<?php
$host = "localhost";
$user = "root";
$pass = ""; // Laragon biasanya kosong
$db   = "smkindonesia";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>