<?php
session_start();
include "../config/koneksi.php";

// Proteksi Login
if($_SESSION['status'] != "login"){
    header("location:../login.php");
    exit();
}

// Logika Pencarian
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = "SELECT * FROM mapel";
if ($cari != '') {
    $query .= " WHERE nama_mapel LIKE '%$cari%' OR kode_mapel LIKE '%$cari%'";
}
$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mata Pelajaran | SMK Indonesia</title>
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
            <h1 class="text-3xl font-extrabold text-gray-800">Daftar Mata Pelajaran</h1>
            <p class="text-gray-400 font-medium mt-1 uppercase text-xs tracking-widest">Kurikulum SMK Indonesia 2026</p>
        </div>

        <div class="nav-pill shadow-lg">
            <a href="../index.php" class="nav-item">Ringkasan</a>
            
            <?php if($_SESSION['level'] == 'admin'): ?>
                <a href="../siswa/index.php" class="nav-item">Siswa</a>
                <a href="../guru/index.php" class="nav-item">Guru</a>
            <?php endif; ?>
            
            <a href="index.php" class="nav-item active">Mapel</a>
            <a href="../logout.php" class="nav-item text-rose-500 font-bold">Keluar</a>
        </div>

        <div class="content-card">
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                
                <?php if($_SESSION['level'] == 'admin'): ?>
                    <a href="tambah.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3.5 rounded-2xl font-bold transition shadow-lg shrink-0">
                        + Tambah Mapel
                    </a>
                <?php else: ?>
                    <div class="bg-indigo-50 text-indigo-600 px-6 py-3.5 rounded-2xl font-bold flex items-center gap-2">
                        <span>📚</span> Daftar Pelajaran Kamu
                    </div>
                <?php endif; ?>

                <form method="get" class="flex gap-2 w-full md:w-auto">
                    <input type="text" name="cari" placeholder="Cari Mapel..." value="<?= htmlspecialchars($cari) ?>" 
                           class="bg-gray-100 border-none rounded-2xl px-5 py-3.5 w-full md:w-64 focus:ring-2 focus:ring-indigo-400 outline-none">
                    <button type="submit" class="bg-gray-800 text-white px-6 py-3.5 rounded-2xl font-bold hover:bg-black transition">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 text-[11px] uppercase tracking-widest border-b">
                            <th class="pb-4 px-4">Kode & Nama Mapel</th>
                            <th class="pb-4 px-4">Kategori</th>
                            <?php if($_SESSION['level'] == 'admin'): ?>
                                <th class="pb-4 px-4 text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                        <tr class="hover:bg-indigo-50/50 transition">
                            <td class="py-5 px-4">
                                <div class="font-bold text-gray-800"><?= $row['nama_mapel'] ?></div>
                                <div class="text-[10px] text-indigo-500 font-bold uppercase tracking-wider"><?= $row['kd_mapel'] ?></div>
                            </td>
                            <td class="py-5 px-4">
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-[10px] font-bold uppercase">
                                    Wajib Nasional
                                </span>
                            </td>
                            
                            <?php if($_SESSION['level'] == 'admin'): ?>
                                <td class="py-5 px-4 text-center">
                                    <div class="flex justify-center gap-4 text-sm font-bold">
                                        <a href="edit.php?id=<?= $row['kd_mapel'] ?>" class="text-amber-500 hover:underline">Edit</a>
                                        <a href="proses/hapus.php?id=<?= $row['kd_mapel'] ?>" onclick="return confirm('Hapus mapel ini?')" class="text-rose-500 hover:underline">Hapus</a>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="<?= ($_SESSION['level'] == 'admin') ? '3' : '2' ?>" class="text-center py-10 text-gray-400 font-medium italic">
                                    Belum ada data mata pelajaran.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>