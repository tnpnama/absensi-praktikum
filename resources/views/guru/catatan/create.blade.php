<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Catatan Siswa</h2>
        <p class="text-sm text-gray-500">Buat catatan khusus untuk siswa</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 max-w-2xl">
        @if($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('guru.catatan.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                <select id="pilih_kelas"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Pilih Kelas dulu</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Siswa</label>
                <select name="id_siswa" id="pilih_siswa"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <option value="">Pilih kelas dulu</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Isi Catatan</label>
                <textarea name="isi_catatan" rows="5"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                    placeholder="Tuliskan catatan untuk siswa ini...">{{ old('isi_catatan') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-purple-700 hover:bg-purple-800 text-white px-6 py-2 rounded-lg text-sm font-medium transition">
                    Simpan Catatan
                </button>
                <a href="{{ route('guru.catatan.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm font-medium transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        // Data siswa per kelas
        const dataSiswa = {
            @foreach($kelas as $k)
            "{{ $k->id_kelas }}": [
                @foreach($k->siswa as $s)
                { id: "{{ $s->id_siswa }}", nama: "{{ $s->nama_lengkap }}" },
                @endforeach
            ],
            @endforeach
        };

        document.getElementById('pilih_kelas').addEventListener('change', function() {
            const idKelas = this.value;
            const selectSiswa = document.getElementById('pilih_siswa');
            selectSiswa.innerHTML = '<option value="">Pilih Siswa</option>';

            if (idKelas && dataSiswa[idKelas]) {
                dataSiswa[idKelas].forEach(function(siswa) {
                    const option = document.createElement('option');
                    option.value = siswa.id;
                    option.textContent = siswa.nama;
                    selectSiswa.appendChild(option);
                });
            }
        });
    </script>
</x-app-layout>