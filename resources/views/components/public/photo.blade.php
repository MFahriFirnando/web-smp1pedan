@props(['file', 'alt'])
@php
    $key = pathinfo($file, PATHINFO_FILENAME);
    $icons = [
        'osis' => ['M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 10a7 7 0 0 1 14 0M16 4a4 4 0 0 1 0 7m2 3a7 7 0 0 1 4 7', 'bg-brand-600'],
        'pramuka' => ['M2 20 12 4l10 16H2Zm10-8-5 8m5-8 5 8', 'bg-accent-600'],
        'pmr' => ['M9 3h6v6h6v6h-6v6H9v-6H3V9h6z', 'bg-flame-500'],
        'pks' => ['M12 3 4 6v6c0 5 4 8 8 9 4-1 8-4 8-9V6zM8 12l3 3 5-6', 'bg-grape-500'],
        'basket' => ['M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20ZM2 12h20M12 2v20M5 5c4 3 4 11 0 14M19 5c-4 3-4 11 0 14', 'bg-brand-800'],
        'kegiatan-1' => ['M3 5c4-2 7-1 9 1 2-2 5-3 9-1v14c-4-2-7-1-9 1-2-2-5-3-9-1zM12 6v14', 'bg-brand-700'],
        'kegiatan-2' => ['M9 18V5l11-2v13M9 18a3 3 0 1 1-3-3 3 3 0 0 1 3 3Zm11-2a3 3 0 1 1-3-3 3 3 0 0 1 3 3Z', 'bg-grape-500'],
        'kegiatan-3' => ['M5 22V3m0 1h13l-3 4 3 4H5', 'bg-flame-500'],
    ];
    [$icon, $tone] = $icons[$key] ?? ['M12 3 3 8l9 5 9-5z', 'bg-brand-700'];
@endphp
<div {{ $attributes->class(['relative overflow-hidden', $tone]) }}>
    @php $found = collect(['jpg', 'jpeg', 'png', 'webp'])->map(fn ($e) => "$key.$e")->first(fn ($f) => is_file(public_path("images/$f"))); @endphp
    @if ($found)
        <img src="{{ asset("images/$found") }}?v={{ filemtime(public_path("images/$found")) }}" alt="{{ $alt }}" class="absolute inset-0 size-full object-cover">
    @elseif ($key === 'hero')
        <svg viewBox="0 0 400 400" preserveAspectRatio="xMidYMax slice" class="absolute inset-0 size-full" role="img" aria-label="Ilustrasi gedung sekolah">
            <path fill="#a5f0dc" d="M0 0h400v400H0z"/>
            <circle cx="290" cy="125" r="34" fill="#ffb224"/>
            <path fill="#fff" d="M70 130a18 18 0 0 1 34-8 16 16 0 0 1 22 18H74zM250 180a14 14 0 0 1 28-6 12 12 0 0 1 16 14h-42z"/>
            <path fill="#0d675d" d="M0 300q100-60 200-20t200-20v140H0z"/>
            <path fill="#fff" d="M80 230h240v110H80zM155 190h90v40h-90z"/>
            <path fill="#ff5747" d="M66 232l24-30h66v30zm268 0-24-30h-66v30zM142 192l58-42 58 42z"/>
            <path fill="#0b4440" d="M182 290h36v50h-36zM98 250h28v26H98zm42 0h28v26h-28zm92 0h28v26h-28zm42 0h28v26h-28zM98 294h28v26H98zm42 0h28v26h-28zm92 0h28v26h-28zm42 0h28v26h-28z"/>
            <circle cx="200" cy="208" r="12" fill="#ffb224"/>
            <path stroke="#06282a" stroke-width="4" d="M200 150V80"/>
            <path fill="#e11d2e" d="M202 82h44v14h-44z"/><path fill="#fff" d="M202 96h44v14h-44z"/>
            <path stroke="#8a5200" stroke-width="8" d="M50 345v-45M350 345v-45"/>
            <circle cx="50" cy="285" r="28" fill="#12a38d"/><circle cx="350" cy="285" r="28" fill="#12a38d"/>
            <path fill="#ffd579" d="M0 340h400v60H0z"/><path fill="#fff" d="M182 340h36l30 60h-96z"/>
        </svg>
    @else
        <div class="ruled-panel absolute inset-0 grid place-items-center">
            <svg viewBox="0 0 24 24" class="w-2/5 max-w-32 text-white" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
        </div>
    @endif
</div>
