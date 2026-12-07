<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                // hanya email UPNVJ (termasuk subdomain seperti mahasiswa.upnvj.ac.id)
                'regex:/@([a-z0-9-]+\.)*upnvj\.ac\.id$/i',
            ],
            'password' => ['required'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.regex'       => 'Gunakan email UPNVJ (@upnvj.ac.id).',
            'password.required' => 'Password wajib diisi.',
        ];
    }
}