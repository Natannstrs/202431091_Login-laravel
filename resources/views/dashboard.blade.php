<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Autentikasi Terintegrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

    <div class="min-h-screen flex">
        <div class="w-64 bg-indigo-900 text-white flex-col hidden md:flex">
            <div class="p-6 text-2xl font-bold border-b border-indigo-800">
                <i class="fas fa-shield-alt mr-2"></i> AuthApp
            </div>
            <nav class="flex-grow p-4 space-y-2">
                <a href="#" class="block py-2.5 px-4 rounded bg-indigo-700 transition duration-200">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>
                <a href="#" class="block py-2.5 px-4 rounded hover:bg-indigo-800 transition duration-200">
                    <i class="fas fa-users mr-2"></i> Manajemen User
                </a>
                <a href="#" class="block py-2.5 px-4 rounded hover:bg-indigo-800 transition duration-200">
                    <i class="fas fa-cog mr-2"></i> Pengaturan
                </a>
            </nav>
            <div class="p-4 border-t border-indigo-800">
                <p class="text-xs text-indigo-300">Tugas Pemrograman Web &copy; 2025</p>
            </div>
        </div>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800">Ringkasan Sistem</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Selamat datang, <strong>{{ Auth::user()->username }}</strong></span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition">
                            <i class="fas fa-sign-out-alt mr-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-8">
                <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-xl p-8 text-white shadow-lg mb-8">
                    <h2 class="text-3xl font-bold mb-2">Halo, {{ Auth::user()->username }}!</h2>
                    <p class="opacity-90">Anda berhasil masuk ke dashboard menggunakan framework <strong>Laravel</strong>.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm text-gray-500 font-medium uppercase">Role Pengguna</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1">
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">
                                {{ strtoupper(Auth::user()->role) }}
                            </span>
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm text-gray-500 font-medium uppercase">Keamanan Sesi</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1 text-green-600">Aktif</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <p class="text-sm text-gray-500 font-medium uppercase">Database Terhubung</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1">MySQL</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informasi Teknis Implementasi</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-indigo-500 mt-1 mr-3"></i>
                            <span><strong>Autentikasi:</strong> Menggunakan Laravel Auth Guard dengan regenerasi sesi otomatis.</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-indigo-500 mt-1 mr-3"></i>
                            <span><strong>Keamanan:</strong> Dilengkapi proteksi CSRF (Cross-Site Request Forgery).</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-indigo-500 mt-1 mr-3"></i>
                            <span><strong>Database:</strong> Menggunakan Eloquent ORM untuk interaksi tabel <code>users</code>.</span>
                        </li>
                    </ul>
                </div>
            </main>
        </div>
    </div>

</body>
</html>