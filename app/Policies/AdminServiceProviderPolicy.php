<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ServiceProvider;

class AdminServiceProviderPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function view(Admin $admin, ServiceProvider $serviceProvider): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function create(Admin $admin): bool
    {
        return false; // حسب الحاجة
    }

    public function update(Admin $admin, ServiceProvider $serviceProvider): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function delete(Admin $admin, ServiceProvider $serviceProvider): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function restore(Admin $admin, ServiceProvider $serviceProvider): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function forceDelete(Admin $admin, ServiceProvider $serviceProvider): bool
    {
        return $admin->hasRole('super_admin');
    }
}
