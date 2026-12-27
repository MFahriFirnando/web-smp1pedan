<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

/**
 * Public contact form (PRD §6.11): Indonesian labels, server-side
 * validation, honeypot spam protection, and rate limiting
 * (throttle:public-contact).
 */
class ContactFormTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_contact_form_is_rendered(): void
    {
        $this->get('http://localhost/kontak')
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="message"', false);
    }

    public function test_contact_message_is_stored_and_confirmed(): void
    {
        $this->post('http://localhost/kontak', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'subject' => 'Pertanyaan PPDB',
            'message' => 'Apakah sekolah menerima siswa pindahan di tengah tahun?',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'subject' => 'Pertanyaan PPDB',
            'message' => 'Apakah sekolah menerima siswa pindahan di tengah tahun?',
        ]);

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_contact_validation_requires_name_email_and_message(): void
    {
        $this->post('http://localhost/kontak', [
            'name' => '',
            'email' => 'bukan-email',
            'subject' => null,
            'message' => '',
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_validation_messages_are_in_indonesian(): void
    {
        $this->post('http://localhost/kontak', [
            'name' => '',
            'email' => '',
            'message' => '',
        ])->assertSessionHasErrors([
            'name' => 'Nama wajib diisi.',
            'email' => 'Email wajib diisi.',
            'message' => 'Pesan wajib diisi.',
        ]);
    }

    public function test_honeypot_field_rejects_filled_values(): void
    {
        $this->post('http://localhost/kontak', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.test',
            'message' => 'Beli obat murah diskon besar',
            'website' => 'http://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_submissions_are_rate_limited(): void
    {
        // throttle:public-contact allows 3 submissions per minute.
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $this->post('http://localhost/kontak', [
                'name' => 'Pengunjung',
                'email' => 'pengunjung@example.test',
                'message' => 'Halo, saya ingin bertanya.',
            ])->assertSessionHas('success');
        }

        $this->post('http://localhost/kontak', [
            'name' => 'Pengunjung',
            'email' => 'pengunjung@example.test',
            'message' => 'Halo, saya ingin bertanya.',
        ])->assertStatus(429);
    }
}
