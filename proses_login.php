<?php
session_start();
include "config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($query);
    $_SESSION['username'] = $username;
    $_SESSION['nama']     = $data['nama_lengkap'];
    $_SESSION['level']    = $data['level'];
    $_SESSION['status']   = "login";
    
    // LOGIKA PENGALIHAN BERDASARKAN LEVEL
    if ($data['level'] == 'admin') {
        // Admin diarahkan ke folder Guru atau Siswa (pilih salah satu)
        header("location:guru/index.php");
    } else {
        // Siswa diarahkan ke index utama yang di luar
        header("location:index.php");
    }

} else {
    header("location:login.php?pesan=gagal");
}
?>