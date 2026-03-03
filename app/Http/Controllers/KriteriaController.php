<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    // 1. Tampilkan Halaman Manajemen Kriteria
    public function index() 
    {
        $semua_kriteria = Kriteria::all();
        return view('kriteria.index', compact('semua_kriteria'));
    }

    // 2. Simpan Kriteria Baru
    public function store(Request $request) 
    {
        $request->validate([
            'nama_kriteria' => 'required|unique:kriterias,nama_kriteria'
        ]);

        try {
            // Bobot diisi 0 otomatis agar tidak error SQL
            Kriteria::create([
                'nama_kriteria' => $request->nama_kriteria,
                'bobot'         => 0 
            ]);

            return redirect()->back()->with('success', 'Berhasil tambah kriteria!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // 3. Update Kriteria (Fungsi Edit)
    public function update(Request $request, $id) 
    {
        $request->validate([
            'nama_kriteria' => 'required'
        ]);

        try {
            $kriteria = Kriteria::findOrFail($id);
            $kriteria->update([
                'nama_kriteria' => $request->nama_kriteria
            ]);

            return redirect()->back()->with('success', 'Nama kriteria berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    // 4. Tampilkan Rincian Nilai per Kriteria
    public function show($id)
    {
        $kriteria = Kriteria::findOrFail($id);

        // Ambil nilai terbaru untuk setiap kelas pada kriteria ini
        $rincian_nilai = Penilaian::with('kelas')
            ->where('kriteria_id', $id)
            ->latest('tanggal')
            ->get()
            ->unique('kelas_id'); 

        return view('kriteria.show', compact('kriteria', 'rincian_nilai'));
    }

    // 5. Hapus Kriteria (SUDAH DIPERBAIKI)
    public function destroy($id) 
    {
        try {
            // Kita cari dulu kriterianya
            $kriteria = Kriteria::findOrFail($id);

            // Kita hapus dulu semua nilai yang berhubungan dengan kriteria ini
            // Agar tidak terjadi error Foreign Key Constraint
            Penilaian::where('kriteria_id', $id)->delete();

            // Baru kita hapus kriterianya
            $kriteria->delete();

            return redirect()->back()->with('success', 'Kriteria dan data nilainya berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}