<section class="bg-white" aria-labelledby="kehidupan">
    <div class="container-site py-20 sm:py-28">
        <h2 id="kehidupan" class="text-section max-w-xl">Hari-hari di sekolah</h2>
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            <x-public.photo file="kegiatan-1.jpg" alt="Siswa belajar di kelas" data-reveal="zoom" class="aspect-[4/3] rounded-3xl md:col-span-2 md:row-span-2 md:aspect-auto" />
            <x-public.photo file="kegiatan-2.jpg" alt="Kegiatan ekstrakurikuler" data-reveal="zoom" class="aspect-[4/3] rounded-3xl" />
            <x-public.photo file="kegiatan-3.jpg" alt="Upacara di halaman sekolah" data-reveal="zoom" class="aspect-[4/3] rounded-3xl" />
        </div>
    </div>
</section>
<section class="bg-sand-50" aria-labelledby="arah">
    <div class="container-site py-20 sm:py-28">
        <h2 id="arah" class="text-section text-center">Tumbuh dalam tiga hal</h2>
        <ol class="mx-auto mt-10 max-w-3xl space-y-6">
            @foreach ([['Belajar', 'Memahami pelajaran lewat tanya jawab, latihan, dan praktik.', 'bg-brand-700 text-white'], ['Berkarakter', 'Membiasakan disiplin, jujur, dan saling menghormati.', 'bg-accent-400 text-brand-900'], ['Berkarya', 'Mencoba seni, olahraga, dan organisasi sesuai minat.', 'bg-flame-500 text-white']] as [$title, $copy, $tone])
                <li class="sticky-card sticky rounded-3xl p-8 sm:p-12 {{ $tone }}" style="top: {{ 6 + $loop->index * 1.5 }}rem">
                    <span class="mb-5 block font-display text-sm font-bold tracking-[0.18em] opacity-70" aria-hidden="true">0{{ $loop->iteration }}</span>
                    <h3 class="text-3xl font-bold !text-inherit">{{ $title }}</h3>
                    <p class="mt-3 max-w-md text-lg">{{ $copy }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
