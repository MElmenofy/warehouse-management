<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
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

        return [
            'name' => 'required|string|min:3|max:30',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($userId),
            ],
//            'type' => 'required|in:driver,admin,user,company',
            'role_id' => 'required|exists:roles,id',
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
        ];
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
        ];
    }
}
