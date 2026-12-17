<?php

namespace App\Actions\Customer;

use App\Models\User;
use Illuminate\Support\Collection;

class SearchandFilterCustomer
{
    public function execute($searchTerm, $filterCriteria): Collection
    {

        $query = User::query();

        if ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        if ($filterCriteria) {
            foreach ($filterCriteria as $key => $value) {
                if ($value) {
                    $query->where($key, 'like', '%' . $value . '%');
                }
            }
        }

        return $query->get();
    }
}
