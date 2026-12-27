<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Roles and the permission matrix (PRD §4.2, §4.3). Permissions are
 * checked server-side on every request; hiding a button in the interface
 * is not sufficient authorization.
 *
 * Matrix mapping (descriptive capability → permission key):
 * - View admin dashboard        → dashboard.view
 * - Manage users and roles      → users.manage
 * - Manage global site settings → settings.manage / settings.edit
 * - Create content              → content.create
 * - Edit any content            → content.edit.any / content.edit.own
 * - Approve / publish           → content.approve (+ content.approve.spmb)
 * - Manage media library        → media.view / media.upload / media.manage
 * - View audit logs             → audit.view
 * - Delete permanently          → content.delete.permanent
 */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['key' => 'dashboard.view', 'name' => 'Lihat dasbor admin', 'group' => 'general'],
            ['key' => 'users.manage', 'name' => 'Kelola pengguna dan peran', 'group' => 'access'],
            ['key' => 'settings.manage', 'name' => 'Kelola pengaturan situs global', 'group' => 'settings'],
            ['key' => 'settings.edit', 'name' => 'Ubah pengaturan situs', 'group' => 'settings'],
            ['key' => 'content.create', 'name' => 'Buat konten', 'group' => 'content'],
            ['key' => 'content.edit.any', 'name' => 'Edit konten mana pun', 'group' => 'content'],
            ['key' => 'content.edit.own', 'name' => 'Edit konten sendiri', 'group' => 'content'],
            ['key' => 'content.approve', 'name' => 'Setujui / terbitkan konten', 'group' => 'content'],
            ['key' => 'content.approve.spmb', 'name' => 'Setujui / terbitkan konten SPMB', 'group' => 'content'],
            ['key' => 'media.view', 'name' => 'Lihat pustaka media', 'group' => 'media'],
            ['key' => 'media.upload', 'name' => 'Unggah media', 'group' => 'media'],
            ['key' => 'media.manage', 'name' => 'Kelola pustaka media', 'group' => 'media'],
            ['key' => 'audit.view', 'name' => 'Lihat log audit', 'group' => 'general'],
            ['key' => 'content.delete.permanent', 'name' => 'Hapus konten secara permanen', 'group' => 'content'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['key' => $permission['key']], $permission);
        }

        $roles = [
            'super-admin' => [
                'name' => 'Super Administrator',
                'description' => 'Pemimpin TI sekolah / pemilik sistem: mengelola administrator, peran, kebijakan keamanan, semua konten, pengaturan, dan log audit.',
                'permissions' => array_column($permissions, 'key'),
            ],
            'website-admin' => [
                'name' => 'Website Administrator',
                'description' => 'Operator situs sekolah: mengelola sebagian besar konten publik, menu, komposisi beranda, media, dan pengaturan publikasi.',
                'permissions' => [
                    'dashboard.view',
                    'settings.manage',
                    'settings.edit',
                    'content.create',
                    'content.edit.any',
                    'content.approve',
                    'media.view',
                    'media.upload',
                    'media.manage',
                    'audit.view',
                    // "Restricted": policy limits non-super-admins to
                    // permanent deletion of unpublished content only.
                    'content.delete.permanent',
                ],
            ],
            'editor' => [
                'name' => 'Editor / Approver',
                'description' => 'Humas, wakil kepala sekolah, atau peninjau ditunjuk: meninjau kiriman, mengedit, menyetujui, menerbitkan, tidak menerbitkan, dan mengarsipkan dalam cakupan tugas.',
                'permissions' => [
                    'dashboard.view',
                    'content.create',
                    'content.edit.any',
                    'content.approve',
                    'media.view',
                    'media.upload',
                    'media.manage',
                ],
            ],
            'contributor' => [
                'name' => 'Contributor',
                'description' => 'Guru, koordinator kegiatan, atau staf: membuat dan mengedit draf sendiri, mengunggah media yang diizinkan, dan mengajukan untuk tinjauan.',
                'permissions' => [
                    'dashboard.view',
                    'content.create',
                    'content.edit.own',
                    'media.view',
                    'media.upload',
                ],
            ],
            'admissions-manager' => [
                'name' => 'Admissions Manager',
                'description' => 'Tim SPMB / PPDB: mengelola informasi penerimaan, linimasa, dokumen, dan tautan pendaftaran eksternal. Default policy: menyiapkan dan mengajukan konten; publikasi butuh persetujuan Editor atau Administrator.',
                'permissions' => [
                    'dashboard.view',
                    'content.create',
                    'content.edit.own',
                    'media.view',
                    'media.upload',
                    // content.approve.spmb is intentionally NOT granted by
                    // default (PRD §4.3 footnote); a Super Administrator
                    // assigns it explicitly when warranted.
                ],
            ],
            'auditor' => [
                'name' => 'Read-only Auditor',
                'description' => 'Peninjau leadership yang ditunjuk: melihat catatan konten, status, dan log aktivitas tanpa mengubah data.',
                'permissions' => [
                    'dashboard.view',
                    'media.view',
                    'audit.view',
                ],
            ],
        ];

        foreach ($roles as $slug => $role) {
            Role::updateOrCreate(
                ['slug' => $slug],
                ['name' => $role['name'], 'description' => $role['description'], 'guard' => 'admin']
            )->permissions()->sync(
                Permission::query()->whereIn('key', $role['permissions'])->pluck('id')
            );
        }
    }
}
