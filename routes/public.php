<?php

/*
|--------------------------------------------------------------------------
| Public Website Routes (PRD §5.1)
|--------------------------------------------------------------------------
|
| Visitor-facing, Indonesian-language pages served on the main domain.
| Public content is never protected by login; administrative surfaces are
| not registered here (PUB-001).
|
*/

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SpmbController;
use App\Http\Controllers\StaticPageController;
use Illuminate\Support\Facades\Route;

// Home — editorial landing page (PRD §6.2).
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/organisasi', 'public.organisasi')->name('organisasi');

// School profile (PRD §6.3) and advantages (PRD §6.4).
Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::get('/profil/sejarah', [ProfileController::class, 'sejarah'])->name('profile.sejarah');
Route::get('/profil/visi-misi', [ProfileController::class, 'visiMisi'])->name('profile.visi-misi');
Route::get('/profil/identitas', [ProfileController::class, 'identitas'])->name('profile.identitas');
Route::get('/profil/struktur', [ProfileController::class, 'struktur'])->name('profile.struktur');
Route::get('/profil/guru-staf', [ProfileController::class, 'guruStaf'])->name('profile.guru-staf');
Route::get('/profil/fasilitas', [ProfileController::class, 'fasilitas'])->name('profile.fasilitas');
Route::get('/keunggulan', [ProfileController::class, 'keunggulan'])->name('profile.keunggulan');

// Programs (PRD §6.5).
Route::get('/program', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/program/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');

// Achievements (PRD §6.6).
Route::get('/prestasi', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/prestasi/{achievement:slug}', [AchievementController::class, 'show'])->name('achievements.show');

// Activities & events — Activity Publishing Center (PRD §6.7, §7).
Route::get('/kegiatan', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/kegiatan/{activity:slug}', [ActivityController::class, 'show'])->name('activities.show');

// News and announcements (PRD §6.8).
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Gallery (PRD §6.9).
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galeri/{gallery:slug}', [GalleryController::class, 'show'])->name('galleries.show');

// SPMB / admission information hub (PRD §6.10).
Route::get('/spmb', [SpmbController::class, 'show'])->name('spmb.show');

// Contact (PRD §6.11) — rate-limited and spam-protected form.
Route::get('/kontak', [ContactController::class, 'show'])->name('contact.show');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:public-contact')
    ->name('contact.store');

// Search (PRD §10.3) — respects publication and expiry rules.
Route::get('/pencarian', [SearchController::class, 'index'])->name('search.index');

// Privacy notice (PRD §6.11, PUB-010).
Route::get('/kebijakan-privasi', [StaticPageController::class, 'privacy'])->name('pages.privacy');

// Signed, time-limited preview links for authorized reviewers only
// (PRD §7.4). Unpublished content must never be publicly shareable.
Route::get('/preview/{type}/{id}', [PreviewController::class, 'show'])
    ->middleware('signed')
    ->name('preview.show');

// SEO: sitemap and robots policy (PRD §13.3, §15.1).
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
