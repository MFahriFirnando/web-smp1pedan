{{--
Public site header (PRD §8.1): compact, editorial, with school identity,
CMS-driven navigation, a current-page state, accessible dropdowns, and a
polished mobile drawer. Navigation data and destinations are unchanged.
--}}
@php
    /* Current-page detection for the active navigation state (PRD §8.1).
       Compares CMS menu URLs against the request path; external links
       are never marked active. */
    $currentPath = '/'.ltrim(request()->path(), '/');
    $isNavActive = function (?string $url) use ($currentPath): bool {
        if (blank($url) || preg_match('#^https?://#i', $url)) {
            return false;
        }
        $path = '/'.ltrim($url, '/');

        return $currentPath === $path || str_starts_with($currentPath, rtrim($path, '/').'/');
    };
@endphp

<header data-sticky-header
    class="sticky top-0 z-40 border-b border-sand-200 bg-white transition-shadow duration-200">
    <div class="container-site flex items-center justify-between gap-4 py-3">
        {{-- School identity: logo + name (PRD §8.1) --}}
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            @if (isset($school) && $school?->logo)
                <img src="{{ $school->logo->url() }}" alt="Logo {{ $school->official_name }}"
                    class="h-11 w-11 rounded-lg object-cover" width="44" height="44">
            @else
                <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-brand-800 font-display text-sm font-medium text-white"
                    aria-hidden="true">SMP</span>
            @endif
            <span class="leading-tight">
                <span class="block font-display text-base font-medium text-brand-900 sm:text-lg">
                    {{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}
                </span>
                @if (!empty($school?->tagline))
                    <span class="mt-0.5 block text-xs text-slate-500">{{ $school->tagline }}</span>
                @endif
            </span>
        </a>

        {{-- Desktop navigation: CMS-driven, max 7 top-level items --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($navigation ?? collect() as $item)
                @if ($item->children->isNotEmpty())
                    <div class="relative" data-dropdown>
                        <button type="button" data-dropdown-button aria-expanded="false" aria-haspopup="true"
                            class="{{ 'btn btn-ghost'.($isNavActive($item->url) ? ' text-brand-900' : '') }}">
                            {{ $item->label }}
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5" aria-hidden="true" class="dropdown-chevron ms-0.5">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div data-dropdown-panel
                            class="invisible absolute start-0 top-full z-50 mt-1 min-w-48 rounded-xl border border-sand-200 bg-white py-1.5 opacity-0 shadow-[0_8px_24px_rgba(15,31,48,0.08)] transition duration-150">
                            @foreach ($item->children as $child)
                                <a href="{{ $child->url }}" target="{{ $child->target }}"
                                    class="{{ 'block px-4 py-2 text-sm text-slate-600 transition-colors duration-150 hover:bg-brand-50 hover:text-brand-800'.($isNavActive($child->url) ? ' font-medium text-brand-800' : '') }}">
                                    {{ $child->label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item->url }}" target="{{ $item->target }}"
                        class="{{ 'btn btn-ghost relative'.($isNavActive($item->url) ? ' text-brand-900' : '') }}">
                        {{ $item->label }}
                        @if ($isNavActive($item->url))
                            <span aria-hidden="true"
                                class="absolute inset-x-4 -bottom-0.5 h-0.5 rounded-full bg-accent-400"></span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            {{-- Visually distinct SPMB CTA (PRD §8.7) --}}
            <a href="{{ route('spmb.show') }}" class="btn btn-accent hidden sm:inline-flex">
                SPMB
            </a>

            {{-- Mobile drawer toggle (PRD §8.1) --}}
            <button type="button" data-drawer-toggle aria-expanded="false" aria-controls="drawer-navigasi"
                class="rounded-lg p-2.5 text-brand-800 transition-colors duration-150 hover:bg-brand-50 lg:hidden">
                <span class="sr-only">Buka menu navigasi</span>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                    aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h10" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile navigation drawer: full-height panel; JS adds the backdrop,
         scroll lock, focus trap, and focus restoration (PRD §8.1, §11) --}}
    <div id="drawer-navigasi" data-drawer
        class="fixed inset-y-0 end-0 z-50 hidden w-80 max-w-[85vw] flex-col border-s border-sand-200 bg-white lg:hidden"
        role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div class="flex items-center justify-between border-b border-sand-200 px-5 py-4">
            <span class="font-display text-base font-medium text-brand-900">
                {{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}
            </span>
            <button type="button" data-drawer-close aria-label="Tutup menu"
                class="rounded-lg p-2 text-slate-500 transition-colors duration-150 hover:bg-sand-100 hover:text-brand-800">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                    aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Navigasi seluler">
            <ul class="space-y-1">
                @foreach ($navigation ?? collect() as $item)
                    <li>
                        <a href="{{ $item->url }}" target="{{ $item->target }}"
                            class="{{ 'block rounded-lg px-3 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-brand-50'.($isNavActive($item->url) ? ' bg-brand-50 text-brand-900' : ' text-slate-700') }}">
                            {{ $item->label }}
                        </a>
                        @if ($item->children->isNotEmpty())
                            <ul class="ms-3 mt-0.5 space-y-0.5 border-s border-sand-200 ps-3">
                                @foreach ($item->children as $child)
                                    <li>
                                        <a href="{{ $child->url }}" target="{{ $child->target }}"
                                            class="{{ 'block rounded-lg px-3 py-2 text-sm transition-colors duration-150 hover:bg-brand-50'.($isNavActive($child->url) ? ' font-medium text-brand-800' : ' text-slate-500') }}">
                                            {{ $child->label }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="border-t border-sand-200 p-4">
            <a href="{{ route('spmb.show') }}" class="btn btn-accent w-full">
                Informasi SPMB
            </a>
        </div>
    </div>
</header>