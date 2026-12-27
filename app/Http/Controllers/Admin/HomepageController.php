<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Homepage composition manager (PRD §8.4, §8.7): admins reorder the
 * homepage modules and toggle which content appears. The homepage is a
 * Page with sections whose display_order controls the layout.
 */
class HomepageController extends Controller
{
    /** Homepage page slug. */
    public const HOMEPAGE_SLUG = 'beranda';

    public function edit(Request $request): View
    {
        $page = $this->homepage();

        return view('admin.homepage.edit', [
            'page' => $page->load('sections'),
        ]);
    }

    public function update(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $page = $this->homepage();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
        ]);

        $page->update($validated);

        $auditLogger->log('settings.updated', $page, ['context' => 'homepage']);

        return back()->with('success', 'Komposisi beranda diperbarui.');
    }

    public function updateSection(Request $request, PageSection $section, AuditLogger $auditLogger): RedirectResponse
    {
        $this->ensureSectionBelongsToHomepage($section);

        $validated = $request->validate([
            'section_type' => ['required', 'string', 'max:50'],
            'heading' => ['nullable', 'string', 'max:150'],
            'text' => ['nullable', 'string', 'max:2000'],
            'enabled' => ['sometimes', 'boolean'],
        ]);

        $section->update([
            'section_type' => $validated['section_type'],
            'content_json' => [
                'heading' => $validated['heading'] ?? null,
                'text' => $validated['text'] ?? null,
            ],
            'enabled' => $validated['enabled'] ?? true,
        ]);

        $auditLogger->log('settings.updated', $section, ['context' => 'homepage-section']);

        return back()->with('success', 'Bagian beranda diperbarui.');
    }

    public function reorderSections(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $this->homepage();

        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'min:0'],
        ]);

        foreach ($validated['order'] as $sectionId => $position) {
            PageSection::query()
                ->where('id', $sectionId)
                ->update(['display_order' => $position]);
        }

        $auditLogger->log('settings.updated', null, ['context' => 'homepage-reorder']);

        return back()->with('success', 'Urutan bagian beranda disimpan.');
    }

    /**
     * Publish the homepage composition (PRD §8.4).
     */
    public function publish(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $page = $this->homepage();

        abort_unless(
            $request->user('admin')->can('publish', $page),
            403,
            'Anda tidak memiliki izin untuk menerbitkan beranda.'
        );

        $page->publish();

        $auditLogger->log('content.published', $page, ['context' => 'homepage']);

        return back()->with('success', 'Beranda diterbitkan.');
    }

    /**
     * Get or create the homepage composition record.
     */
    private function homepage(): Page
    {
        return Page::query()->firstOrCreate(
            ['slug' => self::HOMEPAGE_SLUG],
            [
                'title' => 'Beranda',
                'page_type' => PageType::Custom,
                'status' => ContentStatus::Draft,
                'body' => '<p>Beranda SMP Negeri 1 Pedan. <em>(Data perlu diverifikasi oleh pihak sekolah.)</em></p>',
            ]
        );
    }

    private function ensureSectionBelongsToHomepage(PageSection $section): void
    {
        $homepage = $this->homepage();

        abort_if($section->page_id !== $homepage->id, 404);
    }
}
