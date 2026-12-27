@props(['file', 'alt'])
<div {{ $attributes->class('relative overflow-hidden bg-brand-700') }}>
    @if (is_file(public_path("images/$file")))
        <img src="{{ asset("images/$file") }}" alt="{{ $alt }}" class="absolute inset-0 size-full object-cover">
    @else
        <div class="ruled-panel absolute inset-0 grid place-items-center">
            <img src="{{ asset('images/logo-smp1pedan.png') }}" alt="" class="w-28">
        </div>
    @endif
</div>
