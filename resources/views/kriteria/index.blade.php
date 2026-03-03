<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">⚙️ Manajemen Kriteria</h2>
                    <p class="text-gray-500 mt-1">Kelola aspek penilaian kebersihan yang akan muncul di form input.</p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-widest 
                        {{ auth()->user()->role == 'admin' ? 'bg-red-100 text-red-600' : 
                           (in_array(auth()->user()->role, ['petugas', 'guru']) ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600') }}">
                        PERAN: {{ auth()->user()->role }}
                    </span>
                </div>
            </div>

            @if(in_array(auth()->user()->role, ['admin', 'petugas', 'guru']))
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8 transition-all hover:shadow-md">
                <form action="{{ route('kriteria.store') }}" method="POST" class="flex flex-wrap gap-4 items-center">
                    @csrf
                    <div class="flex-1 min-w-[300px]">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-1">Nama Aspek Baru</label>
                        <input type="text" name="nama_kriteria" placeholder="Contoh: Kebersihan Jendela" 
                               class="w-full rounded-xl border-gray-200 focus:ring-emerald-500 focus:border-emerald-500 p-3 shadow-sm" required>
                    </div>
                    <button type="submit" class="mt-6 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-xl transition-all shadow-lg shadow-emerald-100 flex items-center gap-2">
                        <span class="text-xl">+</span> Tambah Aspek
                    </button>
                </form>
            </div>
            @else
            <div class="bg-amber-50 border border-amber-100 p-4 rounded-2xl mb-8 flex items-center gap-3 text-amber-700">
                <span class="text-xl">⚠️</span>
                <p class="text-sm font-medium">Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>. Anda hanya memiliki akses untuk melihat laporan tanpa izin mengubah data.</p>
            </div>
            @endif

            <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-sm font-bold text-gray-600">Nama Aspek Penilaian</th>
                            @if(in_array(auth()->user()->role, ['admin', 'petugas', 'guru']))
                            <th class="px-8 py-5 text-sm font-bold text-gray-600 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($semua_kriteria as $kri)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                                    <span class="text-gray-800 font-semibold text-lg group-hover:text-emerald-600 transition-colors">{{ $kri->nama_kriteria }}</span>
                                </div>
                            </td>
                            
                            @if(in_array(auth()->user()->role, ['admin', 'petugas', 'guru']))
                            <td class="px-8 py-5">
                                <div class="flex justify-end gap-3">
                                    <button onclick="editKriteria('{{ $kri->id }}', '{{ $kri->nama_kriteria }}')" 
                                            class="bg-amber-50 text-amber-600 px-4 py-2 rounded-xl hover:bg-amber-600 hover:text-white transition font-bold text-sm">
                                        ✏️ Edit
                                    </button>

                                    <form action="{{ route('kriteria.destroy', $kri->id) }}" method="POST" onsubmit="return confirm('Menghapus aspek ini akan menghilangkan semua riwayat nilainya. Yakin?')">
                                        @csrf @method('DELETE')
                                        <button class="bg-rose-50 text-rose-600 px-4 py-2 rounded-xl hover:bg-rose-600 hover:text-white transition font-bold text-sm">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function editKriteria(id, nama) {
            // Proteksi JS biar user iseng ga bisa panggil lewat console
            const role = "{{ auth()->user()->role }}";
            if (!['admin', 'petugas', 'guru'].includes(role)) {
                alert("Waduh! Kamu nggak punya akses buat ngedit data.");
                return;
            }

            const newNama = prompt("Edit Nama Aspek Penilaian:", nama);
            if (newNama && newNama !== nama) {
                let form = document.createElement('form');
                form.action = `/kriteria/${id}`;
                form.method = 'POST';
                form.innerHTML = `
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="nama_kriteria" value="${newNama}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>