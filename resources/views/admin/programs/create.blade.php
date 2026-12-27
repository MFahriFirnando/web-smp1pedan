@extends('layouts.admin')

@section('title', 'Program Baru')

@section('content')
    <form method="POST" action="{{ route('admin.content.programs.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.programs.partials.form', ['program' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Program
            </button>
            <a href="{{ route('admin.content.programs.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection