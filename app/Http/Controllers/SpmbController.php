<?php

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * SPMB / admission information hub (PRD §6.10): a CMS-driven page with
 * admission information, timelines, and contact — not a full PPDB
 * engine (out of MVP scope per PRD §17).
 */
class SpmbController extends Controller
{
    public function show(Request $request): View
    {
        $page = Page::query()
            ->ofType(PageType::Spmb)
            ->published()
            ->with('sections')
            ->first();

        return view('public.spmb.show', [
            'page' => $page,
        ]);
    }
}
