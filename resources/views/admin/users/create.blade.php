@extends('layouts.admin')

@section('title', 'Akun Baru')

@section('content')
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
        @csrf

        <div class="card p-6">
            @include('admin.users.partials.form', ['user' => null])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Buat Akun
            </button>
            <a href="{{ route('admin.users.index') }}"
                class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
@endsection