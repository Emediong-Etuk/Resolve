<?php

namespace App\Actions\Workspace;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Collection;

class ViewWorkspaces
{
    /**
     * @return Collection<int, Workspace>
     */
    public function execute(User $user): Collection
    {
        return $user->workspaces()->get();
    }
}
