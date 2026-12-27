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

        <div class="card p-6">
            @include('admin.announcements.partials.form', ['announcement' => $announcement])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.announcements.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
@endsection