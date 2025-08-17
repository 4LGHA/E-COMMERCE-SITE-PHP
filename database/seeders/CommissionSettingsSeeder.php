<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CommissionSetting;
use App\Models\Category;
use App\Models\User;

class CommissionSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin user for created_by field
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            $this->command->error('Admin user not found. Please run AdminUserSeeder first.');
            return;
        }

        // Create global commission setting
        CommissionSetting::updateOrCreate(
            [
                'type' => 'global',
                'category_id' => null,
                'vendor_id' => null,
            ],
            [
                'commission_rate' => 0.0500, // 5%
                'is_active' => true,
                'effective_from' => now(),
                'effective_until' => null,
                'notes' => 'Default global commission rate for all vendors and categories',
                'created_by' => $admin->id,
            ]
        );

        // Create category-specific commission settings
        $categoryCommissions = [
            'electronics' => 0.0300, // 3% for electronics
            'clothing-fashion' => 0.0700, // 7% for fashion
            'books-education' => 0.0200, // 2% for books (lower rate to encourage education)
            'health-beauty' => 0.0600, // 6% for health & beauty
            'food-beverages' => 0.0400, // 4% for food
        ];

        foreach ($categoryCommissions as $categorySlug => $rate) {
            $category = Category::where('slug', $categorySlug)->first();
            
            if ($category) {
                CommissionSetting::updateOrCreate(
                    [
                        'type' => 'category',
                        'category_id' => $category->id,
                        'vendor_id' => null,
                    ],
                    [
                        'commission_rate' => $rate,
                        'is_active' => true,
                        'effective_from' => now(),
                        'effective_until' => null,
                        'notes' => "Category-specific commission rate for {$category->name}",
                        'created_by' => $admin->id,
                    ]
                );
            }
        }

        $this->command->info('Commission settings seeded successfully!');
        $this->command->info('Global rate: 5%');
        $this->command->info('Electronics: 3%');
        $this->command->info('Fashion: 7%');
        $this->command->info('Books: 2%');
        $this->command->info('Health & Beauty: 6%');
        $this->command->info('Food: 4%');
    }
}
