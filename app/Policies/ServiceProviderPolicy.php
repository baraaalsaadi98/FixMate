<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\ServiceProvider;
use App\Enums\Auth\PermissionsEnum;

class ServiceProviderPolicy
{
    public function before($user, $ability)
    {
        // إذا المستخدم هو Admin → صلاحيات كاملة
        if ($user instanceof Admin) {
            return true;
        }
    }

    public function viewAny(User $user): bool
    {
        return $user->can(PermissionsEnum::VIEW_PROVIDERS->value);
    }

    public function view(User $user, ServiceProvider $provider): bool
    {
        return $user->can(PermissionsEnum::VIEW_PROVIDERS->value)
            && ($user->hasRole('provider') && $provider->user_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::CREATE_PROVIDERS->value);
    }

    public function update(User $user, ServiceProvider $provider): bool
    {
        return $user->can(PermissionsEnum::UPDATE_PROVIDERS->value)
            && ($user->hasRole('provider') && $provider->user_id === $user->id);
    }

    public function delete(User $user, ServiceProvider $provider): bool
    {
        return $user->can(PermissionsEnum::DELETE_PROVIDERS->value)
            && ($user->hasRole('provider') && $provider->user_id === $user->id);
    }
}
