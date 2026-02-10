<?php
include "../config/koneksi.php";
$kd_mapel = $_GET['kd_mapel'];
$query = mysqli_query($koneksi, "SELECT * FROM mapel WHERE kd_mapel='$kd_mapel'");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mapel | SMK Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-amber-50 min-h-screen flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10 border-b-8 border-amber-400">
        <h1 class="text-3xl font-black text-gray-800 mb-2 tracking-tighter">Edit Mapel</h1>
        <p class="text-gray-400 text-xs mb-8 uppercase tracking-widest font-black">Perbarui Data Pelajaran</p>

        <form action="proses/update.php" method="post" class="space-y-5">
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1">Kode Mapel (Tetap)</label>
                <input type="text" name="kd_mapel" value="<?= $data['kd_mapel'] ?>" readonly class="w-full px-6 py-4 rounded-2xl bg-gray-100 border-none text-gray-500 font-bold cursor-not-allowed">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" value="<?= $data['nama_mapel'] ?>" required class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-amber-500 transition shadow-inner font-semibold text-gray-700">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase mb-2 ml-1">Durasi (Jam)</label>
                <input type="number" name="jam" value="<?= $data['jam'] ?>" required class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-amber-500 transition shadow-inner font-semibold text-gray-700">
            </div>

            <div class="flex gap-3 pt-6">
                <button type="submit" class="flex-1 bg-amber-500 text-white py-4 rounded-2xl font-black shadow-lg shadow-amber-200 hover:bg-amber-600 transition">UPDATE DATA</button>
                <a href="index.php" class="px-8 py-4 rounded-2xl font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 transition text-center">BATAL</a>
            </div>
        </form>
    </div>
</body>
</html>