<?php
include "../../config/koneksi.php";
$kd = $_GET['kd_mapel'];
mysqli_query($koneksi, "DELETE FROM mapel WHERE kd_mapel='$kd'");
header("location:../index.php");
?>