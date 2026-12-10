<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\Role;
use App\Models\User;

class DeleteCustomer
{
    public function execute(string $customerId):bool
    {
        $customerRole=Role::query()->where('name',RoleType::CUSTOMER->value)->first();

        $customer=User::query()->where('id',$customerId)->first();

        if($customer->role_id !== $customerRole->id) return false;

        $customer->delete();

        return true;

    }
}
