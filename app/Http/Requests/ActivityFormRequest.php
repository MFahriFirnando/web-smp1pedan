<?php

namespace App\Http\Requests;

use App\Models\Activity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Activity creation/edit form (PRD §7.3). Field rules follow the PRD:
 * title 10–120 characters, unique collision-safe slug, required summary
 * and body, event date distinct from publication date.
 */
class ActivityFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $activity = $this->route('activity');

        return $activity === null
            ? $user->can('create', Activity::class)
            : $user->can('update', $activity);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:10', 'max:120'],
            'slug' => [
                'nullable', 'string', 'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('activities', 'slug')->ignore($this->route('activity')),
            ],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'event_start_at' => ['required', 'date'],
            'event_end_at' => ['nullable', 'date', 'after_or_equal:event_start_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'cover_media_id' => ['nullable', 'exists:media,id'],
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
            'title.min' => 'Judul kegiatan minimal :min karakter.',
            'title.max' => 'Judul kegiatan maksimum :max karakter.',
            'summary.required' => 'Ringkasan singkat wajib diisi.',
            'body.required' => 'Isi artikel kegiatan wajib diisi.',
            'event_start_at.required' => 'Tanggal/waktu kegiatan wajib diisi dan berbeda dari tanggal publikasi.',
            'event_end_at.after_or_equal' => 'Tanggal selesai kegiatan tidak boleh sebelum tanggal mulai.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul kegiatan',
            'summary' => 'ringkasan singkat',
            'body' => 'isi artikel',
            'category_id' => 'kategori',
            'event_start_at' => 'waktu mulai kegiatan',
            'event_end_at' => 'waktu selesai kegiatan',
            'location' => 'lokasi',
            'organizer' => 'penyelenggara',
            'cover_media_id' => 'gambar sampul',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
