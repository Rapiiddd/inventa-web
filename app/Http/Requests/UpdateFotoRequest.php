<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFotoRequest extends FormRequest
{
    protected $errorBag = 'foto';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fotoField = $this->hasFile('foto') ? 'foto' : 'foto_profil';

        return [
            $fotoField => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required'        => 'Pilih file foto terlebih dahulu.',
            'foto.image'           => 'File harus berupa gambar.',
            'foto.mimes'           => 'Format foto harus JPG atau PNG.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
            'foto_profil.required' => 'Pilih file foto terlebih dahulu.',
            'foto_profil.image'    => 'File harus berupa gambar.',
            'foto_profil.mimes'    => 'Format foto harus JPG atau PNG.',
            'foto_profil.max'      => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

