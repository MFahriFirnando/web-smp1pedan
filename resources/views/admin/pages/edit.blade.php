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

        <div class="card p-6">
            @include('admin.pages.partials.form', ['page' => $page])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.pages.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>

    {{-- Existing typed sections (PRD §10.2), read-only here. --}}
    @if ($page->sections->isNotEmpty())
        <section class="mt-8" aria-labelledby="bagian-halaman">
            <h2 id="bagian-halaman" class="mb-3 text-lg font-display font-medium text-brand-900">Bagian Halaman</h2>
            <ul class="space-y-3">
                @foreach ($page->sections as $section)
                    <li class="card p-4 text-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge badge-brand">
                                {{ $sectionTypes[$section->section_type] ?? $section->section_type }}
                            </span>
                            @unless ($section->enabled)
                                <span class="badge badge-neutral">Nonaktif</span>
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