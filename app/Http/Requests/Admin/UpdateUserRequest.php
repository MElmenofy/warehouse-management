<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        $userId = $this->route('id'); // Assuming 'user' is the route parameter for the user ID

        $rules = [
            'name' => 'required|string|min:3|max:30',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId),
            ],
//            'username' => 'required|string|min:3|max:30',
            'type' => 'required|in:admin,user,company',
            'phone' => [
                'required',
                'regex:/^05\d{8}$/',
                Rule::unique('users', 'phone')->ignore($userId),
            ],
            'password' => [
                'nullable', // Allow password to be optional during update
                'string',
                'min:8',
                'regex:/[0-9]/',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
            ],
            'specialization_id' => 'required|exists:specializations,id',
            'experience_years' => 'required|integer|min:0',
            'membership_number' => 'required|string',
            'membership_start' => 'required|date',
            'membership_end' => 'nullable|date|after_or_equal:membership_start',
            'membership_level_id' => 'required|exists:membership_levels,id',
            'membership_type_id' => 'required|exists:membership_types,id',
            'region_id' => 'required|exists:regions,id',
            'languages' => 'nullable|array', // in config('settings.languages')
            'languages.*' => 'string|in:' . implode(',', config('settings.languages')), // Ensuring language names are valid according to the config
//            'identity_type' => 'required|string|max:255',
//            'identity_number' => [
//                'required',
//                'string',
//                'max:255',
//                Rule::unique('users', 'identity_number')->ignore($userId),
//            ],
        ];

        // Additional fields for drivers only
        if ($this->type === 'driver') {
            $rules += [
                'plate_no' => 'required|string|max:20',
                'plate_no_ar' => ['required', 'string', 'regex:/^[A-Za-z0-9\s]{3,}$/', function ($attribute, $value, $fail) {
                    if (strlen(str_replace(' ', '', $value)) !== 3) {
                        $fail('The ' . $attribute . ' must contain exactly 3 non-space characters.');
                    }
                }],
                'plate_no_en' => ['required', 'string', 'regex:/^[A-Za-z0-9\s]{3,}$/', function ($attribute, $value, $fail) {
                    if (strlen(str_replace(' ', '', $value)) !== 3) {
                        $fail('The ' . $attribute . ' must contain exactly 3 non-space characters.');
                    }
                }],

                'type_of_flatbed' => 'required|in:normal,hydrolic',
                'serial_number' => 'required|string|max:50',
                'driver_license' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'driver_form' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'driver_mandate' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
                'city_id' => 'nullable|exists:cities,id',
                'flatbed_images' => 'nullable|array',
                'id_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            ];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'type.in' => __('Invalid user type'),
            'phone.unique' => __('Phone number already exists'),
            'phone.regex' => __('Invalid phone number'),
            'email.unique' => __('Email already exists'),
            'password.min' => __('Password minimum length is 8 characters'),
            'password.regex' => __('Password must contain at least one uppercase letter, one lowercase letter, and one number'),
            'identity_type.required' => __('Identity type is required'),
            'identity_number.required' => __('Identity number is required'),
            'identity_number.unique' => __('Identity number is already taken'),

            // Driver-specific error messages
            'plate_no.required' => __('Plate number is required for drivers'),
            'type_of_flatbed.required' => __('Type of flatbed is required for drivers'),
            'serial_number.required' => __('Serial number is required for drivers'),
            'driver_license.required' => __('Driver license is required'),
            'driver_form.required' => __('Driver form is required'),
            'driver_mandate.required' => __('Driver mandate is required'),
        ];
    }
}
