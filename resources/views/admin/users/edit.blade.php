@extends('layouts.admin')

@section('title', 'Ubah Akun')

@section('content')
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-xl border border-sand-200 bg-white p-6">
            @include('admin.users.partials.form', ['user' => $user])
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.users.index') }}"
                class="rounded-md border border-sand-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-sand-100">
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
            class="mt-3 rounded-md bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
            Nonaktifkan
        </button>
    </form>
@endsection