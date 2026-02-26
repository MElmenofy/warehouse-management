<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class RegisterStep1Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|min:3|unique:users,username',
            'mobile_code' => 'required|numeric',
//            'email' => 'required|email|unique:users,email',
            'phone' => 'required|numeric|unique:users,phone',
//            'user_type' => 'required|in:user,company',
            'password' => [
                'required',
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
            'user_type.in' => __('Invalid user type'),
            'phone.unique' => __('Phone number already exists'),
            'phone.regex' => __('Invalid phone number'),
            'email.unique' => __('Email already exists'),
            'password.min' => __('Password minimum length is 8 characters'),
            'password.regex' => __('Password must contain at least one uppercase letter, one lowercase letter, and one number'),
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throwResponseExceptionJsonFirst($validator);
    }
}
