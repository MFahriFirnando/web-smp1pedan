@extends('layouts.admin')

@section('title', 'Ubah Akun')

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            @include('admin.users.partials.form', ['user' => $user])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.users.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>

    {{-- Disable instead of delete keeps the audit trail intact (PRD §12.3) --}}
    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
        onsubmit="return confirm('Nonaktifkan akun ini? Jejak audit tetap tersimpan.')"
        class="mt-8 rounded-xl border border-rose-200 bg-rose-50 p-5">
        @csrf
        @method('DELETE')

        <h2 class="text-sm font-semibold text-rose-800">Nonaktifkan akun</h2>
        <p class="mt-1 text-xs text-rose-700">
            Akun tidak dapat masuk lagi tetapi riwayat aktivitasnya tetap tercatat di log audit.
        </p>

        <button type="submit"
            class="btn mt-3 bg-rose-600 text-white hover:bg-rose-700">
            Nonaktifkan
        </button>
    </form>
@endsection