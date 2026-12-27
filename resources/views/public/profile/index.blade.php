@extends('layouts.public')

@section('title', 'Profil Sekolah')

@section('content')
    <x-public.page-header
        title="Profil Sekolah"
        description="Mengenal SMP Negeri 1 Pedan: sejarah, visi dan misi, identitas sekolah, struktur organisasi, dan fasilitas."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil'],
        ]"
    />

    <div class="container-site py-12 sm:py-16">
        {{-- Profile destinations as a numbered editorial table of
             contents — structure without a repeated card grid. --}}
        <nav aria-label="Halaman profil sekolah">
            <ol class="card divide-y divide-sand-100 overflow-hidden">
                @foreach ([
                    ['label' => 'Sejarah', 'url' => route('profile.sejarah'), 'text' => 'Perjalanan dan sejarah berdirinya sekolah.'],
                    ['label' => 'Visi & Misi', 'url' => route('profile.visi-misi'), 'text' => 'Arah dan tujuan pendidikan sekolah.'],
                    ['label' => 'Identitas Sekolah', 'url' => route('profile.identitas'), 'text' => 'Data identitas dan fakta resmi sekolah.'],
                    ['label' => 'Struktur Organisasi', 'url' => route('profile.struktur'), 'text' => 'Susunan pimpinan dan tata kelola sekolah.'],
                    ['label' => 'Guru & Staf', 'url' => route('profile.guru-staf'), 'text' => 'Tenaga pendidik dan kependidikan.'],
                    ['label' => 'Fasilitas', 'url' => route('profile.fasilitas'), 'text' => 'Sarana dan prasarana pembelajaran.'],
                ] as $item)
                    <li>
                        <a href="{{ $item['url'] }}"
                            class="group flex items-baseline gap-5 px-5 py-5 transition-colors duration-150 hover:bg-brand-50/60 sm:gap-8 sm:px-8">
                            <span class="font-display text-sm font-medium text-accent-600" aria-hidden="true">
                                {{ str_pad((string) $loop->index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-display text-lg font-medium text-brand-900 transition-colors duration-150 group-hover:text-brand-600">
                                    {{ $item['label'] }}
                                </span>
                                <span class="mt-1 block text-sm text-slate-600">{{ $item['text'] }}</span>
                            </span>
                            <span aria-hidden="true"
                                class="shrink-0 text-brand-400 transition-transform duration-150 group-hover:translate-x-0.5">→</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </nav>

        {{-- Profile page body + sections (PRD §6.3) --}}
        @if (isset($sections) && $sections->isNotEmpty())
            <div class="mt-12 space-y-4">
                @foreach ($sections as $section)
                    <x-public.section :section="$section" />
                @endforeach
            </div>
        @endif
    </div>
@endsection