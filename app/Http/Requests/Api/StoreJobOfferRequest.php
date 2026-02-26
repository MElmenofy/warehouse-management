<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'engineer_id'         => 'required|exists:users,id', // assuming engineers are users
            // config('settings.contract_durations')
            'contract_duration'   => ['required' , Rule::in(config('settings.contract_durations'))],
            'work_type'           => ['required', Rule::in(config('settings.work_types'))],
            'salary'              => 'required|numeric',
            'job_description'     => 'required|string',
            'start_date'          => 'required|date',
            'end_date'            => 'required|date|after:start_date',
            'offer_validity_days' => 'required|integer|min:1',
            'additional_details'  => 'nullable|array',
            'benefit_and_incentive_ids' => ['nullable', 'array'],
            'benefit_and_incentive_ids.*' => ['exists:benefit_and_incentives,id'],
            'skill_ids' => ['nullable', 'array'],
            'skill_ids.*' => ['exists:skills,id'],
            'title' => 'required|string|max:255',
            'qualification_id' => 'nullable|exists:qualifications,id',
            'id' => 'nullable|exists:job_offers,id', // for update scenario
            'languages' => 'nullable|array', // in config('settings.languages')
            'languages.*' => 'string|in:' . implode(',', config('settings.languages')), // Ensuring language names are valid according to the config


        ];
    }

    public function failedValidation(Validator $validator)
    {
        throwResponseExceptionJsonFirst($validator);
    }
}
