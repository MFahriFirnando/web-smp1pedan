# SMP Negeri 1 Pedan — School Website & Admin CMS

A single Laravel application that serves two host-separated experiences over one
shared database, per `assets/SMP_Negeri_1_Pedan_PRD.md`:

- **Public website** (`smpnegerisatupedan.sch.id`) — Indonesian-language,
  visitor-facing pages: home, school profile, programs, achievements, activities,
  news & announcements, gallery, SPMB (admissions) information hub, contact, and
  search.
- **Admin CMS** (`admin.smpnegerisatupedan.sch.id`) — authenticated, role-checked
  content management: activities, news, announcements, achievements, programs,
  pages (including SPMB), galleries, media library, navigation, homepage
  composition, users & roles, audit trail, and site settings.

## Architecture

- **One app, two hosts.** Routes are bound per hostname in `routes/web.php`
  (`routes/public.php` and `routes/admin.php`). Administrative surfaces are only
  registered for the configured admin hostnames, so they never appear on the
  public host (PRD §13.3).
- **One database.** Public content and CMS content share the same tables.
- **Session isolation.** Each surface keeps its own session cookie
  (`smpn1_public_session` / `smpn1_admin_session`), set in
  `App\Http\Middleware\SetSiteContext` (PRD §12.2).
- **Server-side authorization.** Every protected route re-checks permissions via
  the `permission` middleware and policies; front-end visibility is never a
  security boundary (PRD §12.3).
- **Content workflow.** Draft → In Review → Approved → Scheduled → Published →
  Archived, with a Needs Changes return path (PRD §9.1), handled by
  `App\Http\Controllers\Admin\Concerns\HandlesContentWorkflow`.

## Requirements

- PHP 8.4 (this workspace uses a user-local static build at `~/.local/opt/php`).
- Composer (`~/.local/bin/composer`).
- Node.js / npm for asset bundling (Tailwind v4 via `@tailwindcss/vite`).

> Export the local toolchain before running PHP/Composer/Artisan commands:
>
> ```bash
> export PATH="$HOME/.local/opt:$HOME/.local/bin:$PATH"
> ```

## Setup

```bash
composer install
npm install

cp .env.example .env          # adjust hosts, database, mail, etc.
php artisan key:generate

php artisan migrate:fresh --seed
npm run build                  # or: npm run dev / composer run dev
```

Point your local hosts at `127.0.0.1` (or use `php artisan serve` with a `Host`
header):

- Public website → `localhost` (alias `127.0.0.1`)
- Admin CMS → `admin.localhost`

Production domains and the mail driver are configured through environment
variables (see `.env.example` and PRD §13.2). The dev database is SQLite; MySQL
or PostgreSQL is recommended for production.

## Seeded accounts (placeholders)

Seed accounts use `example.com` emails and a shared placeholder password
(`PlaceholderAdmin1!`, overridable via `SEED_ADMIN_PASSWORD`). **Replace these
before launch** (PRD §2.4):

| Role | Email |
| --- | --- |
| Super Administrator | `super.admin@example.com` |
| Website Administrator | `website.admin@example.com` |
| Editor / Approver | `editor@example.com` |
| Contributor | `contributor@example.com` |
| Admissions Manager | `admissions@example.com` |
| Read-only Auditor | `auditor@example.com` |

## Testing

```bash
php artisan test              # full suite (feature + unit)
php artisan test --filter=MediaUploadTest
```

Tests use an in-memory SQLite database and the `array` session/cache/mail drivers
(see `phpunit.xml`).

## Environment notes

- **Password hashing:** `HASH_DRIVER=bcrypt`. The static PHP build used here lacks
  `PASSWORD_ARGON2ID`; use Argon2id in production where available (PRD §12.1).
- **Image processing:** GD is present, but JPEG and WebP encoders are missing in
  this build — PNG is fully supported. `App\Services\ImageProcessor` validates
  real file content (MIME / magic bytes), enforces size and dimension limits,
  generates responsive variants, and strips EXIF by re-encoding (PRD §8.6).
- **`short_open_tag` is On** in this PHP build — avoid bare `<?` in Blade views.
