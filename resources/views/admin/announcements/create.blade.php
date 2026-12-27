@extends('layouts.admin')

@section('title', 'Pengumuman Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.announcements.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.announcements.partials.form', ['announcement' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Pengumuman
            </button>
            <a href="{{ route('admin.content.announcements.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection