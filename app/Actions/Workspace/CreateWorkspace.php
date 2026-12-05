<?php

namespace App\Actions\Workspace;

use App\Enums\RoleType;
use App\Models\Role;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Support\Facades\DB;

class CreateWorkspace
{
    public function execute(string $name, string $description, array|string|null $companyData, User $owner): Workspace
    {
        return DB::transaction(function () use ($name, $description, $companyData, $owner): Workspace {
            $workspace = Workspace::create([
                'name' => $name,
                'description' => $description,
                'company_data' => $companyData,
            ]);

            $workspace->users()->attach($owner->id, ['role' => 'owner']);

            $ownerRole = Role::query()
                ->where('type', RoleType::OWNER->value)
                ->firstOrFail();

            $owner->role_id = $ownerRole->id;
            $owner->save();

            return $workspace;
        });
    }
}
