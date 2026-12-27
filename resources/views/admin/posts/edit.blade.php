@extends('layouts.admin')

@section('title', 'Ubah Berita')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status saat ini: <x-admin.status-badge :status="$post->status" />
        </p>

        <x-admin.workflow-actions :content="$post" prefix="news" />
    </div>

    <form method="POST" action="{{ route('admin.content.news.update', $post) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            @include('admin.posts.partials.form', ['post' => $post])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.news.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
@endsection