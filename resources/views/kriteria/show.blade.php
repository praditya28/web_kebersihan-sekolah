<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-blue-500">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">📊 Rincian Nilai: {{ $kriteria->nama_kriteria }}</h2>
                    <a href="{{ route('kriteria.index') }}" class="text-gray-500 hover:text-gray-700">← Kembali</a>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-sm font-bold text-gray-700">Nama Kelas</th>
                                <th class="px-6 py-3 text-sm font-bold text-gray-700">Skor Terakhir</th>
                                <th class="px-6 py-3 text-sm font-bold text-gray-700">Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($rincian_nilai as $nilai)
                            <tr>
                                <td class="px-6 py-4 font-medium">{{ $nilai->kelas->nama_kelas }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $nilai->skor > 75 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $nilai->skor }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 text-sm">
                                    {{ \Carbon\Carbon::parse($nilai->tanggal)->diffForHumans() }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">Belum ada nilai yang diinput untuk kriteria ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>