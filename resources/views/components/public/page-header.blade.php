@props(['title', 'description' => null, 'breadcrumb' => [], 'eyebrow' => null])
<section class="ruled-panel relative overflow-hidden bg-brand-800 text-white">
    <div class="pentagon absolute -end-10 -bottom-16 size-64 bg-white/10" aria-hidden="true"></div>
    <div class="container-site relative py-14 sm:py-20">
        @if ($breadcrumb !== [])
            <nav aria-label="Breadcrumb" class="mb-5 text-sm text-brand-200">
                <ol class="flex flex-wrap gap-2">
                    @foreach ($breadcrumb as $crumb)
                        <li>
                            @if (!empty($crumb['url']))
                                <a href="{{ $crumb['url'] }}" class="hover:text-white">{{ $crumb['label'] }}</a> <span aria-hidden="true">/</span>
                            @else
                                <span aria-current="page" class="text-white">{{ $crumb['label'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
        <h1 class="text-title max-w-3xl !font-bold !text-white">{{ $title }}</h1>
        @if ($description)
            <p class="mt-4 max-w-2xl text-lg text-brand-100">{{ $description }}</p>
        @endif
    </div>
</section>
