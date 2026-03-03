<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 p-6 bg-white rounded-3xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Input Nilai Kebersihan ✍️</h2>
                    <p class="text-gray-500 font-medium text-sm">SMKN 1 Maja | Penilaian Real-time</p>
                </div>
                <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-400 hover:text-red-500 transition">
                    Batal
                </a>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
                <form action="{{ route('penilaian.store') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Pilih Kelas</label>
                                <select name="kelas_id" required class="w-full border-gray-100 bg-gray-50 rounded-2xl focus:ring-emerald-500 focus:border-emerald-500 font-bold p-4 text-gray-700 transition">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Tanggal Penilaian</label>
                                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required 
                                    class="w-full border-gray-100 bg-gray-50 rounded-2xl focus:ring-emerald-500 font-bold p-4 text-gray-700 transition">
                            </div>
                        </div>

                        <hr class="border-gray-50 my-2">

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-4">Input Skor Kriteria (0-100)</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($kriteria as $item)
                                <div class="p-4 bg-white rounded-2xl border border-gray-100 flex items-center justify-between gap-4 shadow-sm hover:border-emerald-200 transition">
                                    <label class="text-sm font-bold text-gray-600">✨ {{ $item->nama_kriteria }}</label>
                                    <input type="number" name="skor[{{ $item->id }}]" min="0" max="100" required placeholder="0" 
                                        class="w-20 border-gray-100 bg-gray-50 rounded-xl focus:ring-emerald-500 font-black p-3 text-center text-emerald-600">
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-4 rounded-2xl font-black shadow-lg shadow-emerald-100 transition-all transform hover:scale-[1.01] active:scale-95 flex justify-center items-center gap-3 text-lg text-center">
                                <span>🚀</span> Simpan Semua Penilaian
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <footer class="mt-8 py-6 bg-gray-200/70 -mx-4 sm:-mx-6 lg:-mx-8 border-t border-gray-300 no-print rounded-b-3xl">
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-lg flex items-center justify-center text-white text-sm font-black shadow-md shadow-blue-200">
                            K
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-gray-900 tracking-tight text-center">Kebersihan<span class="text-blue-600">Kelas</span></h4>
                            <p class="text-[6px] text-gray-400 font-bold uppercase tracking-[0.2em] text-center">SMKN 1 Maja</p>
                        </div>
                    </div>
                    <div class="mt-1 pt-3 border-t border-gray-300/40 w-full max-w-xs">
                        <p class="text-[9px] text-gray-500 font-medium text-center">
                            © {{ date('Y') }} <span class="text-gray-700 font-bold">Tim IT SMKN 1 Maja</span>
                        </p>
                    </div>
                </div>
            </footer>

        </div>
    </div>
</x-app-layout>