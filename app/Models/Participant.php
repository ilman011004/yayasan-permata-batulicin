<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Participant extends Model
{
    protected $fillable = [
        'agenda_id',
        'user_id',
        'nama_lengkap',
        'alamat',
        'asal',
        'kategori_peserta',
        'jenis_kelamin',
        'alasan',
        'pernah_latihan',
        'punya_laptop',
        'ktp',
        'status'
    ];

    public function agenda()
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
