@extends('layouts.admin')

@section('title', 'Ubah Pengumuman')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status saat ini: <x-admin.status-badge :status="$announcement->status" />
        </p>

        <x-admin.workflow-actions :content="$announcement" prefix="announcements" />
    </div>

    <form method="POST" action="{{ route('admin.content.announcements.update', $announcement) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-sand-200 bg-white p-6">
            @include('admin.announcements.partials.form', ['announcement' => $announcement])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.announcements.index') }}"
                class="rounded-md border border-sand-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-sand-100">
                Kembali
            </a>
        </div>
    </form>
@endsection