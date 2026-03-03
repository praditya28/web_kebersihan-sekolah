<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 p-6 bg-white rounded-3xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Riwayat & Bukti Foto 📂</h2>
                    <p class="text-gray-500 font-medium text-sm">Daftar rekapan kebersihan kelas SMKN 1 Maja</p>
                </div>
                <a href="{{ route('penilaian.index') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-2xl font-black text-sm transition shadow-lg shadow-emerald-100">
                    + Tambah Nilai
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Tanggal</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest">Kelas</th>
                            <th class="p-6 text-[10px] font-black text-gray-400 uppercase tracking-widest text-center">Bukti Visual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($riwayat as $data)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-6 font-bold text-gray-600">
                                {{ \Carbon\Carbon::parse($data->tanggal)->format('d F Y') }}
                            </td>
                            <td class="p-6">
                                <span class="bg-blue-50 text-blue-600 px-4 py-1.5 rounded-full font-black text-xs uppercase shadow-sm border border-blue-100">
                                    {{ $data->kelas->nama_kelas }}
                                </span>
                            </td>
                            <td class="p-6 text-center">
                                <div class="flex justify-center gap-3">
                                    @if($data->foto_1)
                                        <button onclick="showImage('{{ asset('storage/' . $data->foto_1) }}')" class="group flex items-center gap-2 bg-white border border-gray-100 px-4 py-2 rounded-xl hover:bg-emerald-50 hover:border-emerald-200 transition shadow-sm">
                                            <span class="text-lg">📸</span>
                                            <span class="text-[10px] font-black text-gray-500 group-hover:text-emerald-600 uppercase">Foto 1</span>
                                        </button>
                                    @endif
                                    @if($data->foto_2)
                                        <button onclick="showImage('{{ asset('storage/' . $data->foto_2) }}')" class="group flex items-center gap-2 bg-white border border-gray-100 px-4 py-2 rounded-xl hover:bg-emerald-50 hover:border-emerald-200 transition shadow-sm">
                                            <span class="text-lg">📸</span>
                                            <span class="text-[10px] font-black text-gray-500 group-hover:text-emerald-600 uppercase">Foto 2</span>
                                        </button>
                                    @endif
                                    @if(!$data->foto_1 && !$data->foto_2)
                                        <span class="text-xs font-bold text-gray-300 italic">Tanpa Bukti</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-12 text-center">
                                <p class="text-gray-400 font-bold italic">Belum ada riwayat penilaian.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="mt-8 py-6 bg-gray-200/70 -mx-4 sm:-mx-6 lg:-mx-8 border-t border-gray-300 no-print rounded-b-3xl text-center">
                <div class="flex flex-col items-center gap-1.5">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-lg flex items-center justify-center text-white text-sm font-black shadow-md shadow-blue-200">K</div>
                    <h4 class="text-xs font-black text-gray-900 tracking-tight">Kebersihan<span class="text-blue-600">Kelas</span></h4>
                    <p class="text-[9px] text-gray-500 font-medium">© {{ date('Y') }} Tim IT SMKN 1 Maja</p>
                </div>
            </footer>

        </div>
    </div>

    <div id="modalFoto" class="fixed inset-0 bg-black/90 hidden z-[100] flex items-center justify-center p-4 backdrop-blur-sm" onclick="this.classList.add('hidden')">
        <div class="relative max-w-5xl w-full flex flex-col items-center">
            <img id="imgFull" src="" class="rounded-3xl shadow-2xl max-h-[85vh] object-contain border-4 border-white">
            <p class="text-white mt-4 font-bold uppercase tracking-widest text-xs">Klik di mana saja untuk menutup</p>
        </div>
    </div>

    <script>
        function showImage(src) {
            document.getElementById('imgFull').src = src;
            document.getElementById('modalFoto').classList.remove('hidden');
        }
    </script>
</x-app-layout>