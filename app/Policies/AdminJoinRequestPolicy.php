<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\JoinRequest;

class AdminJoinRequestPolicy
{
    /**
     * Determine whether the admin can view any join requests.
     */
    public function viewAny(Admin $admin): bool
    {
        // بس الـ super_admin يسمح له يشوف كل الطلبات
        return $admin->hasRole('super_admin');
    }

    /**
     * Determine whether the admin can view a specific join request.
     */
    public function view(Admin $admin, JoinRequest $joinRequest): bool
    {
        return $admin->hasRole('super_admin');
    }

    /**
     * Determine whether the admin can create join requests.
     */
    public function create(Admin $admin): bool
    {
        // إذا مش ضروري يمكن ترجّع false
        return false;
    }

    /**
     * Determine whether the admin can update a join request.
     */
    public function update(Admin $admin, JoinRequest $joinRequest): bool
    {
        return $admin->hasRole('super_admin');
    }

    /**
     * Determine whether the admin can delete a join request.
     */
    public function delete(Admin $admin, JoinRequest $joinRequest): bool
    {
        return $admin->hasRole('super_admin');
    }

    /**
     * Determine whether the admin can restore a join request.
     */
    public function restore(Admin $admin, JoinRequest $joinRequest): bool
    {
        return $admin->hasRole('super_admin');
    }

    /**
     * Determine whether the admin can permanently delete a join request.
     */
    public function forceDelete(Admin $admin, JoinRequest $joinRequest): bool
    {
        return $admin->hasRole('super_admin');
    }
}
