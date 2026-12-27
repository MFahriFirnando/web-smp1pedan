<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dasbor') — CMS SMP Negeri 1 Pedan</title>
    <meta name="robots" content="noindex, nofollow">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-sand-50">
    @php($admin = auth('admin')->user())

    <div class="flex min-h-screen">
        {{-- Sidebar: task-oriented, grouped (PRD §8.1) --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-sand-200 bg-white lg:flex">
            <div class="border-b border-sand-200 p-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-600 text-sm font-bold text-white" aria-hidden="true">CMS</span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold text-brand-900">SMP Negeri 1 Pedan</span>
                        <span class="block text-xs text-slate-500">Panel Admin</span>
                    </span>
                </a>
            </div>

            <nav class="flex-1 space-y-5 overflow-y-auto p-4" aria-label="Navigasi admin">
                {{-- Konten --}}
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Konten</p>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('admin.dashboard') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Dasbor</a></li>
                        <li><a href="{{ route('admin.content.activities.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Kegiatan</a></li>
                        <li><a href="{{ route('admin.content.news.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Berita</a></li>
                        <li><a href="{{ route('admin.content.announcements.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Pengumuman</a></li>
                        <li><a href="{{ route('admin.content.achievements.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Prestasi</a></li>
                        <li><a href="{{ route('admin.content.programs.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Program</a></li>
                        <li><a href="{{ route('admin.content.pages.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Halaman</a></li>
                        <li><a href="{{ route('admin.content.galleries.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Galeri</a></li>
                        <li><a href="{{ route('admin.content.admissions.edit') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">SPMB</a></li>
                    </ul>
                </div>

                {{-- Media --}}
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Media</p>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ route('admin.media.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Pustaka Media</a></li>
                    </ul>
                </div>

                {{-- Website configuration --}}
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Pengaturan Situs</p>
                    <ul class="space-y-1 text-sm">
                        @if ($admin?->hasPermission('settings.manage') || $admin?->hasPermission('settings.edit'))
                            <li><a href="{{ route('admin.navigation.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Navigasi & Menu</a></li>
                            <li><a href="{{ route('admin.homepage.edit') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Komposisi Beranda</a></li>
                            <li><a href="{{ route('admin.settings') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Pengaturan Situs</a></li>
                        @endif
                    </ul>
                </div>

                {{-- Access management --}}
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Manajemen Akses</p>
                    <ul class="space-y-1 text-sm">
                        @if ($admin?->hasPermission('users.manage'))
                            <li><a href="{{ route('admin.users.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Pengguna & Peran</a></li>
                        @endif
                        @if ($admin?->hasPermission('audit.view'))
                            <li><a href="{{ route('admin.audit-logs.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Log Audit</a></li>
                        @endif
                        <li><a href="{{ route('admin.profile.edit') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50 hover:text-brand-700">Akun Saya</a></li>
                    </ul>
                </div>
            </nav>

            <div class="border-t border-sand-200 p-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <div class="mb-3">
                        <p class="truncate text-sm font-medium text-brand-900">{{ $admin?->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $admin?->email }}</p>
                    </div>
                    <button type="submit"
                        class="w-full rounded-md border border-sand-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-sand-100">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top bar --}}
            <header class="flex items-center justify-between gap-4 border-b border-sand-200 bg-white px-4 py-3 sm:px-6">
                <h1 class="text-lg font-bold text-brand-900">@yield('title', 'Dasbor')</h1>

                <div class="flex items-center gap-3">
                    {{-- Link to the public site (PRD §5.1) --}}
                    <a href="{{ url('/') }}" target="_blank" rel="noopener"
                        class="hidden rounded-md border border-sand-300 px-3 py-1.5 text-sm text-slate-600 hover:bg-sand-100 sm:inline-block">
                        Lihat Situs Publik ↗
                    </a>

                    {{-- Mobile nav toggle --}}
                    <button type="button" data-drawer-toggle aria-expanded="false" aria-controls="drawer-admin"
                        class="rounded-md p-2 text-brand-700 hover:bg-brand-50 lg:hidden">
                        <span class="sr-only">Buka menu admin</span>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </header>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="mx-4 mt-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 sm:mx-6" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-4 mt-4 rounded-lg bg-rose-50 px-4 py-3 text-sm text-rose-700 sm:mx-6" role="alert">
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Mobile admin drawer (PRD §8.1: task-first navigation) --}}
    <div id="drawer-admin" data-drawer
        class="fixed inset-y-0 left-0 z-50 hidden w-72 flex-col border-r border-sand-200 bg-white p-4 shadow-xl lg:hidden"
        role="dialog" aria-label="Menu admin">
        <div class="mb-4 flex items-center justify-between">
            <span class="font-semibold text-brand-800">Menu Admin</span>
            <button type="button" data-drawer-close aria-label="Tutup menu"
                class="rounded-md p-2 text-slate-500 hover:bg-sand-100">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>
        <nav class="flex-1 space-y-4 overflow-y-auto text-sm" aria-label="Navigasi admin seluler">
            <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Dasbor</a>
            <a href="{{ route('admin.content.activities.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Kegiatan</a>
            <a href="{{ route('admin.content.news.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Berita</a>
            <a href="{{ route('admin.content.announcements.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Pengumuman</a>
            <a href="{{ route('admin.content.achievements.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Prestasi</a>
            <a href="{{ route('admin.content.programs.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Program</a>
            <a href="{{ route('admin.content.pages.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Halaman</a>
            <a href="{{ route('admin.content.galleries.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Galeri</a>
            <a href="{{ route('admin.content.admissions.edit') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">SPMB</a>
            <a href="{{ route('admin.media.index') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Pustaka Media</a>
            <a href="{{ route('admin.profile.edit') }}" class="block rounded-md px-2 py-1.5 text-slate-600 hover:bg-brand-50">Akun Saya</a>
        </nav>
    </div>
</body>
</html>