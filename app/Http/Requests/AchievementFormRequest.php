<?php

namespace App\Http\Requests;

use App\Enums\AchievementLevel;
use App\Models\Achievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Structured achievement form (PRD §6.6): achievements are structured
 * records with filters, not free-text news. Rank labels must be accurate;
 * personal identifiers should be minimal (PRD §12.6).
 */
class AchievementFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $achievement = $this->route('achievement');

        return $achievement === null
            ? $user->can('create', Achievement::class)
            : $user->can('update', $achievement);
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
                Rule::unique('achievements', 'slug')->ignore($this->route('achievement')),
            ],
            'recipient' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'event_name' => ['nullable', 'string', 'max:150'],
            'organizer' => ['nullable', 'string', 'max:150'],
            'level' => ['required', Rule::in(AchievementLevel::values())],
            'award_rank' => ['nullable', 'string', 'max:100'],
            'achieved_on' => ['nullable', 'date'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'description' => ['nullable', 'string', 'max:5000'],
            'evidence_media_id' => ['nullable', 'exists:media,id'],
            'related_activity_id' => ['nullable', 'exists:activities,id'],
            'related_program_id' => ['nullable', 'exists:programs,id'],
            'verification_status' => ['required', Rule::in(['unverified', 'verified'])],
            'is_featured' => ['sometimes', 'boolean'],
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
            'title.min' => 'Judul prestasi minimal :min karakter.',
            'level.required' => 'Tingkat prestasi wajib dipilih.',
            'verification_status.required' => 'Status verifikasi wajib dipilih.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul prestasi',
            'recipient' => 'penerima / tim',
            'category_id' => 'kategori',
            'event_name' => 'nama kompetisi / acara',
            'organizer' => 'penyelenggara',
            'level' => 'tingkat',
            'award_rank' => 'juara / perolehan',
            'achieved_on' => 'tanggal perolehan',
            'year' => 'tahun',
            'description' => 'deskripsi',
            'evidence_media_id' => 'bukti prestasi',
            'related_activity_id' => 'kegiatan terkait',
            'related_program_id' => 'program terkait',
            'verification_status' => 'status verifikasi',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
