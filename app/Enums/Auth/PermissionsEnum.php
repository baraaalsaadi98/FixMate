<?php

namespace App\Enums\Auth;

enum PermissionsEnum: string
{
    case VIEW_USERS   = 'view_users';
    case CREATE_USERS = 'create_users';
    case UPDATE_USERS = 'update_users';
    case DELETE_USERS = 'delete_users';
    case VIEW_PROVIDERS   = 'view_providers';
    case CREATE_PROVIDERS = 'create_providers';
    case UPDATE_PROVIDERS = 'update_providers';
    case DELETE_PROVIDERS = 'delete_providers';
    case VIEW_CATEGORIES   = 'view_categories';
    case CREATE_CATEGORIES = 'create_categories';
    case UPDATE_CATEGORIES = 'update_categories';
    case DELETE_CATEGORIES = 'delete_categories';
    case VIEW_LOCATIONS   = 'view_locations';
    case CREATE_LOCATIONS = 'create_locations';
    case UPDATE_LOCATIONS = 'update_locations';
    case DELETE_LOCATIONS = 'delete_locations';
    case VIEW_OFFERS   = 'view_offers';
    case CREATE_OFFERS = 'create_offers';
    case UPDATE_OFFERS = 'update_offers';
    case DELETE_OFFERS = 'delete_offers';
    case VIEW_GALLERIES   = 'view_galleries';
    case CREATE_GALLERIES = 'create_galleries';
    case UPDATE_GALLERIES = 'update_galleries';
    case DELETE_GALLERIES = 'delete_galleries';
    case VIEW_CONTACT_REQUESTS   = 'view_contact_requests';
    case UPDATE_CONTACT_REQUESTS = 'update_contact_requests';
    case DELETE_CONTACT_REQUESTS = 'delete_contact_requests';
    case VIEW_JOIN_REQUESTS   = 'view_join_requests';
    case UPDATE_JOIN_REQUESTS = 'update_join_requests';
    case DELETE_JOIN_REQUESTS = 'delete_join_requests';
    case VIEW_NOTIFICATIONS   = 'view_notifications';
    case CREATE_NOTIFICATIONS = 'create_notifications';
    case DELETE_NOTIFICATIONS = 'delete_notifications';
    case VIEW_SETTINGS   = 'view_settings';
    case UPDATE_SETTINGS = 'update_settings';

    // ===== Provider Permissions (guard = provider) =====
    case PROVIDER_VIEW_OFFERS   = 'provider_view_offers';
    case PROVIDER_CREATE_OFFERS = 'provider_create_offers';
    case PROVIDER_UPDATE_OFFERS = 'provider_update_offers';
    case PROVIDER_VIEW_GALLERIES   = 'provider_view_galleries';
    case PROVIDER_CREATE_GALLERIES = 'provider_create_galleries';
    case PROVIDER_UPDATE_GALLERIES = 'provider_update_galleries';


    case USER_VIEW_OFFERS = 'user_view_offers';
    case USER_VIEW_GALLERIES = 'user_view_galleries';
    case USER_VIEW_PROVIDERS = 'user_view_providers';

    public function guard(): string
    {
        return match($this) {
            // Admin
            self::VIEW_USERS,
            self::CREATE_USERS,
            self::UPDATE_USERS,
            self::DELETE_USERS,
            self::VIEW_PROVIDERS,
            self::CREATE_PROVIDERS,
            self::UPDATE_PROVIDERS,
            self::DELETE_PROVIDERS,
            self::VIEW_CATEGORIES,
            self::CREATE_CATEGORIES,
            self::UPDATE_CATEGORIES,
            self::DELETE_CATEGORIES,
            self::VIEW_LOCATIONS,
            self::CREATE_LOCATIONS,
            self::UPDATE_LOCATIONS,
            self::DELETE_LOCATIONS,
            self::VIEW_OFFERS,
            self::CREATE_OFFERS,
            self::UPDATE_OFFERS,
            self::DELETE_OFFERS,
            self::VIEW_GALLERIES,
            self::CREATE_GALLERIES,
            self::UPDATE_GALLERIES,
            self::DELETE_GALLERIES,
            self::VIEW_CONTACT_REQUESTS,
            self::UPDATE_CONTACT_REQUESTS,
            self::DELETE_CONTACT_REQUESTS,
            self::VIEW_JOIN_REQUESTS,
            self::UPDATE_JOIN_REQUESTS,
            self::DELETE_JOIN_REQUESTS,
            self::VIEW_NOTIFICATIONS,
            self::CREATE_NOTIFICATIONS,
            self::DELETE_NOTIFICATIONS,
            self::VIEW_SETTINGS,
            self::UPDATE_SETTINGS => 'admin',

            // Provider
            self::PROVIDER_VIEW_OFFERS,
            self::PROVIDER_CREATE_OFFERS,
            self::PROVIDER_UPDATE_OFFERS,
            self::PROVIDER_VIEW_GALLERIES,
            self::PROVIDER_CREATE_GALLERIES,
            self::PROVIDER_UPDATE_GALLERIES => 'provider',

            // User
            self::USER_VIEW_OFFERS,
            self::USER_VIEW_GALLERIES,
            self::USER_VIEW_PROVIDERS => 'user',
        };
    }
}
