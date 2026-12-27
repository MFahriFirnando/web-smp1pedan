{{--
Public site header (PRD §6.2, §11.4): school logo, name, primary
navigation with dropdowns, mobile drawer, and a visually distinct SPMB
CTA. Sticky behaviour must not consume excessive mobile space.
--}}
<header class="sticky top-0 z-40 border-b border-sand-200 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
        {{-- School identity (PRD §6.3): logo + name, placeholder-safe --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if (isset($school) && $school?->logo)
                <img src="{{ $school->logo->url() }}" alt="Logo {{ $school->official_name }}" class="h-10 w-10 rounded-full object-cover">
            @else
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-600 font-bold text-white" aria-hidden="true">SMP</span>
            @endif
            <span class="leading-tight">
                <span class="block font-bold text-brand-800">{{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}</span>
                @if (!empty($school?->tagline))
                    <span class="block text-xs text-slate-500">{{ $school->tagline }}</span>
                @endif
            </span>
        </a>

        {{-- Desktop navigation: max 7 top-level items (PRD §5.3) --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
            @foreach ($navigation ?? collect() as $item)
                @if ($item->children->isNotEmpty())
                    <div class="group relative">
                        <button type="button"
                            class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700"
                            aria-haspopup="true">
                            {{ $item->label }}
                        </button>
                        <div class="invisible absolute left-0 top-full z-50 min-w-44 rounded-lg border border-sand-200 bg-white py-2 opacity-0 shadow-lg transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                            @foreach ($item->children as $child)
                                <a href="{{ $child->url }}" target="{{ $child->target }}"
                                    class="block px-4 py-2 text-sm text-slate-600 hover:bg-brand-50 hover:text-brand-700">
                                    {{ $child->label }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $item->url }}" target="{{ $item->target }}"
                        class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-brand-50 hover:text-brand-700">
                        {{ $item->label }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            {{-- Visually distinct SPMB CTA (PRD §5.3, §6.10) --}}
            <a href="{{ route('spmb.show') }}"
                class="hidden rounded-full bg-accent-400 px-4 py-2 text-sm font-semibold text-brand-900 hover:bg-accent-300 sm:inline-block">
                SPMB
            </a>

            {{-- Mobile drawer toggle with visible close control (PRD §11.4) --}}
            <button type="button" data-drawer-toggle aria-expanded="false" aria-controls="drawer-navigasi"
                class="rounded-md p-2 text-brand-700 hover:bg-brand-50 lg:hidden">
                <span class="sr-only">Buka menu navigasi</span>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile navigation drawer: full-height, keyboard-focusable (PRD §11.4) --}}
    <div id="drawer-navigasi" data-drawer
        class="fixed inset-y-0 right-0 z-50 hidden w-72 flex-col border-l border-sand-200 bg-white p-4 shadow-xl lg:hidden"
        role="dialog" aria-label="Menu navigasi">
        <div class="mb-4 flex items-center justify-between">
            <span class="font-semibold text-brand-800">Menu</span>
            <button type="button" data-drawer-close aria-label="Tutup menu"
                class="rounded-md p-2 text-slate-500 hover:bg-sand-100">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
        <nav class="flex flex-1 flex-col gap-1 overflow-y-auto" aria-label="Navigasi seluler">
            @foreach ($navigation ?? collect() as $item)
                <a href="{{ $item->url }}" target="{{ $item->target }}"
                    class="rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-brand-50">
                    {{ $item->label }}
                </a>
                @foreach ($item->children as $child)
                    <a href="{{ $child->url }}" target="{{ $child->target }}"
                        class="rounded-md px-6 py-1.5 text-sm text-slate-500 hover:bg-brand-50">
                        {{ $child->label }}
                    </a>
                @endforeach
            @endforeach
            <a href="{{ route('spmb.show') }}"
                class="mt-2 rounded-full bg-accent-400 px-4 py-2 text-center text-sm font-semibold text-brand-900">
                SPMB
            </a>
        </nav>
    </div>
</header>