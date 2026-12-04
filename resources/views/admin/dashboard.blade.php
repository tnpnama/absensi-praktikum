<x-app-layout>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
            <p class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }} · Semester Genap 2025/2026</p>
        </div>
        <a href="#" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Data
        </a>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="text-3xl">👨‍🏫</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalGuru }}</p>
                <p class="text-sm text-gray-500">Total Guru</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="text-3xl">✅</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSiswa }}</p>
                <p class="text-sm text-gray-500">Total Siswa</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="text-3xl">🏫</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalKelas }}</p>
                <p class="text-sm text-gray-500">Total Kelas</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div class="text-3xl">📚</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalMapel }}</p>
                <p class="text-sm text-gray-500">Mata Pelajaran</p>
            </div>
        </div>
    </div>

    <!-- Menu Cepat -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Menu Cepat</h3>
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">👨‍🏫</span>
                <span class="text-sm font-medium text-gray-700">Kelola Guru</span>
            </a>
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">👨‍🎓</span>
                <span class="text-sm font-medium text-gray-700">Kelola Siswa</span>
            </a>
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">🏫</span>
                <span class="text-sm font-medium text-gray-700">Kelola Kelas</span>
            </a>
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">📚</span>
                <span class="text-sm font-medium text-gray-700">Mata Pelajaran</span>
            </a>
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">📅</span>
                <span class="text-sm font-medium text-gray-700">Jadwal Pelajaran</span>
            </a>
            <a href="#" class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:border-purple-400 hover:bg-purple-50 transition">
                <span class="text-2xl">📊</span>
                <span class="text-sm font-medium text-gray-700">Laporan Absensi</span>
            </a>
        </div>
    </div>
</x-app-layout>