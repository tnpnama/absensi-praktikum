<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Sesi Absensi</h2>
            <p class="text-sm text-gray-500">Kelola sesi absensi kelas</p>
        </div>
        <a href="{{ route('guru.sesi.create') }}"
            class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Buka Sesi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kelas</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($sesi as $s)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($s->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $s->kelas->nama_kelas }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $s->mataPelajaran->nama_mapel }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</td>
                    <td class="px-6 py-4">
                        @if($s->status_sesi == 'aktif')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Aktif</span>
                        @else
                            <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">Selesai</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('guru.sesi.show', $s->id_sesi) }}"
                            class="bg-purple-100 text-purple-700 hover:bg-purple-200 px-3 py-1 rounded-lg text-xs font-medium transition">
                            Lihat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada sesi absensi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>