<?php
include "../../config/koneksi.php";

// Ambil data dari form
$nip            = $_POST['nip'];
$nama_guru      = $_POST['nama_guru'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$jk             = $_POST['jk'];
$alamat         = $_POST['alamat'];

// 1. Cek apakah NIP sudah ada (Cegah Duplikat)
$cek = mysqli_query($koneksi, "SELECT * FROM guru WHERE nip = '$nip'");

if (mysqli_num_rows($cek) > 0) {
    // Jika NIP sudah ada, kirim pesan 'ada'
    header("location:../tambah.php?pesan=ada");
    exit();
} else {
    // 2. Cek apakah format tanggal valid (opsional tapi bagus)
    // Kita gunakan try-catch agar jika error tidak muncul blank putih
    try {
        // Pastikan urutan kolom di INSERT sesuai dengan struktur tabel Guru kamu
        // Urutannya: nip, nama_guru, tanggal_lahir, jk, alamat
        $query = "INSERT INTO guru (nip, nama_guru, tanggal_lahir, jk, alamat) 
                  VALUES ('$nip', '$nama_guru', '$tanggal_lahir', '$jk', '$alamat')";
        
        $simpan = mysqli_query($koneksi, $query);

        if ($simpan) {
            header("location:../index.php?pesan=sukses");
        } else {
            header("location:../tambah.php?pesan=error");
        }
    } catch (mysqli_sql_exception $e) {
        // Jika input tanggal salah atau error SQL lainnya, arahkan ke pesan error
        header("location:../tambah.php?pesan=format_salah");
    }
}
?>