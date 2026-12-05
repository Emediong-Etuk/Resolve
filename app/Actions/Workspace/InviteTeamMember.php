<?php

namespace App\Actions\Workspace;

use App\Models\User;
use App\Models\Workspace;
use App\Notifications\SendWorkspaceInvite;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InviteTeamMember
{
    public function execute(string $inviteeEmail, Workspace $workspace, User $inviterUser): string
    {
        abort_unless($workspace->users()->whereKey($inviterUser->getKey())->exists(), 404);

        $invitee = User::query()->where('email', $inviteeEmail)->first();

        if (! $invitee) {
            throw ValidationException::withMessages([
                'email' => __('auth.user_not_found'),
            ]);
        }

        $token = Str::random(64);
        $cacheKey = 'workspace-invite:'.$token;

        Cache::put($cacheKey, [
            'user_id' => $invitee->getKey(),
            'workspace_id' => $workspace->getKey(),
        ], now()->addMinutes(10));

        $url = route('workspace.invites.accept', [
            'workspace' => $workspace->getKey(),
            'token' => $token,
        ]);

        Notification::route('mail', $inviteeEmail)->notify(
            new SendWorkspaceInvite($invitee->name, $url, $workspace->name)
        );

        return $url;
    }
}
