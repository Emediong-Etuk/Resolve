<?php

use App\Models\User;
use App\Models\Workspace;
use App\Notifications\SendWorkspaceInvite;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleSeeder::class);
});

it('creates a workspace with its creator as an owner member', function () {
    $owner = User::factory()->create();

    $response = $this->actingAs($owner, 'sanctum')->postJson('/api/workspace/create', [
        'name' => 'Resolve Support',
        'description' => 'Support workspace',
    ]);

    $response->assertOk();
    $workspaceId = $response->json('workspace.id');

    $this->assertDatabaseHas('user_workspace', [
        'user_id' => $owner->id,
        'workspace_id' => $workspaceId,
        'role' => 'owner',
    ]);
});

it('adds the authenticated invitee to the workspace from the invitation link', function () {
    Notification::fake();

    $owner = User::factory()->create();
    $invitee = User::factory()->create();
    $existingWorkspace = Workspace::create([
        'name' => 'Existing workspace',
        'description' => 'Already joined',
    ]);
    $invitee->workspaces()->attach($existingWorkspace->id, ['role' => 'member']);
    $workspace = Workspace::create([
        'name' => 'Resolve Support',
        'description' => 'Support workspace',
    ]);
    $workspace->users()->attach($owner->id, ['role' => 'owner']);

    $inviteResponse = $this->actingAs($owner, 'sanctum')
        ->postJson("/api/workspace/{$workspace->id}/invite", [
            'email' => $invitee->email,
        ]);

    $inviteResponse->assertOk();
    Notification::assertSentOnDemand(
        SendWorkspaceInvite::class,
        fn (SendWorkspaceInvite $notification, array $channels, object $notifiable): bool => $notifiable->routes['mail'] === $invitee->email
    );

    $inviteUrl = $inviteResponse->json('message');
    parse_str(parse_url($inviteUrl, PHP_URL_QUERY), $query);

    $acceptResponse = $this->actingAs($invitee, 'sanctum')->getJson($inviteUrl);

    $acceptResponse->assertOk()
        ->assertJsonPath('message', __('auth.workspace_invite_accepted'));

    $this->assertDatabaseHas('user_workspace', [
        'user_id' => $invitee->id,
        'workspace_id' => $workspace->id,
        'role' => 'member',
    ]);
    $this->assertDatabaseHas('user_workspace', [
        'user_id' => $invitee->id,
        'workspace_id' => $existingWorkspace->id,
        'role' => 'member',
    ]);

    $this->getJson('/api/workspace/view/all')
        ->assertOk()
        ->assertJsonCount(2, 'workspaces');

    expect(Cache::get('workspace-invite:'.$query['token']))->toBeNull();
});

it('rejects an invitation when another user tries to accept it', function () {
    $invitee = User::factory()->create();
    $otherUser = User::factory()->create();
    $workspace = Workspace::create([
        'name' => 'Resolve Support',
        'description' => 'Support workspace',
    ]);
    Cache::put('workspace-invite:test-token', [
        'user_id' => $invitee->id,
        'workspace_id' => $workspace->id,
    ], now()->addMinutes(10));

    $response = $this->actingAs($otherUser, 'sanctum')
        ->getJson("/api/workspace/{$workspace->id}/accept?token=test-token");

    $response->assertUnprocessable()
        ->assertInvalid(['token' => __('auth.workspace_invite_invalid')]);
    $this->assertDatabaseMissing('user_workspace', [
        'user_id' => $otherUser->id,
        'workspace_id' => $workspace->id,
    ]);
});

it('rejects an invitation when the route workspace does not match the token', function () {
    $invitee = User::factory()->create();
    $invitedWorkspace = Workspace::create([
        'name' => 'Invited workspace',
        'description' => 'Target workspace',
    ]);
    $routeWorkspace = Workspace::create([
        'name' => 'Other workspace',
        'description' => 'Different workspace',
    ]);
    Cache::put('workspace-invite:test-token', [
        'user_id' => $invitee->id,
        'workspace_id' => $invitedWorkspace->id,
    ], now()->addMinutes(10));

    $response = $this->actingAs($invitee, 'sanctum')
        ->getJson("/api/workspace/{$routeWorkspace->id}/accept?token=test-token");

    $response->assertUnprocessable()
        ->assertInvalid(['token' => __('auth.workspace_invite_invalid')]);
    $this->assertDatabaseMissing('user_workspace', [
        'user_id' => $invitee->id,
        'workspace_id' => $routeWorkspace->id,
    ]);
});

it('requires authentication to accept a workspace invitation', function () {
    $invitee = User::factory()->create();
    $workspace = Workspace::create([
        'name' => 'Resolve Support',
        'description' => 'Support workspace',
    ]);
    Cache::put('workspace-invite:test-token', [
        'user_id' => $invitee->id,
        'workspace_id' => $workspace->id,
    ], now()->addMinutes(10));

    $response = $this->getJson("/api/workspace/{$workspace->id}/accept?token=test-token");

    $response->assertUnauthorized();
    $this->assertDatabaseMissing('user_workspace', [
        'user_id' => $invitee->id,
        'workspace_id' => $workspace->id,
    ]);
});

it('hides workspaces from users who are not members', function () {
    $user = User::factory()->create();
    $workspace = Workspace::create([
        'name' => 'Private workspace',
        'description' => 'Not joined',
    ]);

    $response = $this->actingAs($user, 'sanctum')
        ->getJson("/api/workspace/{$workspace->id}/view");

    $response->assertNotFound();
});
