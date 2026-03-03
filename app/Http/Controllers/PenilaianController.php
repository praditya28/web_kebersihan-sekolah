<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Penilaian;
use App\Models\Kriteria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PenilaianController extends Controller
{
    public function index() 
    {
        $kelas = Kelas::all();
        $kriteria = Kriteria::all(); 
        return view('penilaian', compact('kelas', 'kriteria'));
    }

    public function store(Request $request) 
    {
        $request->validate([
            'kelas_id' => 'required',
            'tanggal'  => 'required|date',
            'skor'     => 'required|array',
            'skor.*'   => 'required|numeric|min:0|max:100',
            'foto_1'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'foto_2'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        try {
            $pathFoto1 = $request->hasFile('foto_1') ? $request->file('foto_1')->store('bukti_kebersihan', 'public') : null;
            $pathFoto2 = $request->hasFile('foto_2') ? $request->file('foto_2')->store('bukti_kebersihan', 'public') : null;

            foreach ($request->skor as $kriteria_id => $skor_nilai) {
                Penilaian::create([
                    'user_id'     => auth()->id(),
                    'kelas_id'    => $request->kelas_id,
                    'kriteria_id' => $kriteria_id, 
                    'skor'        => $skor_nilai,
                    'tanggal'     => $request->tanggal,
                    'foto_1'      => $pathFoto1, 
                    'foto_2'      => $pathFoto2,
                ]);
            }
            return redirect()->route('penilaian.riwayat')->with('success', 'Data Berhasil Disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function riwayat()
    {
        $riwayat = Penilaian::with('kelas')
            ->latest('tanggal')
            ->get()
            ->unique(function ($item) {
                return $item->kelas_id . $item->tanggal;
            });
        return view('riwayat-penilaian', compact('riwayat'));
    }
}