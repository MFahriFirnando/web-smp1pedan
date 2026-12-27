{{--
Content status badge (PRD §9.1, §11.6): status is represented by both a
text label and a colour — never colour alone.

Props:
- status: App\Enums\ContentStatus
--}}
@props(['status'])

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $status->badgeClass() }}">
    {{ $status->label() }}
</span>