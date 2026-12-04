<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Verifikasi Absensi</h2>
        <p class="text-sm text-gray-500">Verifikasi kehadiran siswa per sesi</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <!-- Sesi Aktif -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-3">Sesi Aktif</h3>
        @forelse($sesiAktif as $s)
        <div class="bg-white rounded-xl shadow-sm p-5 mb-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-xl">📋</div>
                <div>
                    <p class="font-semibold text-gray-800">{{ $s->kelas->nama_kelas }} — {{ $s->mataPelajaran->nama_mapel }}</p>
                    <p class="text-sm text-gray-500">{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-medium">Aktif</span>
                <a href="{{ route('guru.verifikasi.show', $s->id_sesi) }}"
                    class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    Verifikasi
                </a>
                <form method="POST" action="{{ route('guru.verifikasi.selesai', $s->id_sesi) }}"
                    onsubmit="return confirm('Tutup sesi ini?')">
                    @csrf
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Tutup
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-400">
            <div class="text-4xl mb-2">📭</div>
            <p>Tidak ada sesi aktif saat ini</p>
        </div>
        @endforelse
    </div>

    <!-- Sesi Selesai -->
    <div>
        <h3 class="text-lg font-semibold text-gray-700 mb-3">Sesi Selesai (10 Terakhir)</h3>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sesiSelesai as $s)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($s->tanggal)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $s->kelas->nama_kelas }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $s->mataPelajaran->nama_mapel }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('guru.verifikasi.show', $s->id_sesi) }}"
                                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada sesi selesai</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>