<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUkmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $ukmId = $this->route('id');

        return [
            'nama_ukm' => ['required', 'string', 'max:255', Rule::unique('ukm', 'nama_ukm')->ignore($ukmId)],
            'email_ukm' => ['required', 'email', 'max:255', Rule::unique('ukm', 'email_ukm')->ignore($ukmId)],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'admin_id' => [
                'nullable',
                Rule::exists('pengguna', 'id')->where(function ($query) {
                    $query->where('role_id', 2)
                          ->where('tampil', true);
                }),
                Rule::unique('ukm', 'admin_id')->ignore($ukmId),
            ],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_ukm.required' => 'Nama UKM wajib diisi.',
            'nama_ukm.max' => 'Nama UKM maksimal 255 karakter.',
            'nama_ukm.unique' => 'Nama UKM sudah terdaftar dalam sistem.',
            'email_ukm.required' => 'Email UKM wajib diisi.',
            'email_ukm.email' => 'Format email UKM tidak valid.',
            'email_ukm.max' => 'Email UKM maksimal 255 karakter.',
            'email_ukm.unique' => 'Email UKM sudah terdaftar dalam sistem.',
            'no_telepon.max' => 'Nomor telepon maksimal 20 karakter.',
            'lokasi.max' => 'Lokasi sekretariat maksimal 255 karakter.',
            'admin_id.exists' => 'Admin UKM yang dipilih tidak valid.',
            'admin_id.unique' => 'Admin UKM yang dipilih sudah ditugaskan pada UKM lain.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, atau PNG.',
            'logo.max' => 'Ukuran file logo maksimal 2 MB.',
        ];
    }
}

