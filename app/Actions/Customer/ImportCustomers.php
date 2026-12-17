<?php

namespace App\Actions\Customer;

use App\Enums\RoleType;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ImportCustomers
{
    public function execute(Workspace $workspace, UploadedFile $file): array
    {
        $handle = fopen($file->getPathname(), 'r');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'file' => 'Could not open the CSV file.',
            ]);
        }

        $headers = [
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

        $fieldsToUpdate = [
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

        $validationRules = [
            'name' => ['string', 'max:255'],
            'phone' => ['string', 'max:11'],
            'company_name' => ['string', 'max:250'],
            'company_address' => ['string', 'max:250'],
            'job_title' => ['string', 'max:250'],
            'address' => ['string', 'max:250'],
            'city' => ['string', 'max:250'],
            'country' => ['string', 'max:250'],
            'timezone' => ['timezone'],
        ];

        $attachedCount = 0;
        $notFoundEmails = [];
        $invalidRows = [];

        try {
            $header = fgetcsv($handle, 0, ',', '"', '');

            if ($header !== false && isset($header[0]) && str_starts_with($header[0], "\xEF\xBB\xBF")) {
                $header[0] = substr($header[0], 3);
            }

            if ($header !== $headers) {
                throw ValidationException::withMessages([
                    'file' => 'The CSV columns must be: '.implode(', ', $headers).'.',
                ]);
            }

            $rowNumber = 1;

            while (true) {
                $row = fgetcsv($handle, 0, ',', '"', '');

                if ($row === false) {
                    break;
                }

                $rowNumber++;

                if (count($row) !== count($headers)) {
                    $invalidRows[] = [
                        'row' => $rowNumber,
                        'reason' => 'The row has the wrong number of columns.',
                    ];

                    continue;
                }

                $rowData = array_combine($headers, $row);
                $email = mb_strtolower(trim((string) $rowData['email']));

                if ($email === '') {
                    continue;
                }

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    $invalidRows[] = [
                        'row' => $rowNumber,
                        'email' => $email,
                        'reason' => 'The email address is invalid.',
                    ];

                    continue;
                }

                $customerData = [];

                foreach ($fieldsToUpdate as $field) {
                    $value = trim((string) $rowData[$field]);

                    if ($value !== '') {
                        $customerData[$field] = $value;
                    }
                }

                $validator = Validator::make($customerData, $validationRules);

                if ($validator->fails()) {
                    $invalidRows[] = [
                        'row' => $rowNumber,
                        'email' => $email,
                        'reason' => $validator->errors()->first(),
                    ];

                    continue;
                }

                $customer = User::query()
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->whereHas('role', function (Builder $query): void {
                        $query->where('type', RoleType::CUSTOMER->value);
                    })
                    ->first();

                if ($customer === null) {
                    $notFoundEmails[] = $email;

                    continue;
                }

                $attachedUsers = DB::transaction(function () use ($customer, $customerData, $workspace): array {
                    if ($customerData !== []) {
                        $customer->update($customerData);
                    }

                    return $workspace->users()->syncWithoutDetaching([
                        $customer->id => ['role' => RoleType::CUSTOMER->value],
                    ]);
                });

                $attachedCount += count($attachedUsers['attached']);
            }
        } finally {
            fclose($handle);
        }

        return [
            'attached' => $attachedCount,
            'not_found' => $notFoundEmails,
            'invalid' => $invalidRows,
        ];
    }
}
