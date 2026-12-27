@extends('layouts.admin')

@section('title', 'Ubah Program')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500">
            Status saat ini: <x-admin.status-badge :status="$program->status" />
        </p>

        <x-admin.workflow-actions :content="$program" prefix="programs" />
    </div>

    <form method="POST" action="{{ route('admin.content.programs.update', $program) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            @include('admin.programs.partials.form', ['program' => $program])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.content.programs.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
@endsection