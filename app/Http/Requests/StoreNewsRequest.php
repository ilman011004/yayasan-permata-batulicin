<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    /**
     * Semua admin/user yang masuk controller diizinkan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validasi data saat CREATE berita
     */
    public function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'description' => 'required',
            'publish_date' => 'required|date',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'photo_2' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'photo_3' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    /**
     * Pesan error (opsional tapi bagus untuk skripsi)
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi',
            'description.required' => 'Deskripsi wajib diisi',
            'publish_date.required' => 'Tanggal publikasi wajib diisi',
            'publish_date.date' => 'Format tanggal tidak valid',
            'photo.image' => 'File harus berupa gambar',
        ];
    }
}