<?php
include "../../config/koneksi.php";
mysqli_query($koneksi, "DELETE FROM guru WHERE nip='$_GET[nip]'");
header("location:../index.php");
?>