<?php

namespace Database\Seeders;

use App\Models\Radmin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create super admin if it doesn't exist
        $superAdmin = Radmin::where('email', 'superadmin@assetlab.com')->first();
        
        if (!$superAdmin) {
            Radmin::create([
                'name' => 'Super Administrator',
                'email' => 'superadmin@assetlab.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'is_super_admin' => true,
            ]);
            
            $this->command->info('Super admin created successfully!');
            $this->command->info('Email: superadmin@assetlab.com');
            $this->command->info('Password: password123');
        } else {
            $this->command->info('Super admin already exists.');
        }
    }
}
