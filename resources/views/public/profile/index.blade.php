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

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['label' => 'Sejarah', 'url' => route('profile.sejarah'), 'text' => 'Perjalanan dan sejarah berdirinya sekolah.'],
                ['label' => 'Visi & Misi', 'url' => route('profile.visi-misi'), 'text' => 'Arah dan tujuan pendidikan sekolah.'],
                ['label' => 'Identitas Sekolah', 'url' => route('profile.identitas'), 'text' => 'Data identitas dan fakta resmi sekolah.'],
                ['label' => 'Struktur Organisasi', 'url' => route('profile.struktur'), 'text' => 'Susunan pimpinan dan tata kelola sekolah.'],
                ['label' => 'Guru & Staf', 'url' => route('profile.guru-staf'), 'text' => 'Tenaga pendidik dan kependidikan.'],
                ['label' => 'Fasilitas', 'url' => route('profile.fasilitas'), 'text' => 'Sarana dan prasarana pembelajaran.'],
            ] as $card)
                <a href="{{ $card['url'] }}"
                    class="rounded-xl border border-sand-200 bg-white p-6 transition hover:border-brand-300 hover:shadow-md">
                    <h2 class="font-semibold text-brand-900">{{ $card['label'] }}</h2>
                    <p class="mt-2 text-sm text-slate-600">{{ $card['text'] }}</p>
                </a>
            @endforeach
        </div>

        {{-- Profile page body + sections (PRD §6.3) --}}
        @if (isset($sections) && $sections->isNotEmpty())
            <div class="mt-10 space-y-4">
                @foreach ($sections as $section)
                    <x-public.section :section="$section" />
                @endforeach
            </div>
        @endif
    </div>
@endsection