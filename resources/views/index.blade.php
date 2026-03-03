<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-emerald-500">
                <h2 class="text-2xl font-extrabold text-gray-800 mb-6">⚙️ Manajemen Kriteria Penilaian</h2>

                <form action="{{ route('kriteria.store') }}" method="POST" class="flex gap-4 mb-8">
                    @csrf
                    <div class="flex-1">
                        <input type="text" name="nama_kriteria" placeholder="Ketik kriteria baru (Contoh: Kebersihan Wastafel)" 
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 p-3" required>
                    </div>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 rounded-xl transition shadow-lg">
                        + Tambah
                    </button>
                </form>

                <div class="overflow-hidden rounded-xl border border-gray-200">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-sm font-bold text-gray-700">Nama Kriteria</th>
                                <th class="px-6 py-3 text-sm font-bold text-gray-700 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($semua_kriteria as $kri)
                            <tr>
                                <td class="px-6 py-4 text-gray-800">{{ $kri->nama_kriteria }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('kriteria.destroy', $kri->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="text-red-500 hover:text-red-700 text-sm font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>