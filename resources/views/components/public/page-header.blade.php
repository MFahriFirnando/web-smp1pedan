{{--
Page header with breadcrumb (PRD §6.3, §11.3).

Props:
- title: string
- description?: string|null
- breadcrumb?: array<int, array{label: string, url?: string|null}>
--}}
@props(['title', 'description' => null, 'breadcrumb' => []])

<section class="border-b border-sand-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if ($breadcrumb !== [])
            <nav aria-label="Breadcrumb" class="mb-3 text-sm text-slate-500">
                <ol class="flex flex-wrap items-center gap-1">
                    @foreach ($breadcrumb as $crumb)
                        <li class="flex items-center gap-1">
                            @if (!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-brand-600">{{ $crumb['label'] }}</a>
                            @else
                                <span aria-current="page" class="font-medium text-brand-800">{{ $crumb['label'] }}</span>
                            @endif
                            @if (! $loop->last)
                                <span aria-hidden="true">/</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <h1 class="text-2xl font-bold text-brand-900 sm:text-3xl">{{ $title }}</h1>

        @if ($description)
            <p class="mt-2 max-w-2xl text-slate-600">{{ $description }}</p>
        @endif
    </div>
</section>