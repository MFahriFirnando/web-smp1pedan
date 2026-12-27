{{--
Content status badge (PRD §9.1, §11.6): status is represented by both a
text label and a colour — never colour alone. Colours are toned into
the site palette: neutral for drafts, brand navy for active review,
amber for returned content, emerald for approvals, gold for scheduled,
solid navy for published, outlined neutral for unpublished/archived.

Props:
- status: App\Enums\ContentStatus
--}}
@props(['status'])

@php
    $badgeClasses = match ($status) {
        \App\Enums\ContentStatus::Draft => 'bg-sand-100 text-slate-600',
        \App\Enums\ContentStatus::InReview => 'bg-brand-50 text-brand-700',
        \App\Enums\ContentStatus::NeedsChanges => 'bg-amber-50 text-amber-700',
        \App\Enums\ContentStatus::Approved => 'bg-emerald-50 text-emerald-700',
        \App\Enums\ContentStatus::Scheduled => 'bg-accent-400/15 text-accent-700',
        \App\Enums\ContentStatus::Published => 'bg-brand-600 text-white',
        \App\Enums\ContentStatus::Unpublished => 'bg-white text-slate-500 ring-1 ring-sand-300',
        \App\Enums\ContentStatus::Archived => 'bg-sand-200 text-slate-600',
    };
@endphp

<span class="badge {{ $badgeClasses }}">
    {{ $status->label() }}
</span>