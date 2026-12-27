<?php

namespace Tests\Feature;

use App\Models\SchoolProfile;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * Host separation (PRD §13.3): one application serves the public
 * website on the main domain and the admin CMS on the admin subdomain,
 * sharing one database but keeping separate, host-only sessions.
 */
class HostRoutingTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_host_serves_the_public_website(): void
    {
        SchoolProfile::factory()->create();

        $this->get('http://localhost/')
            ->assertOk()
            ->assertSee('Kegiatan Terbaru', false);
    }

    public function test_admin_host_serves_the_admin_cms(): void
    {
        $this->get('http://admin.localhost/login')
            ->assertOk()
            ->assertSee('Masuk', false);
    }

    public function test_admin_routes_are_not_registered_on_the_public_host(): void
    {
        $this->get('http://localhost/login')->assertNotFound();
        $this->get('http://localhost/dashboard')->assertNotFound();
        $this->get('http://localhost/content/news')->assertNotFound();
    }

    public function test_public_routes_are_not_registered_on_the_admin_host(): void
    {
        // The admin host root is an admin route (PRD §12.1): authenticated
        // users land on the dashboard, guests are redirected to sign in.
        $this->get('http://admin.localhost/')
            ->assertRedirect(route('admin.login'));

        $this->get('http://admin.localhost/berita')->assertNotFound();
        $this->get('http://admin.localhost/sitemap.xml')->assertNotFound();
    }

    public function test_each_surface_uses_its_own_session_cookie(): void
    {
        // A failed sign-in flashes validation errors, forcing the admin
        // session cookie (host-only, PRD §12.2).
        $admin = $this->post('http://admin.localhost/login', [
            'email' => 'siapa@sekolah.test',
            'password' => 'PasswordSandi1!',
        ])->assertSessionHasErrors('email');

        $this->assertContains(
            'smpn1_admin_session',
            collect($admin->headers->getCookies())->map(fn ($cookie) => $cookie->getName())->all()
        );

        // A valid contact submission writes to the public session instead.
        $public = $this->post('http://localhost/kontak', [
            'name' => 'Pengunjung',
            'email' => 'pengunjung@example.test',
            'message' => 'Halo, saya ingin bertanya.',
        ])->assertRedirect();

        $this->assertContains(
            'smpn1_public_session',
            collect($public->headers->getCookies())->map(fn ($cookie) => $cookie->getName())->all()
        );
    }
}
