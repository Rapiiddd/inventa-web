<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nama'        => ['required', 'string', 'max:100'],
            'nim'         => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('pengguna', 'nim')->ignore($id),
            ],
            'email'       => [
                'required',
                'email',
                'max:100',
                Rule::unique('pengguna', 'email')->ignore($id),
            ],
            'password'    => ['nullable', 'string', 'min:8', 'confirmed'],
            'no_hp'       => ['nullable', 'string', 'max:20'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'     => 'Nama mahasiswa wajib diisi.',
            'nama.max'          => 'Nama mahasiswa maksimal 100 karakter.',
            'nim.max'           => 'NIM maksimal 20 karakter.',
            'nim.unique'        => 'NIM sudah terdaftar dalam sistem.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.max'         => 'Email maksimal 100 karakter.',
            'email.unique'      => 'Email sudah terdaftar dalam sistem.',
            'password.min'      => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'no_hp.max'         => 'Nomor telepon maksimal 20 karakter.',
            'foto_profil.image' => 'File foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto profil harus JPG, JPEG, atau PNG.',
            'foto_profil.max'   => 'Ukuran foto profil maksimal 2 MB.',
        ];
    }
}

