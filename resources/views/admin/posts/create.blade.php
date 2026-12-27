@extends('layouts.admin')

@section('title', 'Berita Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.news.store') }}" class="space-y-6">
        @csrf

        <div class="rounded-xl border border-sand-200 bg-white p-6">
            @include('admin.posts.partials.form', ['post' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Berita
            </button>
            <a href="{{ route('admin.content.news.index') }}"
                class="rounded-md border border-sand-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-sand-100">
                Batal
            </a>
        </div>
    </form>
@endsection