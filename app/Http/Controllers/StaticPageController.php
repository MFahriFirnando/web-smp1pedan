<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Privacy notice page (PRD §6.11, PUB-010): CMS-driven, Indonesian,
 * describing what personal data the website collects and why.
 */
class StaticPageController extends Controller
{
    public function privacy(Request $request): View
    {
        $page = Page::query()
            ->ofType(PageType::Privacy)
            ->published()
            ->with('sections')
            ->first();

        return view('public.pages.privacy', [
            'page' => $page,
        ]);
    }
}
