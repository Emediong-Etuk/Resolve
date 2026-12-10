<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\Role;
use App\Models\User;

class ViewCustomers
{
    public function execute():array
    {
        $customerRoleId = Role::where('name', RoleType::CUSTOMER->value)->first()->id;
        return User::query()->where('role_id', $customerRoleId)->get()->toArray();
    }
}
