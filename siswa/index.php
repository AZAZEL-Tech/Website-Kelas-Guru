<?php
session_start();
include "../config/koneksi.php";

// Proteksi Login & Akses Admin (Hanya admin yang boleh buka daftar siswa lengkap)
if($_SESSION['status'] != "login" || $_SESSION['level'] != "admin"){
    header("location:../index.php?pesan=denied");
    exit();
}

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = "SELECT * FROM siswa";
if ($cari != '') {
    $query .= " WHERE namasiswa LIKE '%$cari%' OR nis LIKE '%$cari%'";
}
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | SMK Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #6366f1; min-height: 100vh; }
        .main-container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        .header-card { background: white; border-radius: 24px; padding: 30px; text-align: center; margin-bottom: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .nav-pill { background: white; border-radius: 20px; padding: 10px; display: flex; justify-content: center; gap: 8px; margin-bottom: 25px; }
        .nav-item { padding: 10px 25px; border-radius: 15px; font-weight: 600; color: #64748b; transition: all 0.3s; text-decoration: none; }
        .nav-item.active { background: linear-gradient(to right, #818cf8, #6366f1); color: white; }
        .content-card { background: white; border-radius: 30px; padding: 35px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
    </style>
</head>
<body class="p-4">
    <div class="main-container">
        <div class="header-card">
            <h1 class="text-3xl font-extrabold text-gray-800">Manajemen Siswa</h1>
            <p class="text-gray-400 font-medium mt-1 uppercase text-xs tracking-widest">Database Siswa Terpusat</p>
        </div>

        <div class="nav-pill shadow-lg">
            <a href="../index.php" class="nav-item">Ringkasan</a>
            <a href="index.php" class="nav-item active">Siswa</a>
            <a href="../guru/index.php" class="nav-item">Guru</a>
            <a href="../mapel/index.php" class="nav-item">Mapel</a>
            <a href="../logout.php" class="nav-item text-rose-500 font-bold">Keluar</a>
        </div>

        <div class="content-card">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                <a href="tambah.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3.5 rounded-2xl font-bold transition shadow-lg shrink-0">
                    + Tambah Siswa
                </a>
                <form method="get" class="flex gap-2 w-full md:w-auto">
                    <input type="text" name="cari" placeholder="Cari NIS/Nama..." value="<?= htmlspecialchars($cari) ?>" 
                           class="bg-gray-100 border-none rounded-2xl px-5 py-3.5 w-full md:w-64 focus:ring-2 focus:ring-indigo-400 outline-none">
                    <button type="submit" class="bg-gray-800 text-white px-6 py-3.5 rounded-2xl font-bold hover:bg-black transition">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[11px] uppercase tracking-widest border-b">
                            <th class="pb-4 px-4">Info Siswa</th>
                            <th class="pb-4 px-4">Gender</th>
                            <th class="pb-4 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                        <tr class="hover:bg-indigo-50/50 transition">
                            <td class="py-5 px-4">
                                <div class="font-bold text-gray-800"><?= $row['namasiswa'] ?></div>
                                <div class="text-[10px] text-indigo-500 font-bold uppercase tracking-wider">NIS: <?= $row['nis'] ?></div>
                            </td>
                            <td class="py-5 px-4">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase <?= ($row['jk'] == 'Laki-laki') ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' ?>">
                                    <?= $row['jk'] ?>
                                </span>
                            </td>
                            <td class="py-5 px-4 text-center">
                                <div class="flex justify-center gap-4 text-sm font-bold">
                                    <a href="edit.php?nis=<?= $row['nis'] ?>" class="text-amber-500 hover:underline">Edit</a>
                                    <a href="proses/hapus.php?nis=<?= $row['nis'] ?>" onclick="return confirm('Hapus siswa?')" class="text-rose-500 hover:underline">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>