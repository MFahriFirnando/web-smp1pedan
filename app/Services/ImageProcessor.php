<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Server-side image handling for the media library (PRD §8.6, §12.5):
 *
 * - validates actual file content (MIME / magic bytes), not just the
 *   extension
 * - enforces file-size and image-dimension limits
 * - generates thumbnails and responsive variants on upload
 * - strips EXIF metadata (including GPS location) by re-encoding images
 * - uses random, server-side filenames; user filenames are never trusted
 */
class ImageProcessor
{
    public const MAX_SIZE_KB = 5120;

    public const MIN_WIDTH = 320;

    public const MAX_WIDTH = 4096;

    public const MAX_HEIGHT = 4096;

    /**
     * Allowed upload formats (PRD §8.6). SVG uploads are restricted to
     * trusted administrators and are not enabled for general contributors.
     *
     * @var array<string, string> mime type => extension
     */
    public const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Responsive variants generated on upload (PRD §8.6, PUB-009).
     *
     * @var array<string, int>
     */
    public const VARIANTS = [
        'thumb' => 400,
        'card' => 800,
        'wide' => 1280,
    ];

    /**
     * Validate an uploaded image. Returns human-readable errors in
     * Indonesian; an empty array means the file passes.
     *
     * @return array<int, string>
     */
    public function validate(UploadedFile $file): array
    {
        $errors = [];

        $mime = $this->detectMimeType($file);

        if ($mime === null || ! array_key_exists($mime, self::ALLOWED_MIMES)) {
            $errors[] = 'Tipe file harus JPEG, PNG, atau WebP. Isi file diperiksa, bukan hanya ekstensinya.';
        }

        if ($file->getSize() > self::MAX_SIZE_KB * 1024) {
            $errors[] = 'Ukuran file maksimum '.self::MAX_SIZE_KB.' KB.';
        }

        $dimensions = @getimagesize($file->getRealPath());

        if ($dimensions === false) {
            $errors[] = 'File gambar tidak valid atau rusak.';
        } else {
            [$width, $height] = $dimensions;

            if ($width < self::MIN_WIDTH) {
                $errors[] = 'Lebar minimum '.self::MIN_WIDTH.' piksel.';
            }

            if ($width > self::MAX_WIDTH || $height > self::MAX_HEIGHT) {
                $errors[] = 'Dimensi maksimum '.self::MAX_WIDTH.' × '.self::MAX_HEIGHT.' piksel.';
            }
        }

        return $errors;
    }

    /**
     * Store an uploaded image with responsive variants and return its
     * metadata for the media record.
     *
     * @return array{path: string, mime_type: string, size: int, width: int, height: int}
     */
    public function store(UploadedFile $file, string $collection = 'uploads'): array
    {
        $mime = $this->detectMimeType($file)
            ?? throw new \RuntimeException('Tipe gambar tidak didukung.');

        $extension = self::ALLOWED_MIMES[$mime];

        // Random server-side filename; never trust user-supplied paths.
        $filename = Str::uuid()->toString().'.'.$extension;

        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($file->getRealPath()),
            'image/png' => @imagecreatefrompng($file->getRealPath()),
            'image/webp' => @imagecreatefromwebp($file->getRealPath()),
            default => false,
        };

        if ($image === false) {
            throw new \RuntimeException('Gambar tidak dapat dibaca.');
        }

        $width = imagesx($image);
        $height = imagesy($image);

        // Re-encode the original: this strips EXIF metadata, including
        // sensitive location data (PRD §12.5).
        $this->saveAs($image, $collection.'/'.$filename, $mime);

        // Responsive variants on upload (PUB-009); never upscale.
        foreach (self::VARIANTS as $name => $targetWidth) {
            if ($targetWidth >= $width) {
                continue;
            }

            $variant = imagescale($image, $targetWidth);

            if ($variant !== false) {
                $this->saveAs($variant, $collection.'/'.$name.'-'.$filename, $mime);
                imagedestroy($variant);
            }
        }

        imagedestroy($image);

        return [
            'path' => $collection.'/'.$filename,
            'mime_type' => $mime,
            'size' => (int) $file->getSize(),
            'width' => $width,
            'height' => $height,
        ];
    }

    private function detectMimeType(UploadedFile $file): ?string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getRealPath());

        return $mime === false ? null : $mime;
    }

    private function saveAs(\GdImage $image, string $path, string $mime): void
    {
        $absolute = Storage::disk('public')->path($path);

        // GD image writers do not create missing directories (PRD §8.6).
        $directory = dirname($absolute);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $saved = match ($mime) {
            'image/jpeg' => imagejpeg($image, $absolute, 85),
            'image/png' => imagepng($image, $absolute, 6),
            'image/webp' => imagewebp($image, $absolute, 85),
            default => false,
        };

        if ($saved === false) {
            throw new \RuntimeException('Gambar tidak dapat disimpan ke disk: '.$path);
        }
    }
}
