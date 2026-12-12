<?php

namespace App\Actions\Customer;

use App\Models\Complaint;

class AddNotes
{
    public function execute(string $complaintId, string $notes):mixed
    {
        $complaint = Complaint::query()->where('id',$complaintId)->first();

        $complaint->notes=$notes;
        $complaint->save();

        return $complaint;
    }
}
