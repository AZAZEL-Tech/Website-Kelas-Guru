<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Guru | SMK Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#6366f1] min-h-screen flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Tambah Guru</h1>
            <p class="text-gray-400 text-sm font-medium mt-1 uppercase tracking-widest">Input Tenaga Pengajar Baru</p>
        </div>

        <form action="proses/simpan.php" method="post" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">NIP (Nomor Induk)</label>
                    <input type="text" name="nip" required placeholder="NIP Guru..." 
                           class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required 
                           class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nama Lengkap & Gelar</label>
                <input type="text" name="nama_guru" required placeholder="Nama Lengkap..." 
                       class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Jenis Kelamin</label>
                <div class="relative">
                    <select name="jk" required 
                            class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 appearance-none outline-none transition">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                    <div class="absolute inset-y-0 right-5 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Alamat Lengkap</label>
                <textarea name="alamat" rows="3" required placeholder="Alamat Domisili saat ini..." 
                          class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 outline-none transition"></textarea>
            </div>

            <div class="flex flex-col gap-3 pt-4">
                <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-extrabold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all transform active:scale-95 tracking-wider">
                    SIMPAN DATA GURU
                </button>
                <a href="index.php" class="text-center font-bold text-gray-400 hover:text-gray-600 transition text-sm">
                    KEMBALI KE DAFTAR
                </a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const pesan = urlParams.get('pesan');

    if (pesan === 'ada') {
        Swal.fire({
            icon: 'warning',
            title: 'NIP Terdaftar!',
            text: 'Maaf, guru dengan NIP tersebut sudah ada.',
            confirmButtonColor: '#6366f1'
        });
    } else if (pesan === 'format_salah') {
        Swal.fire({
            icon: 'error',
            title: 'Input Salah!',
            text: 'Pastikan format tanggal dan data lainnya benar.',
            confirmButtonColor: '#ef4444'
        });
    } else if (pesan === 'error') {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Terjadi kesalahan sistem saat menyimpan data.',
            confirmButtonColor: '#ef4444'
        });
    }
</script>
</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
