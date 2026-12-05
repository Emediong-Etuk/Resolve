<?php

namespace App\Actions\User\Auth;

use App\Enums\RoleType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use App\Notifications\WelcomeNotification;


class VerifyEmail
{
    /**
     * Create a new class instance.
     */
    public function execute(string $token):array
    {
        //
        $data=Cache::get("signup_".$token)['data'];

        $user=User::query()->create($data);

        $customerRole = Role::query()
            ->where('type', RoleType::CUSTOMER->value)
            ->firstOrFail();

        $user->role_id = $customerRole->id;
        $user->save();

        $user->notify(new WelcomeNotification($user->name));
        
        Cache::forget("signup_".$token);
        
        $apiToken=$user->createToken('Auth',['can-access-user']);


        $response=[
            'user'=>$user,
            'token'=>$apiToken->plainTextToken

        ];

        return $response;

    }
}
