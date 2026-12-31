{{--
Public site footer (PRD §8.1): school identity, verified contact
information, key navigation, and legal links in calm groups. Only
existing verified values are shown; unverified data keeps its notice.
--}}
<footer class="relative isolate mt-20 overflow-hidden border-t border-brand-700 bg-brand-900 text-sand-100">
    <div class="relative z-10">
        @include('components.public.marquee-strip')
    </div>

    {{-- Large wordmark sits blurred behind the footer content. On the home
         page it also scrubs horizontally from the top to the bottom. --}}
    <p class="wordmark" aria-hidden="true" @if (request()->routeIs('home')) data-scrub="wordmark" @endif>SMPN 1 PEDAN</p>

    <div class="container-site relative z-10 grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-12">
        {{-- Identity --}}
        <div class="lg:col-span-5">
            <img src="{{ $school?->logo?->url() ?? asset('images/logo-smp1pedan.png') }}" alt="" class="mb-4 size-20 rounded-2xl bg-white p-2 object-contain" width="48" height="48">
            <h2 class="font-display text-xl font-medium text-white">
                {{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}
            </h2>
            @if (!empty($school?->tagline))
                <p class="mt-2 max-w-sm text-sm leading-relaxed text-sand-200">{{ $school->tagline }}</p>
            @endif
        </div>

        {{-- Contact: only verified data is shown as fact (PRD §2.4) --}}
        <div class="lg:col-span-4">
            <h3 class="text-xs font-semibold uppercase tracking-[0.08em] text-accent-300">Kontak</h3>
            <ul class="mt-4 space-y-2.5 text-sm text-sand-100">
                <li class="flex gap-2">
                    <span class="mt-0.5 shrink-0 text-accent-400" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 21s-7-5.1-7-11a7 7 0 1 1 14 0c0 5.9-7 11-7 11Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </span>
                    @if (!empty($school?->address))
                        <span>{{ $school->address }}</span>
                    @else
                        <span class="text-sand-300">Alamat resmi belum diverifikasi.</span>
                    @endif
                </li>
                <li class="ps-6"><a href="{{ config('sekolah.maps') }}" target="_blank" rel="noopener" class="text-accent-300 underline">Buka di Google Maps</a></li>
                <li class="flex gap-2">
                    <span class="mt-0.5 shrink-0 text-accent-400" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" />
                        </svg>
                    </span>
                    @if (!empty($school?->phone))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $school->phone) }}" class="transition-colors duration-150 hover:text-white">
                            {{ $school->phone }}
                        </a>
                    @else
                        <span class="text-sand-300">Telepon resmi belum diverifikasi.</span>
                    @endif
                </li>
                <li class="flex gap-2">
                    <span class="mt-0.5 shrink-0 text-accent-400" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </span>
                    @if (!empty($school?->email))
                        <a href="mailto:{{ $school->email }}" class="transition-colors duration-150 hover:text-white">
                            {{ $school->email }}
                        </a>
                    @else
                        <span class="text-sand-300">Email resmi belum diverifikasi.</span>
                    @endif
                </li>
                <li class="ps-6"><a href="mailto:{{ config('sekolah.email_lain') }}" class="hover:text-white">{{ config('sekolah.email_lain') }}</a></li>
            </ul>
        </div>

        {{-- Navigation + legal (PRD §8.1) --}}
        <nav class="lg:col-span-3" aria-label="Navigasi footer">
            <h3 class="text-xs font-semibold uppercase tracking-[0.08em] text-accent-300">Jelajahi</h3>
            <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm lg:grid-cols-1">
                @foreach ($navigation ?? collect() as $item)
                    <li>
                        <a href="{{ $item->url }}" target="{{ $item->target }}"
                            class="text-sand-100 transition-colors duration-150 hover:text-white">
                            {{ $item->label }}
                        </a>
                    </li>
                @endforeach
                <li>
                    <a href="{{ route('pages.privacy') }}" class="text-sand-100 transition-colors duration-150 hover:text-white">
                        Kebijakan Privasi
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <div class="relative z-10 border-t border-white/10">
        <div class="container-site flex flex-col gap-2 py-5 text-xs text-sand-300 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}. Seluruh hak cipta dilindungi.</p>
            <a href="{{ route('spmb.show') }}" class="transition-colors duration-150 hover:text-white">
                Penerimaan Siswa Baru (SPMB)
            </a>
        </div>
    </div>
</footer>