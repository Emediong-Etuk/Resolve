<?php

namespace App\Actions\Workspace;

use App\Models\Workspace;

class DeleteWorkspace
{
    public function execute(Workspace $workspace, string $userId): bool
    {
        abort_unless(
            $workspace->users()
                ->whereKey($userId)
                ->wherePivot('role', 'owner')
                ->exists(),
            404
        );

        return $workspace->delete();
    }
}
