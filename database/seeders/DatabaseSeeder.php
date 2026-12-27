<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * MVP seed order (PRD §10.1, §17):
 *
 * 1. Roles & permissions (RBAC foundation)
 * 2. Placeholder admin accounts
 * 3. School profile placeholder (unverified)
 * 4. Structural pages & sections
 * 5. Categories & tags
 * 6. Public navigation
 * 7. Site settings
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            SchoolProfileSeeder::class,
            StructuralPageSeeder::class,
            CategorySeeder::class,
            MenuSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
