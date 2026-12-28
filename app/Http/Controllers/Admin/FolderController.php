<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** Free image folders under public/images. */
class FolderController extends Controller
{
    public const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    /** Photo places already built into the design. */
    public const SLOTS = [
        'hero' => 'Foto utama beranda', 'kegiatan-1' => 'Beranda: belajar', 'kegiatan-2' => 'Beranda: ekskul',
        'kegiatan-3' => 'Beranda: upacara', 'osis' => 'OSIS', 'pramuka' => 'Pramuka', 'pmr' => 'PMR', 'pks' => 'PKS', 'basket' => 'Basket',
    ];

    public function index(Request $request)
    {
        $dir = $this->clean($request->query('dir'));
        $full = public_path('images/'.$dir);
        File::ensureDirectoryExists(public_path('images'));
        abort_unless(is_dir($full), 404);

        return view('admin.folder', [
            'dir' => $dir,
            'folders' => array_map('basename', File::directories($full)),
            'files' => collect(File::files($full))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), self::EXTENSIONS))
                ->map->getFilename()->sort()->values(),
            'slots' => self::SLOTS,
        ]);
    }

    public function folder(Request $request)
    {
        $data = $request->validateWithBag('folder', ['name' => ['required', 'string', 'max:60']]);
        $name = Str::slug($data['name']);
        abort_if($name === '', 422);
        $dir = ltrim($this->clean($request->input('dir')).'/'.$name, '/');
        File::ensureDirectoryExists(public_path('images/'.$dir));

        return redirect()->route('admin.folder.index', ['dir' => $dir])->with('folder_status', 'Folder siap dipakai.');
    }

    public function upload(Request $request)
    {
        $request->validateWithBag('folder', [
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ]);
        $path = public_path('images/'.$this->clean($request->input('dir')));
        abort_unless(is_dir($path), 404);

        foreach ($request->file('files') as $file) {
            $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'gambar';
            $extension = $this->extension($file);
            $name = "$base.$extension";
            for ($i = 2; file_exists("$path/$name"); $i++) {
                $name = "$base-$i.$extension";
            }
            $file->move($path, $name);
        }

        return back()->with('folder_status', 'Gambar berhasil diunggah.');
    }

    public function slot(Request $request)
    {
        $data = $request->validateWithBag('folder', [
            'slot' => ['required', 'in:'.implode(',', array_keys(self::SLOTS))],
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        File::ensureDirectoryExists(public_path('images'));
        foreach (self::EXTENSIONS as $extension) {
            File::delete(public_path("images/{$data['slot']}.$extension"));
        }
        $request->file('file')->move(public_path('images'), $data['slot'].'.'.$this->extension($request->file('file')));

        return back()->with('folder_status', 'Foto '.self::SLOTS[$data['slot']].' sudah dipasang.');
    }

    public function destroy(Request $request)
    {
        $dir = $this->clean($request->input('dir'));
        $name = basename((string) $request->input('name'));
        abort_if($name === '' || str_starts_with($name, '.'), 422);
        $target = public_path('images/'.ltrim("$dir/$name", '/'));

        if (is_file($target) && in_array(strtolower(pathinfo($target, PATHINFO_EXTENSION)), self::EXTENSIONS)) {
            File::delete($target);
        } elseif (is_dir($target) && count(scandir($target)) === 2) {
            rmdir($target);
        } else {
            return back()->with('folder_status', 'Tidak dihapus. Folder harus kosong dahulu.');
        }

        return back()->with('folder_status', 'Sudah dihapus.');
    }

    /** Only plain folder names: no dots, so no path traversal. */
    private function clean(mixed $dir): string
    {
        $parts = array_filter(explode('/', is_string($dir) ? $dir : ''), 'strlen');
        foreach ($parts as $part) {
            abort_unless((bool) preg_match('/^[A-Za-z0-9_-]+$/', $part), 404);
        }

        return implode('/', $parts);
    }

    /** Extension from the file's content, never from its name. */
    private function extension(UploadedFile $file): string
    {
        $extension = $file->extension();

        return $extension === 'jpeg' ? 'jpg' : $extension;
    }
}
