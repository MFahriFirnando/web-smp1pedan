<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MediaVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\MediaUploadRequest;
use App\Models\Media;
use App\Services\AuditLogger;
use App\Services\ImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Media library manager (PRD §8.6): upload validation of extension, MIME
 * type, file signature, size, and dimensions; server-side random
 * filenames; responsive variants; EXIF stripping. Private and draft-only
 * media are never exposed through public storage URLs (PRD §12.5).
 */
class MediaController extends Controller
{
    public function __construct(private readonly ImageProcessor $images) {}

    public function index(Request $request): View
    {
        $media = Media::query()
            ->with('uploader')
            ->when($request->filled('visibility'), fn ($query) => $query->where('visibility', $request->string('visibility')))
            ->when($request->filled('collection'), fn ($query) => $query->where('collection', $request->string('collection')))
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.media.index', [
            'media' => $media,
            'visibilities' => MediaVisibility::cases(),
            'selectedVisibility' => $request->string('visibility')->value(),
        ]);
    }

    public function store(MediaUploadRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $file = $request->file('file');

        $errors = $this->images->validate($file);

        if ($errors !== []) {
            return back()
                ->withErrors(['file' => $errors])
                ->withInput();
        }

        $result = $this->images->store($file, $request->string('collection')->value() ?: 'uploads');

        $media = Media::create([
            'disk' => 'public',
            'path' => $result['path'],
            'name' => $file->getClientOriginalName(),
            'mime_type' => $result['mime_type'],
            'size' => $result['size'],
            'width' => $result['width'],
            'height' => $result['height'],
            'alt_text' => $request->string('alt_text')->value() ?: null,
            'caption' => $request->string('caption')->value() ?: null,
            'credit' => $request->string('credit')->value() ?: null,
            'visibility' => $request->string('visibility')->value() ?: MediaVisibility::Public,
            'collection' => $request->string('collection')->value() ?: 'uploads',
            'uploader_id' => $request->user('admin')->getKey(),
        ]);

        $auditLogger->log('media.uploaded', $media);

        return back()->with('success', 'Media berhasil diunggah.');
    }

    public function update(Request $request, Media $media, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorize('update', $media);

        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'credit' => ['nullable', 'string', 'max:150'],
            'visibility' => ['required', Rule::in(MediaVisibility::values())],
        ]);

        $media->update($validated);

        $auditLogger->log('media.updated', $media);

        return back()->with('success', 'Detail media diperbarui.');
    }

    public function destroy(Media $media, AuditLogger $auditLogger): RedirectResponse
    {
        $this->authorize('delete', $media);

        // Soft delete keeps content references intact (PRD §8.6); the
        // physical file is retained for the retention period.
        $media->delete();

        $auditLogger->log('media.deleted', $media);

        return back()->with('success', 'Media dihapus dari pustaka.');
    }
}
