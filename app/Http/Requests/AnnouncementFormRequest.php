<?php

namespace App\Http\Requests;

use App\Enums\AnnouncementPriority;
use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Official announcement form (PRD §6.8, §8.3): time-bound notices with
 * urgency, effective/expiry dates, audience, and attachment.
 */
class AnnouncementFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $announcement = $this->route('announcement');

        return $announcement === null
            ? $user->can('create', Announcement::class)
            : $user->can('update', $announcement);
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
                Rule::unique('announcements', 'slug')->ignore($this->route('announcement')),
            ],
            'body' => ['required', 'string'],
            'priority' => ['required', Rule::in(AnnouncementPriority::values())],
            'audience' => ['nullable', 'string', 'max:100'],
            'effective_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:effective_at'],
            'attachment_media_id' => ['nullable', 'exists:media,id'],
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
            'title.min' => 'Judul pengumuman minimal :min karakter.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'expires_at.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal berlaku.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul pengumuman',
            'body' => 'isi pengumuman',
            'priority' => 'prioritas',
            'audience' => 'sasaran',
            'effective_at' => 'tanggal berlaku',
            'expires_at' => 'tanggal berakhir',
            'attachment_media_id' => 'lampiran',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
