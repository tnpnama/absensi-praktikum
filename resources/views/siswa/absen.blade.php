<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Absen Sekarang</h2>
        <p class="text-sm text-gray-500">Sesi absensi yang sedang aktif di kelasmu</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="bg-blue-100 text-blue-700 px-4 py-3 rounded-lg mb-4">{{ session('info') }}</div>
    @endif

    @if($sesiAktif->isEmpty())
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <div class="text-5xl mb-4">📭</div>
            <p class="text-gray-500 font-medium">Tidak ada sesi absensi aktif saat ini</p>
            <p class="text-gray-400 text-sm mt-1">Tunggu guru membuka sesi absensi</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($sesiAktif as $sesi)
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
                            📚
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $sesi->mataPelajaran->nama_mapel }}</h3>
                            <p class="text-sm text-gray-500">
                                Guru: {{ $sesi->guru->nama_lengkap }} ·
                                {{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}
                            </p>
                        </div>
                    </div>

                    <div>
                        @if(isset($statusAbsensi[$sesi->id_sesi]) && $statusAbsensi[$sesi->id_sesi]?->status_kehadiran == 'hadir')
                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm font-medium">
                                ✅ Sudah Absen
                            </span>
                        @else
                            <form method="POST" action="{{ route('siswa.absen.store', $sesi->id_sesi) }}">
                                @csrf
                                <button type="submit"
                                    class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                    Absen Sekarang
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</x-app-layout>