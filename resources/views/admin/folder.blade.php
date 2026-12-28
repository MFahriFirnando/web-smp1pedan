@extends('layouts.admin')
@section('title', 'Folder Gambar')
@section('content')
    @if (session('folder_status'))
        <p class="mb-4 rounded-xl bg-brand-100 p-4 font-semibold text-brand-900" role="status">{{ session('folder_status') }}</p>
    @endif
    @foreach ($errors->folder->all() as $error)
        <p class="mb-4 rounded-xl bg-rose-50 p-4 text-rose-700" role="alert">{{ $error }}</p>
    @endforeach

    <section class="card mb-6 p-5">
        <h2 class="text-lg font-bold">Foto halaman (terpasang otomatis)</h2>
        <ul class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($slots as $key => $label)
                <li>
                    <x-public.photo :file="$key.'.jpg'" :alt="$label" class="aspect-video rounded-xl" />
                    <form method="POST" action="{{ route('admin.folder.slot') }}" enctype="multipart/form-data" class="mt-2">
                        @csrf
                        <input type="hidden" name="slot" value="{{ $key }}">
                        <label class="block text-sm font-semibold">{{ $label }}
                            <input type="file" name="file" accept="image/jpeg,image/png,image/webp" required class="input mt-1">
                        </label>
                        <button class="btn btn-primary btn-sm mt-2">Pasang foto</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="card p-5">
        <nav class="flex flex-wrap gap-2 font-semibold" aria-label="Lokasi folder">
            <a href="{{ route('admin.folder.index') }}" class="text-brand-600 underline">images</a>
            @php $trail = ''; @endphp
            @foreach (array_filter(explode('/', $dir)) as $part)
                @php $trail = ltrim("$trail/$part", '/'); @endphp
                <span>/</span><a href="{{ route('admin.folder.index', ['dir' => $trail]) }}" class="text-brand-600 underline">{{ $part }}</a>
            @endforeach
        </nav>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <form method="POST" action="{{ route('admin.folder.upload') }}" enctype="multipart/form-data" class="flex flex-wrap gap-2">
                @csrf <input type="hidden" name="dir" value="{{ $dir }}">
                <input type="file" name="files[]" multiple required accept="image/*" class="input flex-1" aria-label="Pilih gambar">
                <button class="btn btn-primary">Unggah</button>
            </form>
            <form method="POST" action="{{ route('admin.folder.folder') }}" class="flex gap-2">
                @csrf <input type="hidden" name="dir" value="{{ $dir }}">
                <input type="text" name="name" required maxlength="60" placeholder="Nama folder baru" aria-label="Nama folder baru" class="input flex-1">
                <button class="btn btn-secondary">Buat folder</button>
            </form>
        </div>
        <p class="mt-3 text-sm text-slate-600">Gambar di folder <code>images/halaman/beranda</code>, <code>images/halaman/organisasi</code>, <code>images/halaman/kontak</code>, dan seterusnya otomatis tampil di bawah halaman tersebut.</p>

        <ul class="mt-5 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($folders as $name)
                <li class="rounded-xl bg-sand-100 p-4">
                    <a href="{{ route('admin.folder.index', ['dir' => ltrim("$dir/$name", '/')]) }}" class="block font-bold text-brand-800">📁 {{ $name }}</a>
                    <form method="POST" action="{{ route('admin.folder.destroy') }}" data-confirm="Hapus folder kosong ini?">
                        @csrf @method('DELETE') <input type="hidden" name="dir" value="{{ $dir }}"><input type="hidden" name="name" value="{{ $name }}">
                        <button class="btn btn-ghost btn-sm mt-2">Hapus</button>
                    </form>
                </li>
            @endforeach
            @foreach ($files as $name)
                @php $src = '/images/'.ltrim("$dir/$name", '/'); @endphp
                <li class="rounded-xl border border-sand-200 p-2">
                    <img src="{{ asset($src) }}" alt="" loading="lazy" class="aspect-video w-full rounded-lg object-cover">
                    <p class="mt-2 break-all text-xs">{{ $src }}</p>
                    <div class="mt-2 flex flex-wrap gap-1">
                        <button type="button" class="btn btn-secondary btn-sm" data-copy="{{ $src }}">Salin alamat</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-copy='<img src="{{ $src }}" alt="{{ \Illuminate\Support\Str::headline(pathinfo($name, PATHINFO_FILENAME)) }}">'>Salin kode</button>
                        <form method="POST" action="{{ route('admin.folder.destroy') }}" data-confirm="Hapus gambar ini?">
                            @csrf @method('DELETE') <input type="hidden" name="dir" value="{{ $dir }}"><input type="hidden" name="name" value="{{ $name }}">
                            <button class="btn btn-ghost btn-sm">Hapus</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection
