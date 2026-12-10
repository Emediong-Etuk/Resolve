<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\User;

class UpdateCustomer
{
    public function execute(string $user_id, string $workspace_id, array $data):array
    {
        $user=User::query()->where('id',$user_id)->firstOrFail();

        if($user->role?->type !== RoleType::CUSTOMER){
            throw new \Exception(__('auth.invalid_customer'));
        }

        if(! $user->workspaces()->where('id',$workspace_id)->exists()){
            throw new \Exception(__('auth.customer_not_in_workspace'));
        }

        $user->update($data);
        $user->save();

        return ['user'=>$user, 'workspace'=> $user->workspaces()->first()];
    }
}
