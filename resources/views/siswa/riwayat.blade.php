<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Absensi</h2>
        <p class="text-sm text-gray-500">Rekap kehadiran kamu</p>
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

    <!-- Tabel Riwayat -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Waktu Absen</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($riwayat as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-700">
                        {{ \Carbon\Carbon::parse($r->sesiAbsensi->tanggal)->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $r->sesiAbsensi->mataPelajaran->nama_mapel }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $r->sesiAbsensi->jam_mulai }} - {{ $r->sesiAbsensi->jam_selesai }}
                    </td>
                    <td class="px-6 py-4">
                        @if($r->status_kehadiran == 'hadir')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Hadir</span>
                        @elseif($r->status_kehadiran == 'sakit')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-medium">Sakit</span>
                        @elseif($r->status_kehadiran == 'izin')
                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full text-xs font-medium">Izin</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded-full text-xs font-medium">Alpha</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $r->waktu_absen ? \Carbon\Carbon::parse($r->waktu_absen)->format('H:i') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada riwayat absensi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>