{{--
Workflow action buttons (PRD §9.1): rendered per content item; visibility
is a convenience only — every action is re-checked server-side (PRD §12.3).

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
            <button type="submit"
                class="rounded-md bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-700">
                Ajukan Tinjauan
            </button>
        </form>
    @endif

    @if (in_array('approved', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.approve", $content) }}">
            @csrf
            <button type="submit"
                class="rounded-md bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">
                Setujui
            </button>
        </form>
    @endif

    @if (in_array('needs_changes', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.request-changes", $content) }}">
            @csrf
            <button type="submit"
                class="rounded-md bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-600">
                Minta Perubahan
            </button>
        </form>
    @endif

    @if (in_array('published', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.publish", $content) }}">
            @csrf
            <button type="submit"
                class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                Terbitkan
            </button>
        </form>
    @endif

    @if (in_array('unpublished', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.unpublish", $content) }}">
            @csrf
            <button type="submit"
                class="rounded-md bg-zinc-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-zinc-600">
                Tarik dari Publik
            </button>
        </form>
    @endif

    @if (in_array('archived', $content::WORKFLOW_TRANSITIONS[$status->value] ?? [], true))
        <form method="POST" action="{{ route("admin.content.{$prefix}.archive", $content) }}">
            @csrf
            <button type="submit"
                class="rounded-md bg-stone-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-stone-600">
                Arsipkan
            </button>
        </form>
    @endif

    {{-- Preview link for unpublished content (PRD §7.4): signed URL --}}
    @if ($status !== \App\Enums\ContentStatus::Published)
        <a href="{{ \App\Http\Controllers\PreviewController::urlFor($previewType, $content->getKey()) }}"
            target="_blank" rel="noopener"
            class="rounded-md border border-sand-300 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-sand-100">
            Pratinjau ↗
        </a>
    @endif
</div>