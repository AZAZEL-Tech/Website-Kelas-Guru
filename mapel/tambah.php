<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mapel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#6366f1] min-h-screen flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl p-10">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-800">Tambah Mapel</h1>
            <div class="h-1 w-12 bg-indigo-600 mx-auto mt-2 rounded-full"></div>
        </div>

        <form action="proses/simpan.php" method="post" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Kode Pelajaran</label>
                <input type="text" name="kd_mapel" required placeholder="Contoh: MP001" 
                       class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-inner font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" required placeholder="Nama Lengkap Mapel..." 
                       class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-inner font-semibold">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Durasi (Jam)</label>
                <input type="number" name="jam" required placeholder="0" 
                       class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 transition shadow-inner font-semibold">
            </div>

            <div class="flex flex-col gap-3 pt-4">
                <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">SIMPAN</button>
                <a href="index.php" class="w-full text-center py-4 text-gray-400 font-bold hover:text-gray-600 transition">KEMBALI</a>
            </div>
        </form>
    </div>
</body>
</html>