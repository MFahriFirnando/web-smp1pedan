@extends('layouts.admin')

@section('title', 'Prestasi Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.achievements.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.achievements.partials.form', ['achievement' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Prestasi
            </button>
            <a href="{{ route('admin.content.achievements.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection