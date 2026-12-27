@extends('layouts.admin')

@section('title', 'Log Audit')

@section('content')
    {{-- Audit trail viewer (PRD §12.3): append-only, no delete routes.
         Secrets are never stored here. --}}

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="mb-5 flex flex-wrap items-center gap-2">
        <label for="action" class="sr-only">Filter aksi</label>
        <select id="action" name="action"
            class="rounded-md border-sand-300 text-sm focus:border-brand-500 focus:ring-brand-500"
            onchange="this.form.submit()">
            <option value="">Semua aksi</option>
            @foreach ($actions as $action)
                <option value="{{ $action }}" @selected($selectedAction === $action)>
                    {{ str($action)->replace('_', ' ')->title() }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-medium text-white hover:bg-brand-700">
            Filter
        </button>

        @if ($selectedAction)
            <a href="{{ route('admin.audit-logs.index') }}" class="text-sm text-brand-600 hover:underline">
                Bersihkan filter
            </a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl border border-sand-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-sand-200 bg-sand-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Pelaku</th>
                    <th class="px-4 py-3">Objek</th>
                    <th class="px-4 py-3">Konteks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($logs as $log)
                    <tr class="hover:bg-sand-50">
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                            {{ $log->created_at?->translatedFormat('d M Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700">
                                {{ str($log->action)->replace('_', ' ')->title() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $log->actor?->name ?? 'Sistem / anonim' }}
                        </td>
                        <td class="px-4 py-3 text-slate-600">
                            @if ($log->subject_type)
                                {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="max-w-xs px-4 py-3 text-xs text-slate-500">
                            @if ($log->metadata)
                                <code class="break-all">{{ \Illuminate\Support\Str::limit(json_encode($log->metadata), 120) }}</code>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            Belum ada catatan audit.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>

    <p class="mt-4 text-xs text-slate-400">
        Log audit bersifat append-only dan tidak pernah menyimpan kata sandi, token reset, atau rahasia MFA (PRD §12.3).
    </p>
@endsection