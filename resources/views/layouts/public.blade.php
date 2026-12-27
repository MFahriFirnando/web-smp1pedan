<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SMP Negeri 1 Pedan') — SMP Negeri 1 Pedan</title>
    <meta name="description" content="@yield('meta_description', 'Situs resmi SMP Negeri 1 Pedan: profil sekolah, program, prestasi, kegiatan, berita, pengumuman, dan informasi SPMB.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    @include('public.partials.header')

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    @include('public.partials.footer')
</body>
</html>