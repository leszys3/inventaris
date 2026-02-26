<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                // 'lowercase', // ✅ DIHAPUS supaya email boleh huruf besar/kecil
                'email',
                'max:255',
                'ends_with:.com',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],

            // ✅ NRP hanya angka (kalau diisi)
            'nrp' => ['nullable', 'regex:/^\d+$/', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'nrp.regex'       => 'NRP wajib angka saja (tanpa huruf/spasi). Contoh: 12345678.',
            'email.ends_with' => 'Email harus berakhiran .com (contoh: nama@domain.com).',
            'email.regex'     => 'Format email tidak valid. Contoh yang benar: nama@domain.com.',
        ];
    }
}