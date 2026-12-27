<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * SPMB content manager (PRD §8.3, §6.10): the admission information hub
 * managed as a Page of type SPMB with sections. Admission Managers
 * prepare and submit content; publication requires an Editor or
 * Administrator approval (PRD §4.3).
 */
class AdmissionController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user('admin');

        abort_if($user === null, 403);

        abort_unless(
            $user->can('create', Page::class) || $user->hasPermission('content.edit.any') || $user->hasPermission('content.edit.own'),
            403,
            'Anda tidak memiliki izin untuk mengelola konten SPMB.'
        );

        $page = Page::query()
            ->ofType(PageType::Spmb)
            ->with('sections')
            ->first()
            ?? Page::create([
                'title' => 'SPMB',
                'slug' => 'spmb',
                'page_type' => PageType::Spmb,
                'status' => ContentStatus::Draft,
                'body' => '<p>Informasi Penerimaan Siswa Baru SMP Negeri 1 Pedan. <em>(Data perlu diverifikasi oleh pihak sekolah.)</em></p>',
                'author_id' => $user->getKey(),
            ]);

        return view('admin.admissions.edit', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $user = $request->user('admin');

        abort_if($user === null, 403);

        $page = Page::query()
            ->ofType(PageType::Spmb)
            ->firstOrFail();

        abort_unless(
            $user->can('update', $page),
            403,
            'Anda tidak memiliki izin untuk mengubah konten SPMB.'
        );

        // Ignore rows that were added but left completely empty.
        $request->merge(['sections' => array_values(array_filter(
            $request->array('sections'),
            fn ($row) => filled($row['section_type'] ?? null) || filled($row['heading'] ?? null) || filled($row['text'] ?? null),
        ))]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'body' => ['nullable', 'string'],
            'sections' => ['nullable', 'array'],
            'sections.*.section_type' => ['required', 'string', 'max:50'],
            'sections.*.heading' => ['nullable', 'string', 'max:150'],
            'sections.*.text' => ['nullable', 'string', 'max:2000'],
            'sections.*.enabled' => ['sometimes', 'boolean'],
        ], [
            'title.required' => 'Judul halaman SPMB wajib diisi.',
        ]);

        $page->update($request->only('title', 'body'));

        if ($request->has('sections_present') || $request->filled('sections')) {
            $page->sections()->delete();

            foreach ($request->array('sections') as $index => $section) {
                $page->sections()->create([
                    'section_type' => $section['section_type'],
                    'content_json' => [
                        'heading' => $section['heading'] ?? null,
                        'text' => $section['text'] ?? null,
                    ],
                    'display_order' => $index,
                    'enabled' => $section['enabled'] ?? true,
                ]);
            }
        }

        $auditLogger->log('content.updated', $page, ['context' => 'spmb']);

        return back()->with('success', 'Konten SPMB diperbarui.');
    }
}
