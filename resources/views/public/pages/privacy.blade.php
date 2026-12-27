@extends('layouts.public')

@section('title', 'Kebijakan Privasi')

@section('content')
    {{-- Privacy notice (PRD §6.11, PUB-010): CMS-driven, Indonesian. --}}
    <x-public.page-header
        title="Kebijakan Privasi"
        description="Data pribadi apa yang situs ini kumpulkan dan untuk tujuan apa."
        :breadcrumb="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kebijakan Privasi'],
        ]"
    />

    <div class="container-site max-w-4xl py-12 sm:py-16">
        @if ($page?->body)
            <div class="prose max-w-none text-slate-700">{!! $page->body !!}</div>
        @else
            <div class="space-y-4 text-slate-700">
                <p class="rounded-xl border border-dashed border-sand-300 bg-white p-6">
                    Konten Kebijakan Privasi belum tersedia. <em>Data belum terverifikasi.</em>
                </p>
                <p>
                    Sebagai gambaran awal, situs ini hanya mengumpulkan data minimal yang dibutuhkan:
                    nama dan email dari formulir kontak, serta data teknis standar (alamat IP, jenis
                    peramban) untuk keamanan. Data tidak dijual dan tidak dibagikan ke pihak ketiga
                    tanpa alasan yang jelas.
                </p>
            </div>
        @endif
    </div>
@endsection