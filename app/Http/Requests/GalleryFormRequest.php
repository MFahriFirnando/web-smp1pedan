<?php

namespace App\Http\Requests;

use App\Models\Gallery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Gallery album form (PRD §6.9, §8.3): albums with title, category,
 * date, cover, description, and ordered media with captions.
 */
class GalleryFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $gallery = $this->route('gallery');

        return $gallery === null
            ? $user->can('create', Gallery::class)
            : $user->can('update', $gallery);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'slug' => [
                'nullable', 'string', 'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('galleries', 'slug')->ignore($this->route('gallery')),
            ],
            'category_id' => ['nullable', 'exists:categories,id'],
            'event_date' => ['nullable', 'date'],
            'cover_media_id' => ['nullable', 'exists:media,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'items' => ['nullable', 'array'],
            'items.*.media_id' => ['required_with:items', 'exists:media,id'],
            'items.*.caption' => ['nullable', 'string', 'max:255'],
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
            'title.min' => 'Judul album minimal :min karakter.',
            'items.*.media_id.required_with' => 'Setiap item galeri wajib memilih media.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul album',
            'category_id' => 'kategori',
            'event_date' => 'tanggal acara',
            'cover_media_id' => 'gambar sampul',
            'description' => 'deskripsi',
            'items' => 'item galeri',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
