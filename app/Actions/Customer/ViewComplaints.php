<?php

namespace App\Actions\Customer;

use App\Models\Complaint;

class ViewComplaints
{
    public function execute(string $userid):array
    {
        return Complaint::query()->where('user_id',$userid)->get()->toArray();
    }
}
