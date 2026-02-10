<?php
include "../../config/koneksi.php";
mysqli_query($koneksi, "DELETE FROM siswa WHERE nis='$_GET[nis]'");
header("location:../index.php");
?>