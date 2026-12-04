<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyAbsen - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex">

    <!-- Kiri: Branding -->
    <div class="hidden lg:flex w-1/2 bg-purple-700 flex-col items-center justify-center p-12 relative overflow-hidden">
        <!-- Lingkaran dekorasi -->
        <div class="absolute top-[-50px] right-[-50px] w-64 h-64 bg-purple-600 rounded-full opacity-50"></div>
        <div class="absolute bottom-[-80px] left-[-40px] w-80 h-80 bg-purple-800 rounded-full opacity-40"></div>

        <div class="relative z-10 text-center text-white">
            <h1 class="text-5xl font-bold mb-3">MyAbsen</h1>
            <p class="text-purple-200 text-lg mb-12">Sistem Informasi Absensi Siswa<br>Digital yang Simpel dan Terdata</p>

            <div class="space-y-4 text-left">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center text-xl">📋</div>
                    <span class="text-purple-100">Absensi digital per mata pelajaran</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center text-xl">✅</div>
                    <span class="text-purple-100">Verifikasi langsung oleh guru</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center text-xl">📊</div>
                    <span class="text-purple-100">Rekap otomatis untuk raport</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center text-xl">👥</div>
                    <span class="text-purple-100">Akses untuk Guru, Admin & Siswa</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanan: Form Login -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md">
            <!-- Logo mobile -->
            <div class="lg:hidden text-center mb-8">
                <h1 class="text-3xl font-bold text-purple-700">MyAbsen</h1>
            </div>

            <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang 👋</h2>
            <p class="text-gray-500 mb-8">Masuk ke akun Anda untuk melanjutkan</p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 text-sm text-green-600">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        placeholder="contoh@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        placeholder="••••••••">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Login -->
                <button type="submit"
                    class="w-full bg-purple-700 hover:bg-purple-800 text-white font-semibold py-3 rounded-xl transition duration-200">
                    Masuk ke Sistem →
                </button>
            </form>

            <p class="text-center text-gray-400 text-sm mt-8">SMA Fiktif Nusantara · Tahun Ajaran 2025/2026</p>
        </div>
    </div>

</body>
</html>