<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\{
    Rules,
    Rule
};

class SupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *Rule::unique('users', 'phone_number')->ignore($this->route()->customer, 'user_id')->whereNull('deleted_at'),
     * @return array<string, mixed>
     */
    public function rules()
    {
        $rules = [
            'name' => ['required','string', 'max:150'],
            'email' => [
                'required',
                'email', 
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            // 'phone_number' => [
            //     'required', 
            //     'numeric', 
            //     'digits:10', 
                
            // ],
            // 'dob' => ['required'],
            'gender' => ['required'],
            //'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
        if ($this->route()->customer) {
            $rules['email'] = [
                'required',
                'email', 
                Rule::unique('users', 'email')->ignore($this->route()->customer, 'user_id')->whereNull('deleted_at'),
            ];
            // $rules['phone_number'] = [
            //     'required', 
            //     'numeric', 
            //     'digits:10', 
               
            // ];
            // $rules['password'] = [
            //     'nullable', 'confirmed', Rules\Password::defaults()
            // ];
        }
        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name' => 'Brand Name',
        ];
    }
}
