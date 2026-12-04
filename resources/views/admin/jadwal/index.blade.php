<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Jadwal Pelajaran</h2>
            <p class="text-sm text-gray-500">Kelola jadwal pelajaran per kelas</p>
        </div>
        <a href="{{ route('admin.jadwal.create') }}"
            class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    @php
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    @endphp

    @foreach($hariList as $hari)
        @php $jadwalHari = $jadwal->where('hari', $hari); @endphp
        @if($jadwalHari->count() > 0)
        <div class="mb-6">
            <h3 class="text-md font-semibold text-purple-700 mb-3 flex items-center gap-2">
                <span class="w-2 h-2 bg-purple-700 rounded-full"></span>
                {{ $hari }}
            </h3>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mata Pelajaran</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Guru</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($jadwalHari as $j)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-600">{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $j->kelas->nama_kelas }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $j->mataPelajaran->nama_mapel }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $j->guru->nama_lengkap }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.jadwal.edit', $j->id_jadwal) }}"
                                        class="bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1 rounded-lg text-xs font-medium transition">Edit</a>
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id_jadwal) }}"
                                        onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-lg text-xs font-medium transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    @endforeach

    @if($jadwal->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="text-5xl mb-4">📅</div>
        <p class="text-gray-500 font-medium">Belum ada jadwal pelajaran</p>
        <a href="{{ route('admin.jadwal.create') }}"
            class="inline-block mt-4 bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
            + Tambah Jadwal
        </a>
    </div>
    @endif
</x-app-layout>