<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\SettingsService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Create Permissions ─────────────────────────────────
        $permissions = [
            // Posts
            ['name' => 'View Posts',    'slug' => 'view-posts',    'group' => 'posts'],
            ['name' => 'Create Posts',  'slug' => 'create-posts',  'group' => 'posts'],
            ['name' => 'Edit Posts',    'slug' => 'edit-posts',    'group' => 'posts'],
            ['name' => 'Delete Posts',  'slug' => 'delete-posts',  'group' => 'posts'],
            ['name' => 'Publish Posts', 'slug' => 'publish-posts', 'group' => 'posts'],

            // Services
            ['name' => 'Manage Services', 'slug' => 'manage-services', 'group' => 'services'],

            // Projects
            ['name' => 'Manage Projects', 'slug' => 'manage-projects', 'group' => 'projects'],

            // Testimonials
            ['name' => 'Manage Testimonials', 'slug' => 'manage-testimonials', 'group' => 'testimonials'],

            // Team
            ['name' => 'Manage Team', 'slug' => 'manage-team', 'group' => 'team'],

            // Media
            ['name' => 'Upload Media', 'slug' => 'upload-media', 'group' => 'media'],
            ['name' => 'Delete Media', 'slug' => 'delete-media', 'group' => 'media'],

            // Comments
            ['name' => 'Moderate Comments', 'slug' => 'moderate-comments', 'group' => 'comments'],

            // Messages
            ['name' => 'View Messages', 'slug' => 'view-messages', 'group' => 'messages'],

            // SEO
            ['name' => 'Manage SEO', 'slug' => 'manage-seo', 'group' => 'seo'],

            // Settings
            ['name' => 'Manage Settings', 'slug' => 'manage-settings', 'group' => 'settings'],

            // Users
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'group' => 'users'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }

        // ── 2. Create Roles ───────────────────────────────────────
        $superAdmin = Role::firstOrCreate(['slug' => Role::SUPER_ADMIN], [
            'name'        => 'Super Admin',
            'description' => 'Full access to all features and settings.',
        ]);

        $editor = Role::firstOrCreate(['slug' => Role::EDITOR], [
            'name'        => 'Editor',
            'description' => 'Can manage content but not users or system settings.',
        ]);

        $viewer = Role::firstOrCreate(['slug' => Role::VIEWER], [
            'name'        => 'Viewer',
            'description' => 'Read-only access to admin panel.',
        ]);

        // ── 3. Assign Permissions to Roles ────────────────────────
        // Super Admin gets ALL permissions
        $superAdmin->permissions()->sync(Permission::all());

        // Editor gets content-management permissions
        $editorPermissions = Permission::whereIn('slug', [
            'view-posts', 'create-posts', 'edit-posts', 'publish-posts',
            'manage-services', 'manage-projects', 'manage-testimonials',
            'manage-team', 'upload-media', 'moderate-comments',
            'view-messages', 'manage-seo',
        ])->get();
        $editor->permissions()->sync($editorPermissions);

        // Viewer gets read-only permissions
        $viewerPermissions = Permission::whereIn('slug', [
            'view-posts', 'view-messages',
        ])->get();
        $viewer->permissions()->sync($viewerPermissions);

        // ── 4. Create Super Admin User ────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@agrinova.mw'],
            [
                'name'              => 'AgriNova Admin',
                'password'          => Hash::make('AgriNova@2025!'),  // ← CHANGE THIS
                'role_id'           => $superAdmin->id,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );

        // ── 5. Seed Default Settings ──────────────────────────────
        $settingsService = app(SettingsService::class);

        foreach ($settingsService->defaults() as $setting) {
            \App\Models\Setting::firstOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('✅ Roles, permissions, super admin user, and settings seeded.');
        $this->command->warn('⚠  Change the super admin password immediately after first login!');
    }
}
