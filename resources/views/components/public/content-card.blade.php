{{--
Reusable content card (PRD §6.7, §6.8, §11.3): cover image, category
label, title, summary, and date. Used for activities, posts, and
announcements on listings and the homepage.

Props:
- title: string
- url: string
- summary?: string|null
- date?: string|null (already formatted)
- category?: string|null
- image?: App\Models\Media|null
- badge?: string|null (e.g. priority label)
--}}
@props([
    'title',
    'url',
    'summary' => null,
    'date' => null,
    'category' => null,
    'image' => null,
    'badge' => null,
])

<article class="group flex flex-col overflow-hidden rounded-xl border border-sand-200 bg-white shadow-sm transition hover:shadow-md">
    <a href="{{ $url }}" class="block">
        @if ($image)
            <img src="{{ $image->url() }}" alt="{{ $image->alt_text ?: $title }}"
                class="h-44 w-full object-cover transition group-hover:scale-[1.02]"
                loading="lazy">
        @else
            <div class="flex h-44 w-full items-center justify-center bg-brand-50 text-brand-300" aria-hidden="true">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="9" cy="9" r="2" />
                    <path d="m21 15-3.5-3.5L9 20" />
                </svg>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col gap-2 p-4">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            @if ($category)
                <span class="rounded-full bg-brand-50 px-2 py-0.5 font-medium text-brand-700">{{ $category }}</span>
            @endif
            @if ($badge)
                <span class="rounded-full bg-accent-400/20 px-2 py-0.5 font-medium text-accent-600">{{ $badge }}</span>
            @endif
            @if ($date)
                <time class="text-slate-500">{{ $date }}</time>
            @endif
        </div>

        <h3 class="font-semibold leading-snug text-brand-900">
            <a href="{{ $url }}" class="hover:text-brand-600">{{ $title }}</a>
        </h3>

        @if ($summary)
            <p class="line-clamp-3 text-sm text-slate-600">{{ $summary }}</p>
        @endif

        <a href="{{ $url }}" class="mt-auto inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-800">
            Baca selengkapnya
            <span aria-hidden="true">→</span>
        </a>
    </div>
</article>