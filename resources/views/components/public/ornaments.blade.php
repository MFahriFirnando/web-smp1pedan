@php
    $ring = 'M20 6a14 14 0 1 0 0 28 14 14 0 0 0 0-28';
    $plus = 'M20 6v28M6 20h28';
    $star = 'M20 4l4 12 12 4-12 4-4 12-4-12-12-4 12-4z';
    $penta = 'M20 4l16 12-6 19H10L4 16z';
    $wave = 'M3 22q4-9 9 0t9 0 9 0 7-2';
    $dots = 'M7 7h.1M20 7h.1M33 7h.1M7 20h.1M20 20h.1M33 20h.1M7 33h.1M20 33h.1M33 33h.1';
    $tri = 'M20 7l15 26H5z';
    // [path, left %, top %, px, colour, seconds, show on phones]
    $shapes = [
        [$ring, 4, 8, 64, 'accent-400', 7, true], [$dots, 11, 30, 52, 'brand-300', 9, false],
        [$star, 46, 6, 34, 'accent-300', 5, false], [$plus, 90, 9, 52, 'flame-500', 8, true],
        [$tri, 5, 62, 38, 'flame-500', 6, false], [$wave, 9, 82, 96, 'brand-300', 7, true],
        [$penta, 89, 74, 84, 'grape-500', 10, true], [$star, 94, 46, 28, 'accent-400', 4, false],
        [$ring, 52, 86, 24, 'brand-300', 6, false], [$plus, 40, 80, 22, 'accent-400', 8, false],
    ];
@endphp
<div {{ $attributes->class('pointer-events-none absolute inset-0 overflow-hidden') }} aria-hidden="true">
    @foreach ($shapes as [$path, $x, $y, $size, $color, $time, $small])
        <svg @class(['orn absolute', 'max-sm:hidden' => ! $small]) viewBox="0 0 40 40" width="{{ $size }}" height="{{ $size }}" fill="none" stroke="var(--color-{{ $color }})" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
            style="left: {{ $x }}%; top: {{ $y }}%; --d: {{ $time }}s"><path d="{{ $path }}" /></svg>
    @endforeach
</div>
