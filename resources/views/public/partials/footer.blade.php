{{--
Public site footer (PRD §6.11, §11.4): address, contact, navigation,
social links, and legal links. Unverified contact data shows a
placeholder marker instead of invented facts.
--}}
<footer class="mt-16 border-t border-sand-200 bg-brand-900 text-sand-100">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3">
        {{-- Identity --}}
        <div>
            <h2 class="text-lg font-bold text-white">{{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}</h2>
            @if (!empty($school?->tagline))
                <p class="mt-2 text-sm text-sand-200">{{ $school->tagline }}</p>
            @endif
            @if (!($school?->isVerified() ?? false))
                <p class="mt-3 inline-block rounded bg-white/10 px-2 py-1 text-xs text-sand-200">
                    Data sekolah belum terverifikasi — mohon diganti dengan informasi resmi.
                </p>
            @endif
        </div>

        {{-- Contact: only verified data is shown as fact (PRD §2.4) --}}
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-sand-300">Kontak</h3>
            <ul class="mt-3 space-y-2 text-sm">
                <li>
                    @if (!empty($school?->address))
                        {{ $school->address }}
                    @else
                        <span class="text-sand-300">Alamat resmi belum diverifikasi.</span>
                    @endif
                </li>
                <li>
                    @if (!empty($school?->phone))
                        <a href="tel:{{ $school->phone }}" class="hover:text-white">{{ $school->phone }}</a>
                    @else
                        <span class="text-sand-300">Telepon resmi belum diverifikasi.</span>
                    @endif
                </li>
                <li>
                    @if (!empty($school?->email))
                        <a href="mailto:{{ $school->email }}" class="hover:text-white">{{ $school->email }}</a>
                    @else
                        <span class="text-sand-300">Email resmi belum diverifikasi.</span>
                    @endif
                </li>
            </ul>
        </div>

        {{-- Navigation + legal (PRD §5.3) --}}
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-sand-300">Navigasi</h3>
            <ul class="mt-3 grid grid-cols-2 gap-2 text-sm">
                @foreach ($navigation ?? collect() as $item)
                    <li>
                        <a href="{{ $item->url }}" target="{{ $item->target }}" class="hover:text-white">{{ $item->label }}</a>
                    </li>
                @endforeach
                <li><a href="{{ route('pages.privacy') }}" class="hover:text-white">Kebijakan Privasi</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-4 text-center text-xs text-sand-300">
        &copy; {{ now()->year }} {{ $school?->official_name ?? 'SMP Negeri 1 Pedan' }}. Seluruh hak cipta dilindungi.
    </div>
</footer>