<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\JoinRequest;
use App\Enums\Auth\PermissionsEnum;

class JoinRequestPolicy
{
    /**
     * Handle all abilities before checking them individually.
     */
    public function before(User|Admin $user, string $ability): bool|null
    {
        if ($user instanceof Admin) {
            return true; // الـ Admin عنده كل الصلاحيات
        }
        return null;
    }

    public function viewAny(User|Admin $user): bool
    {
        return $user instanceof User
            ? $user->can(PermissionsEnum::VIEW_JOIN_REQUESTS->value)
            : true;
    }

    public function update(User|Admin $user, JoinRequest $request): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user->can(PermissionsEnum::UPDATE_JOIN_REQUESTS->value)
            && $request->user_id === $user->id;
    }

    public function delete(User|Admin $user, JoinRequest $request): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user->can(PermissionsEnum::DELETE_JOIN_REQUESTS->value)
            && $request->user_id === $user->id;
    }
}
