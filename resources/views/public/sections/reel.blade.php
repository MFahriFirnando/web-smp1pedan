<section class="ruled-panel relative overflow-hidden bg-brand-900 text-white" aria-labelledby="reel">
    <x-public.ornaments class="opacity-40" data-scrub="orn" />
    <div class="container-site relative py-20 sm:py-28">
        <h2 id="reel" class="text-section !text-white">Pilih tempatmu bertumbuh</h2>
        <p class="mt-4 max-w-lg text-brand-100">Geser untuk melihat organisasi dan ekstrakurikuler.</p>
        <ul class="reel mt-8" tabindex="0" aria-label="Daftar organisasi dan ekstrakurikuler">
            @foreach (config('organisasi') as $item)
                <li>
                    <a href="{{ route('organisasi') }}#{{ $item['slug'] }}" class="glass block h-full overflow-hidden rounded-3xl">
                        <x-public.photo :file="$item['slug'].'.jpg'" alt="" class="aspect-[4/3]" />
                        <span class="block p-5">
                            <span class="block text-xl font-extrabold">{{ $item['name'] }}</span>
                            <span class="mt-1 block text-sm text-brand-100">{{ $item['full'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
