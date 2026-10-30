<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        $namaInput = strtolower(trim((string) $this->input('nama')));

        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($id, $namaInput) {
                    $query = \App\Models\Kategori::query()
                        ->whereRaw('LOWER(nama) = ?', [$namaInput]);
                    if ($id) {
                        $query->where('id', '!=', $id);
                    }
                    if ($query->exists()) {
                        $fail('Nama kategori sudah digunakan.');
                    }
                },
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori tidak boleh lebih dari 255 karakter.',
            'deskripsi.max' => 'Deskripsi tidak boleh lebih dari 255 karakter.',
        ];
    }
}
