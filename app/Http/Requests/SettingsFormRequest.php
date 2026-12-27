<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Global site settings form (PRD §8.7): school name, logo, approved
 * tagline, default SEO values, timezone display, contact mailbox, and
 * social profiles. Changes to critical settings are logged.
 */
class SettingsFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        return $user !== null
            && ($user->hasPermission('settings.manage') || $user->hasPermission('settings.edit'));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'settings.required' => 'Data pengaturan wajib dikirim.',
        ];
    }
}
