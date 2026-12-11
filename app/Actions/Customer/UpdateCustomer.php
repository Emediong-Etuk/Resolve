<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\Complaint;
use App\Models\User;

class UpdateCustomer
{
    public function execute(string $user_id, string $workspace_id, array $data, string $complaint):array
    {
        $user=User::query()->where('id',$user_id)->firstOrFail();

        if($user->role?->type !== RoleType::CUSTOMER){
            throw new \Exception(__('auth.invalid_customer'));
        }

        if(! $user->workspaces()->where('id',$workspace_id)->exists()){
            throw new \Exception(__('auth.customer_not_in_workspace'));
        }

        Complaint::query()->create([
            'user_id'=>$user->id,
            'complaint'=>$complaint
        ])->save();

        $user->update($data);
        $user->save();

        $user->complaints="";
        $user->save();

        return ['user'=>$user, 'workspace'=> $user->workspaces()->first()];
    }
}
