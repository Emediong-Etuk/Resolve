<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone'=>['nullable','max:11','string'],
            'company_name'=>['nullable','string','max:250'],
            'company_address'=>['nullable','string','max:250'],
            'job_title'=>['nullable','string','max:250'],
            'address'=>['nullable','string','max:250'],
            'city'=>['nullable','string','max:250'],
            'country'=>['nullable','string','max:250'],
            'timezone'=>['nullable','timezone'],
            'complaints'=>['nullable','string'],

        ];
    }
}
