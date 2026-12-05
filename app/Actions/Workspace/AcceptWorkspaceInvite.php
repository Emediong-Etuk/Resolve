<?php

namespace App\Actions\Workspace;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class AcceptWorkspaceInvite
{
    public function execute(User $user, Workspace $workspace, string $token): void
    {
        $cacheKey = 'workspace-invite:'.$token;
        $invitation = Cache::get($cacheKey);

        if (
            ! is_array($invitation)
            || ($invitation['user_id'] ?? null) !== $user->getKey()
            || ($invitation['workspace_id'] ?? null) !== $workspace->getKey()
        ) {
            throw ValidationException::withMessages([
                'token' => __('auth.workspace_invite_invalid'),
            ]);
        }

        $workspace->users()->syncWithoutDetaching([$user->getKey()]);
        Cache::forget($cacheKey);
    }
}
