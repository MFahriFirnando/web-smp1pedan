@extends('layouts.admin')

@section('title', 'Album Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.galleries.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.galleries.partials.form', ['gallery' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Album
            </button>
            <a href="{{ route('admin.content.galleries.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection