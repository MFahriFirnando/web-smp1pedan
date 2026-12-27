@extends('layouts.public')

@section('title', 'SPMB — Penerimaan Siswa Baru')

@section('content')
    {{-- SPMB hub (PRD §6.10): CMS-driven admission information, not a
         full PPDB engine. Unverified data is marked as placeholder. --}}
    <x-public.page-header
        title="SPMB — Penerimaan Siswa Baru"
        description="Informasi penerimaan peserta didik baru SMP Negeri 1 Pedan: jadwal, persyaratan, dan tautan pendaftaran."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'SPMB'],
        ]"
    />

    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @if ($page)
            @if ($page->body)
                <div class="prose max-w-3xl text-slate-700">{!! $page->body !!}</div>
            @endif

            @foreach ($page->sections as $section)
                <x-public.section :section="$section" />
            @endforeach
        @else
            <div class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center">
                <p class="text-slate-500">
                    Konten SPMB belum tersedia.
                    <em class="block mt-1 text-sm text-slate-400">Data belum terverifikasi — mohon diganti dengan informasi resmi sekolah.</em>
                </p>
            </div>
        @endif

        {{-- Contact CTA (PRD §6.10, §6.11) --}}
        <div class="mt-10 rounded-2xl bg-brand-700 p-8 text-center text-white">
            <h2 class="text-xl font-bold">Ada pertanyaan soal SPMB?</h2>
            <p class="mx-auto mt-2 max-w-xl text-brand-100">
                Tim panitia penerimaan siswa baru siap membantu. Kirim pesan melalui formulir kontak.
            </p>
            <a href="{{ route('contact.show') }}"
                class="mt-6 inline-block rounded-full bg-accent-400 px-6 py-3 font-semibold text-brand-900 hover:bg-accent-300">
                Hubungi Panitia SPMB
            </a>
        </div>
    </div>
@endsection