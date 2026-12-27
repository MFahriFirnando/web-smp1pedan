<?php

namespace App\Http\Requests;

use App\Enums\PageType;
use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Page & section form (PRD §8.3 Pages): structured profile pages edited
 * with controlled section templates, not arbitrary HTML.
 */
class PageFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user('admin');

        if ($user === null) {
            return false;
        }

        $page = $this->route('page');

        return $page === null
            ? $user->can('create', Page::class)
            : $user->can('update', $page);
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
                Rule::unique('pages', 'slug')->ignore($this->route('page')),
            ],
            'page_type' => ['required', Rule::in(PageType::values())],
            'body' => ['nullable', 'string'],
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
            'title.min' => 'Judul halaman minimal :min karakter.',
            'page_type.required' => 'Tipe halaman wajib dipilih.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul halaman',
            'page_type' => 'tipe halaman',
            'body' => 'isi halaman',
            'seo_title' => 'judul SEO',
            'seo_description' => 'deskripsi SEO',
            'scheduled_for' => 'waktu tayang terjadwal',
        ];
    }
}
