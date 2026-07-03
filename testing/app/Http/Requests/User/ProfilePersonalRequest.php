<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\{
    Rules,
    Rule
};
use Illuminate\Support\Facades\Auth;

class ProfilePersonalRequest extends FormRequest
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
        $user = Auth::guard('web')->user();
        return [
            'name' => ['required', 'string', 'max:100'],
            'profession' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id, 'id')->whereNull('deleted_at'),
            ],
            'phone_number' => [
                'required',
                'numeric',
                'digits:10',
               
            ],
            'dob' => ['required'],
            'gender' => ['required'],
            'profile_img' => [$user->profile_img ? 'nullable' : 'required', 'image'],
            'description' => ['required', 'max:150'],
        ];
    }
}
