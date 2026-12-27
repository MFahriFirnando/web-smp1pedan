@extends('layouts.admin')

@section('title', 'Ubah Halaman')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status saat ini: <x-admin.status-badge :status="$page->status" />
        </p>

        <x-admin.workflow-actions :content="$page" prefix="pages" />
    </div>

    <form method="POST" action="{{ route('admin.content.pages.update', $page) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-sand-200 bg-white p-6">
            @include('admin.pages.partials.form', ['page' => $page])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.pages.index') }}"
                class="rounded-md border border-sand-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-sand-100">
                Kembali
            </a>
        </div>
    </form>

    {{-- Existing typed sections (PRD §10.2), read-only here. --}}
    @if ($page->sections->isNotEmpty())
        <section class="mt-8" aria-labelledby="bagian-halaman">
            <h2 id="bagian-halaman" class="mb-3 text-lg font-bold text-brand-900">Bagian Halaman</h2>
            <ul class="space-y-3">
                @foreach ($page->sections as $section)
                    <li class="rounded-xl border border-sand-200 bg-white p-4 text-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                                {{ $sectionTypes[$section->section_type] ?? $section->section_type }}
                            </span>
                            @unless ($section->enabled)
                                <span class="rounded-full bg-sand-100 px-2 py-0.5 text-xs text-slate-500">Nonaktif</span>
                            @endunless
                        </div>
                        <p class="mt-2 font-semibold text-brand-900">{{ $section->content_json['heading'] ?? '—' }}</p>
                        @if (!empty($section->content_json['text']))
                            <p class="mt-1 line-clamp-2 text-slate-600">{{ $section->content_json['text'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 text-xs text-slate-400">
                Bagian beranda dikelola di menu “Komposisi Beranda”; bagian SPMB di menu “SPMB”.
            </p>
        </section>
    @endif
@endsection