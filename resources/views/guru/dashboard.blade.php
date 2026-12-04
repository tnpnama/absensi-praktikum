<x-app-layout>
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
            <p class="text-sm text-gray-500">{{ now()->format('l, d F Y') }} · Semester Genap 2025/2026</p>
        </div>
        <a href="{{ route('guru.sesi.create') }}"
            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
            + Buka Sesi Absensi
        </a>
    </div>

    <!-- Banner Info Guru -->
    <div class="bg-gradient-to-r from-purple-700 to-purple-500 text-white rounded-2xl p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-200 text-sm mb-1">Selamat datang,</p>
                <h3 class="text-2xl font-bold">{{ $guru?->nama_lengkap ?? auth()->user()->name }} 👋</h3>
                <p class="text-purple-200 text-sm mt-1">NIP: {{ $guru?->nip ?? '-' }} · Semester Genap 2025/2026</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-white bg-opacity-20 flex items-center justify-center text-3xl">
                👨‍🏫
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">👥</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $totalSiswa }}</p>
                <p class="text-sm text-gray-500">Total Siswa</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl">✅</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $hadirHariIni }}</p>
                <p class="text-sm text-gray-500">Hadir Hari Ini</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">📋</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $sesiAktif->count() }}</p>
                <p class="text-sm text-gray-500">Sesi Aktif</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-2xl">⚠️</div>
            <div>
                <p class="text-2xl font-bold text-gray-800">{{ $tidakHadir }}</p>
                <p class="text-sm text-gray-500">Tidak Hadir</p>
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Kehadiran per Kelas -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Tingkat Kehadiran per Kelas</h3>
            @if(count($kehadiranPerKelas) > 0)
                <div class="space-y-3">
                    @foreach($kehadiranPerKelas as $k)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600 font-medium">{{ $k['nama_kelas'] }}</span>
                            <span class="font-bold
                                @if($k['persen'] >= 80) text-green-600
                                @elseif($k['persen'] >= 60) text-yellow-600
                                @else text-red-600
                                @endif">
                                {{ $k['persen'] }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                            <div class="h-2.5 rounded-full
                                @if($k['persen'] >= 80) bg-blue-500
                                @elseif($k['persen'] >= 60) bg-yellow-500
                                @else bg-red-500
                                @endif"
                                style="width: {{ $k['persen'] }}%">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <p>Belum ada data kehadiran hari ini</p>
                </div>
            @endif
        </div>

        <!-- Rekap Mingguan -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Rekap Minggu Ini</h3>
            <div class="flex items-end justify-around h-32 gap-2">
                @foreach($rekapMinggu as $r)
                @php
                    $total = $r['hadir'] + $r['izin_sakit'] + $r['alpha'];
                    $maxHeight = 100;
                    $hadirH = $total > 0 ? round(($r['hadir'] / max($total, 1)) * $maxHeight) : 0;
                    $izinH = $total > 0 ? round(($r['izin_sakit'] / max($total, 1)) * $maxHeight) : 0;
                    $alphaH = $total > 0 ? round(($r['alpha'] / max($total, 1)) * $maxHeight) : 0;
                @endphp
                <div class="flex flex-col items-center gap-1 flex-1">
                    <div class="w-full flex flex-col justify-end gap-0.5" style="height: {{ $maxHeight }}px">
                        @if($r['hadir'] > 0)
                        <div class="w-full bg-blue-500 rounded-t" style="height: {{ $hadirH }}px"></div>
                        @endif
                        @if($r['izin_sakit'] > 0)
                        <div class="w-full bg-yellow-400" style="height: {{ $izinH }}px"></div>
                        @endif
                        @if($r['alpha'] > 0)
                        <div class="w-full bg-red-400 rounded-b" style="height: {{ $alphaH }}px"></div>
                        @endif
                        @if($total == 0)
                        <div class="w-full bg-gray-100 rounded" style="height: 10px"></div>
                        @endif
                    </div>
                    <span class="text-xs text-gray-500">{{ $r['hari'] }}</span>
                </div>
                @endforeach
            </div>
            <div class="flex gap-4 mt-3 justify-center">
                <div class="flex items-center gap-1 text-xs text-gray-500">
                    <div class="w-3 h-3 bg-blue-500 rounded"></div> Hadir
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-500">
                    <div class="w-3 h-3 bg-yellow-400 rounded"></div> Izin/Sakit
                </div>
                <div class="flex items-center gap-1 text-xs text-gray-500">
                    <div class="w-3 h-3 bg-red-400 rounded"></div> Alpha
                </div>
            </div>
        </div>
    </div>

    <!-- Sesi Absensi Hari Ini -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-700">Sesi Absensi Hari Ini</h3>
            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-medium">
                {{ $sesiHariIni->count() }} Sesi
            </span>
        </div>

        @if($sesiHariIni->isEmpty())
            <div class="text-center py-8 text-gray-400">
                <div class="text-4xl mb-2">📭</div>
                <p>Belum ada sesi absensi hari ini</p>
                <a href="{{ route('guru.sesi.create') }}"
                    class="inline-block mt-3 bg-purple-600 text-white px-4 py-2 rounded-xl text-sm font-medium">
                    + Buka Sesi Sekarang
                </a>
            </div>
        @else
            <div class="overflow-hidden rounded-xl border border-gray-100">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kelas</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mata Pelajaran</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jam</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sesiHariIni as $s)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 font-medium text-gray-800">{{ $s->kelas->nama_kelas }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $s->mataPelajaran->nama_mapel }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $s->jam_mulai }}</td>
                            <td class="px-5 py-4">
                                @if($s->status_sesi == 'aktif')
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">● Aktif</span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-full text-xs font-medium">● Selesai</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('guru.verifikasi.show', $s->id_sesi) }}"
                                    class="bg-purple-100 text-purple-700 hover:bg-purple-200 px-3 py-1 rounded-lg text-xs font-medium transition">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>