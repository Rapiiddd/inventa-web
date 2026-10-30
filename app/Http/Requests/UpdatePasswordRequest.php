<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UpdatePasswordRequest extends FormRequest
{
    protected $errorBag = 'password';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'password_lama' => [
                'required',
                function ($attribute, $value, $fail) use ($user) {
                    if (!$user || !Hash::check($value, $user->password_hash)) {
                        $fail('Password lama yang Anda masukkan salah.');
                    }
                },
            ],
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function ($attribute, $value, $fail) use ($user) {
                    if ($user && Hash::check($value, $user->password_hash)) {
                        $fail('Password baru tidak boleh sama dengan password lama.');
                    }
                },
            ],
            'password_baru_confirmation' => [
                'required',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Support password_konfirmasi as alias for password_baru_confirmation
        if (!$this->has('password_baru_confirmation') && $this->has('password_konfirmasi')) {
            $this->merge(['password_baru_confirmation' => $this->input('password_konfirmasi')]);
        }
    }

    public function messages(): array
    {
        return [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min'      => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed'=> 'Konfirmasi password tidak cocok.',
            'password_baru_confirmation.required' => 'Konfirmasi password wajib diisi.',
        ];
    }
}

