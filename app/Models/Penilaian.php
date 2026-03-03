<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    // Masukkan semua kolom yang ada di tabel kamu tadi
    protected $fillable = [
        'user_id', 
        'kelas_id', 
        'kriteria_id', 
        'skor', 
        'tanggal',
        'foto_1',
        'foto_2',
    ];

    // Tambahkan relasi ini agar nanti bisa panggil nama kelas & kriteria di rekapan
    public function kelas() {
        return $this->belongsTo(Kelas::class);
    }

    public function kriteria() {
        return $this->belongsTo(Kriteria::class);
    }
}