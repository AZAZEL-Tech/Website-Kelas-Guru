<?php
include "../../config/koneksi.php";

mysqli_query($koneksi, "UPDATE mapel SET 
kd_mapel='$_POST[kd_mapel]',
nama_mapel='$_POST[nama_mapel]',
jam='$_POST[jam]'
WHERE kd_mapel='$_POST[kd_mapel]'
");

header("location:../index.php");
?>