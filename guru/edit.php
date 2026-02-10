<?php
include "../config/koneksi.php";
$nip = $_GET['nip'];
$guru = mysqli_query($koneksi, "SELECT * FROM guru WHERE nip='$nip'");
$data = mysqli_fetch_assoc($guru);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guru | SMK Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#6366f1] min-h-screen flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10">
        <div class="text-center mb-10">
            <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Perbarui Data Guru</h1>
            <p class="text-gray-400 text-sm font-medium mt-1">NIP: <?= $data['nip'] ?></p>
        </div>

        <form action="proses/update.php" method="post" class="space-y-6">
            <input type="hidden" name="nip" value="<?= $data['nip'] ?>">
            
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nama Lengkap & Gelar</label>
                <input type="text" name="nama_guru" value="<?= $data['nama_guru'] ?>" required 
                       class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Jenis Kelamin</label>
                    <select name="jk" required class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 appearance-none">
                        <option value="Laki-laki" <?= ($data['jk'] == "Laki-laki") ? "selected" : "" ?>>Laki-laki</option>
                        <option value="Perempuan" <?= ($data['jk'] == "Perempuan") ? "selected" : "" ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>" required 
                           class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Alamat Domisili</label>
                <textarea name="alamat" rows="3" required 
                          class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700"><?= $data['alamat'] ?></textarea>
            </div>

            <div class="flex flex-col gap-3 pt-4">
                <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-extrabold shadow-lg hover:bg-indigo-700 transition tracking-wider uppercase">Update Data Guru</button>
                <a href="index.php" class="text-center font-bold text-gray-400 hover:text-gray-600 transition text-sm">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>