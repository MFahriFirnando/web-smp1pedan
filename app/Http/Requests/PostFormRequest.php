<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * News article form (PRD §8.3 News): editorial posts with categories,
 * tags, author, cover image, body, and SEO.
 */
class PostFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $post = $this->route('post');

        return $post === null
            ? $user->can('create', Post::class)
            : $user->can('update', $post);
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
                Rule::unique('posts', 'slug')->ignore($this->route('post')),
            ],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'cover_media_id' => ['nullable', 'exists:media,id'],
            'tags' => ['nullable', 'string', 'max:255'],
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
            'title.min' => 'Judul berita minimal :min karakter.',
            'summary.required' => 'Ringkasan berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul berita',
            'summary' => 'ringkasan',
            'body' => 'isi berita',
            'category_id' => 'kategori',
            'cover_media_id' => 'gambar sampul',
            'tags' => 'tag',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
