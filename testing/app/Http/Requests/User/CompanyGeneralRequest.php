<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\{
Rules,
Rule
};
use Illuminate\Support\Facades\Auth;

class CompanyGeneralRequest extends FormRequest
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
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $companyId = request()->company_id;
        $rules = [
            'title' => ['required', 'string', 'max:150'],
            'business_type' => ['required', 'string', 'max:150'],
            'registration_certificate' => ['nullable', 'image'],
            'cover_img' => ['nullable', 'image'],
            'description' => ['required', 'max:180'],
            'keywords' => ['required', 'max:180'],
            'gst_pan' => ['required', 'max:50'],
            //'starts_at' => ['required'],            
        ];
       
        if ($companyId) {
            $rules['company_name'] = [
                'required',
                'max:180',
                Rule::unique('companies', 'company_name')->ignore($companyId, 'company_id')->whereNull('deleted_at'),
            ];
            $rules['comapny_logo'] = ['nullable', 'image'];
        }
        else {
            $rules['company_name'] = [
                'required',
                'max:180',
                Rule::unique('companies', 'company_name')->whereNull('deleted_at'),
            ];
            $rules['comapny_logo'] = ['required', 'image'];
        }
       
        return $rules;
    }
}