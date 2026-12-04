<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Mata Pelajaran</h2>
            <p class="text-sm text-gray-500">Kelola data mata pelajaran</p>
        </div>
        <a href="{{ route('admin.mapel.create') }}"
            class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Mapel
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Mata Pelajaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($mapel as $index => $m)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-6 py-4"><span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs font-medium">{{ $m->kode_mapel }}</span></td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $m->nama_mapel }}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.mapel.edit', $m->id_mapel) }}"
                                class="bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-1 rounded-lg text-xs font-medium transition">Edit</a>
                            <form method="POST" action="{{ route('admin.mapel.destroy', $m->id_mapel) }}"
                                onsubmit="return confirm('Yakin hapus mata pelajaran ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1 rounded-lg text-xs font-medium transition">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada data mata pelajaran</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>