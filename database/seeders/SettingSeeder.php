<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ─── General ─────────────────────────────────────────────
            ['group' => 'general', 'key' => 'app_name',    'value' => 'Putra Tour Organizer', 'type' => 'text',    'label' => 'Website Name'],
            ['group' => 'general', 'key' => 'app_tagline', 'value' => 'Exclusive & Private Bali Tour Experience', 'type' => 'text', 'label' => 'Tagline'],
            ['group' => 'general', 'key' => 'app_logo',    'value' => null,  'type' => 'image',   'label' => 'Logo'],
            ['group' => 'general', 'key' => 'app_favicon', 'value' => null,  'type' => 'image',   'label' => 'Favicon'],
            ['group' => 'general', 'key' => 'hero_image',  'value' => null,  'type' => 'image',   'label' => 'Hero Background Image'],
            ['group' => 'general', 'key' => 'about_text',  'value' => 'Putra Tour Organizer is your gateway to exclusive, private Bali experiences.', 'type' => 'textarea', 'label' => 'About Text'],

            // ─── Contact ─────────────────────────────────────────────
            ['group' => 'contact', 'key' => 'contact_phone',    'value' => '+62 812 3456 7890', 'type' => 'text',  'label' => 'Phone Number'],
            ['group' => 'contact', 'key' => 'contact_whatsapp', 'value' => '6281234567890',     'type' => 'text',  'label' => 'WhatsApp Number (intl format, no +)'],
            ['group' => 'contact', 'key' => 'contact_email',    'value' => 'hello@putratour.com', 'type' => 'text', 'label' => 'Email Address'],
            ['group' => 'contact', 'key' => 'contact_address',  'value' => 'Bali, Indonesia',   'type' => 'textarea', 'label' => 'Address'],
            ['group' => 'contact', 'key' => 'operating_hours',  'value' => 'Mon–Sun: 08.00–20.00 WITA', 'type' => 'text', 'label' => 'Operating Hours'],

            // ─── Social ───────────────────────────────────────────────
            ['group' => 'social', 'key' => 'social_instagram', 'value' => '', 'type' => 'text', 'label' => 'Instagram URL'],
            ['group' => 'social', 'key' => 'social_facebook',  'value' => '', 'type' => 'text', 'label' => 'Facebook URL'],
            ['group' => 'social', 'key' => 'social_tiktok',    'value' => '', 'type' => 'text', 'label' => 'TikTok URL'],
            ['group' => 'social', 'key' => 'social_youtube',   'value' => '', 'type' => 'text', 'label' => 'YouTube URL'],

            // ─── Payment ─────────────────────────────────────────────
            ['group' => 'payment', 'key' => 'dp_percentage',      'value' => '50',  'type' => 'number', 'label' => 'DP Percentage (%)', 'description' => 'Default down payment percentage'],
            ['group' => 'payment', 'key' => 'booking_expiry_hours','value' => '24',  'type' => 'number', 'label' => 'Booking Expiry (Hours)', 'description' => 'Hours before unpaid order is auto-cancelled'],
            ['group' => 'payment', 'key' => 'payment_notes',      'value' => 'Full payment or 50% DP accepted. Remaining balance due before travel date.', 'type' => 'textarea', 'label' => 'Payment Notes'],

            // ─── WhatsApp (Fontee) ────────────────────────────────────
            ['group' => 'whatsapp', 'key' => 'fontee_enabled',        'value' => 'false', 'type' => 'boolean', 'label' => 'Enable WhatsApp Notifications'],
            ['group' => 'whatsapp', 'key' => 'fontee_api_key',        'value' => '',       'type' => 'text',    'label' => 'Fontee API Key'],
            ['group' => 'whatsapp', 'key' => 'fontee_sender_number',  'value' => '',       'type' => 'text',    'label' => 'WhatsApp Sender Number'],
            ['group' => 'whatsapp', 'key' => 'wa_notify_new_booking', 'value' => 'true',   'type' => 'boolean', 'label' => 'Notify Owner on New Booking'],
            ['group' => 'whatsapp', 'key' => 'wa_notify_payment',     'value' => 'true',   'type' => 'boolean', 'label' => 'Notify Customer on Payment'],
            ['group' => 'whatsapp', 'key' => 'wa_reminder_days',      'value' => '3',      'type' => 'number',  'label' => 'Pre-trip Reminder (days before)'],

            // ─── Mail ────────────────────────────────────────────────
            ['group' => 'mail', 'key' => 'mail_host',        'value' => 'mailpit',             'type' => 'text', 'label' => 'SMTP Host'],
            ['group' => 'mail', 'key' => 'mail_port',        'value' => '1025',                'type' => 'number', 'label' => 'SMTP Port'],
            ['group' => 'mail', 'key' => 'mail_from_address','value' => 'noreply@putratour.com','type' => 'text', 'label' => 'From Email'],
            ['group' => 'mail', 'key' => 'mail_from_name',   'value' => 'Putra Tour Organizer','type' => 'text', 'label' => 'From Name'],

            // ─── SEO ─────────────────────────────────────────────────
            ['group' => 'seo', 'key' => 'seo_title',       'value' => 'Putra Tour Organizer — Exclusive Bali Tour & Travel',         'type' => 'text',     'label' => 'Default Meta Title'],
            ['group' => 'seo', 'key' => 'seo_description', 'value' => 'Private and exclusive Bali, Lombok, Sumba, and Labuan Bajo tour experiences.', 'type' => 'textarea', 'label' => 'Default Meta Description'],
            ['group' => 'seo', 'key' => 'seo_keywords',    'value' => 'bali tour, private tour bali, honeymoon bali, luxury bali tour', 'type' => 'text', 'label' => 'Meta Keywords'],
            ['group' => 'seo', 'key' => 'og_image',        'value' => null, 'type' => 'image', 'label' => 'OG Image (Social Share)'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('Settings seeded: ' . count($settings) . ' settings.');
    }
}
