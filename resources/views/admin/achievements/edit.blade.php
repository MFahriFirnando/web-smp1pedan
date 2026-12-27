@extends('layouts.admin')

@section('title', 'Ubah Prestasi')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status saat ini: <x-admin.status-badge :status="$achievement->status" />
        </p>

        <x-admin.workflow-actions :content="$achievement" prefix="achievements" />
    </div>

    <form method="POST" action="{{ route('admin.content.achievements.update', $achievement) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            @include('admin.achievements.partials.form', ['achievement' => $achievement])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.achievements.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
@endsection