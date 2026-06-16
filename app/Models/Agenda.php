<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Participant;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'kategori',
        'tanggal_mulai',
        'tanggal_selesai',
        'foto',
        'deskripsi',
    ];

    /**
     * ============================================
     * RELASI: AGENDA -> PESERTA
     * 1 agenda punya banyak peserta
     * ============================================
     */
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

 /* ======================================================
       RELASI: AGENDA -> GALLERY
       1 Agenda memiliki banyak foto galeri
       (nullable di gallery, jadi tidak wajib)
    ====================================================== */
    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
