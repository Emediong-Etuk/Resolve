<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\User;
use App\Models\Workspace;

class ExportCustomer
{
    public function execute(Workspace $workspace, User $customer): string
    {
        abort_unless($customer->role?->type === RoleType::CUSTOMER, 404);
        abort_unless($workspace->users()->whereKey($customer->id)->exists(), 404);

        $columns = [
            'email',
            'name',
            'phone',
            'company_name',
            'company_address',
            'job_title',
            'address',
            'city',
            'country',
            'timezone',
        ];

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $columns);
        fputcsv($stream, array_map(
            fn (string $column): string => (string) $customer->{$column},
            $columns
        ));

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $csv ?: '';
    }
}
