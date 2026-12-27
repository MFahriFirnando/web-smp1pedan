<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') — CMS SMP Negeri 1 Pedan</title>
    <meta name="robots" content="noindex, nofollow">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body data-auth class="flex min-h-screen items-center justify-center bg-sand-50 p-4">
    <div class="w-full max-w-md">
        {{-- School identity (PRD §12.1): quiet, institutional sign-in --}}
        <div class="mb-6 text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-800 font-display text-base font-medium text-white" aria-hidden="true">
                CMS
            </span>
            <h1 class="mt-4 font-display text-2xl font-medium text-brand-900">SMP Negeri 1 Pedan</h1>
            <p class="mt-1 text-sm text-slate-500">Panel Administrator</p>
        </div>

        <div class="card p-6 sm:p-8">
            @if (session('success'))
                <p class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
                    {{ session('success') }}
                </p>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            Akun dibuat oleh Super Administrator — tidak ada pendaftaran mandiri (PRD §4.4).
        </p>
    </div>
</body>
</html>