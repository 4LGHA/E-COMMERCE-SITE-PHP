<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin user
        User::updateOrCreate(
            ['email' => 'admin@bestlinkcollege.edu.ph'],
            [
                'name' => 'System Administrator',
                'email' => 'admin@bestlinkcollege.edu.ph',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => true,
                'email_verified_at' => now(),
                'phone' => '+63 123 456 7890',
                'address' => 'Best Link College of the Philippines, Philippines',
            ]
        );

        // Create sample finance team member
        $financeUser = User::updateOrCreate(
            ['email' => 'finance@bestlinkcollege.edu.ph'],
            [
                'name' => 'Finance Manager',
                'email' => 'finance@bestlinkcollege.edu.ph',
                'password' => Hash::make('finance123'),
                'role' => 'finance_team',
                'status' => true,
                'email_verified_at' => now(),
                'phone' => '+63 123 456 7891',
                'address' => 'Best Link College of the Philippines, Philippines',
            ]
        );

        // Create finance team member record
        $financeUser->financeTeamMember()->updateOrCreate(
            ['user_id' => $financeUser->id],
            [
                'department' => 'Finance',
                'access_level' => 'admin',
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // Create sample logistics partner
        $logisticsUser = User::updateOrCreate(
            ['email' => 'logistics@bestlinkcollege.edu.ph'],
            [
                'name' => 'Logistics Partner',
                'email' => 'logistics@bestlinkcollege.edu.ph',
                'password' => Hash::make('logistics123'),
                'role' => 'logistics_partner',
                'status' => true,
                'email_verified_at' => now(),
                'phone' => '+63 123 456 7892',
                'address' => 'Metro Manila, Philippines',
                'business_name' => 'Best Link Logistics',
            ]
        );

        // Create logistics partner record
        $logisticsUser->logisticsPartner()->updateOrCreate(
            ['user_id' => $logisticsUser->id],
            [
                'company_name' => 'Best Link Logistics',
                'service_areas' => ['Metro Manila', 'Cavite', 'Laguna', 'Rizal'],
                'vehicle_types' => ['Motorcycle', 'Van', 'Truck'],
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        // Create sample vendor
        $vendorUser = User::updateOrCreate(
            ['email' => 'vendor@bestlinkcollege.edu.ph'],
            [
                'name' => 'Sample Vendor',
                'email' => 'vendor@bestlinkcollege.edu.ph',
                'password' => Hash::make('vendor123'),
                'role' => 'vendor',
                'status' => true,
                'email_verified_at' => now(),
                'phone' => '+63 123 456 7893',
                'address' => 'Quezon City, Philippines',
                'business_name' => 'Best Link Store',
                'business_registration' => 'BLS-2024-001',
                'tax_id' => 'TIN-123456789',
            ]
        );

        // Create vendor record
        $vendorUser->vendor()->updateOrCreate(
            ['user_id' => $vendorUser->id],
            [
                'business_name' => 'Best Link Store',
                'business_registration' => 'BLS-2024-001',
                'tax_id' => 'TIN-123456789',
                'commission_rate' => 0.0500, // 5%
                'status' => 'approved',
                'approved_at' => now(),
            ]
        );

        $this->command->info('Default users created successfully!');
        $this->command->info('Admin: admin@bestlinkcollege.edu.ph / admin123');
        $this->command->info('Finance: finance@bestlinkcollege.edu.ph / finance123');
        $this->command->info('Logistics: logistics@bestlinkcollege.edu.ph / logistics123');
        $this->command->info('Vendor: vendor@bestlinkcollege.edu.ph / vendor123');
    }
}
