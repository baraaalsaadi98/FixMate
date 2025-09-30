<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\ProviderGallery;
use App\Enums\Auth\PermissionsEnum;

class GalleryPolicy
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
        return $user->can(PermissionsEnum::VIEW_GALLERIES->value);
    }

    public function view(User $user, ProviderGallery $gallery): bool
    {
        return $user->can(PermissionsEnum::VIEW_GALLERIES->value)
            && $gallery->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can(PermissionsEnum::CREATE_GALLERIES->value);
    }

    public function update(User $user, ProviderGallery $gallery): bool
    {
        return $user->can(PermissionsEnum::UPDATE_GALLERIES->value)
            && $gallery->user_id === $user->id;
    }

    public function delete(User $user, ProviderGallery $gallery): bool
    {
        return $user->can(PermissionsEnum::DELETE_GALLERIES->value)
            && $gallery->user_id === $user->id;
    }
}
