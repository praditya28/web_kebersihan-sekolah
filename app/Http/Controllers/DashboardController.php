<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data kelas dan skor terakhir untuk Grafik
        $data_kelas = Kelas::with(['penilaians' => function($query) {
            $query->latest()->limit(1);
        }])->get();

        // Ambil label nama kelas dan skor aslinya
        $labels = $data_kelas->pluck('nama_kelas')->toArray();
        $data_skor = $data_kelas->map(function($k) {
            return $k->penilaians->first()->skor ?? 0;
        })->toArray();

        // 2. Hitung Statistik untuk Kotak di Dashboard
        $total_penilaian = Penilaian::count();
        $rata_rata_skor = round(Penilaian::avg('skor') ?? 0, 1);
        
        // 3. Cari kelas dengan rata-rata skor tertinggi untuk Juara
        $juara = Kelas::withAvg('penilaians', 'skor')
                    ->orderByDesc('penilaians_avg_skor')
                    ->first();

        $kelas_terbersih_nama = $juara && $juara->penilaians_avg_skor > 0 
                                ? $juara->nama_kelas 
                                : 'Belum Ada Data';

        // 4. Kirim data ke view dashboard
        return view('dashboard', compact(
            'labels', 
            'data_skor', 
            'total_penilaian', 
            'rata_rata_skor', 
            'kelas_terbersih_nama'
        ));
    }
}