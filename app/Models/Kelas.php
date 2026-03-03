<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    // Semua kode harus di dalam kurung kurawal milik class Kelas ini
    protected $fillable = ['nama_kelas', 'wali_kelas'];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}   