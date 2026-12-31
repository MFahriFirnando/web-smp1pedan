<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SMP Negeri 1 Pedan') — SMP Negeri 1 Pedan</title>
    <meta name="description" content="@yield('meta_description', 'Situs resmi SMP Negeri 1 Pedan: profil sekolah, program, prestasi, kegiatan, berita, pengumuman, dan informasi SPMB.')">

    <link rel="icon" href="{{ asset('images/logo-smp1pedan.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts
</head>
<body class="flex min-h-screen flex-col bg-sand-50 text-slate-800">
    <a href="#konten" class="skip-link">Langsung ke konten utama</a>

    @include('public.partials.header')

    <main id="konten" class="flex-1" @if (request()->routeIs('home')) data-home @endif>
        @yield('content')
        @include('public.partials.page-photos')
    </main>

    <button type="button" data-back-to-top class="back-to-top" aria-label="Kembali ke atas">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 19V5M5 12l7-7 7 7" />
        </svg>
    </button>

    @include('public.partials.footer')
</body>
</html>