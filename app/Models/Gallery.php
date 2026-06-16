<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Agenda;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'agenda_id',
        'title',
        'photo'
    ];

    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }
}