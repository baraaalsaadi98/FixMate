<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Enums\Status\AdminStatus;
use App\Enums\Status\AdminType ;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
       
        $superAdmin = Admin::firstOrCreate(
            ['email' => 'admin@fixmate.com'],
            [
                'name'       => 'Super Admin',
                'phone'      => '0912345678',
                'password'   => Hash::make('Admin@123'), 
                'admin_type' => AdminType::SuperAdmin->value,
                'status'     => AdminStatus::Active,
            ]
        );

        
        if (!$superAdmin->hasRole(AdminType::SuperAdmin->value)) {
            $superAdmin->assignRole(AdminType::SuperAdmin->value);
        }
    }
}
