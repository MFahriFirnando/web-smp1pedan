<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\SchoolProfile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

/**
 * School profile pages (PRD §6.3, §6.4): history, vision & mission,
 * identity data, structure, teachers/staff, facilities, and advantages.
 *
 * Unverified claims must not be presented as facts: school data shown as
 * a placeholder carries a "belum terverifikasi" marker until an
 * authorized school representative confirms it (PRD §2.4).
 */
class ProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile.index', [
            'school' => SchoolProfile::current(),
            'sections' => $this->sectionsFor(Page::where('slug', 'profil')->first()?->id),
        ]);
    }

    public function sejarah(): View
    {
        return view('public.profile.sejarah', [
            'school' => SchoolProfile::current(),
            'page' => Page::where('slug', 'sejarah')->first(),
        ]);
    }

    public function visiMisi(): View
    {
        return view('public.profile.visi-misi', [
            'school' => SchoolProfile::current(),
            'page' => Page::where('slug', 'visi-misi')->first(),
        ]);
    }

    public function identitas(): View
    {
        return view('public.profile.identitas', [
            'school' => SchoolProfile::current(),
        ]);
    }

    public function struktur(): View
    {
        return view('public.profile.struktur', [
            'school' => SchoolProfile::current(),
        ]);
    }

    public function guruStaf(): View
    {
        return view('public.profile.guru-staf', [
            'school' => SchoolProfile::current(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.profile.fasilitas', [
            'school' => SchoolProfile::current(),
            'sections' => $this->sectionsFor(Page::where('slug', 'fasilitas')->first()?->id),
        ]);
    }

    public function keunggulan(): View
    {
        return view('public.profile.keunggulan', [
            'school' => SchoolProfile::current(),
            // Advantage records live as page sections on the keunggulan
            // page (PRD §10.1 entity list has no advantages table).
            'sections' => $this->sectionsFor(Page::where('slug', 'keunggulan')->first()?->id),
        ]);
    }

    /**
     * @return Collection<int, PageSection>
     */
    private function sectionsFor(?int $pageId): Collection
    {
        if ($pageId === null) {
            return PageSection::query()->whereRaw('1 = 0')->get();
        }

        return PageSection::query()
            ->where('page_id', $pageId)
            ->enabled()
            ->orderBy('display_order')
            ->get();
    }
}
