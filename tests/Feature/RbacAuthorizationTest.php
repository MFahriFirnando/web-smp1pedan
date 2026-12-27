<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Media;
use App\Models\Page;
use App\Models\Permission;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * RBAC (PRD §4.2, §4.3): server-side permission checks on every request.
 * Front-end visibility is never a security boundary, so each role's
 * access is asserted at the route level and at the policy level.
 */
class RbacAuthorizationTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function userWithRole(string $roleSlug): User
    {
        $user = User::factory()->create();

        $user->roles()->attach(Role::query()->where('slug', $roleSlug)->firstOrFail());

        return $user;
    }

    public function test_super_admin_can_access_every_admin_area(): void
    {
        $this->actingAs($this->userWithRole('super-admin'), 'admin');

        $this->get('http://admin.localhost/dashboard')->assertOk();
        $this->get('http://admin.localhost/content/activities')->assertOk();
        $this->get('http://admin.localhost/content/news')->assertOk();
        $this->get('http://admin.localhost/media')->assertOk();
        $this->get('http://admin.localhost/navigation')->assertOk();
        $this->get('http://admin.localhost/users')->assertOk();
        $this->get('http://admin.localhost/audit-logs')->assertOk();
        $this->get('http://admin.localhost/settings')->assertOk();
    }

    public function test_editor_manages_content_but_not_users_settings_or_audit(): void
    {
        $this->actingAs($this->userWithRole('editor'), 'admin');

        $this->get('http://admin.localhost/dashboard')->assertOk();
        $this->get('http://admin.localhost/content/news')->assertOk();
        $this->get('http://admin.localhost/media')->assertOk();

        $this->get('http://admin.localhost/users')->assertForbidden();
        $this->get('http://admin.localhost/settings')->assertForbidden();
        $this->get('http://admin.localhost/navigation')->assertForbidden();
        $this->get('http://admin.localhost/audit-logs')->assertForbidden();
    }

    public function test_contributor_has_limited_admin_access(): void
    {
        $this->actingAs($this->userWithRole('contributor'), 'admin');

        $this->get('http://admin.localhost/dashboard')->assertOk();
        $this->get('http://admin.localhost/media')->assertOk();

        $this->get('http://admin.localhost/users')->assertForbidden();
        $this->get('http://admin.localhost/settings')->assertForbidden();
        $this->get('http://admin.localhost/audit-logs')->assertForbidden();
    }

    public function test_admissions_manager_reaches_admission_content(): void
    {
        $this->actingAs($this->userWithRole('admissions-manager'), 'admin');

        $this->get('http://admin.localhost/dashboard')->assertOk();
        $this->get('http://admin.localhost/content/admissions')->assertOk();

        $this->get('http://admin.localhost/users')->assertForbidden();
        $this->get('http://admin.localhost/settings')->assertForbidden();
    }

    public function test_auditor_is_read_only(): void
    {
        $this->actingAs($this->userWithRole('auditor'), 'admin');

        $this->get('http://admin.localhost/dashboard')->assertOk();
        $this->get('http://admin.localhost/media')->assertOk();
        $this->get('http://admin.localhost/audit-logs')->assertOk();

        // Read-only: write actions are rejected server-side.
        $activity = Activity::factory()->create();

        $this->post('http://admin.localhost/content/activities/'.$activity->id.'/submit')
            ->assertForbidden();

        $this->post('http://admin.localhost/content/news', ['title' => 'Judul Baru'])
            ->assertForbidden();
    }

    public function test_content_policy_lets_editors_update_any_content(): void
    {
        $editor = $this->userWithRole('editor');
        $post = Post::factory()->create(['author_id' => User::factory()->create()->getKey()]);

        $this->assertTrue($editor->can('update', $post));
        $this->assertTrue($editor->can('publish', $post));

        // Editors do not hold content.delete.permanent by default.
        $this->assertFalse($editor->can('forceDelete', $post));
    }

    public function test_content_policy_limits_contributors_to_their_own_content(): void
    {
        $contributor = $this->userWithRole('contributor');

        $own = Post::factory()->create(['author_id' => $contributor->getKey()]);
        $others = Post::factory()->create(['author_id' => User::factory()->create()->getKey()]);

        $this->assertTrue($contributor->can('update', $own));
        $this->assertFalse($contributor->can('update', $others));
        $this->assertFalse($contributor->can('publish', $others));
    }

    public function test_force_delete_allows_anything_for_super_admins_but_only_unpublished_for_others(): void
    {
        $superAdmin = $this->userWithRole('super-admin');
        $websiteAdmin = $this->userWithRole('website-admin');

        $published = Post::factory()->published()->create();
        $draft = Post::factory()->create();

        $this->assertTrue($superAdmin->can('forceDelete', $published));
        $this->assertTrue($superAdmin->can('forceDelete', $draft));

        // Website Administrator holds content.delete.permanent but is not
        // a Super Administrator: the "Restricted" policy (PRD §4.3).
        $this->assertTrue($websiteAdmin->can('forceDelete', $draft));
        $this->assertFalse($websiteAdmin->can('forceDelete', $published));
    }

    public function test_admissions_manager_publish_rights_default_to_spmb_content_when_granted(): void
    {
        $admissions = $this->userWithRole('admissions-manager');

        // Default policy: no approve permission at all (PRD §4.3).
        $this->assertFalse($admissions->can('publish', Post::factory()->create()));
        $this->assertFalse($admissions->can('publish', Page::factory()->spmb()->create()));

        // A Super Administrator grants the SPMB approve permission.
        $admissions->roles()->first()->permissions()->attach(
            Permission::query()->where('key', 'content.approve.spmb')->firstOrFail()
        );

        // Refresh the cached role/permission relations so the policy sees
        // the freshly granted permission.
        $admissions->load('roles.permissions');

        $this->assertTrue($admissions->can('publish', Page::factory()->spmb()->create()));
        $this->assertFalse($admissions->can('publish', Page::factory()->create()));
    }

    public function test_media_policy_rules(): void
    {
        $contributor = $this->userWithRole('contributor');
        $editor = $this->userWithRole('editor');
        $auditor = $this->userWithRole('auditor');

        $ownMedia = Media::factory()->create(['uploader_id' => $contributor->getKey()]);
        $othersMedia = Media::factory()->create(['uploader_id' => User::factory()->create()->getKey()]);

        // Contributors upload and manage their own media.
        $this->assertTrue($contributor->can('create', Media::class));
        $this->assertTrue($contributor->can('update', $ownMedia));
        $this->assertFalse($contributor->can('update', $othersMedia));

        // Editors manage the whole library.
        $this->assertTrue($editor->can('update', $othersMedia));
        $this->assertTrue($editor->can('delete', $othersMedia));

        // Auditors only view.
        $this->assertTrue($auditor->can('view', $othersMedia));
        $this->assertFalse($auditor->can('update', $othersMedia));
    }
}
