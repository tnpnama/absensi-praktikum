<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Sesi Absensi</h2>
            <p class="text-sm text-gray-500">
                {{ $sesi->mataPelajaran->nama_mapel }} · {{ $sesi->kelas->nama_kelas }} ·
                {{ \Carbon\Carbon::parse($sesi->tanggal)->format('d/m/Y') }}
            </p>
        </div>
        <div class="flex gap-2">
            @if($sesi->status_sesi == 'aktif')
                <form method="POST" action="{{ route('guru.sesi.tutup', $sesi->id_sesi) }}"
                    onsubmit="return confirm('Tutup sesi ini? Absensi tidak bisa diubah lagi.')">
                    @csrf
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                        Tutup Sesi
                    </button>
                </form>
            @endif
            <a href="{{ route('guru.sesi.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <!-- Info Sesi -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div>
            <p class="text-xs text-gray-500">Status</p>
            @if($sesi->status_sesi == 'aktif')
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Aktif</span>
            @else
                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">Selesai</span>
            @endif
        </div>
        <div>
            <p class="text-xs text-gray-500">Jam</p>
            <p class="font-medium text-gray-800">{{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500">Total Siswa</p>
            <p class="font-medium text-gray-800">{{ $absensi->count() }} orang</p>
        </div>
        <div>
            <p class="text-xs text-gray-500">Hadir</p>
            <p class="font-medium text-green-600">{{ $absensi->where('status_kehadiran', 'hadir')->count() }} orang</p>
        </div>
    </div>

    <!-- Tabel Absensi -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Siswa</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    @if($sesi->status_sesi == 'aktif')
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ubah Status</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($absensi as $index => $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $a->siswa->nama_lengkap }}</td>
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
                    @if($sesi->status_sesi == 'aktif')
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('guru.sesi.update-status', $a->id_absensi) }}"
                            class="flex gap-2">
                            @csrf
                            <select name="status_kehadiran"
                                class="px-2 py-1 border border-gray-300 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="hadir" {{ $a->status_kehadiran == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="sakit" {{ $a->status_kehadiran == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="izin" {{ $a->status_kehadiran == 'izin' ? 'selected' : '' }}>Izin</option>
                                <option value="alpha" {{ $a->status_kehadiran == 'alpha' ? 'selected' : '' }}>Alpha</option>
                            </select>
                            <button type="submit"
                                class="bg-purple-700 hover:bg-purple-800 text-white px-3 py-1 rounded-lg text-xs font-medium transition">
                                Simpan
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>