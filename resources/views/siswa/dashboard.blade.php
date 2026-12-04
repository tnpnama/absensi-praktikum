<x-app-layout>
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    <!-- Info Siswa -->
    <div class="bg-purple-700 text-white rounded-xl p-6 mb-6">
        <p class="text-purple-200 text-sm">Selamat datang,</p>
        <h3 class="text-xl font-bold">{{ $siswa?->nama_lengkap ?? auth()->user()->name }}</h3>
        <p class="text-purple-200 text-sm mt-1">
            {{ $siswa?->nisn ?? '-' }} · Kelas {{ $siswa?->kelas?->nama_kelas ?? '-' }}
        </p>
    </div>

    <!-- Statistik Kehadiran -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-700 mb-4">Kehadiran Bulan Ini</h3>
        <div class="grid grid-cols-4 gap-3 text-center">
            <div>
                <p class="text-2xl font-bold text-green-500">{{ $totalHadir }}</p>
                <p class="text-xs text-gray-500">Hadir</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-yellow-500">0</p>
                <p class="text-xs text-gray-500">Sakit</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-blue-500">0</p>
                <p class="text-xs text-gray-500">Izin</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-red-500">0</p>
                <p class="text-xs text-gray-500">Alpha</p>
            </div>
        </div>
    </div>

    <!-- Menu Cepat -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Menu Cepat</h3>
        <div class="grid grid-cols-2 gap-3">
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">✅</span>
                <span class="text-sm font-medium text-gray-700">Absen Sekarang</span>
            </a>
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">📋</span>
                <span class="text-sm font-medium text-gray-700">Riwayat Absensi</span>
            </a>
        </div>
    </div>
</x-app-layout>