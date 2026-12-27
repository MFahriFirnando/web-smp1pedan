<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * User & role management form (PRD §4.4): admin accounts are created by
 * a Super Administrator — there is no public self-registration. Each
 * person uses an individual account; shared credentials are prohibited.
 */
class UserFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $managed = $this->route('user');

        return $managed === null
            ? $user->hasPermission('users.manage')
            : $user->can('update', $managed) || $user->hasPermission('users.manage');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($this->route('user')),
            ],
            'password' => [
                $this->route('user') === null ? 'required' : 'nullable',
                'string', 'min:10', 'confirmed',
                // Argon2id when available, bcrypt otherwise (PRD §12.1).
                'password',
            ],
            'status' => ['required', Rule::in(['active', 'disabled'])],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['exists:roles,id'],
            'mfa_enabled' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar sebagai akun lain.',
            'password.required' => 'Kata sandi wajib diisi untuk akun baru.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'roles.required' => 'Setidaknya satu peran wajib dipilih.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'email' => 'email',
            'password' => 'kata sandi',
            'status' => 'status akun',
            'roles' => 'peran',
        ];
    }
}
