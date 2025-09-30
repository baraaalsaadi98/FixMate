<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Enums\Auth\PermissionsEnum;
use App\Enums\Status\AdminType;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * =========================
         * 1️⃣ إنشاء Permissions لكل guard
         * =========================
         */

        // Admin guard
        foreach (PermissionsEnum::cases() as $perm) {
            if ($perm->guard() === 'admin') {
                Permission::firstOrCreate([
                    'name' => $perm->value,
                    'guard_name' => 'admin',
                ]);
            }
        }

        // Provider guard
        $providerPermissions = collect(PermissionsEnum::cases())
            ->filter(fn($p) => $p->guard() === 'provider')
            ->map(fn($p) => $p->value)
            ->toArray();

        foreach ($providerPermissions as $perm) {
            Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'provider',
            ]);
        }

        // User guard
        $userPermissions = collect(PermissionsEnum::cases())
            ->filter(fn($p) => $p->guard() === 'user')
            ->map(fn($p) => $p->value)
            ->toArray();

        foreach ($userPermissions as $perm) {
            Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'user',
            ]);
        }

        /**
         * =========================
         * 2️⃣ Admin Types (guard: admin)
         * =========================
         */

        // SuperAdmin
        $superAdmin = Role::firstOrCreate([
            'name' => AdminType::SuperAdmin->value,
            'guard_name' => 'admin',
        ]);
        $superAdmin->syncPermissions(
            collect(PermissionsEnum::cases())
                ->filter(fn($p) => $p->guard() === 'admin')
                ->map(fn($p) => $p->value)
                ->toArray()
        );

        // Manager
        $manager = Role::firstOrCreate([
            'name' => AdminType::Manager->value,
            'guard_name' => 'admin',
        ]);
        $manager->syncPermissions([
            PermissionsEnum::VIEW_USERS->value,
            PermissionsEnum::VIEW_PROVIDERS->value,
            PermissionsEnum::UPDATE_PROVIDERS->value,
            PermissionsEnum::VIEW_OFFERS->value,
            PermissionsEnum::CREATE_OFFERS->value,
        ]);

        // Support
        $support = Role::firstOrCreate([
            'name' => AdminType::Support->value,
            'guard_name' => 'admin',
        ]);
        $support->syncPermissions([
            PermissionsEnum::VIEW_CONTACT_REQUESTS->value,
            PermissionsEnum::UPDATE_CONTACT_REQUESTS->value,
        ]);

        /**
         * =========================
         * 3️⃣ Provider Role (guard: provider)
         * =========================
         */
        $providerRole = Role::firstOrCreate([
            'name' => 'provider',
            'guard_name' => 'provider',
        ]);
        $providerRole->syncPermissions($providerPermissions);

        /**
         * =========================
         * 4️⃣ User Role (guard: user)
         * =========================
         */
        $userRole = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'user',
        ]);
        $userRole->syncPermissions($userPermissions);
    }
}
