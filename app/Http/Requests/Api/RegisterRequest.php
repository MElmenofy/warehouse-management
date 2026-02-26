<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {

        $rules = [
            'name' => 'required|string|min:3|max:30',
            'gender' => 'required|in:male,female',
            'specialization_id' => 'required|exists:specializations,id',
            'experience_years' => 'required|integer|min:0',
            'cv' => 'nullable|file|mimes:pdf,docx',
            'profile_image' => 'nullable|file|mimes:jpg,jpeg,png|max:5048', // 5MB
            'membership_number' => 'required|string',
            'membership_start' => 'required|date',
            'membership_end' => 'nullable|date|after_or_equal:membership_start',
            'membership_level_id' => 'required|exists:membership_levels,id',
            'membership_type_id' => 'required|exists:membership_types,id',
            'region_id' => 'required|exists:regions,id',
//            'city_id' => 'required|exists:regions,id',
            'languages' => 'nullable|array', // in config('settings.languages')
            'languages.*' => 'string|in:' . implode(',', config('settings.languages')), // Ensuring language names are valid according to the config
            'open_to_work_date' => 'nullable|date|after_or_equal:today',
            'is_open_to_work' => 'nullable|boolean',

            // Validate skills
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id', // Assuming skills are stored in a 'skills' table

            // Validate qualifications (ensure an array and each qualification has required fields)
            'qualifications' => 'nullable|array',
            'qualifications.*.qualification_id' => 'nullable|exists:qualifications,id',
            'qualifications.*.country_id' => 'nullable|exists:countries,id',
            'qualifications.*.institute_name' => 'nullable|string|max:255',
            'qualifications.*.year' => 'nullable|integer|digits:4|max:' . now()->year,
            'qualifications.*.description' => 'nullable|string|max:1000',

            // Validate certificate file upload (if present for qualifications)
            'certificate' => 'nullable|file|mimes:pdf,docx,png,jpg,jpeg|max:5048', // 5MB


        ];


        return $rules;
    }

    public function messages()
    {
        return [
            // Basic fields
            'name.required' => __('Name is required'),
            'name.string' => __('Name must be a string'),
            'name.min' => __('Name must be at least 3 characters'),
            'name.max' => __('Name must not exceed 30 characters'),

            'gender.required' => __('Gender is required'),
            'gender.in' => __('Gender must be either male or female'),

            'specialization_id.required' => __('Specialization is required'),
            'specialization_id.exists' => __('Selected specialization is invalid'),

            'experience_years.required' => __('Experience is required'),
            'experience_years.integer' => __('Experience must be a number'),
            'experience_years.min' => __('Experience cannot be negative'),

            'cv.file' => __('CV must be a file'),
            'cv.mimes' => __('CV must be a file of type: pdf, docx'),

            'profile_image.file' => __('Profile image must be a file'),
            'profile_image.mimes' => __('Profile image must be a type of: jpg, jpeg, png'),
            'profile_image.max' => __('Profile image must not exceed 5MB'),

            'membership_number.required' => __('Membership number is required'),

            'membership_start.required' => __('Membership start date is required'),
            'membership_start.date' => __('Membership start date is invalid'),

            'membership_end.date' => __('Membership end date is invalid'),
            'membership_end.after_or_equal' => __('Membership end date must be after or equal to start date'),

            'region_id.required' => __('Region is required'),
            'region_id.exists' => __('Selected region is invalid'),

            'city_id.required' => __('City is required'),
            'city_id.exists' => __('Selected city is invalid'),

            // Skills
            'skills.array' => __('Skills must be an array'),
            'skills.*.string' => __('Each skill must be a string'),
            'skills.*.max' => __('Each skill must not exceed 255 characters'),

            // Qualifications
            'qualifications.array' => __('Qualifications must be an array'),
            'qualifications.*.qualification_id.exists' => __('Selected qualification is invalid'),
            'qualifications.*.country_id.exists' => __('Selected country is invalid'),
            'qualifications.*.institute_name.string' => __('Institute name must be a string'),
            'qualifications.*.institute_name.max' => __('Institute name must not exceed 255 characters'),
            'qualifications.*.year.integer' => __('Year must be a number'),
            'qualifications.*.year.digits' => __('Year must be 4 digits'),
            'qualifications.*.year.max' => __('Year cannot be greater than current year'),
            'qualifications.*.description.string' => __('Description must be a string'),
            'qualifications.*.description.max' => __('Description must not exceed 1000 characters'),

            // Certificate
            'certificate.file' => __('Certificate must be a file'),
            'certificate.mimes' => __('Certificate must be a file of type: pdf, docx, png, jpg, jpeg'),
            'certificate.max' => __('Certificate must not exceed 5MB'),

            // Additional messages
            'user_type.in' => __('Invalid user type'),
            'phone.unique' => __('Phone number already exists'),
            'phone.regex' => __('Invalid phone number'),
            'email.unique' => __('Email already exists'),
            'identity_number.unique' => __('Identity number already exists'),
            'identity_number.digits' => __('Identity number must be 10 digits'),
            'password.min' => __('Password minimum length is 8 characters'),
            'password.regex' => __('Password must contain at least one uppercase letter, one lowercase letter, and one number'),
        ];
    }


    public function failedValidation(Validator $validator)
    {
        throwResponseExceptionJsonFirst($validator);
    }
}
