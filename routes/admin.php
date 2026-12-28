<?php

/*
|--------------------------------------------------------------------------
| Admin CMS Routes (PRD §5.2)
|--------------------------------------------------------------------------
|
| Authenticated, role-checked administrative surfaces served on the admin
| subdomain. Every protected route enforces the admin guard and
| permissions server-side (PRD §4.3, §12.1); front-end visibility is
| never a security boundary.
|
*/

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\MfaController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
 * Authentication screens (PRD §12.1). No public self-registration:
 * admin accounts are provisioned by a Super Administrator (PRD §4.4).
 */
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:admin-login')
        ->name('admin.login.store');

    Route::get('/lupa-kata-sandi', [ResetPasswordController::class, 'create'])->name('admin.password.request');
    Route::post('/lupa-kata-sandi', [ResetPasswordController::class, 'sendLink'])
        ->middleware('throttle:password-reset')
        ->name('admin.password.email');
    Route::get('/reset-kata-sandi/{token}', [ResetPasswordController::class, 'reset'])->name('admin.password.reset');
    Route::post('/reset-kata-sandi', [ResetPasswordController::class, 'update'])->name('admin.password.update');
});

/*
 * MFA challenge (PRD §12.1): reached after a successful password check
 * for accounts with multi-factor authentication enabled.
 */
Route::middleware('guest:admin')->group(function () {
    Route::get('/mfa', [MfaController::class, 'challenge'])->name('admin.mfa.challenge');
    Route::post('/mfa', [MfaController::class, 'verify'])
        ->middleware('throttle:admin-mfa')
        ->name('admin.mfa.verify');
});

/*
 * Authenticated CMS.
 */
