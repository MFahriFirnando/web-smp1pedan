@extends('layouts.admin')

@section('title', 'Berita Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.news.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.posts.partials.form', ['post' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Berita
            </button>
            <a href="{{ route('admin.content.news.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection