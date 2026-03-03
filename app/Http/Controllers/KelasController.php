<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Penilaian; // Tambahkan ini supaya bisa panggil data nilai
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // 1. Halaman daftar kelas
    public function index()
    {
        $semua_kelas = Kelas::all(); 
        return view('kelas.index', compact('semua_kelas'));
    }

    // 2. Fungsi simpan kelas
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas',
            'wali_kelas' => 'required',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'wali_kelas' => $request->wali_kelas,
        ]);

        return redirect()->back()->with('success', 'Kelas berhasil disimpan!');
    }

    // 3. FUNGSI BARU: Menampilkan rincian nilai per kelas
    public function show($id)
    {
        // Mencari kelas berdasarkan ID
        $kelas = Kelas::findOrFail($id);

        // Mengambil semua penilaian untuk kelas ini beserta nama kriterianya
        $penilaian = Penilaian::with('kriteria')
            ->where('kelas_id', $id)
            ->latest()
            ->get();

        return view('kelas.show', compact('kelas', 'penilaian'));
    }

    // 4. Fungsi hapus kelas
    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }
}