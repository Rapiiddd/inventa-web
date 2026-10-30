<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilRequest extends FormRequest
{
    protected $errorBag = 'profil';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;
        $usernameInput = strtolower(trim((string) ($this->input('username') ?? $this->input('nama'))));
        $emailInput = strtolower(trim((string) $this->input('email')));

        return [
            'username' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($userId, $usernameInput) {
                    $query = \App\Models\Pengguna::query()
                        ->whereRaw('LOWER(nama) = ?', [$usernameInput]);
                    if ($userId) {
                        $query->where('id', '!=', $userId);
                    }
                    if ($query->exists()) {
                        $fail('Username sudah digunakan.');
                    }
                },
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($userId, $emailInput) {
                    $query = \App\Models\Pengguna::query()
                        ->whereRaw('LOWER(email) = ?', [$emailInput]);
                    if ($userId) {
                        $query->where('id', '!=', $userId);
                    }
                    if ($query->exists()) {
                        $fail('Email sudah digunakan akun lain.');
                    }
                },
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Support both username and nama input
        if (!$this->has('username') && $this->has('nama')) {
            $this->merge(['username' => $this->input('nama')]);
        }
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username tidak boleh kosong.',
            'username.max'      => 'Username maksimal 255 karakter.',
            'email.required'    => 'Email tidak boleh kosong.',
            'email.email'       => 'Format email tidak valid.',
            'email.max'         => 'Email maksimal 255 karakter.',
        ];
    }
}

