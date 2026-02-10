<?php
include "../../config/koneksi.php";

mysqli_query($koneksi, "UPDATE siswa SET 
nis='$_POST[nis]',
namasiswa='$_POST[namasiswa]',
alamat='$_POST[alamat]',
jk='$_POST[jk]'
WHERE nis='$_POST[nis]'
");

header("location:../index.php");
?>