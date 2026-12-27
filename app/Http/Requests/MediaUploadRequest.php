<?php

namespace App\Http\Requests;

use App\Enums\MediaVisibility;
use App\Models\Media;
use App\Services\ImageProcessor;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Media upload form (PRD §8.6, §12.5): validates extension, MIME type,
 * file signature, size, and image dimensions. Filenames are generated
 * server-side; user-supplied paths are never trusted.
 */
class MediaUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin')?->can('create', Media::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'file' => [
                'required', 'file',
                'image', 'mimes:jpg,jpeg,png,webp',
                'max:'.ImageProcessor::MAX_SIZE_KB,
            ],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'credit' => ['nullable', 'string', 'max:150'],
            'visibility' => ['nullable', Rule::in(MediaVisibility::values())],
            'collection' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9-]+$/i'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'File media wajib diunggah.',
            'file.image' => 'File harus berupa gambar (JPEG, PNG, atau WebP).',
            'file.mimes' => 'Format file harus JPEG, PNG, atau WebP.',
            'file.max' => 'Ukuran file maksimum :max kilobyte.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'file' => 'file media',
            'alt_text' => 'alt text',
            'caption' => 'keterangan',
            'credit' => 'kredit / sumber',
            'visibility' => 'visibilitas',
            'collection' => 'koleksi',
        ];
    }
}
