@extends('layouts.public')

@section('title', 'Keunggulan Sekolah')

@section('content')
    <x-public.page-header
        title="Keunggulan Sekolah"
        description="Hal-hal yang menjadi keunggulan SMP Negeri 1 Pedan bagi peserta didik."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Keunggulan'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        {{-- Advantage records are page sections (PRD §10.1 decision). --}}
        @if ($sections->isNotEmpty())
            <div class="space-y-4">
                @foreach ($sections as $section)
                    <x-public.section :section="$section" />
                @endforeach
            </div>
        @else
            <div class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center">
                <p class="text-slate-500">
                    Daftar keunggulan belum tersedia.
                    <em class="block mt-1 text-sm text-slate-400">Data belum terverifikasi — klaim keunggulan tidak boleh disajikan sebagai fakta sebelum dikonfirmasi sekolah (PRD §2.4).</em>
                </p>
            </div>
        @endif
    </div>
@endsection