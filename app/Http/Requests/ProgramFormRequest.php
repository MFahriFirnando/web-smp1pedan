<?php

namespace App\Http\Requests;

use App\Enums\ProgramPhase;
use App\Models\Program;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Program form (PRD §6.5, §8.3): objective, audience, schedule, outcomes,
 * and activity/achievement relations. The delivery phase distinguishes an
 * active program from a historical one.
 */
class ProgramFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $program = $this->route('program');

        return $program === null
            ? $user->can('create', Program::class)
            : $user->can('update', $program);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'slug' => [
                'nullable', 'string', 'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('programs', 'slug')->ignore($this->route('program')),
            ],
            'category_id' => ['nullable', 'exists:categories,id'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'objective' => ['nullable', 'string', 'max:2000'],
            'audience' => ['nullable', 'string', 'max:150'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'outcomes' => ['nullable', 'string', 'max:2000'],
            'phase' => ['required', Rule::in(ProgramPhase::values())],
            'cover_media_id' => ['nullable', 'exists:media,id'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'scheduled_for' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.min' => 'Judul program minimal :min karakter.',
            'phase.required' => 'Fase program wajib dipilih.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul program',
            'category_id' => 'kategori',
            'summary' => 'ringkasan',
            'description' => 'deskripsi',
            'objective' => 'tujuan',
            'audience' => 'peserta sasaran',
            'schedule' => 'jadwal / periode pelaksanaan',
            'outcomes' => 'hasil / bukti',
            'phase' => 'fase program',
            'cover_media_id' => 'gambar sampul',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
