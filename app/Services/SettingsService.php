<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsService
{
    public function get(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }

    public function set(string $key, mixed $value): void
    {
        Setting::set($key, $value);
    }

    public function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }

    public function group(string $group): array
    {
        return Setting::group($group)->mapWithKeys(fn($s) => [$s->key => $s->value])->toArray();
    }

    /**
     * Return settings as a flat array for use in Blade views.
     * Injected via AppServiceProvider into all views.
     */
    public function forView(): array
    {
        return Cache::remember('settings_for_view', 3600, function () {
            return Setting::where('is_public', true)
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    /**
     * Default settings seeded on install.
     */
    public function defaults(): array
    {
        return [
            // General
            ['key' => 'site.name',        'value' => 'AgriNova Enterprises Limited', 'group' => 'general', 'type' => 'text',    'label' => 'Site Name',        'is_public' => true],
            ['key' => 'site.tagline',     'value' => 'Building Resilient Rural Communities', 'group' => 'general', 'type' => 'text', 'label' => 'Tagline', 'is_public' => true],
            ['key' => 'site.email',       'value' => 'info@agrinova.mw',             'group' => 'general', 'type' => 'text',    'label' => 'Contact Email',    'is_public' => true],
            ['key' => 'site.phone',       'value' => '+265 999 000 000',             'group' => 'general', 'type' => 'text',    'label' => 'Phone',            'is_public' => true],
            ['key' => 'site.address',     'value' => 'Rumphi District, Malawi',      'group' => 'general', 'type' => 'text',    'label' => 'Address',          'is_public' => true],
            ['key' => 'site.logo',        'value' => null,                           'group' => 'general', 'type' => 'image',   'label' => 'Logo',             'is_public' => true],
            ['key' => 'site.favicon',     'value' => null,                           'group' => 'general', 'type' => 'image',   'label' => 'Favicon',          'is_public' => true],
            ['key' => 'site.dark_mode',   'value' => 'system',                       'group' => 'general', 'type' => 'select',  'label' => 'Default Dark Mode', 'is_public' => true],

            // Social
            ['key' => 'social.facebook',  'value' => '',  'group' => 'social', 'type' => 'text', 'label' => 'Facebook URL',  'is_public' => true],
            ['key' => 'social.twitter',   'value' => '',  'group' => 'social', 'type' => 'text', 'label' => 'Twitter URL',   'is_public' => true],
            ['key' => 'social.linkedin',  'value' => '',  'group' => 'social', 'type' => 'text', 'label' => 'LinkedIn URL',  'is_public' => true],
            ['key' => 'social.youtube',   'value' => '',  'group' => 'social', 'type' => 'text', 'label' => 'YouTube URL',   'is_public' => true],

            // SEO
            ['key' => 'seo.meta_title',       'value' => 'AgriNova Enterprises Limited | Malawi Agribusiness NGO', 'group' => 'seo', 'type' => 'text',     'label' => 'Default Meta Title',       'is_public' => false],
            ['key' => 'seo.meta_description', 'value' => 'Improving food security and farmer incomes in rural Malawi through sustainable agricultural practices.', 'group' => 'seo', 'type' => 'textarea', 'label' => 'Default Meta Description', 'is_public' => false],
            ['key' => 'seo.google_analytics', 'value' => '',  'group' => 'seo', 'type' => 'text', 'label' => 'Google Analytics ID', 'is_public' => false],

            // Homepage impact counters
            ['key' => 'impact.farmers_reached', 'value' => '5000',  'group' => 'homepage', 'type' => 'text', 'label' => 'Farmers Reached', 'is_public' => true],
            ['key' => 'impact.districts',       'value' => '8',     'group' => 'homepage', 'type' => 'text', 'label' => 'Districts',       'is_public' => true],
            ['key' => 'impact.projects',        'value' => '24',    'group' => 'homepage', 'type' => 'text', 'label' => 'Active Projects',  'is_public' => true],
            ['key' => 'impact.years',           'value' => '10',    'group' => 'homepage', 'type' => 'text', 'label' => 'Years Operating',  'is_public' => true],

            // Footer
            ['key' => 'footer.about_text',  'value' => 'AgriNova Enterprises Limited is a Malawian agribusiness NGO dedicated to sustainable agriculture and farmer empowerment.', 'group' => 'footer', 'type' => 'textarea', 'label' => 'Footer About Text', 'is_public' => true],
            ['key' => 'footer.copyright',   'value' => '© 2025 AgriNova Enterprises Limited. All rights reserved.', 'group' => 'footer', 'type' => 'text', 'label' => 'Copyright Text', 'is_public' => true],
        ];
    }
}
