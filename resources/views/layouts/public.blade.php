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

    <main id="konten" class="flex-1">
        @yield('content')
        @include('public.partials.page-photos')
    </main>

    @include('public.partials.footer')
</body>
</html>