<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6 no-print">
                <a href="{{ route('kelas.index') }}" class="flex items-center gap-2 text-gray-500 hover:text-gray-800 transition font-bold text-sm">
                    <span>⬅️</span> Kembali ke Daftar Kelas
                </a>
                
                <button onclick="window.print()" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-xl font-black shadow-lg shadow-emerald-100 flex items-center gap-2 transition-all transform hover:scale-105 active:scale-95">
                    <span>🖨️</span> Cetak / Simpan PDF
                </button>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                
                <div class="flex justify-between items-end mb-8 border-b pb-8">
                    <div>
                        <p class="text-blue-600 font-bold uppercase tracking-widest text-xs mb-1">Laporan Kebersihan Kelas</p>
                        <h2 class="text-4xl font-black text-gray-900 tracking-tight">
                            {{ $kelas->nama_kelas }}
                        </h2>
                        <div class="flex items-center gap-4 mt-2">
                            <p class="text-gray-500 font-medium flex items-center gap-1">
                                <span>👤</span> Wali Kelas: <span class="text-gray-800 font-bold">{{ $kelas->wali_kelas }}</span>
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-400 text-xs uppercase font-bold tracking-widest">Dicetak Pada</p>
                        <p class="text-gray-800 font-bold">{{ date('d F Y') }}</p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-2xl border border-gray-100 shadow-sm">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 text-gray-400 uppercase text-xs font-black tracking-widest">
                                <th class="px-6 py-5">Aspek / Kriteria</th>
                                <th class="px-6 py-5 text-center">Skor</th>
                                <th class="px-6 py-5 text-right">Waktu Penilaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 bg-white">
                            @forelse($penilaian as $p)
                            <tr class="hover:bg-blue-50/30 transition group">
                                <td class="px-6 py-5 font-bold text-gray-700 group-hover:text-blue-600">
                                    {{ $p->kriteria->nama_kriteria ?? 'Kriteria Dihapus' }}
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-sm font-black {{ $p->skor >= 75 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $p->skor }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right text-gray-500 font-medium text-sm italic">
                                    {{ $p->created_at->format('d M Y | H:i') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-16 text-center text-gray-400 italic">
                                    Belum ada riwayat penilaian.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                </div>
        </div>
    </div>

    <style>
        @media print {
            nav, .no-print, button, footer {
                display: none !important;
            }

            @page {
                margin: 2cm;
            }

            body {
                background: white !important;
                -webkit-print-color-adjust: exact;
            }

            .shadow-sm {
                box-shadow: none !important;
                border: 1px solid #eee;
            }
        }
    </style>
</x-app-layout>