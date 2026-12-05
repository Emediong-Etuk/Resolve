<?php

namespace App\Models;

use App\Enums\RoleType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'type', 'permissions'])]
class Role extends Model
{
    use HasUuids;

    protected function casts():array
    {
        return[
            'permissions'=>'array',
            'type'=>RoleType::class,
        ];
    }
}
