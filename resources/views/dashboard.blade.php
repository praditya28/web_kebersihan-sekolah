<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 p-6 bg-white rounded-3xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Selamat Datang, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-gray-500 font-medium">Laporan Kebersihan SMKN 1 Maja | <span class="text-blue-600">{{ date('d F Y') }}</span></p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-full text-xs font-bold uppercase tracking-widest 
                        {{ auth()->user()->role == 'admin' ? 'bg-red-100 text-red-600' : 
                            (auth()->user()->role == 'guru' ? 'bg-green-100 text-green-600' : 
                            (auth()->user()->role == 'petugas' ? 'bg-blue-100 text-blue-600' : 'bg-amber-100 text-amber-600')) }}">
                        PERAN: {{ auth()->user()->role }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-600 to-indigo-700 p-6 rounded-3xl shadow-xl text-white transform hover:scale-105 transition duration-300">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Kelas Terbersih</p>
                            <h3 class="text-2xl font-bold mt-1">{{ $kelas_terbersih_nama }}</h3>
                        </div>
                        <div class="p-3 bg-white/20 rounded-2xl text-2xl">🏆</div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-6 rounded-3xl shadow-xl text-white transform hover:scale-105 transition duration-300">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Rata-rata Skor</p>
                            <h3 class="text-4xl font-extrabold mt-1">{{ $rata_rata_skor }}</h3>
                        </div>
                        <div class="p-3 bg-white/20 rounded-2xl text-2xl">📊</div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-600 to-pink-600 p-6 rounded-3xl shadow-xl text-white transform hover:scale-105 transition duration-300">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Total Penilaian</p>
                            <h3 class="text-4xl font-extrabold mt-1">{{ $total_penilaian }}</h3>
                        </div>
                        <div class="p-3 bg-white/20 rounded-2xl text-2xl">🧹</div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 mb-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">📈 Tren Kebersihan SMKN 1 Maja</h3>
                        <p class="text-sm text-gray-400">Menampilkan skor kebersihan tiap kelas secara real-time</p>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'petugas', 'guru']))
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase">Mode Editor Aktif</span>
                    @endif
                </div>
                <div style="height: 400px;">
                    <canvas id="chartKebersihan"></canvas>
                </div>
            </div>

            @if(auth()->user()->role == 'tamu')
                <div class="mt-6 p-4 bg-amber-50 border border-amber-100 rounded-2xl flex items-center gap-3">
                    <span class="text-xl">⚠️</span>
                    <p class="text-amber-700 text-sm font-medium">Anda masuk sebagai <strong>Siswa</strong>. Anda hanya memiliki akses untuk melihat laporan tanpa izin mengubah data.</p>
                </div>
            @endif

            <footer class="mt-8 py-6 bg-gray-200/60 -mx-4 sm:-mx-6 lg:-mx-8 border-t border-gray-300 no-print">
                <div class="flex flex-col items-center text-center gap-3">
                    
                    <div class="flex flex-col items-center gap-2">
                        <div class="w-9 h-9 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl flex items-center justify-center text-white text-base font-black shadow-lg shadow-blue-200">
                            K
                        </div>
                        <div>
                            <h4 class="text-sm font-black text-gray-900 tracking-tight">Kebersihan<span class="text-blue-600">Kelas</span></h4>
                            <p class="text-[7px] text-gray-500 font-bold uppercase tracking-[0.2em]">SMKN 1 Maja</p>
                        </div>
                    </div>

                    <div class="mt-1 pt-3 border-t border-gray-300/50 w-full max-w-xs">
                        <p class="text-[9px] text-gray-500 font-medium tracking-wide">
                            © {{ date('Y') }} <span class="text-gray-700 font-bold">Tim IT SMKN 1 Maja</span>. Semua hak dilindungi undang-undang.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartKebersihan');
            const labels = {!! json_encode($labels) !!};
            const dataSkor = {!! json_encode($data_skor) !!};

            new Chart(ctx, {
                type: 'line', 
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Skor Kebersihan',
                        data: dataSkor,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.15)',
                        borderWidth: 4,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#3b82f6',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            max: 100,
                            grid: { color: '#f3f4f6', borderDash: [5, 5] }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
</x-app-layout>