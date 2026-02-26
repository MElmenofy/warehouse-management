<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ClientsControlRequest extends FormRequest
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
        $id = '';
        $createRequiredOnly = 'required|';
        if($this->_method == 'PATCH'){
            $id = $this->id;
            $createRequiredOnly = 'sometimes|';
        }

        return [
            'name' => 'required',
            'national_id' => 'required',
            'mobile_code' => 'required',
            'phone' => 'required|unique:clients,phone,except,id',
            'email' => 'nullable|email',
            'notes' => 'nullable',
        ];
    }
}
