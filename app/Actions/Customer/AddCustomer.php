<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\User;

class AddCustomer
{
    public function execute(string $user_id, string $workspace_id):array
    {
        $user=User::query()->where('id',$user_id)->firstOrFail();

        if($user->role?->type !== RoleType::CUSTOMER){
            throw new \Exception('User is not a customer');
        }

        $user->workspaces()->syncWithoutDetaching([$workspace_id]);

        return ['user'=>$user, 'workspace'=> $user->workspaces()->first()];
    }
}