Route::middleware('auth:admin')->group(function () {
    // Admin host root: land on the dashboard. Guests are redirected to the
    // sign-in screen by the auth middleware (PRD §12.1).
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('admin.root');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('admin.logout');

    // Dashboard (PRD §8.2).
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard.view')
        ->name('admin.dashboard');
    // Image folders under public/images.
    Route::controller(\App\Http\Controllers\Admin\FolderController::class)->prefix('folder-gambar')->name('admin.folder.')->middleware('permission:media.upload')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/folder', 'folder')->name('folder');
        Route::post('/unggah', 'upload')->name('upload');
        Route::post('/slot', 'slot')->name('slot');
        Route::delete('/', 'destroy')->middleware('permission:media.manage')->name('destroy');
    });

    // Content managers (PRD §8.3), grouped under /content.
    Route::prefix('content')->name('admin.content.')->group(function () {
        // Activities (PRD §7.3).
        Route::resource('activities', ActivityController::class)
            ->parameters(['activities' => 'activity']);
        Route::post('activities/{content}/submit', [ActivityController::class, 'submit'])->name('activities.submit');
        Route::post('activities/{content}/approve', [ActivityController::class, 'approve'])->name('activities.approve');
        Route::post('activities/{content}/request-changes', [ActivityController::class, 'requestChanges'])->name('activities.request-changes');
        Route::post('activities/{content}/publish', [ActivityController::class, 'publish'])->name('activities.publish');
        Route::post('activities/{content}/unpublish', [ActivityController::class, 'unpublish'])->name('activities.unpublish');
        Route::post('activities/{content}/archive', [ActivityController::class, 'archive'])->name('activities.archive');

        // News.
        Route::resource('news', PostController::class)
            ->parameters(['news' => 'post']);
        Route::post('news/{content}/submit', [PostController::class, 'submit'])->name('news.submit');
        Route::post('news/{content}/approve', [PostController::class, 'approve'])->name('news.approve');
        Route::post('news/{content}/request-changes', [PostController::class, 'requestChanges'])->name('news.request-changes');
        Route::post('news/{content}/publish', [PostController::class, 'publish'])->name('news.publish');
        Route::post('news/{content}/unpublish', [PostController::class, 'unpublish'])->name('news.unpublish');
        Route::post('news/{content}/archive', [PostController::class, 'archive'])->name('news.archive');

        // Announcements.
        Route::resource('announcements', AnnouncementController::class)
            ->parameters(['announcements' => 'announcement']);
        Route::post('announcements/{content}/submit', [AnnouncementController::class, 'submit'])->name('announcements.submit');
        Route::post('announcements/{content}/approve', [AnnouncementController::class, 'approve'])->name('announcements.approve');
        Route::post('announcements/{content}/request-changes', [AnnouncementController::class, 'requestChanges'])->name('announcements.request-changes');
        Route::post('announcements/{content}/publish', [AnnouncementController::class, 'publish'])->name('announcements.publish');
        Route::post('announcements/{content}/unpublish', [AnnouncementController::class, 'unpublish'])->name('announcements.unpublish');
        Route::post('announcements/{content}/archive', [AnnouncementController::class, 'archive'])->name('announcements.archive');

        // Achievements.
        Route::resource('achievements', AchievementController::class)
            ->parameters(['achievements' => 'achievement']);
        Route::post('achievements/{content}/submit', [AchievementController::class, 'submit'])->name('achievements.submit');
        Route::post('achievements/{content}/approve', [AchievementController::class, 'approve'])->name('achievements.approve');
        Route::post('achievements/{content}/request-changes', [AchievementController::class, 'requestChanges'])->name('achievements.request-changes');
        Route::post('achievements/{content}/publish', [AchievementController::class, 'publish'])->name('achievements.publish');
        Route::post('achievements/{content}/unpublish', [AchievementController::class, 'unpublish'])->name('achievements.unpublish');
        Route::post('achievements/{content}/archive', [AchievementController::class, 'archive'])->name('achievements.archive');

        // Programs.
        Route::resource('programs', ProgramController::class)
            ->parameters(['programs' => 'program']);
        Route::post('programs/{content}/submit', [ProgramController::class, 'submit'])->name('programs.submit');
        Route::post('programs/{content}/approve', [ProgramController::class, 'approve'])->name('programs.approve');
        Route::post('programs/{content}/request-changes', [ProgramController::class, 'requestChanges'])->name('programs.request-changes');
        Route::post('programs/{content}/publish', [ProgramController::class, 'publish'])->name('programs.publish');
        Route::post('programs/{content}/unpublish', [ProgramController::class, 'unpublish'])->name('programs.unpublish');
        Route::post('programs/{content}/archive', [ProgramController::class, 'archive'])->name('programs.archive');

        // Pages & sections (structured profile pages, privacy notice).
        Route::resource('pages', PageController::class)
            ->parameters(['pages' => 'page']);
        Route::post('pages/{content}/submit', [PageController::class, 'submit'])->name('pages.submit');
        Route::post('pages/{content}/approve', [PageController::class, 'approve'])->name('pages.approve');
        Route::post('pages/{content}/request-changes', [PageController::class, 'requestChanges'])->name('pages.request-changes');
        Route::post('pages/{content}/publish', [PageController::class, 'publish'])->name('pages.publish');
        Route::post('pages/{content}/unpublish', [PageController::class, 'unpublish'])->name('pages.unpublish');
        Route::post('pages/{content}/archive', [PageController::class, 'archive'])->name('pages.archive');

        // Galleries.
        Route::resource('galleries', GalleryController::class)
            ->parameters(['galleries' => 'gallery']);
        Route::post('galleries/{content}/submit', [GalleryController::class, 'submit'])->name('galleries.submit');
        Route::post('galleries/{content}/approve', [GalleryController::class, 'approve'])->name('galleries.approve');
        Route::post('galleries/{content}/request-changes', [GalleryController::class, 'requestChanges'])->name('galleries.request-changes');
        Route::post('galleries/{content}/publish', [GalleryController::class, 'publish'])->name('galleries.publish');
        Route::post('galleries/{content}/unpublish', [GalleryController::class, 'unpublish'])->name('galleries.unpublish');
        Route::post('galleries/{content}/archive', [GalleryController::class, 'archive'])->name('galleries.archive');

        // SPMB content manager (PRD §8.3): the admission information hub.
        Route::get('admissions', [AdmissionController::class, 'edit'])->name('admissions.edit');
        Route::put('admissions', [AdmissionController::class, 'update'])->name('admissions.update');
    });

    // Media library (PRD §8.6).
    Route::get('/media', [MediaController::class, 'index'])
        ->middleware('permission:media.view')
        ->name('admin.media.index');
    Route::post('/media', [MediaController::class, 'store'])
        ->middleware('permission:media.upload')
        ->name('admin.media.store');
    Route::put('/media/{media}', [MediaController::class, 'update'])
        ->middleware('permission:media.manage')
        ->name('admin.media.update');
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])
        ->middleware('permission:media.manage')
        ->name('admin.media.destroy');

    // Navigation, footer, and homepage composition (PRD §8.4, §8.7).
    Route::middleware('permission:settings.manage,settings.edit')->group(function () {
        Route::get('/navigation', [NavigationController::class, 'index'])->name('admin.navigation.index');
        Route::post('/navigation', [NavigationController::class, 'store'])->name('admin.navigation.store');
        Route::put('/navigation/{menuItem}', [NavigationController::class, 'update'])->name('admin.navigation.update');
        Route::delete('/navigation/{menuItem}', [NavigationController::class, 'destroy'])->name('admin.navigation.destroy');

        Route::get('/homepage', [HomepageController::class, 'edit'])->name('admin.homepage.edit');
        Route::put('/homepage', [HomepageController::class, 'update'])->name('admin.homepage.update');
        Route::put('/homepage/sections/{section}', [HomepageController::class, 'updateSection'])->name('admin.homepage.sections.update');
        Route::post('/homepage/sections/reorder', [HomepageController::class, 'reorderSections'])->name('admin.homepage.sections.reorder');
        Route::post('/homepage/publish', [HomepageController::class, 'publish'])->name('admin.homepage.publish');
    });

    // User & role management (PRD §4.4) — restricted to Super Administrators.
    Route::name('admin.')->group(function () {
        Route::resource('users', UserController::class)
            ->parameters(['users' => 'user'])
            ->middleware('permission:users.manage');
    });

    // Audit trail (PRD §12.3) — append-only, visible to authorized roles.
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('permission:audit.view')
        ->name('admin.audit-logs.index');

    // Site, SEO, and global settings (PRD §8.7).
    Route::middleware('permission:settings.manage,settings.edit')->group(function () {
        Route::get('/settings', [SettingController::class, 'edit'])->name('admin.settings');
        Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    });

    // Personal account & MFA (PRD §12.1).
    Route::get('/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/profile/mfa', [ProfileController::class, 'toggleMfa'])->name('admin.profile.mfa');
});
