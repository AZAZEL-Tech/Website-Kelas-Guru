<?php
include "../../config/koneksi.php";

$nis = $_POST['nis'];
$namasiswa = $_POST['namasiswa'];
$alamat = $_POST['alamat'];
$jk = $_POST['jk'];
mysqli_query($koneksi, "INSERT INTO siswa VALUES ('$nis', '$namasiswa', '$alamat', '$jk')");

header("location:../index.php");
?>