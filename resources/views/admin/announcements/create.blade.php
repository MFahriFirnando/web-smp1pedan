@extends('layouts.admin')

@section('title', 'Pengumuman Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.announcements.store') }}" class="space-y-6">
        @csrf

        <div class="rounded-xl border border-sand-200 bg-white p-6">
            @include('admin.announcements.partials.form', ['announcement' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Pengumuman
            </button>
            <a href="{{ route('admin.content.announcements.index') }}"
                class="rounded-md border border-sand-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-sand-100">
                Batal
            </a>
        </div>
    </form>
@endsection