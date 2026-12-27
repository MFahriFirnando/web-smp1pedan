{{--
Workflow action buttons (PRD §9.1): rendered per content item; visibility
is a convenience only — every action is re-checked server-side (PRD §12.3).
Colours follow one semantic system: brand navy for forward motion, emerald
for approval, amber for returned content, neutral sand for withdrawal.

Props:
- content: App\Models\Model (must use HasContentWorkflow)
- prefix: string (route prefix, e.g. 'activities')
--}}
@props(['content', 'prefix'])

@php
    $status = $content->status;

    // Map admin route prefixes to public preview types (PRD §7.4).
    $previewTypes = [
        'activities' => 'kegiatan',
        'news' => 'berita',
        'announcements' => 'pengumuman',
        'achievements' => 'prestasi',
        'programs' => 'program',
        'pages' => 'halaman',
        'galleries' => 'galeri',
    ];
    $previewType = $previewTypes[$prefix] ?? $prefix;
@endphp

<div class="flex flex-wrap items-center gap-2">
    @if (in_array('in_review', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.submit", $content) }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">
                Ajukan Tinjauan
            </button>
        </form>
    @endif

    @if (in_array('approved', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.approve", $content) }}">
            @csrf
            <button type="submit"
                class="btn btn-sm bg-emerald-600 text-white hover:bg-emerald-700 active:bg-emerald-800">
                Setujui
            </button>
        </form>
    @endif

    @if (in_array('needs_changes', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.request-changes", $content) }}">
            @csrf
            <button type="submit"
                class="btn btn-sm bg-amber-500 text-white hover:bg-amber-600 active:bg-amber-700">
                Minta Perubahan
            </button>
        </form>
    @endif

    @if (in_array('published', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.publish", $content) }}">
            @csrf
            <button type="submit" class="btn btn-sm bg-brand-800 text-white hover:bg-brand-900 active:bg-brand-900">
                Terbitkan
            </button>
        </form>
    @endif

    @if (in_array('unpublished', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.unpublish", $content) }}">
            @csrf
            <button type="submit"
                class="btn btn-sm bg-slate-500 text-white hover:bg-slate-600 active:bg-slate-700">
                Tarik dari Publik
            </button>
        </form>
    @endif

    @if (in_array('archived', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.archive", $content) }}">
            @csrf
            <button type="submit"
                class="btn btn-sm bg-sand-400 text-brand-900 hover:bg-sand-300 active:bg-sand-300">
                Arsipkan
            </button>
        </form>
    @endif

    {{-- Preview link for unpublished content (PRD §7.4): signed URL --}}
    @if ($status !== \App\Enums\ContentStatus::Published)
        <a href="{{ \App\Http\Controllers\PreviewController::urlFor($previewType, $content->getKey()) }}"
            target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
            Pratinjau
            <span aria-hidden="true">↗</span>
        </a>
    @endif
</div>