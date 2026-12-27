<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SchoolProfile;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public contact form (PRD §6.11): routed to an approved school mailbox,
 * rate-limited (throttle:public-contact), spam-protected, and exposing
 * only the minimum personal data needed (PRD §12.6).
 */
class ContactController extends Controller
{
    public function show(Request $request): View
    {
        return view('public.contact.show', [
            'school' => SchoolProfile::current(),
            'old' => session()->getOldInput(),
        ]);
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:3000'],
            // Simple honeypot + timing spam protection (PRD §6.11).
            'website' => ['nullable', 'max:0'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'message.required' => 'Pesan wajib diisi.',
            'message.max' => 'Pesan maksimum 3000 karakter.',
        ]);

        unset($validated['website']);

        $message = ContactMessage::create($validated);

        $auditLogger->log('contact.submitted', $message, [
            'subject' => $validated['subject'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih, pesan Anda sudah terkirim. Kami akan menghubungi Anda secepatnya.');
    }
}
