@extends('layouts.admin')

@section('title', 'Kelola SPMB')

@section('content')
    {{-- SPMB content hub (PRD §8.3, §6.10): the admission information page
         managed as a Page of type SPMB with typed sections. Admission
         Managers prepare content; publication needs an approver (PRD §4.3). --}}

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status halaman SPMB: <x-admin.status-badge :status="$page->status" />
        </p>

        <x-admin.workflow-actions :content="$page" prefix="pages" />
    </div>

    <form method="POST" action="{{ route('admin.content.admissions.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            <div class="grid gap-5">
                <x-admin.field-text name="title" label="Judul halaman SPMB" required
                    :value="$page->title" hint="Contoh: SPMB — Penerimaan Siswa Baru." />

                <div>
                    <x-admin.field-textarea name="body" label="Isi utama" rows="8"
                        :value="$page->body"
                        hint="HTML sederhana yang diizinkan: paragraf, judul, daftar, tautan, dan kutipan. Data yang belum diverifikasi sekolah ditandai sebagai placeholder." />
                </div>
            </div>
        </div>

        {{-- Typed sections (PRD §10.2) --}}
        <div class="card p-6">
            <h2 class="mb-1 font-semibold text-brand-900">Bagian Halaman</h2>
            <p class="mb-4 text-xs text-slate-400">
                Setiap bagian punya tipe terstruktur: hero, pengantar, keunggulan, ajakan SPMB, linimasa,
                tanya jawab, kontak, dan galeri.
            </p>

            <input type="hidden" name="sections_present" value="1">
            <div id="spmb-rows" class="space-y-3">
                @foreach ($page->sections as $index => $section)
                    @include('admin.admissions.partials.section-row', [
                        'index' => $index,
                        'sectionType' => $section->section_type,
                        'heading' => $section->content_json['heading'] ?? '',
                        'text' => $section->content_json['text'] ?? '',
                        'enabled' => $section->enabled,
                        'sectionTypes' => \App\Http\Controllers\Admin\PageController::SECTION_TYPES,
                    ])
                @endforeach

                <template id="spmb-row">
                    @include('admin.admissions.partials.section-row', ['index' => '__i__', 'sectionType' => '', 'heading' => '', 'text' => '', 'enabled' => true, 'sectionTypes' => \App\Http\Controllers\Admin\PageController::SECTION_TYPES])
                </template>
            </div>

            <button type="button" id="add-spmb-section"
                class="btn btn-secondary mt-3">
                + Tambah bagian
            </button>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Konten SPMB
            </button>
            <a href="{{ route('admin.dashboard') }}"
                class="btn btn-secondary">
                Kembali ke Dasbor
            </a>
        </div>
    </form>
@endsection