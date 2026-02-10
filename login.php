<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SMK Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-[#6366f1] min-h-screen flex items-center justify-center p-6 font-['Inter']">

    <div class="bg-white w-full max-w-md rounded-[2.5rem] shadow-2xl p-10 relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-50 rounded-full"></div>
        
        <div class="relative z-10">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Selamat Datang</h1>
                <p class="text-gray-400 text-sm font-medium mt-2">Silakan masuk ke sistem informasi</p>
            </div>

            <form action="proses_login.php" method="post" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Username</label>
                    <input type="text" name="username" required placeholder="Masukkan username..." 
                           class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-none focus:ring-2 focus:ring-indigo-500 shadow-inner font-semibold text-gray-700 outline-none transition">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-extrabold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all transform active:scale-95 tracking-wider">
                        MASUK SEKARANG
                    </button>
                </div>
            </form>

            <p class="text-center mt-8 text-xs text-gray-400 font-medium italic">
                SMK Indonesia Dashboard &copy; 2026
            </p>
        </div>
    </div>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: 'Username atau Password salah!',
            confirmButtonColor: '#6366f1'
        });
    </script>
    <?php endif; ?>

</body>
</html>