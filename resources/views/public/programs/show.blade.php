@extends('layouts.public')

@section('title', $program->title)

@section('content')
    <x-public.page-header
        :title="$program->title"
        :description="$program->summary"
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Program', 'url' => route('programs.index')],
            ['label' => $program->title],
        ]"
    />

    <div class="container-site py-12 sm:py-16">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @if ($program->cover)
                    <div class="mb-6 overflow-hidden rounded-xl">
                        <img src="{{ $program->cover->url() }}" alt="{{ $program->cover->alt_text ?: $program->title }}"
                            class="w-full rounded-xl object-cover transition-transform duration-500 hover:scale-[1.02]" loading="lazy">
                    </div>
                @endif

                @if ($program->description)
                    <div class="prose max-w-none text-slate-700">{!! $program->description !!}</div>
                @endif

                @if ($program->objective)
                    <section class="mt-8">
                        <h2 class="text-lg font-semibold text-brand-900">Tujuan</h2>
                        <p class="mt-2 leading-relaxed text-slate-600">{{ $program->objective }}</p>
                    </section>
                @endif

                @if ($program->outcomes)
                    <section class="mt-8">
                        <h2 class="text-lg font-semibold text-brand-900">Hasil / Bukti</h2>
                        <p class="mt-2 leading-relaxed text-slate-600">{{ $program->outcomes }}</p>
                    </section>
                @endif
            </div>

            <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start" data-reveal="right">
                <div class="sticky-card rounded-xl border border-sand-200 bg-white p-5">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.08em] text-slate-500">Detail Program</h2>
                    <dl class="mt-3 space-y-3 text-sm">
                        <div>
                            <dt class="font-medium text-slate-500">Fase</dt>
                            <dd class="mt-0.5 font-semibold text-brand-900">{{ $program->phase->label() }}</dd>
                        </div>
                        @if ($program->audience)
                            <div>
                                <dt class="font-medium text-slate-500">Peserta sasaran</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $program->audience }}</dd>
                            </div>
                        @endif
                        @if ($program->schedule)
                            <div>
                                <dt class="font-medium text-slate-500">Jadwal / periode</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $program->schedule }}</dd>
                            </div>
                        @endif
                        @if ($program->category)
                            <div>
                                <dt class="font-medium text-slate-500">Kategori</dt>
                                <dd class="mt-0.5 text-slate-700">{{ $program->category->name }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <a href="{{ route('contact.show') }}"
                    class="block rounded-xl bg-brand-600 p-5 text-center text-sm font-semibold text-white hover:bg-brand-700">
                    Tanya soal program ini →
                </a>
            </aside>
        </div>
    </div>
@endsection