<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dasbor') — CMS SMP Negeri 1 Pedan</title>
    <meta name="robots" content="noindex, nofollow">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body data-admin class="min-h-screen bg-sand-50">
    @php
        $admin = auth('admin')->user();
    @endphp

    {{-- Sidebar navigation data (PRD §8.1): task-oriented, grouped, with
         a current-page state derived from the active route. --}}
    @php
        $navGroups = [
            [
                'label' => 'Konten',
                'items' => [
                    ['route' => 'admin.dashboard', 'label' => 'Dasbor', 'pattern' => 'admin.dashboard',
                        'icon' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
                    ['route' => 'admin.content.activities.index', 'label' => 'Kegiatan', 'pattern' => 'admin.content.activities.*',
                        'icon' => 'M8 3v3M16 3v3M4 8h16M5 5h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z'],
                    ['route' => 'admin.content.news.index', 'label' => 'Berita', 'pattern' => 'admin.content.news.*',
                        'icon' => 'M4 5h13a1 1 0 0 1 1 1v13a1 1 0 0 0 1-1V8h1v11a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5Zm3 4h7M7 12h7M7 15h4'],
                    ['route' => 'admin.content.announcements.index', 'label' => 'Pengumuman', 'pattern' => 'admin.content.announcements.*',
                        'icon' => 'M4 10v4a1 1 0 0 0 1 1h2l5 4V5L7 9H5a1 1 0 0 0-1 1Zm12-3a5 5 0 0 1 0 10'],
                    ['route' => 'admin.content.achievements.index', 'label' => 'Prestasi', 'pattern' => 'admin.content.achievements.*',
                        'icon' => 'M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4ZM7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3'],
                    ['route' => 'admin.content.programs.index', 'label' => 'Program', 'pattern' => 'admin.content.programs.*',
                        'icon' => 'M12 3 3 8l9 5 9-5-9-5ZM3 13l9 5 9-5M3 18l9 5 9-5'],
                    ['route' => 'admin.content.pages.index', 'label' => 'Halaman', 'pattern' => 'admin.content.pages.*',
                        'icon' => 'M6 3h8l4 4v14H6V3Zm8 0v4h4M9 12h6M9 16h6'],
                    ['route' => 'admin.content.galleries.index', 'label' => 'Galeri', 'pattern' => 'admin.content.galleries.*',
                        'icon' => 'M4 5h16v14H4V5Zm0 10 4-4 4 4 3-3 5 5'],
                    ['route' => 'admin.content.admissions.edit', 'label' => 'SPMB', 'pattern' => 'admin.content.admissions.*',
                        'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0'],
                ],
            ],
            [
                'label' => 'Media',
                'items' => [
                    ['route' => 'admin.folder.index', 'label' => 'Folder Gambar', 'pattern' => 'admin.folder.*',
                        'icon' => 'M3 5h18v14H3zM3 16l5-5 5 5 3-3 5 5'],
                    ['route' => 'admin.media.index', 'label' => 'Pustaka Media', 'pattern' => 'admin.media.*',
                        'icon' => 'M3 7a1 1 0 0 1 1-1h5l2 2h9a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7Z'],
                ],
            ],
            [
                'label' => 'Pengaturan Situs',
                'items' => array_filter([
                    ($admin?->hasPermission('settings.manage') || $admin?->hasPermission('settings.edit')) ? [
                        'route' => 'admin.navigation.index', 'label' => 'Navigasi & Menu', 'pattern' => 'admin.navigation.*',
                        'icon' => 'M4 6h16M4 12h16M4 18h10',
                    ] : null,
                    ($admin?->hasPermission('settings.manage') || $admin?->hasPermission('settings.edit')) ? [
                        'route' => 'admin.homepage.edit', 'label' => 'Komposisi Beranda', 'pattern' => 'admin.homepage.*',
                        'icon' => 'm3 11 9-8 9 8M5 9v12h14V9M9 21v-6h6v6',
                    ] : null,
                    ($admin?->hasPermission('settings.manage') || $admin?->hasPermission('settings.edit')) ? [
                        'route' => 'admin.settings', 'label' => 'Pengaturan Situs', 'pattern' => 'admin.settings',
                        'icon' => 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-3a7.4 7.4 0 0 0-.1-1.2l2-1.6-2-3.4-2.4.9a7.5 7.5 0 0 0-2-1.2L14.5 2h-5l-.4 2.5a7.5 7.5 0 0 0-2 1.2l-2.4-.9-2 3.4 2 1.6a7.4 7.4 0 0 0 0 2.4l-2 1.6 2 3.4 2.4-.9a7.5 7.5 0 0 0 2 1.2l.4 2.5h5l.4-2.5a7.5 7.5 0 0 0 2-1.2l2.4.9 2-3.4-2-1.6c.07-.4.1-.8.1-1.2Z',
                    ] : null,
                ]),
            ],
            [
                'label' => 'Manajemen Akses',
                'items' => array_filter([
                    $admin?->hasPermission('users.manage') ? [
                        'route' => 'admin.users.index', 'label' => 'Pengguna & Peran', 'pattern' => 'admin.users.*',
                        'icon' => 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0M17 8a3 3 0 1 1 0 .01M21 20a5 5 0 0 0-3-4.6',
                    ] : null,
                    $admin?->hasPermission('audit.view') ? [
                        'route' => 'admin.audit-logs.index', 'label' => 'Log Audit', 'pattern' => 'admin.audit-logs.*',
                        'icon' => 'M4 5h16M4 10h16M4 15h10M4 20h7',
                    ] : null,
                    [
                        'route' => 'admin.profile.edit', 'label' => 'Akun Saya', 'pattern' => 'admin.profile.*',
                        'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-8 8a8 8 0 0 1 16 0',
                    ],
                ]),
            ],
        ];
    @endphp

    <div class="flex min-h-screen">
        {{-- Sidebar (PRD §8.1): grouped, task-first, with a clear active state --}}
        <aside class="hidden w-64 shrink-0 flex-col border-r border-sand-200 bg-white lg:flex">
            <div class="border-b border-sand-200 p-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-smp1pedan.png') }}" alt="" class="size-12 rounded-xl bg-white p-1">
                    <span class="leading-tight">
                        <span class="block font-display text-base font-medium text-brand-900">SMP Negeri 1 Pedan</span>
                        <span class="block text-xs text-slate-500">Panel Admin</span>
                    </span>
                </a>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto p-4" aria-label="Navigasi admin">
                @foreach ($navGroups as $group)
                    <div>
                        <p class="mb-2 px-2 text-xs font-semibold text-slate-400">{{ $group['label'] }}</p>
                        <ul class="space-y-0.5 text-sm">
                            @foreach ($group['items'] as $item)
                                @php($isActive = request()->routeIs($item['pattern']))
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                        @class([
                                            'group flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition-colors duration-150',
                                            'bg-brand-50 font-medium text-brand-900' => $isActive,
                                            'text-slate-600 hover:bg-sand-100 hover:text-brand-800' => ! $isActive,
                                        ])>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true"
                                            @class(['text-accent-500' => $isActive, 'text-slate-400 group-hover:text-brand-600' => ! $isActive])>
                                            <path d="{{ $item['icon'] }}" />
                                        </svg>
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-sand-200 p-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <div class="mb-3">
                        <p class="truncate text-sm font-medium text-brand-900">{{ $admin?->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $admin?->email }}</p>
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm w-full">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main column --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top bar --}}
            <header class="flex items-center justify-between gap-4 border-b border-sand-200 bg-white px-4 py-3 sm:px-6">
                <h1 class="font-display text-xl font-medium text-brand-900">@yield('title', 'Dasbor')</h1>

                <div class="flex items-center gap-3">
                    {{-- Link to the public site (PRD §5.1) --}}
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-secondary btn-sm">
                        Lihat Situs Publik
                        <span aria-hidden="true">↗</span>
                    </a>

                    {{-- Mobile nav toggle --}}
                    <button type="button" data-drawer-toggle aria-expanded="false" aria-controls="drawer-admin"
                        class="rounded-lg p-2 text-brand-700 transition-colors duration-150 hover:bg-brand-50 lg:hidden">
                        <span class="sr-only">Buka menu admin</span>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h10" />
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

    {{-- Mobile admin drawer (PRD §8.1: task-first navigation). JS adds the
         backdrop, scroll lock, focus trap, and focus restoration. --}}
    <div id="drawer-admin" data-drawer
        class="fixed inset-y-0 left-0 z-50 hidden w-72 max-w-[85vw] flex-col border-r border-sand-200 bg-white lg:hidden"
        role="dialog" aria-modal="true" aria-label="Menu admin">
        <div class="flex items-center justify-between border-b border-sand-200 px-5 py-4">
            <span class="font-display text-base font-medium text-brand-900">Menu Admin</span>
            <button type="button" data-drawer-close aria-label="Tutup menu"
                class="rounded-lg p-2 text-slate-500 transition-colors duration-150 hover:bg-sand-100 hover:text-brand-800">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 space-y-5 overflow-y-auto p-4 text-sm" aria-label="Navigasi admin seluler">
            @foreach ($navGroups as $group)
                <div>
                    <p class="mb-2 px-2 text-xs font-semibold text-slate-400">{{ $group['label'] }}</p>
                    <ul class="space-y-0.5">
                        @foreach ($group['items'] as $item)
                            @php($isActive = request()->routeIs($item['pattern']))
                            <li>
                                <a href="{{ route($item['route']) }}"
                                    @class([
                                        'flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition-colors duration-150',
                                        'bg-brand-50 font-medium text-brand-900' => $isActive,
                                        'text-slate-600 hover:bg-sand-100' => ! $isActive,
                                    ])>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                        @class(['text-accent-500' => $isActive, 'text-slate-400' => ! $isActive])>
                                        <path d="{{ $item['icon'] }}" />
                                    </svg>
                                    {{ $item['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>

        <div class="border-t border-sand-200 p-4">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm w-full">Keluar</button>
            </form>
        </div>
    </div>
</body>
</html>