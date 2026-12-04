<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Laporan Absensi</h2>
        <p class="text-sm text-gray-500">Rekap kehadiran seluruh siswa</p>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <form method="GET" action="{{ route('admin.laporan.index') }}">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Kelas</label>
                    <select name="id_kelas" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id_kelas }}" {{ request('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Mata Pelajaran</label>
                    <select name="id_mapel" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Semua Mapel</option>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id_mapel }}" {{ request('id_mapel') == $m->id_mapel ? 'selected' : '' }}>
                                {{ $m->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            <div class="flex gap-2 mt-4">
                <button type="submit"
                    class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    Filter
                </button>
                <a href="{{ route('admin.laporan.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-green-500">{{ $totalHadir }}</p>
            <p class="text-sm text-gray-500 mt-1">Hadir</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-yellow-500">{{ $totalSakit }}</p>
            <p class="text-sm text-gray-500 mt-1">Sakit</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-blue-500">{{ $totalIzin }}</p>
            <p class="text-sm text-gray-500 mt-1">Izin</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <p class="text-3xl font-bold text-red-500">{{ $totalAlpha }}</p>
            <p class="text-sm text-gray-500 mt-1">Alpha</p>
        </div>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Siswa</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Guru</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($absensi as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($a->sesiAbsensi->tanggal)->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $a->siswa->nama_lengkap }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $a->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $a->sesiAbsensi->mataPelajaran->nama_mapel }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $a->sesiAbsensi->guru->nama_lengkap }}</td>
                    <td class="px-6 py-4">
                        @if($a->status_kehadiran == 'hadir')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Hadir</span>
                        @elseif($a->status_kehadiran == 'sakit')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-medium">Sakit</span>
                        @elseif($a->status_kehadiran == 'izin')
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">Izin</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">Alpha</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data absensi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>