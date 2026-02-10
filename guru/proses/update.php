<?php
include "../../config/koneksi.php";

mysqli_query($koneksi, "UPDATE guru SET 
nip='$_POST[nip]',
nama_guru='$_POST[nama_guru]',
alamat='$_POST[alamat]',
jk='$_POST[jk]',
tanggal_lahir='$_POST[tanggal_lahir]'
WHERE nip='$_POST[nip]'
");

header("location:../index.php");
?>