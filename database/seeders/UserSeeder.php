<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Placeholder admin accounts (PRD §4.4): accounts are provisioned by a
 * Super Administrator; there is no public self-registration.
 *
 * PLACEHOLDER DATA — replace the emails and passwords before launch:
 * - Emails use example.com as a neutral placeholder domain.
 * - The shared seed password is a documented placeholder that MUST be
 *   changed for every real account (PRD §12.1).
 * - Each person must use an individual account; shared credentials are
 *   prohibited once real accounts exist.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('SEED_ADMIN_PASSWORD', 'PlaceholderAdmin1!');

        $accounts = [
            ['name' => 'Super Administrator (placeholder)', 'email' => 'super.admin@example.com', 'role' => 'super-admin'],
            ['name' => 'Website Administrator (placeholder)', 'email' => 'website.admin@example.com', 'role' => 'website-admin'],
            ['name' => 'Editor / Approver (placeholder)', 'email' => 'editor@example.com', 'role' => 'editor'],
            ['name' => 'Contributor (placeholder)', 'email' => 'contributor@example.com', 'role' => 'contributor'],
            ['name' => 'Admissions Manager (placeholder)', 'email' => 'admissions@example.com', 'role' => 'admissions-manager'],
            ['name' => 'Read-only Auditor (placeholder)', 'email' => 'auditor@example.com', 'role' => 'auditor'],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($password),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            $role = Role::where('slug', $account['role'])->first();

            if ($role !== null) {
                $user->roles()->syncWithoutDetaching([$role->getKey()]);
            }
        }
    }
}
