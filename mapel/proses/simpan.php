<?php
include "../../config/koneksi.php";

$kd_mapel = $_POST['kd_mapel'];
$nama_mapel = $_POST['nama_mapel'];
$jam = $_POST['jam'];
mysqli_query($koneksi, "INSERT INTO mapel VALUES ('$kd_mapel', '$nama_mapel', '$jam')");

header("location:../index.php");
?>