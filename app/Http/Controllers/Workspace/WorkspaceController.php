<?php

namespace App\Http\Controllers\Workspace;

use App\Actions\Workspace\AcceptWorkspaceInvite;
use App\Actions\Workspace\CreateWorkspace;
use App\Actions\Workspace\DeleteWorkspace;
use App\Actions\Workspace\InviteTeamMember;
use App\Actions\Workspace\UpdateWorkspace;
use App\Actions\Workspace\UploadWorkspaceLogo;
use App\Actions\Workspace\ViewWorkspace;
use App\Actions\Workspace\ViewWorkspaces;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateWorkspaceRequest;
use App\Http\Requests\SendInviteRequest;
use App\Http\Requests\UpdateWorkspaceRequest;
use App\Http\Requests\UploadWorkspaceLogoRequest;
use App\Models\Workspace;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkspaceController extends Controller
{
    //
    public function create(CreateWorkspaceRequest $request, CreateWorkspace $action): JsonResponse
    {
        $workspace = $action->execute(
            $request->string('name')->toString(),
            $request->string('description')->toString(),
            $request->validated('company_data'),
            $request->user()
        );

        return response()->json([
            'workspace' => $workspace,
        ]);
    }

    public function update(UpdateWorkspaceRequest $request, UpdateWorkspace $action, Workspace $workspace): JsonResponse
    {
        $this->authorize('update', $workspace);

        abort_unless($workspace->users()->whereKey($request->user()->getKey())->exists(), 404);

        $updateWorkspace = $action->execute($workspace->id, $request->validated());

        return response()->json(
            [
                'workspace' => $updateWorkspace,
            ]
        );
    }

    public function viewAll(Request $request, ViewWorkspaces $action): JsonResponse
    {
        $workspaces = $action->execute($request->user());

        return response()->json([
            'workspaces' => $workspaces,
        ]);
    }

    public function view(Request $request, Workspace $workspace, ViewWorkspace $action): JsonResponse
    {
        $this->authorize('view', $workspace);

        $workspace = $action->execute($workspace, $request->user());

        return response()->json([

            'workspace' => $workspace,
        ]);
    }

    public function delete(Workspace $workspace, DeleteWorkspace $action): JsonResponse
    {
        $this->authorize('delete',$workspace);
        
        $action->execute($workspace, request()->user()->id);

        return response()->json([
            'message' => __('auth.workspace_deleted'),
        ]);
    }

    public function uploadLogo(Workspace $workspace, UploadWorkspaceLogo $action, UploadWorkspaceLogoRequest $request): JsonResponse
    {
        abort_unless($workspace->users()->whereKey($request->user()->getKey())->exists(), 404);

        $logo = $action->execute($workspace->id, $request);

        return response()->json([
            'workspace_logo' => $logo,
        ]);
    }

    public function inviteTeamMember(InviteTeamMember $action, SendInviteRequest $request, Workspace $workspace): JsonResponse
    {
        $sendInvite = $action->execute($request->email, $workspace, $request->user());

        return response()->json([
            'message' => $sendInvite,
        ]);
    }

    public function acceptInvite(Request $request, AcceptWorkspaceInvite $action, Workspace $workspace): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        $action->execute($request->user(), $workspace, $validated['token']);

        return response()->json([
            'message' => __('auth.workspace_invite_accepted'),
        ]);
    }
}
