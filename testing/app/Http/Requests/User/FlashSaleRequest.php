<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class FlashSaleRequest extends FormRequest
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
       
        $rules = [
            'title' => [
                'required',
               // Rule::unique('flash_sales', 'title')->ignore($this->route()->flash_sale, 'flash_sale_id')->whereNull('deleted_at'),
            ],
            'content' => ['required'],
            'usage_limit' => ['required'],
            'navigation_link' => ['nullable'],
            'sale_type' => ['required'],            
            //'amount' => ['required'],
            'sale_amount' => ['nullable'],
            'discount' => ['nullable'],
            'keywords' => ['required', 'max:180'],            
            'target_location' => ['required', 'array'],
            'expiry_date' => ['required'],
            'offer_id' => ['required'],
            'media.*' => [
                'required',
                File::types(['jpg', 'png', 'webp'])
            ]            
        ];

        // if ($this->route()->flash_sale) {

        //     $rules['title'] = ['required',
        //         Rule::unique('flash_sales', 'title')->ignore($this->route()->flash_sale, 'flash_sale_id')->whereNull('deleted_at'),
        //     ];
        //     $rules['media.*'] = ['nullable', File::types(['jpg', 'png', 'webp'])];
        // }
        return $rules;
    }
}