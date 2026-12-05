<?php

namespace App\Actions\Workspace;

use App\Models\User;
use App\Models\Workspace;

class ViewWorkspace
{
    public function execute(Workspace $workspace, User $user): Workspace
    {
        abort_unless($user->workspaces()->whereKey($workspace->getKey())->exists(), 404);

        return $workspace;
    }
}
