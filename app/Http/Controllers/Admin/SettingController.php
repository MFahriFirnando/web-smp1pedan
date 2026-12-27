<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingsFormRequest;
use App\Models\SiteSetting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Site, SEO, and global settings manager (PRD §8.7): school name, logo,
 * approved tagline, default SEO values, timezone display, contact
 * mailbox, and social profiles. Changes to critical settings are logged.
 */
class SettingController extends Controller
{
    /**
     * Setting keys the admin settings screen renders, grouped by area
     * (PRD §8.7). Values are placeholders until the school verifies them.
     */
    public const SETTING_KEYS = [
        'general' => [
            'school_name' => 'Nama sekolah',
            'tagline' => 'Tagline yang disetujui',
            'timezone' => 'Zona waktu tampilan',
        ],
        'seo' => [
            'site_title' => 'Judul situs default',
            'site_description' => 'Deskripsi situs default',
        ],
        'contact' => [
            'contact_email' => 'Email kontak resmi',
            'contact_phone' => 'Telepon resmi',
            'address' => 'Alamat resmi',
        ],
        'social' => [
            'social_facebook' => 'Profil Facebook',
            'social_instagram' => 'Profil Instagram',
            'social_youtube' => 'Profil YouTube',
        ],
    ];

    public function edit(): View
    {
        $settings = SiteSetting::query()->get()->keyBy('key');

        return view('admin.settings.edit', [
            'groups' => self::SETTING_KEYS,
            'settings' => $settings,
        ]);
    }

    public function update(SettingsFormRequest $request, AuditLogger $auditLogger): RedirectResponse
    {
        $actorId = $request->user('admin')->getKey();

        foreach ($request->array('settings', []) as $key => $value) {
            SiteSetting::put($key, $value, 'general', $actorId);
        }

        $auditLogger->log('settings.updated', null, [
            'keys' => array_keys($request->array('settings', [])),
        ]);

        return back()->with('success', 'Pengaturan situs disimpan.');
    }
}
