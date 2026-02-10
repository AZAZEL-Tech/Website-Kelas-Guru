<?php 
session_start();
include "config/koneksi.php";

// Proteksi: Jika belum login, lempar ke login.php
if($_SESSION['status'] != "login"){
    header("location:login.php");
    exit();
}

// Ambil data untuk statistik (Hanya Mapel yang muncul untuk semua)
$jml_siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa"));
$jml_guru  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM guru"));
$jml_mapel = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mapel"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SMK Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #6366f1; min-height: 100vh; }
        .main-container { max-width: 1100px; margin: 40px auto; padding: 20px; }
        .header-card { background: white; border-radius: 24px; padding: 30px; text-align: center; margin-bottom: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .nav-pill { background: white; border-radius: 20px; padding: 10px; display: flex; justify-content: center; gap: 10px; margin-bottom: 25px; }
        .nav-item { padding: 10px 25px; border-radius: 15px; font-weight: 600; color: #64748b; transition: all 0.3s; text-decoration: none; }
        .nav-item.active { background: linear-gradient(to right, #818cf8, #6366f1); color: white; }
        .stat-card { border-radius: 24px; padding: 25px; color: white; transition: transform 0.3s; }
    </style>
</head>
<body class="p-4">
    <div class="main-container">
        <div class="header-card">
            <h1 class="text-3xl font-extrabold text-gray-800">Halo, <?= $_SESSION['nama'] ?>! 👋</h1>
            <p class="text-gray-400 font-medium mt-1">Status: <span class="text-indigo-500 uppercase"><?= $_SESSION['level'] ?></span></p>
        </div>

        <div class="nav-pill shadow-lg">
            <a href="index.php" class="nav-item active">Ringkasan</a>
            
            <?php if($_SESSION['level'] == 'admin'): ?>
                <a href="siswa/index.php" class="nav-item">Siswa</a>
                <a href="guru/index.php" class="nav-item">Guru</a>
                <a href="mapel/index.php" class="nav-item">Mapel</a>
            <?php else: ?>
                <a href="mapel/index.php" class="nav-item">Mapel</a>
            <?php endif; ?>
            
            <a href="logout.php" class="nav-item text-rose-500 font-bold">Keluar</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php if($_SESSION['level'] == 'admin'): ?>
                <div class="stat-card bg-gradient-to-br from-purple-500 to-indigo-600 shadow-xl">
                    <p class="text-indigo-100 text-xs font-bold uppercase tracking-widest">Total Siswa</p>
                    <h2 class="text-5xl font-black mt-2"><?= $jml_siswa ?></h2>
                </div>

                <div class="stat-card bg-gradient-to-br from-orange-400 to-rose-500 shadow-xl">
                    <p class="text-rose-100 text-xs font-bold uppercase tracking-widest">Total Guru</p>
                    <h2 class="text-5xl font-black mt-2"><?= $jml_guru ?></h2>
                </div>
            <?php endif; ?>

            <div class="stat-card bg-gradient-to-br from-emerald-400 to-teal-600 shadow-xl <?= ($_SESSION['level'] != 'admin') ? 'md:col-span-3' : '' ?>">
                <p class="text-teal-100 text-xs font-bold uppercase tracking-widest">Mata Pelajaran Tersedia</p>
                <h2 class="text-5xl font-black mt-2"><?= $jml_mapel ?></h2>
                <p class="text-teal-200 text-xs mt-4 italic">Lihat detail di tab Mapel</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] p-8 shadow-2xl">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-2 h-8 bg-indigo-600 rounded-full"></div>
                <h3 class="text-xl font-extrabold text-gray-800 tracking-tight">Pengumuman & Informasi</h3>
            </div>
            
            <div class="space-y-4">
                <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100">
                    <p class="text-xs text-indigo-500 font-bold uppercase">Penting</p>
                    <h4 class="text-gray-800 font-bold mt-1">Jadwal Ujian Semester</h4>
                    <p class="text-sm text-gray-500 mt-1">Ujian akan dilaksanakan mulai tanggal 1 Desember. Pastikan semua tugas sudah terkumpul.</p>
                </div>

                <div class="p-5 rounded-2xl bg-gray-50 border border-gray-100">
                    <p class="text-xs text-emerald-500 font-bold uppercase">Informasi</p>
                    <h4 class="text-gray-800 font-bold mt-1">Libur Nasional</h4>
                    <p class="text-sm text-gray-500 mt-1">Kegiatan belajar mengajar ditiadakan pada hari Kamis mendatang.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>