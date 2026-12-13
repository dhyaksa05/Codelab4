<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Form Request untuk POST (required) dan PATCH/PUT (sometimes),
// ditambah validasi file cover buku.

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');

        return [
            'title'  => $isPatch ? 'sometimes|string|max:255' : 'required|string|max:255',
            'author' => $isPatch ? 'sometimes|string|max:255' : 'required|string|max:255',

            // nullable : file opsional
            // image    : harus berupa gambar
            // mimes    : format yang diterima (dicek dari isi file, bukan cuma ekstensi)
            // max      : dalam KB, 10240 = 10 MB
            'file_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'  => 'Judul buku wajib diisi',
            'author.required' => 'Nama penulis wajib diisi',
            'file_path.image' => 'File harus berupa gambar',
            'file_path.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp',
            'file_path.max'   => 'Ukuran gambar maksimal 10 MB',
        ];
    }
}
