@extends('layouts.admin')

@section('title', 'Halaman Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.pages.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.pages.partials.form', ['page' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Halaman
            </button>
            <a href="{{ route('admin.content.pages.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection