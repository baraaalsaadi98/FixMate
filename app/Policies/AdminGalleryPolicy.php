<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ProviderGallery;

class AdminGalleryPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function view(Admin $admin, ProviderGallery $gallery): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function create(Admin $admin): bool
    {
        return false; // حسب الحاجة
    }

    public function update(Admin $admin, ProviderGallery $gallery): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function delete(Admin $admin, ProviderGallery $gallery): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function restore(Admin $admin, ProviderGallery $gallery): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function forceDelete(Admin $admin, ProviderGallery $gallery): bool
    {
        return $admin->hasRole('super_admin');
    }
}
