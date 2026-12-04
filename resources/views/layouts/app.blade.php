<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyAbsen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-60 min-h-screen bg-gray-900 flex flex-col fixed left-0 top-0 z-10">
        <!-- Logo -->
        <div class="px-6 py-5">
            <h1 class="text-xl font-bold text-white">MyAbsen</h1>
            <p class="text-xs text-gray-500">SMA Fiktif Nusantara</p>
        </div>

        <!-- User Info -->
        <div class="px-4 py-3 mx-3 mb-2 bg-gray-800 rounded-xl">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-purple-600 flex items-center justify-center text-white font-bold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto">
            @if(auth()->user()->role === 'admin')
                <p class="text-xs font-semibold text-gray-500 uppercase px-3 mb-2 mt-2">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">🏠</span> Dashboard
                </a>
                <a href="{{ route('admin.guru.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.guru*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">👨‍🏫</span> Data Guru
                </a>
                <a href="{{ route('admin.siswa.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.siswa*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">👨‍🎓</span> Data Siswa
                </a>
                <a href="{{ route('admin.kelas.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.kelas*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">🏫</span> Data Kelas
                </a>
                <a href="{{ route('admin.mapel.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.mapel*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📚</span> Mata Pelajaran
                </a>
                <a href="{{ route('admin.jadwal.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.jadwal*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📅</span> Jadwal Pelajaran
                </a>
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('admin.laporan*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📊</span> Laporan Absensi
                </a>

            @elseif(auth()->user()->role === 'guru')
                <p class="text-xs font-semibold text-gray-500 uppercase px-3 mb-2 mt-2">Menu Utama</p>
                <a href="{{ route('guru.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('guru.dashboard') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">🏠</span> Dashboard
                </a>
                <a href="{{ route('guru.sesi.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('guru.sesi*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📋</span> Sesi Absensi
                </a>
                <a href="{{ route('guru.verifikasi.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('guru.verifikasi*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">✅</span> Verifikasi
                </a>
                <a href="{{ route('guru.laporan.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('guru.laporan*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📊</span> Laporan Rekap
                </a>
                <a href="{{ route('guru.catatan.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('guru.catatan*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📝</span> Catatan Siswa
                </a>

            @else
                <p class="text-xs font-semibold text-gray-500 uppercase px-3 mb-2 mt-2">Menu Utama</p>
                <a href="{{ route('siswa.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('siswa.dashboard') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">🏠</span> Dashboard
                </a>
                <a href="{{ route('siswa.absen.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('siswa.absen*') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">✅</span> Absensi
                </a>
                <a href="{{ route('siswa.riwayat') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs('siswa.riwayat') ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                    <span class="text-base">📋</span> Riwayat
                </a>
            @endif
        </nav>

        <!-- Logout -->
        <div class="px-3 py-4 border-t border-gray-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-red-400 transition">
                    <span class="text-base">🚪</span> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-60 flex-1 p-6 min-h-screen">
        {{ $slot }}
    </main>

</body>
</html>