<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Verifikasi Absensi</h2>
            <p class="text-sm text-gray-500">
                {{ $sesi->kelas->nama_kelas }} · {{ $sesi->mataPelajaran->nama_mapel }} ·
                {{ \Carbon\Carbon::parse($sesi->tanggal)->format('d/m/Y') }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                {{ $totalHadir }} Hadir
            </span>
            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                {{ $totalBelum }} Belum
            </span>
            <a href="{{ route('guru.verifikasi.index') }}"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <!-- Info Sesi -->
    <div class="bg-purple-700 text-white rounded-xl p-5 mb-6">
        <p class="text-sm text-purple-200">📢 Panggil nama siswa satu per satu. Setujui jika siswa ada di kelas, tolak jika tidak ada.</p>
    </div>

    <!-- Grid Siswa -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($absensi as $index => $a)
        <div class="bg-white rounded-xl shadow-sm p-5
            @if($a->status_kehadiran == 'hadir') border-2 border-green-400
            @elseif($a->status_kehadiran == 'sakit') border-2 border-yellow-400
            @elseif($a->status_kehadiran == 'izin') border-2 border-blue-400
            @elseif($a->status_kehadiran == 'alpha' && $a->status_verifikasi == 'verified') border-2 border-red-400
            @else border-2 border-gray-200
            @endif">

            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold
                        @if($a->status_kehadiran == 'hadir') bg-green-500
                        @elseif($a->status_kehadiran == 'sakit') bg-yellow-500
                        @elseif($a->status_kehadiran == 'izin') bg-blue-500
                        @elseif($a->status_kehadiran == 'alpha' && $a->status_verifikasi == 'verified') bg-red-500
                        @else bg-gray-400
                        @endif">
                        {{ $index + 1 }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">{{ $a->siswa->nama_lengkap }}</p>
                        <p class="text-xs text-gray-400">{{ $a->siswa->nisn }}</p>
                    </div>
                </div>
                <div class="text-sm font-medium
                    @if($a->status_kehadiran == 'hadir') text-green-600
                    @elseif($a->status_kehadiran == 'sakit') text-yellow-600
                    @elseif($a->status_kehadiran == 'izin') text-blue-600
                    @elseif($a->status_kehadiran == 'alpha' && $a->status_verifikasi == 'verified') text-red-600
                    @else text-gray-400
                    @endif">
                    @if($a->status_kehadiran == 'hadir') ✓ Hadir
                    @elseif($a->status_kehadiran == 'sakit') ! Sakit
                    @elseif($a->status_kehadiran == 'izin') ! Izin
                    @elseif($a->status_kehadiran == 'alpha' && $a->status_verifikasi == 'verified') ✗ Alpha
                    @else Belum !
                    @endif
                </div>
            </div>

            @if($sesi->status_sesi == 'aktif')
            <form method="POST" action="{{ route('guru.verifikasi.update', $a->id_absensi) }}"
                class="flex gap-2">
                @csrf
                <button type="submit" name="status_kehadiran" value="hadir"
                    class="flex-1 py-2 rounded-lg text-xs font-bold transition
                    {{ $a->status_kehadiran == 'hadir' ? 'bg-green-500 text-white' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    H
                </button>
                <button type="submit" name="status_kehadiran" value="izin"
                    class="flex-1 py-2 rounded-lg text-xs font-bold transition
                    {{ $a->status_kehadiran == 'izin' ? 'bg-blue-500 text-white' : 'bg-blue-100 text-blue-700 hover:bg-blue-200' }}">
                    I
                </button>
                <button type="submit" name="status_kehadiran" value="sakit"
                    class="flex-1 py-2 rounded-lg text-xs font-bold transition
                    {{ $a->status_kehadiran == 'sakit' ? 'bg-yellow-500 text-white' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }}">
                    S
                </button>
                <button type="submit" name="status_kehadiran" value="alpha"
                    class="flex-1 py-2 rounded-lg text-xs font-bold transition
                    {{ $a->status_kehadiran == 'alpha' ? 'bg-red-500 text-white' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                    A
                </button>
            </form>
            @endif
        </div>
        @endforeach
    </div>

    @if($sesi->status_sesi == 'aktif')
    <div class="mt-6 flex justify-end">
        <form method="POST" action="{{ route('guru.verifikasi.selesai', $sesi->id_sesi) }}"
            onsubmit="return confirm('Selesai dan tutup sesi ini?')">
            @csrf
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                ✅ Selesai & Tutup Sesi
            </button>
        </form>
    </div>
    @endif
</x-app-layout>