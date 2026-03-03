<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">🏫 Manajemen Kelas</h2>
                    <p class="text-gray-500 mt-1">Daftar kelas yang dipantau kebersihannya.</p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-widest 
                        {{ auth()->user()->role == 'admin' ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600' }}">
                        PERAN: {{ auth()->user()->role }}
                    </span>
                </div>
            </div>

            @if(in_array(auth()->user()->role, ['admin', 'petugas', 'guru']))
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <span class="text-2xl">🏫</span> Tambah Kelas Baru
                </h3>
                <form action="{{ route('kelas.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kelas</label>
                            <input type="text" name="nama_kelas" placeholder="Contoh: XII RPL 3" 
                                   class="w-full rounded-2xl border-gray-200 focus:ring-blue-500 p-4 bg-gray-50" required>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Wali Kelas</label>
                            <input type="text" name="wali_kelas" placeholder="Contoh: Ibu Rina, S.Pd" 
                                   class="w-full rounded-2xl border-gray-200 focus:ring-blue-500 p-4 bg-gray-50" required>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl transition-all shadow-lg shadow-blue-100">
                        ✨ Simpan Data Kelas
                    </button>
                </form>
            </div>
            @else
            <div class="bg-amber-50 border border-amber-100 p-5 rounded-3xl mb-8 flex items-center gap-4 text-amber-700">
                <span class="text-2xl">⚠️</span>
                <p class="font-medium">Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>. Anda hanya bisa melihat daftar kelas tanpa izin menambah atau menghapus data.</p>
            </div>
            @endif

            <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="px-8 py-6 text-sm font-bold text-gray-500 uppercase tracking-wider">Nama Kelas</th>
                            <th class="px-8 py-6 text-sm font-bold text-gray-500 uppercase tracking-wider">Wali Kelas</th>
                            <th class="px-8 py-6 text-sm font-bold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($semua_kelas as $kls)
                        <tr class="hover:bg-blue-50/30 transition-colors group">
                            <td class="px-8 py-6">
                                <span class="text-gray-900 font-bold text-lg group-hover:text-blue-600 transition-colors">{{ $kls->nama_kelas }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-gray-500 italic font-medium">{{ $kls->wali_kelas }}</span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('kelas.show', $kls->id) }}" class="bg-blue-50 text-blue-600 px-5 py-2.5 rounded-xl hover:bg-blue-600 hover:text-white transition font-bold text-sm flex items-center gap-1">
    👁️ Lihat Nilai
</a>
                                    
                                    @if(in_array(auth()->user()->role, ['admin', 'petugas', 'guru']))
                                    <form action="{{ route('kelas.destroy', $kls->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                        @csrf @method('DELETE')
                                        <button class="bg-rose-50 text-rose-500 px-5 py-2.5 rounded-xl hover:bg-rose-600 hover:text-white transition font-bold text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>