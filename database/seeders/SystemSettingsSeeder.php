<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Platform Settings
            [
                'key' => 'platform.name',
                'value' => 'Platform Control & Revenue Management System',
                'type' => 'string',
                'description' => 'Platform name displayed throughout the application',
                'is_public' => true,
            ],
            [
                'key' => 'platform.description',
                'value' => 'Comprehensive multi-role platform for Best Link College of the Philippines',
                'type' => 'string',
                'description' => 'Platform description for SEO and marketing',
                'is_public' => true,
            ],
            [
                'key' => 'platform.logo_url',
                'value' => '/images/logo.png',
                'type' => 'string',
                'description' => 'URL to the platform logo',
                'is_public' => true,
            ],

            // Commission Settings
            [
                'key' => 'commission.default_rate',
                'value' => '0.0500',
                'type' => 'float',
                'description' => 'Default commission rate for new vendors (5%)',
                'is_public' => false,
            ],
            [
                'key' => 'commission.minimum_payout',
                'value' => '1000.00',
                'type' => 'float',
                'description' => 'Minimum amount required for payout (PHP 1,000)',
                'is_public' => false,
            ],
            [
                'key' => 'commission.payout_schedule',
                'value' => 'weekly',
                'type' => 'string',
                'description' => 'Payout schedule: daily, weekly, monthly',
                'is_public' => false,
            ],

            // Subscription Settings
            [
                'key' => 'subscription.vendor_monthly_price',
                'value' => '999.00',
                'type' => 'float',
                'description' => 'Monthly subscription price for vendors (PHP 999)',
                'is_public' => true,
            ],
            [
                'key' => 'subscription.trial_days',
                'value' => '14',
                'type' => 'integer',
                'description' => 'Number of trial days for new vendor subscriptions',
                'is_public' => true,
            ],

            // Shipping Settings
            [
                'key' => 'shipping.default_rate',
                'value' => '50.00',
                'type' => 'float',
                'description' => 'Default shipping rate (PHP 50)',
                'is_public' => true,
            ],
            [
                'key' => 'shipping.free_shipping_threshold',
                'value' => '1500.00',
                'type' => 'float',
                'description' => 'Minimum order amount for free shipping (PHP 1,500)',
                'is_public' => true,
            ],
            [
                'key' => 'shipping.weight_based_pricing',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable weight-based shipping pricing',
                'is_public' => false,
            ],

            // Email Settings
            [
                'key' => 'email.from_name',
                'value' => 'Best Link College Platform',
                'type' => 'string',
                'description' => 'Default sender name for emails',
                'is_public' => false,
            ],
            [
                'key' => 'email.from_address',
                'value' => 'noreply@bestlinkcollege.edu.ph',
                'type' => 'string',
                'description' => 'Default sender email address',
                'is_public' => false,
            ],
            [
                'key' => 'email.notifications_enabled',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable email notifications',
                'is_public' => false,
            ],

            // Security Settings
            [
                'key' => 'security.max_login_attempts',
                'value' => '5',
                'type' => 'integer',
                'description' => 'Maximum login attempts before lockout',
                'is_public' => false,
            ],
            [
                'key' => 'security.lockout_duration',
                'value' => '15',
                'type' => 'integer',
                'description' => 'Account lockout duration in minutes',
                'is_public' => false,
            ],
            [
                'key' => 'security.password_min_length',
                'value' => '8',
                'type' => 'integer',
                'description' => 'Minimum password length',
                'is_public' => true,
            ],

            // File Upload Settings
            [
                'key' => 'upload.max_file_size',
                'value' => '10240',
                'type' => 'integer',
                'description' => 'Maximum file upload size in KB (10MB)',
                'is_public' => true,
            ],
            [
                'key' => 'upload.allowed_image_types',
                'value' => '["jpg", "jpeg", "png", "gif", "webp"]',
                'type' => 'json',
                'description' => 'Allowed image file types',
                'is_public' => true,
            ],
            [
                'key' => 'upload.max_product_images',
                'value' => '10',
                'type' => 'integer',
                'description' => 'Maximum number of images per product',
                'is_public' => true,
            ],

            // Business Settings
            [
                'key' => 'business.currency',
                'value' => 'PHP',
                'type' => 'string',
                'description' => 'Default currency code',
                'is_public' => true,
            ],
            [
                'key' => 'business.tax_rate',
                'value' => '0.12',
                'type' => 'float',
                'description' => 'Default tax rate (12% VAT)',
                'is_public' => true,
            ],
            [
                'key' => 'business.timezone',
                'value' => 'Asia/Manila',
                'type' => 'string',
                'description' => 'Business timezone',
                'is_public' => true,
            ],

            // Feature Flags
            [
                'key' => 'features.real_time_notifications',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable real-time notifications via Pusher',
                'is_public' => false,
            ],
            [
                'key' => 'features.vendor_registration',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Allow new vendor registrations',
                'is_public' => true,
            ],
            [
                'key' => 'features.logistics_tracking',
                'value' => '1',
                'type' => 'boolean',
                'description' => 'Enable logistics tracking features',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }

        $this->command->info('System settings seeded successfully!');
    }
}
