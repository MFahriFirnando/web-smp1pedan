@php
    $path = request()->path() === '/' ? 'beranda' : request()->path();
    $folder = public_path("images/halaman/$path");
    $photos = preg_match('~^[a-z0-9_\-/]+$~i', $path) && is_dir($folder)
        ? collect(\Illuminate\Support\Facades\File::files($folder))->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
        : collect();
@endphp
@if ($photos->isNotEmpty())
    <section aria-label="Foto">
        <ul class="container-site grid gap-4 py-16 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($photos as $photo)
                <li><img src="{{ asset("images/halaman/$path/".$photo->getFilename()) }}" alt="{{ \Illuminate\Support\Str::headline($photo->getFilenameWithoutExtension()) }}" loading="lazy" class="aspect-[4/3] w-full rounded-3xl object-cover"></li>
            @endforeach
        </ul>
    </section>
@endif
