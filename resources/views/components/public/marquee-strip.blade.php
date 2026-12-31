{{-- Decorative motto ribbon shown above the footer on every public page. --}}
<div class="home-scrub-ribbon !border-b-0 !py-3" aria-hidden="true">
    <div class="marquee marquee-slow !gap-0">
        @foreach ([1, 2] as $copy)
            <div class="flex shrink-0 items-center">
                @foreach ([1, 2] as $set)
                    <span @class(['home-scrub-ribbon__item !text-xl !gap-3 sm:!text-2xl', 'pe-3 sm:pe-4'])>
                        <span>Belajar</span>
                        <svg width="14" height="14" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" /></svg>
                        <span>Berkarakter</span>
                        <svg width="14" height="14" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" /></svg>
                        <span>Berkarya</span>
                        <svg width="14" height="14" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z" /></svg>
                    </span>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
