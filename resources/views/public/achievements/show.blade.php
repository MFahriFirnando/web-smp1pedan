@extends('layouts.public')

@section('title', $achievement->title)

@section('content')
    <x-public.page-header
        :title="$achievement->title"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Prestasi', 'url' => route('achievements.index')],
            ['label' => $achievement->title],
        ]"
    />

    <div class="container-site py-12 sm:py-16">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($achievement->description)
                    <p class="leading-relaxed text-slate-700">{{ $achievement->description }}</p>
                @endif

                @if ($achievement->evidence)
                    <figure class="mt-6 overflow-hidden rounded-xl" data-reveal="zoom">
                        <img src="{{ $achievement->evidence->url() }}"
                            alt="{{ $achievement->evidence->alt_text ?: 'Bukti prestasi: '.$achievement->title }}"
                            class="w-full rounded-xl object-cover transition-transform duration-500 hover:scale-[1.02]" loading="lazy"
                            data-lightbox="{{ $achievement->evidence->url() }}"
                            data-lightbox-caption="{{ $achievement->evidence->alt_text ?: $achievement->title }}">
                        @if ($achievement->evidence->caption)
                            <figcaption class="mt-2 text-sm text-slate-500">{{ $achievement->evidence->caption }}</figcaption>
                        @endif
                    </figure>
                @endif
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start" data-reveal="right">
                <div class="sticky-card rounded-xl border border-sand-200 bg-white p-5">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Detail Prestasi</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div>
                            <dt class="font-medium text-slate-500">Tingkat</dt>
                            <dd class="mt-0.5 font-semibold text-brand-900">{{ $achievement->level->label() }}</dd>
                        </div>
                        @if ($achievement->recipient)
                            <div>
                                <dt class="font-medium text-slate-500">Penerima / tim</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $achievement->recipient }}</dd>
                            </div>
                        @endif
                        @if ($achievement->event_name)
                            <div>
                                <dt class="font-medium text-slate-500">Kompetisi / acara</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $achievement->event_name }}</dd>
                            </div>
                        @endif
                        @if ($achievement->organizer)
                            <div>
                                <dt class="font-medium text-slate-500">Penyelenggara</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $achievement->organizer }}</dd>
                            </div>
                        @endif
                        @if ($achievement->award_rank)
                            <div>
                                <dt class="font-medium text-slate-500">Perolehan</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $achievement->award_rank }}</dd>
                            </div>
                        @endif
                        @if ($achievement->achieved_on)
                            <div>
                                <dt class="font-medium text-slate-500">Tanggal perolehan</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $achievement->achieved_on->translatedFormat('d F Y') }}</dd>
                            </div>
                        @endif
                        @if ($achievement->year)
                            <div>
                                <dt class="font-medium text-slate-500">Tahun</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $achievement->year }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="font-medium text-slate-500">Status verifikasi</dt>
                            <dd class="mt-0.5">
                                @if ($achievement->isVerified())
                                    <span class="badge badge-success">Terverifikasi</span>
                                @else
                                    <span class="badge badge-warning">Belum terverifikasi</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                @if ($achievement->relatedActivity)
                    <a href="{{ route('activities.show', $achievement->relatedActivity) }}"
                        class="mt-4 block rounded-xl border border-sand-200 bg-white p-4 text-sm text-slate-600 hover:border-brand-300">
                        Kegiatan terkait: <span class="font-medium text-brand-800">{{ $achievement->relatedActivity->title }}</span> →
                    </a>
                @endif

                @if ($achievement->relatedProgram)
                    <a href="{{ route('programs.show', $achievement->relatedProgram) }}"
                        class="mt-3 block rounded-xl border border-sand-200 bg-white p-4 text-sm text-slate-600 hover:border-brand-300">
                        Program terkait: <span class="font-medium text-brand-800">{{ $achievement->relatedProgram->title }}</span> →
                    </a>
                @endif
            </aside>
        </div>
    </div>
@endsection