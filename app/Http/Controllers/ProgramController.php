<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Enums\ProgramPhase;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public program pages (PRD §6.5): programs with objective, audience,
 * schedule, and outcomes — structured records rather than free text.
 */
class ProgramController extends Controller
{
    public function index(Request $request): View
    {
        $programs = Program::query()
            ->published()
            ->with('category', 'cover')
            ->when($request->filled('phase'), fn ($query) => $query->where('phase', $request->string('phase')))
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('public.programs.index', [
            'programs' => $programs,
            'phases' => ProgramPhase::cases(),
            'selectedPhase' => $request->string('phase')->value(),
        ]);
    }

    public function show(Program $program): View
    {
        abort_unless($program->status === ContentStatus::Published, 404);

        return view('public.programs.show', [
            'program' => $program->load('category', 'cover'),
        ]);
    }
}
