<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#6366f1] min-h-screen flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10">
        <h1 class="text-2xl font-extrabold text-gray-800 text-center mb-8">Siswa Baru</h1>
        
        <form action="proses/simpan.php" method="post" class="space-y-5">
            <div>
                <label class="text-xs font-bold text-gray-400 uppercase ml-1">NIS</label>
                <input type="text" name="nis" required placeholder="Masukkan NIS..." class="w-full mt-2 px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 font-semibold shadow-inner">
            </div>
            
            <div>
                <label class="text-xs font-bold text-gray-400 uppercase ml-1">Nama Siswa</label>
                <input type="text" name="namasiswa" required placeholder="Nama Lengkap..." class="w-full mt-2 px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 font-semibold shadow-inner">
            </div>

            <div>
                <label class="text-xs font-bold text-gray-400 uppercase ml-1">Jenis Kelamin</label>
                <select name="jk" required class="w-full mt-2 px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 font-semibold shadow-inner">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-bold text-gray-400 uppercase ml-1">Alamat</label>
                <textarea name="alamat" rows="3" required class="w-full mt-2 px-5 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 font-semibold shadow-inner"></textarea>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition">SIMPAN DATA</button>
            <a href="index.php" class="block text-center mt-4 text-sm font-bold text-gray-400">BATAL</a>
        </form>
    </div>
</body>
</html>