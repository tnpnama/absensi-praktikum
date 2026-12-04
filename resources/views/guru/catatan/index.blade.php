<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Catatan Siswa</h2>
            <p class="text-sm text-gray-500">Catatan khusus untuk siswa</p>
        </div>
        <a href="{{ route('guru.catatan.create') }}"
            class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Catatan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @forelse($catatan as $c)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-purple-700 flex items-center justify-center text-white font-bold text-sm shrink-0">
                        {{ strtoupper(substr($c->siswa->nama_lengkap, 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $c->siswa->nama_lengkap }}</p>
                        <p class="text-xs text-gray-400 mb-2">
                            {{ $c->siswa->kelas->nama_kelas ?? '-' }} ·
                            {{ \Carbon\Carbon::parse($c->tanggal_catatan)->format('d/m/Y H:i') }}
                        </p>
                        <p class="text-gray-600 text-sm">{{ $c->isi_catatan }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('guru.catatan.destroy', $c->id_catatan) }}"
                    onsubmit="return confirm('Hapus catatan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="text-red-400 hover:text-red-600 text-xs transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <div class="text-5xl mb-4">📝</div>
            <p class="text-gray-500 font-medium">Belum ada catatan siswa</p>
            <p class="text-gray-400 text-sm mt-1">Tambah catatan untuk siswa yang membutuhkan perhatian</p>
        </div>
        @endforelse
    </div>
</x-app-layout>