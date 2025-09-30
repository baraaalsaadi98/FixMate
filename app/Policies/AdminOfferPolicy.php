<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Offer;

class AdminOfferPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function view(Admin $admin, Offer $offer): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function create(Admin $admin): bool
    {
        return false; // حسب الحاجة
    }

    public function update(Admin $admin, Offer $offer): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function delete(Admin $admin, Offer $offer): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function restore(Admin $admin, Offer $offer): bool
    {
        return $admin->hasRole('super_admin');
    }

    public function forceDelete(Admin $admin, Offer $offer): bool
    {
        return $admin->hasRole('super_admin');
    }
}
