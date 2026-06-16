<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'     => 'required',
            'alamat'           => 'required',
            'asal'             => 'required',
            'kategori_peserta' => 'required',
            'jenis_kelamin'    => 'required',
            'alasan'           => 'required',
            'pernah_latihan'   => 'required',
            'punya_laptop'     => 'required',
            'ktp'              => 'required|image|max:2048'
        ];
    }
}