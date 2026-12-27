<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Media library uploads (PRD §8.6, §12.5): server-side validation of
 * type, size, and dimensions; random server-side filenames; responsive
 * variants generated on upload; EXIF stripped by re-encoding.
 */
class MediaUploadTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        Storage::fake('public');
    }

    private function editor(): User
    {
        $user = User::factory()->create();

        $user->roles()->attach(Role::query()->where('slug', 'editor')->firstOrFail());

        return $user;
    }

    public function test_admin_can_upload_a_valid_image(): void
    {
        $user = $this->editor();

        $this->actingAs($user, 'admin');

        $this->post('http://admin.localhost/media', [
            'file' => UploadedFile::fake()->image('sekolah.png', 1600, 1200),
            'alt_text' => 'Gedung sekolah utama',
            'visibility' => 'public',
            'collection' => 'uploads',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('media', [
            'name' => 'sekolah.png',
            'mime_type' => 'image/png',
            'width' => 1600,
            'height' => 1200,
            'uploader_id' => $user->getKey(),
        ]);

        $media = Media::query()->firstOrFail();

        Storage::disk('public')->assertExists($media->path);

        // Original + thumb/card/wide variants for a 1600px-wide image.
        $this->assertCount(4, Storage::disk('public')->allFiles('uploads'));
    }

    public function test_upload_rejects_non_image_files(): void
    {
        $this->actingAs($this->editor(), 'admin');

        $this->post('http://admin.localhost/media', [
            'file' => UploadedFile::fake()->create('dokumen.pdf', 200),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('media', 0);
    }

    public function test_upload_rejects_images_below_the_minimum_width(): void
    {
        $this->actingAs($this->editor(), 'admin');

        $this->post('http://admin.localhost/media', [
            'file' => UploadedFile::fake()->image('kecil.png', 200, 150),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('media', 0);
    }

    public function test_upload_rejects_images_above_the_maximum_dimensions(): void
    {
        $this->actingAs($this->editor(), 'admin');

        $this->post('http://admin.localhost/media', [
            'file' => UploadedFile::fake()->image('besar.png', 5000, 3000),
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseCount('media', 0);
    }

    public function test_upload_requires_the_media_upload_permission(): void
    {
        $auditor = User::factory()->create();
        $auditor->roles()->attach(Role::query()->where('slug', 'auditor')->firstOrFail());

        $this->actingAs($auditor, 'admin');

        $this->post('http://admin.localhost/media', [
            'file' => UploadedFile::fake()->image('gambar.png', 800, 600),
        ])->assertForbidden();

        $this->assertDatabaseCount('media', 0);
    }

    public function test_admin_can_update_and_delete_media(): void
    {
        $user = $this->editor();

        $this->actingAs($user, 'admin');

        $media = Media::factory()->create(['uploader_id' => $user->getKey()]);

        $this->put('http://admin.localhost/media/'.$media->id, [
            'alt_text' => 'Teks alternatif untuk aksesibilitas',
            'visibility' => 'private',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('media', [
            'id' => $media->id,
            'alt_text' => 'Teks alternatif untuk aksesibilitas',
            'visibility' => 'private',
        ]);

        $this->delete('http://admin.localhost/media/'.$media->id)
            ->assertSessionHas('success');

        // Soft delete keeps content references intact (PRD §8.6).
        $this->assertSoftDeleted('media', ['id' => $media->id]);
    }
}
