<?php
namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['group' => 'general', 'key' => 'company_name',       'value' => 'Kemanyanki Contractors, Manpower & General Supply Co. Limited', 'type' => 'string'],
            ['group' => 'general', 'key' => 'company_short_name', 'value' => 'Kemanyanki Contractors', 'type' => 'string'],
            ['group' => 'general', 'key' => 'tagline',            'value' => 'Together We Can', 'type' => 'string'],
            ['group' => 'general', 'key' => 'founded_year',       'value' => '2016', 'type' => 'string'],
            ['group' => 'general', 'key' => 'incorporation_date', 'value' => '2020-07-03', 'type' => 'string'],
            ['group' => 'general', 'key' => 'default_locale',     'value' => 'en', 'type' => 'string'],
            ['group' => 'general', 'key' => 'supported_locales',  'value' => json_encode(['en','sw']), 'type' => 'json'],
            ['group' => 'general', 'key' => 'company_description', 'value' => 'Multi-service contractor providing construction, manpower, general supply, civil engineering and mining support services. Operating since 2016, incorporated in 2020.', 'type' => 'text'],

            // Contact (EMPTY — Admin must fill from real data)
            ['group' => 'contact', 'key' => 'contact_email',      'value' => '', 'type' => 'string'],
            ['group' => 'contact', 'key' => 'contact_phone',      'value' => '', 'type' => 'string'],
            ['group' => 'contact', 'key' => 'secondary_phone',    'value' => '', 'type' => 'string'],
            ['group' => 'contact', 'key' => 'physical_address',   'value' => 'Tarime District, Mara Region, Tanzania Mainland', 'type' => 'string'],
            ['group' => 'contact', 'key' => 'postal_address',     'value' => '', 'type' => 'string'],
            ['group' => 'contact', 'key' => 'google_maps_embed',  'value' => '', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'office_hours',       'value' => '', 'type' => 'string'],

            // Branding
            ['group' => 'branding', 'key' => 'company_logo',       'value' => 'images/brand/logo-full.png', 'type' => 'image'],
            ['group' => 'branding', 'key' => 'company_logo_light', 'value' => 'images/brand/logo-white.png', 'type' => 'image'],
            ['group' => 'branding', 'key' => 'company_favicon',    'value' => 'images/brand/favicon-32x32.png', 'type' => 'image'],

            // Legal (verified only)
            ['group' => 'legal', 'key' => 'tin_number',      'value' => '142-041-189', 'type' => 'string'],
            ['group' => 'legal', 'key' => 'vrn_number',      'value' => '40-037754-L', 'type' => 'string'],
            ['group' => 'legal', 'key' => 'brela_number',    'value' => '142041189', 'type' => 'string'],
            ['group' => 'legal', 'key' => 'osha_number',     'value' => '214 420 002', 'type' => 'string'],

            // SEO defaults
            ['group' => 'seo', 'key' => 'meta_title_suffix',  'value' => ' | Kemanyanki Contractors', 'type' => 'string'],
            ['group' => 'seo', 'key' => 'default_meta_description', 'value' => 'Kemanyanki Contractors — construction, civil engineering, manpower, general supply and mining support services in Tanzania since 2016.', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'ga_tracking_id',     'value' => '', 'type' => 'string'],

            // System
            ['group' => 'system', 'key' => 'maintenance_mode',       'value' => '0', 'type' => 'boolean'],
            ['group' => 'system', 'key' => 'maintenance_message',    'value' => 'Site temporarily under maintenance. Please check back soon.', 'type' => 'text'],
            ['group' => 'system', 'key' => 'inquiry_notify_email',   'value' => '', 'type' => 'string'],
            ['group' => 'system', 'key' => 'application_notify_email', 'value' => '', 'type' => 'string'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(
                ['key' => $s['key']],
                ['group' => $s['group'], 'value' => $s['value'], 'type' => $s['type'], 'is_public' => true]
            );
        }

        $this->command->info('✓ Settings: ' . count($settings));
    }
}