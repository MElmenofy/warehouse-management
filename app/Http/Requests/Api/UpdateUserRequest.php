<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
        $userId = auth()->id(); // Get authenticated user ID

        return [
            'type' => 'required|in:personal_info,contact_info,professional_info,technical_info,cv_info,profile_image,langs_info',
            // personal_info
            'name' => 'required_if:type,personal_info|string|min:3|max:30',
            'gender' => 'required_if:type,personal_info|in:male,female',
            'specialization_id' => 'required_if:type,personal_info|exists:specializations,id',
            'region_id' => 'required_if:type,personal_info|exists:regions,id',
//            'city_id' => 'required_if:type,personal_info|exists:regions,id',
            'city_id' => 'nullable|exists:regions,id',
            'is_open_to_work' => 'required_if:type,personal_info|in:0,1',

            // contact_info
            'email' => "required_if:type,contact_info|email|unique:users,email,{$userId}",
            'phone' => "required_if:type,contact_info|string|unique:users,phone,{$userId}",


            // professional_info
            'experience_years' => 'required_if:type,professional_info|integer|min:0',
            'membership_number' => 'required_if:type,professional_info',
            'membership_start' => 'required_if:type,professional_info|date',
            'membership_end' => 'required_if:type,professional_info|date|after_or_equal:membership_start',
            'membership_level_id' => 'required_if:type,professional_info|exists:membership_levels,id',
            'membership_type_id' => 'required_if:type,professional_info|exists:membership_types,id',

            // technical_info
            'skills' => 'required_if:type,technical_info|array',
            'skills.*' => 'string|max:255', // Ensuring skill names are strings with a max length of 255 characters

            // cv_info
            'cv' => 'required_if:type,cv_info|file|mimes:pdf,docx',

            // profile_image
            'profile_image' => 'required_if:type,profile_image|file|mimes:jpg,jpeg,png|max:5048', // 5MB max size

            // langs_info
            'languages' => 'required_if:type,langs_info|array',
            'languages.*' => 'string|max:255',

        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('Name is required'),
            'email.required' => __('Email is required'),
            'email.unique' => __('Email is already taken'),
            'phone.required' => __('Phone number is required'),
            'phone.unique' => __('Phone number is already taken'),
            'identity_type.required' => __('Identity type is required'),
            'identity_number.required' => __('Identity number is required'),
            'identity_number.unique' => __('Identity number is already taken'),
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throwResponseExceptionJsonFirst($validator);
    }
}
