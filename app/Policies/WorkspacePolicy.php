<?php

namespace App\Policies;

use App\Enums\RoleType;
use App\Models\Role;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Validation\ValidationException;

class WorkspacePolicy
{
    public function update(User $user, Workspace $workspace):bool
    {
        $hasWorkspaceAccess= $user->workspaces()->whereKey($workspace->getKey())->exists();

        $hasPermittedRole=$user->role()->whereIn('type',[RoleType::OWNER->value, RoleType::ADMIN->value])->exists();

        return $hasWorkspaceAccess && $hasPermittedRole;
    }

    public function view(User $user, Workspace $workspace):bool
    {
        $hasWorkspaceAccess= $user->workspaces()->whereKey($workspace->getKey())->exists();

        $hasPermittedRole=$user->role()->whereIn('type',[RoleType::OWNER->value, RoleType::ADMIN->value, RoleType::SUPPORT_AGENT->value])->exists();

        return $hasWorkspaceAccess && $hasPermittedRole;
    }

    public function delete(User $user, Workspace $workspace):bool
    {
       $hasWorkspaceAccess= $user->workspaces()->whereKey($workspace->getKey())->exists();

        $hasPermittedRole=$user->role()->whereIn('type',[RoleType::OWNER->value, RoleType::ADMIN->value])->exists();

        return $hasWorkspaceAccess && $hasPermittedRole;
    }


}
