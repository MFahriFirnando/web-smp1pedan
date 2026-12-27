@extends('layouts.admin')

@section('title', 'Ubah Kegiatan')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-sm text-slate-500">
                Status saat ini: <x-admin.status-badge :status="$activity->status" />
            </p>
            @if ($activity->reviewer)
                <p class="mt-1 text-xs text-slate-400">Peninjau terakhir: {{ $activity->reviewer->name }}</p>
            @endif
        </div>

        <x-admin.workflow-actions :content="$activity" prefix="activities" />
    </div>

    <form method="POST" action="{{ route('admin.content.activities.update', $activity) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            @include('admin.activities.partials.form', ['activity' => $activity])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.activities.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
@endsection