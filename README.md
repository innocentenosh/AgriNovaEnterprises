# AgriNova Laravel 12 — Phase 1: Architecture

## What's in this ZIP

All files are structured to mirror your Laravel project root. Copy them into the
corresponding paths in your project.

---

## File Map

```
COPY TO YOUR PROJECT ROOT:
├── tailwind.config.js                    → (replace existing)
├── config/agrinova.php                   → (new file)
├── routes/web.php                        → (replace existing)
│
├── database/
│   ├── migrations/
│   │   ├── 2025_01_01_000001_create_roles_table.php
│   │   ├── 2025_01_01_000002_create_permissions_table.php
│   │   ├── 2025_01_01_000003_modify_users_table.php
│   │   ├── 2025_01_01_000004_create_settings_table.php
│   │   ├── 2025_01_01_000005_create_media_table.php
│   │   ├── 2025_01_01_000006_create_seo_meta_table.php
│   │   ├── 2025_01_01_000007_create_categories_table.php
│   │   ├── 2025_01_01_000008_create_tags_table.php
│   │   ├── 2025_01_01_000009_create_posts_table.php
│   │   ├── 2025_01_01_000010_create_comments_table.php
│   │   ├── 2025_01_01_000011_create_services_table.php
│   │   ├── 2025_01_01_000012_create_projects_table.php
│   │   ├── 2025_01_01_000013_create_testimonials_table.php
│   │   ├── 2025_01_01_000014_create_team_members_table.php
│   │   ├── 2025_01_01_000015_create_contact_messages_table.php
│   │   └── 2025_01_01_000016_create_activity_logs_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── RolesAndPermissionsSeeder.php
│
└── app/
    ├── Models/
    │   ├── User.php              (replace existing)
    │   ├── Role.php
    │   ├── Permission.php
    │   ├── Setting.php
    │   ├── Media.php
    │   ├── SeoMeta.php
    │   ├── Category.php
    │   ├── Tag.php
    │   ├── Post.php
    │   ├── Comment.php
    │   ├── Service.php
    │   ├── Project.php
    │   ├── Testimonial.php
    │   ├── TeamMember.php
    │   ├── ContactMessage.php
    │   └── ActivityLog.php
    ├── Traits/
    │   ├── HasSlug.php
    │   ├── HasSeoMeta.php
    │   └── LogsActivity.php
    ├── Services/
    │   ├── Interfaces/
    │   │   └── PostServiceInterface.php
    │   ├── PostService.php
    │   ├── MediaService.php
    │   └── SettingsService.php
    ├── Repositories/
    │   ├── Interfaces/
    │   │   ├── BaseRepositoryInterface.php
    │   │   └── PostRepositoryInterface.php
    │   ├── BaseRepository.php
    │   └── PostRepository.php
    ├── Http/Middleware/
    │   ├── EnsureAdminIsActive.php
    │   └── CheckRole.php
    └── Providers/
        └── AppServiceProvider.php   (replace existing)
```

---

## After Copying — Run These Commands

```bash
# 1. Install required Composer packages
composer require intervention/image

# 2. Install Tailwind plugins
npm install -D @tailwindcss/typography @tailwindcss/forms @tailwindcss/aspect-ratio

# 3. Run all migrations (make sure your .env DB is configured first)
php artisan migrate

# 4. Seed roles, permissions, default settings, and super admin user
php artisan db:seed --class=RolesAndPermissionsSeeder

# 5. Register the new middleware aliases in bootstrap/app.php
# Add these inside ->withMiddleware():
#   $middleware->alias([
#       'admin.active' => \App\Http\Middleware\EnsureAdminIsActive::class,
#       'role'         => \App\Http\Middleware\CheckRole::class,
#   ]);

# 6. Create the storage symlink (if not done already)
php artisan storage:link

# 7. Build assets
npm run dev
```

---

## Register Middleware (bootstrap/app.php)

Open `bootstrap/app.php` and add the aliases inside `->withMiddleware()`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin.active' => \App\Http\Middleware\EnsureAdminIsActive::class,
        'role'         => \App\Http\Middleware\CheckRole::class,
    ]);
})
```

---

## Default Admin Login

After seeding, log in at `/admin` with:

```
Email:    admin@agrinova.mw
Password: AgriNova@2025!
```

**⚠ Change this password immediately after your first login.**

---

## What Phase 2 Will Add

- Laravel Breeze authentication scaffold
- Complete admin dashboard layout (sidebar, topbar, dark mode toggle)
- CRUD controllers for all 10 content modules
- Rich text editor integration (TipTap)
- Media uploader with drag & drop
- Dashboard analytics widgets
