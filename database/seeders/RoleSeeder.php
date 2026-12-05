<?php

namespace Database\Seeders;

use App\Enums\RolePermissions;
use App\Enums\RoleType;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $roles = [
            [
                'name' => 'Owner',
                'type' => RoleType::OWNER->value,
                'permissions' => RolePermissions::ownerPermissions()
            ],

            [
                'name' => 'Administrator',
                'type' => RoleType::ADMIN->value,
                'permissions' => RolePermissions::adminPermissions()
            ],

            [
                'name' => 'Supporting Agent',
                'type' => RoleType::SUPPORT_AGENT->value,
                'permissions' => RolePermissions::supportAgentPermissions()
            ],

            [
                'name' => 'Customer',
                'type' => RoleType::CUSTOMER->value,
                'permissions' => RolePermissions::customerPermissions()
            ]
        ];

        foreach ($roles as $roleData) {
            $data = [
                'id' => (string) Str::uuid(),
                'permissions' => $roleData['permissions'],
            ];

            Role::firstOrCreate(
                ['name' => $roleData['name'], 'type' => $roleData['type']],
                $data
            );
        }
    }
}
