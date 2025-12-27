<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Autentikasi Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 h-screen flex items-center justify-center">

    <div class="w-full max-w-md">
        <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-slate-200">
            
            <div class="bg-indigo-700 p-8 text-center text-white">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-4">
                    <i class="fas fa-lock text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold">Selamat Datang</h2>
                <p class="text-indigo-100 text-sm mt-1">Silakan masuk menggunakan akun Anda</p>
            </div>

            <div class="p-8">
                @error('loginError')
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-500"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ $message }}</p>
                        </div>
                    </div>
                </div>
                @enderror

                <form method="POST" action="/login" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="username" required
                                class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <i class="fas fa-key"></i>
                            </span>
                            <input type="password" name="password" required
                                class="w-full pl-10 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-indigo-200 transition duration-300 transform active:scale-95">
                        LOG IN <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-xs text-slate-400 uppercase tracking-widest font-semibold">
                        Framework Version: Laravel 10/11
                    </p>
                </div>
            </div>
        </div>

        <p class="text-center mt-6 text-slate-500 text-sm">
            &copy; 2025 Tugas Pemrograman Web. Dibuat dengan <i class="fas fa-heart text-red-400"></i>
        </p>
    </div>

</body>
</html>