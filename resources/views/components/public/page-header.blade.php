{{--
Page header with breadcrumb (PRD §8.3–§8.5): editorial page title,
concise introduction, and a quiet breadcrumb trail.

Props:
- title: string
- description?: string|null
- breadcrumb?: array<int, array{label: string, url?: string|null}>
- eyebrow?: string|null (compact label above the title)
--}}
@props(['title', 'description' => null, 'breadcrumb' => [], 'eyebrow' => null])

<section class="border-b border-sand-200 bg-white">
    <div class="container-site py-10 sm:py-14">
        @if ($breadcrumb !== [])
            <nav aria-label="Breadcrumb" class="mb-4 text-sm text-slate-500">
                <ol class="flex flex-wrap items-center gap-1.5">
                    @foreach ($breadcrumb as $crumb)
                        <li class="flex items-center gap-1.5">
                            @if (!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}"
                                    class="transition-colors duration-150 hover:text-brand-600">{{ $crumb['label'] }}</a>
                            @else
                                <span aria-current="page" class="font-medium text-brand-800">{{ $crumb['label'] }}</span>
                            @endif
                            @if (! $loop->last)
                                <span aria-hidden="true" class="text-sand-400">/</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        @if ($eyebrow)
            <p class="eyebrow mb-3">{{ $eyebrow }}</p>
        @endif

        <h1 class="text-title max-w-3xl">{{ $title }}</h1>

        @if ($description)
            <p class="mt-3 max-w-2xl text-base leading-relaxed text-slate-600">{{ $description }}</p>
        @endif
    </div>
</section>