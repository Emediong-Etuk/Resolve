<?php

namespace App\Enums;

enum RolePermissions:string
{
    //
    case VIEW_PROFILE='profile:view';

    case UPDATE_PROFILE='profile:update';

    case UPLOAD_PROFILE_PHOTO='profile:upload-photo';
    case MANAGE_TWO_FACTOR_AUTH='profile:manage-two-factor';
    case VIEW_WORKSPACE='workspace:view';
    case CREATE_WORKSPACE='workspace:create';
    case UPDATE_WORKSPACE='workspace:update';
    case DELETE_WORKSPACE='workspace:delete';
    case MANAGE_LOGO='workspace:manage_logo';
    case INVITE_MEMBERS='workspace:invite_members';
    case VIEW_TICKETS='tickets:view';
    case ASSIGNED_TICKETS='tickets:assigned';
    case VIEW_ALL_TICKETS='tickets:view_all';
    case CREATE_TICKET='tickets:create';
    case UPDATE_TICKET='tickets:update';
    case DELETE_TICKET='tickets:delete';
    case UPDATE_TEAMS='teams:update';
    case CREATE_TEAMS='teams:create';
    case VIEW_TEAMS='teams:view';
    case VIEW_ALL_TEAMS='teams:view_all';
    case DELETE_TEAMS='teams:delete';
    case VIEW_ALL_USERS='users:view';
    case UPDATE_USERS='users:update';
    case DELETE_USERS='users:delete';
    case VIEW_ROLES='roles:view';
    case CREATE_ROLES='roles:create';
    case UPDATE_ROLES='roles:update';
    case DELETE_ROLES='roles:delete';
    case ASSIGN_ROLES='roles:assign';


    public static function values():array
    {
        return array_column(self::cases(), 'value');
    }

    public static function ownerPermissions():array
    {
        return self::values();
    }

    public static function adminPermissions():array
    {
        return [
            self::VIEW_PROFILE->value,
            self::UPDATE_PROFILE->value,
            self::UPLOAD_PROFILE_PHOTO->value,
            self::MANAGE_TWO_FACTOR_AUTH->value,
            self::VIEW_WORKSPACE->value,
            self::CREATE_WORKSPACE->value,
            self::UPDATE_WORKSPACE->value,
            self::DELETE_WORKSPACE->value,
            self::MANAGE_LOGO->value,
            self::INVITE_MEMBERS->value,
            self::VIEW_ALL_TICKETS->value,
            self::VIEW_TICKETS->value,
            self::ASSIGNED_TICKETS->value,
            self::CREATE_TICKET->value,
            self::UPDATE_TICKET->value,
            self::DELETE_TICKET->value,
            self::UPDATE_TEAMS->value,
            self::CREATE_TEAMS->value,
            self::VIEW_ALL_TEAMS->value,
            self::VIEW_TEAMS->value,
            self::DELETE_TEAMS->value,
            self::VIEW_ALL_USERS->value,
            self::UPDATE_USERS->value,
            self::DELETE_USERS->value,
            self::VIEW_ROLES->value,
            self::CREATE_ROLES->value,
            self::UPDATE_ROLES->value,
            self::DELETE_ROLES->value

        ];
    }

    public static function supportAgentPermissions():array
    {
        return[
            self::VIEW_PROFILE->value,
            self::UPDATE_PROFILE->value,
            self::UPLOAD_PROFILE_PHOTO->value,
            self::MANAGE_TWO_FACTOR_AUTH->value,
            self::VIEW_TICKETS->value,
            self::ASSIGNED_TICKETS->value,
            self::VIEW_ALL_TICKETS->value,
            self::CREATE_TICKET->value,
            self::UPDATE_TICKET->value,
        ];
    }


    public static function customerPermissions():array
    {
        return[
            self::VIEW_PROFILE->value,
            self::UPDATE_PROFILE->value,
            self::UPLOAD_PROFILE_PHOTO->value,
            self::MANAGE_TWO_FACTOR_AUTH->value,
            self::VIEW_WORKSPACE->value,
            self::VIEW_TICKETS->value,
            self::VIEW_ALL_TICKETS->value,
            self::CREATE_TICKET->value,
        ];
    }
}
