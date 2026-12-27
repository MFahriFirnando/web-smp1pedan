@extends('layouts.admin')

@section('title', 'Kegiatan Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.activities.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.activities.partials.form', ['activity' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Kegiatan
            </button>
            <a href="{{ route('admin.content.activities.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection