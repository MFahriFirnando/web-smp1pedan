@extends('layouts.admin')

@section('title', 'Komposisi Beranda')

@section('content')
    {{-- Homepage composition (PRD §8.4, §8.7): the beranda Page and its
         ordered sections drive the landing layout. Admins toggle which
         modules appear and in what order. --}}

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status beranda: <x-admin.status-badge :status="$page->status" />
        </p>

        @if ($page->status !== \App\Enums\ContentStatus::Published)
            <form method="POST" action="{{ route('admin.homepage.publish') }}">
                @csrf
                <button type="submit"
                    class="btn bg-emerald-600 text-white hover:bg-emerald-700">
                    Terbitkan Beranda
                </button>
            </form>
        @endif
    </div>

    {{-- Page-level settings --}}
    <form method="POST" action="{{ route('admin.homepage.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            <div class="grid gap-5">
                <x-admin.field-text name="title" label="Judul beranda" required :value="$page->title" />

                <div>
                    <x-admin.field-textarea name="body" label="Isi pengantar beranda" rows="6"
                        :value="$page->body"
                        hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, dan kutipan." />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-admin.field-text name="seo_title" label="Judul SEO (opsional)" :value="$page->seo_title" />
                    <x-admin.field-text name="seo_description" label="Deskripsi SEO (opsional)"
                        :value="$page->seo_description" hint="Maksimum 500 karakter." />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Pengaturan Beranda
            </button>
            <a href="{{ url('/') }}" target="_blank" rel="noopener"
                class="btn btn-secondary">
                Lihat Beranda ↗
            </a>
        </div>
    </form>

    {{-- Section content toggles (PRD §8.4): one independent form per section --}}
    <section class="mt-8" aria-labelledby="bagian-beranda">
        <h2 id="bagian-beranda" class="mb-3 text-lg font-display font-medium text-brand-900">Bagian Beranda</h2>

        @if ($page->sections->isNotEmpty())
            <div class="space-y-3">
                @foreach ($page->sections as $section)
                    <div class="card p-4">
                        <form method="POST" action="{{ route('admin.homepage.sections.update', $section) }}"
                            class="flex flex-wrap items-center gap-3">
                            @csrf
                            @method('PUT')

                            <div class="min-w-40 flex-1">
                                <label for="heading-{{ $section->id }}" class="sr-only">Judul bagian</label>
                                <input type="text" id="heading-{{ $section->id }}" name="heading"
                                    value="{{ $section->content_json['heading'] ?? '' }}" maxlength="150"
                                    placeholder="Judul bagian"
                                    class="input">
                            </div>

                            <div class="min-w-40 flex-[2]">
                                <label for="text-{{ $section->id }}" class="sr-only">Isi bagian</label>
                                <input type="text" id="text-{{ $section->id }}" name="text"
                                    value="{{ $section->content_json['text'] ?? '' }}" maxlength="2000"
                                    placeholder="Isi bagian (maks. 2000 karakter)"
                                    class="input">
                            </div>

                            <div class="flex items-center gap-1.5">
                                <input type="hidden" name="enabled" value="0">
                                <input type="checkbox" id="enabled-{{ $section->id }}" name="enabled" value="1"
                                    @checked($section->enabled)
                                    class="rounded border-sand-300 text-brand-600 focus:ring-brand-500">
                                <label for="enabled-{{ $section->id }}" class="text-xs text-slate-600">Tampil</label>
                            </div>

                            <button type="submit"
                                class="btn btn-secondary btn-sm">
                                Simpan bagian
                            </button>
                        </form>

                        <p class="mt-2 text-xs text-slate-400">
                            Tipe: {{ \App\Http\Controllers\Admin\PageController::SECTION_TYPES[$section->section_type] ?? $section->section_type }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="rounded-xl border border-dashed border-sand-300 bg-white p-8 text-center text-slate-500">
                Beranda belum memiliki bagian. Bagian dibuat otomatis oleh seeder — tambahkan lewat
                komposisi halaman bila diperlukan.
            </p>
        @endif
    </section>

    {{-- Section ordering (PRD §8.4): pick a position per section, then save --}}
    @if ($page->sections->isNotEmpty())
        <form method="POST" action="{{ route('admin.homepage.sections.reorder') }}"
            class="mt-8 card p-5" aria-labelledby="urutan-bagian">
            <h2 id="urutan-bagian" class="mb-3 font-semibold text-brand-900">Urutan Bagian</h2>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($page->sections as $index => $section)
                    <div class="flex items-center gap-3">
                        <label for="order-{{ $section->id }}" class="flex-1 text-sm text-slate-700">
                            {{ $section->content_json['heading'] ?? ('Bagian '.($index + 1)) }}
                        </label>
                        <label for="order-{{ $section->id }}" class="sr-only">Posisi bagian</label>
                        <select id="order-{{ $section->id }}" name="order[{{ $section->id }}]"
                            class="select">
                            @foreach ($page->sections as $pos => $option)
                                <option value="{{ $pos }}" @selected($index === $pos)>Posisi {{ $pos + 1 }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>

            <button type="submit"
                class="btn btn-primary mt-4">
                Simpan Urutan
            </button>
        </form>
    @endif
@endsection