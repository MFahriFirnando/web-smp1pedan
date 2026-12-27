{{--
Reusable content card (PRD §8.4): cover image, category label, title,
summary, and date. Used for activities, posts, and programs on listings
and the homepage. Flat surface with a hairline border; the image keeps a
restrained hover zoom.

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

<article class="group card card-hover flex flex-col overflow-hidden">
    <a href="{{ $url }}" class="block overflow-hidden">
        @if ($image)
            <img src="{{ $image->url() }}" alt="{{ $image->alt_text ?: $title }}"
                class="aspect-[16/10] w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                loading="lazy">
        @else
            <div class="flex aspect-[16/10] w-full items-center justify-center bg-brand-50 text-brand-300"
                aria-hidden="true">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="9" cy="9" r="2" />
                    <path d="m21 15-3.5-3.5L9 20" />
                </svg>
            </div>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap items-center gap-2 text-xs">
            @if ($category)
                <span class="badge badge-brand">{{ $category }}</span>
            @endif
            @if ($badge)
                <span class="badge badge-accent">{{ $badge }}</span>
            @endif
            @if ($date)
                <time class="text-slate-500">{{ $date }}</time>
            @endif
        </div>

        <h3 class="mt-2.5 font-display text-lg font-medium leading-snug text-brand-900">
            <a href="{{ $url }}" class="transition-colors duration-150 hover:text-brand-600">{{ $title }}</a>
        </h3>

        @if ($summary)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $summary }}</p>
        @endif

        <a href="{{ $url }}"
            class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-medium text-brand-600 transition-colors duration-150 hover:text-brand-800">
            Baca selengkapnya
            <span aria-hidden="true" class="transition-transform duration-150 group-hover:translate-x-0.5">→</span>
        </a>
    </div>
</article>