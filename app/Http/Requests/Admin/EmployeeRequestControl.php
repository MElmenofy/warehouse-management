<?php

namespace App\Http\Requests\Admin;

use App\Constants;
use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequestControl extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $types = Constants::EMPLOYEE_REQUESTS_TYPE;
        $months = Constants::MONTHS;

        $rules = [
            'employee_id' => 'required|exists:users,id',
            'type' => 'required|in:' . implode(',', $types),
            'target_assets_id' => 'required_if:type,asset|exists:assets,id',
            'start_date_asset' => 'required_if:type,asset',
            'end_date_asset' => 'required_if:type,asset',

            'permission_target_type' => 'required_if:type,permission',
            'date' => 'required_if:type,resignation|required_if:type,permission',
            'month' => 'required_if:type,job|in:' . implode(',', $months),

            'target_job_id' => 'required_if:type,job|exists:jobs,id',
            'employees_count' => 'required_if:type,job',

            'amount' => 'required_if:type,advance',
            'advance_target_type' => 'required_if:type,advance',
            'installment_type' => 'required_if:type,advance',
            'installment_value' => 'required_if:type,advance',
            'start_date_advance' => 'required_if:type,advance',

            'target_delegation_id' => 'required_if:type,delegation|exists:users,id',
            'start_date_delegation' => 'required_if:type,delegation',
            'end_date_delegation' => 'required_if:type,delegation',

        ];

//        if ($this->start_date_delegation != null) {
//            $rules['end_date_delegation'] = 'required|after:start_date_delegation';
//        }
//
//        if ($this->start_date_asset != null) {
//            $rules['end_date_asset'] = 'required|after:start_date_asset';
//        }


        return $rules;


    }
}
