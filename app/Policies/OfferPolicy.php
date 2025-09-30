<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Admin;
use App\Models\Offer;
use App\Enums\Auth\PermissionsEnum;

class OfferPolicy
{
    public function before(User|Admin $user, string $ability): bool|null
    {
        if ($user instanceof Admin) {
            return true; // الإدمن عنده كامل الصلاحيات
        }
        return null;
    }

    public function viewAny(User|Admin $user): bool
    {
        return $user instanceof User
            ? $user->can(PermissionsEnum::VIEW_OFFERS->value)
            : true;
    }

    public function update(User|Admin $user, Offer $offer): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user->can(PermissionsEnum::UPDATE_OFFERS->value)
            && $offer->user_id === $user->id;
    }

    public function delete(User|Admin $user, Offer $offer): bool
    {
        if ($user instanceof Admin) {
            return true;
        }

        return $user->can(PermissionsEnum::DELETE_OFFERS->value)
            && $offer->user_id === $user->id;
    }
}
